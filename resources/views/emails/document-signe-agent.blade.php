<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Document signé</title>
</head>
<body style="margin:0;padding:0;background:#f4f7f5;font-family:Arial,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f5;padding:30px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(3,63,31,.1);">

                    {{-- Header --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#033f1f 0%,#012411 100%);padding:30px;text-align:center;">
                            <h1 style="color:#F9B233;margin:0;font-size:22px;">YAKO AFRICA</h1>
                            <p style="color:#ffffff;margin:8px 0 0;font-size:14px;">Document signé électroniquement</p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:35px 30px;">
                            <p style="color:#333;font-size:15px;line-height:1.6;margin:0 0 20px;">
                                Bonjour <strong>{{ $agent?->nom }} {{ $agent?->prenom }}</strong>,
                            </p>

                            <p style="color:#333;font-size:15px;line-height:1.6;margin:0 0 25px;">
                                Nous vous confirmons que votre signature électronique du
                                <strong>Code d'Éthique et de Déontologie</strong> a bien été enregistrée.
                                Vous trouverez ci-joint votre document signé.
                            </p>

                            {{-- Mention --}}
                            <div style="background:#f4f7f5;border:2px dashed #033f1f;border-radius:12px;padding:20px;text-align:center;margin:0 0 25px;">
                                <p style="font-style:italic;font-size:20px;font-weight:700;color:#033f1f;margin:0;letter-spacing:2px;">
                                    « {{ $document->mention_signature ?? 'Lu et approuvé' }} »
                                </p>
                            </div>

                            {{-- Infos --}}
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border-radius:10px;padding:15px;margin-bottom:25px;">
                                <tr>
                                    <td style="padding:6px 0;color:#64748b;font-size:13px;">Date et heure</td>
                                    <td style="padding:6px 0;color:#1e293b;font-size:13px;font-weight:700;text-align:right;">
                                        {{ \Carbon\Carbon::parse($document->signe_le)->translatedFormat('d F Y à H:i:s') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;color:#64748b;font-size:13px;">Empreinte SHA-256</td>
                                    <td style="padding:6px 0;color:#1e293b;font-size:11px;font-weight:700;text-align:right;font-family:monospace;">
                                        {{ \Illuminate\Support\Str::limit($document->empreinte_signature, 24) }}...
                                    </td>
                                </tr>
                            </table>

                            <hr style="border:none;border-top:1px solid #e0e0e0;margin:25px 0;">

                            <p style="color:#666;font-size:13px;line-height:1.6;margin:0;">
                                Cordialement,<br>
                                <strong style="color:#033f1f;">La Direction des Ressources Humaines</strong><br>
                                <span style="color:#999;">YAKO AFRICA ASSURANCES VIE</span>
                            </p>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background:#f9fafb;padding:20px;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#999;">
                                © {{ date('Y') }} YAKO AFRICA ASSURANCES VIE — Tous droits réservés.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
