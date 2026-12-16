<?php

namespace App\Services\WebPush;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Envoi de notifications Web Push (navigateur), sans dépendance externe.
 *
 *  - Chiffrement du message : RFC 8291 (aes128gcm) — extensions PHP openssl uniquement.
 *  - Authentification auprès des services push (Google, Mozilla, Apple, Microsoft) : VAPID, RFC 8292.
 *
 * Clés VAPID : php artisan sirh:webpush-cles (écrit VAPID_PUBLIC_KEY / VAPID_PRIVATE_KEY dans le .env).
 */
class WebPushService
{
    /** OID et en-têtes DER pour la courbe P-256 (prime256v1). */
    private const DER_SPKI_P256   = '3059301306072a8648ce3d020106082a8648ce3d030107034200';
    private const DER_SEC1_DEBUT  = '30770201010420';
    private const DER_SEC1_MILIEU = 'a00a06082a8648ce3d030107a144034200';

    public function estConfigure(): bool
    {
        return (bool) config('sirh.webpush.actif', true)
            && filled(config('sirh.webpush.public_key'))
            && filled(config('sirh.webpush.private_key'));
    }

    public function clePublique(): ?string
    {
        return config('sirh.webpush.public_key');
    }

    /**
     * Envoie un message à un abonnement.
     * Retourne true si le service push l'a accepté. Un abonnement expiré (404/410) est supprimé.
     */
    public function envoyer(PushSubscription $abonnement, array $message): bool
    {
        if (! $this->estConfigure()) {
            return false;
        }

        try {
            $corps = $this->chiffrer(
                json_encode($message, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                $abonnement->public_key,
                $abonnement->auth_token
            );

            $reponse = Http::withHeaders([
                'Authorization'    => $this->enteteVapid($abonnement->endpoint),
                'Content-Encoding' => 'aes128gcm',
                'TTL'              => (string) config('sirh.webpush.ttl', 86400),
                'Urgency'          => 'normal',
            ])
                ->withBody($corps, 'application/octet-stream')
                ->timeout(10)
                ->post($abonnement->endpoint);
        } catch (\Throwable $e) {
            Log::warning('Web Push — envoi impossible', [
                'abonnement' => $abonnement->id,
                'erreur'     => $e->getMessage(),
            ]);

            return false;
        }

        if ($reponse->successful()) {
            $abonnement->forceFill(['derniere_utilisation' => now()])->saveQuietly();

            return true;
        }

        // L'utilisateur a désactivé les notifications ou désinstallé le navigateur.
        if (in_array($reponse->status(), [404, 410], true)) {
            $abonnement->delete();

            return false;
        }

        Log::warning('Web Push — refusé par le service push', [
            'abonnement' => $abonnement->id,
            'statut'     => $reponse->status(),
            'reponse'    => mb_substr($reponse->body(), 0, 300),
        ]);

        return false;
    }

    /**
     * Génère une paire de clés VAPID (base64url) : ['public' => ..., 'private' => ...].
     */
    public static function genererClesVapid(): array
    {
        [$publique, $privee] = self::nouvellePaire();

        return [
            'public'  => self::b64url($publique),
            'private' => self::b64url($privee),
        ];
    }

    // ------------------------------------------------------------------
    //  Chiffrement RFC 8291 (aes128gcm)
    // ------------------------------------------------------------------

    public function chiffrer(string $contenu, string $clePubliqueAbonne, string $secretAuth): string
    {
        $uaPublic = self::b64urlDecode($clePubliqueAbonne);
        $auth     = self::b64urlDecode($secretAuth);

        if (strlen($uaPublic) !== 65 || $uaPublic[0] !== "\x04" || strlen($auth) < 16) {
            throw new RuntimeException('Clés d\'abonnement invalides.');
        }

        // Clé éphémère de l'expéditeur
        [$asPublic, , $asPem] = self::nouvellePaire();

        $secretPartage = openssl_pkey_derive(self::pemPublique($uaPublic), $asPem, 32);
        if ($secretPartage === false) {
            throw new RuntimeException('Échange de clés ECDH impossible.');
        }

        $sel   = random_bytes(16);
        $ikm   = hash_hkdf('sha256', $secretPartage, 32, "WebPush: info\x00" . $uaPublic . $asPublic, $auth);
        $cek   = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\x00", $sel);
        $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\x00", $sel);

        // Délimiteur de dernier enregistrement (0x02), sans remplissage
        $chiffre = openssl_encrypt($contenu . "\x02", 'aes-128-gcm', $cek, OPENSSL_RAW_DATA, $nonce, $tag);
        if ($chiffre === false) {
            throw new RuntimeException('Chiffrement AES-GCM impossible.');
        }

        return $sel . pack('N', 4096) . chr(strlen($asPublic)) . $asPublic . $chiffre . $tag;
    }

    // ------------------------------------------------------------------
    //  VAPID (RFC 8292)
    // ------------------------------------------------------------------

    public function enteteVapid(string $endpoint): string
    {
        $url      = parse_url($endpoint);
        $audience = $url['scheme'] . '://' . $url['host'] . (isset($url['port']) ? ':' . $url['port'] : '');

        $entete  = self::b64url(json_encode(['typ' => 'JWT', 'alg' => 'ES256']));
        $charges = self::b64url(json_encode([
            'aud' => $audience,
            'exp' => time() + 12 * 3600,
            'sub' => config('sirh.webpush.subject'),
        ], JSON_UNESCAPED_SLASHES));

        $aSigner = $entete . '.' . $charges;

        $publique = self::b64urlDecode(config('sirh.webpush.public_key'));
        $privee   = self::b64urlDecode(config('sirh.webpush.private_key'));

        if (! openssl_sign($aSigner, $signatureDer, self::pemPrivee($privee, $publique), OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Signature VAPID impossible : vérifiez VAPID_PRIVATE_KEY.');
        }

        $jwt = $aSigner . '.' . self::b64url(self::derVersBrut($signatureDer));

        return 'vapid t=' . $jwt . ', k=' . config('sirh.webpush.public_key');
    }

    // ------------------------------------------------------------------
    //  Outils clés / encodage
    // ------------------------------------------------------------------

    /** @return array{0:string,1:string,2:\OpenSSLAsymmetricKey} [publique 65 octets, privée 32 octets, clé openssl] */
    private static function nouvellePaire(): array
    {
        $cle = openssl_pkey_new(['curve_name' => 'prime256v1', 'private_key_type' => OPENSSL_KEYTYPE_EC]);
        if ($cle === false) {
            throw new RuntimeException('Génération de clé EC impossible (extension openssl).');
        }

        $ec = openssl_pkey_get_details($cle)['ec'];

        return [
            "\x04" . str_pad($ec['x'], 32, "\x00", STR_PAD_LEFT) . str_pad($ec['y'], 32, "\x00", STR_PAD_LEFT),
            str_pad($ec['d'], 32, "\x00", STR_PAD_LEFT),
            $cle,
        ];
    }

    public static function pemPublique(string $pointNonCompresse): string
    {
        return "-----BEGIN PUBLIC KEY-----\n"
            . chunk_split(base64_encode(hex2bin(self::DER_SPKI_P256) . $pointNonCompresse), 64, "\n")
            . "-----END PUBLIC KEY-----\n";
    }

    public static function pemPrivee(string $d, string $pointNonCompresse): string
    {
        $der = hex2bin(self::DER_SEC1_DEBUT) . $d . hex2bin(self::DER_SEC1_MILIEU) . $pointNonCompresse;

        return "-----BEGIN EC PRIVATE KEY-----\n"
            . chunk_split(base64_encode($der), 64, "\n")
            . "-----END EC PRIVATE KEY-----\n";
    }

    /** Signature ECDSA DER (SEQUENCE{r,s}) → r||s sur 64 octets (format JWS). */
    private static function derVersBrut(string $der): string
    {
        $pos = 2;
        if (ord($der[1]) & 0x80) {
            $pos += ord($der[1]) & 0x7f;
        }

        $entiers = [];
        for ($i = 0; $i < 2; $i++) {
            $longueur = ord($der[$pos + 1]);
            $valeur   = ltrim(substr($der, $pos + 2, $longueur), "\x00");
            $entiers[] = str_pad($valeur, 32, "\x00", STR_PAD_LEFT);
            $pos += 2 + $longueur;
        }

        return $entiers[0] . $entiers[1];
    }

    public static function b64url(string $binaire): string
    {
        return rtrim(strtr(base64_encode($binaire), '+/', '-_'), '=');
    }

    public static function b64urlDecode(string $texte): string
    {
        return (string) base64_decode(strtr($texte, '-_', '+/') . str_repeat('=', (4 - strlen($texte) % 4) % 4));
    }
}
