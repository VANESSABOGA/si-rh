<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Déclaration de conflit d’intérêts</title>
</head>

<body style="margin:0; padding:0; background:#f4f6f5; font-family:Arial, sans-serif;">

<div style="max-width:650px; margin:30px auto; background:#ffffff; border-radius:8px; overflow:hidden;">

    {{-- En-tête --}}
    <div style="background:#033f1f; padding:25px; text-align:center;">
        <h2 style="color:#ffffff; margin:0;">
            YAKO AFRICA ASSURANCES VIE
        </h2>

        <p style="color:#F9B233; margin:8px 0 0;">
            Conformité &amp; Gouvernance
        </p>
    </div>

    {{-- Contenu --}}
    <div style="padding:30px; color:#333333;">

        <h3 style="color:#033f1f;">
            Déclaration de conflit d’intérêts soumise
        </h3>

        <p>
            Bonjour,
        </p>

        <p>
            Une nouvelle déclaration de conflit d’intérêts vient d’être
            soumise et nécessite votre attention.
        </p>

        <table width="100%" cellpadding="8" cellspacing="0"
               style="border-collapse:collapse; margin:20px 0;">

            <tr>
                <td style="font-weight:bold; width:40%;">
                    Référence
                </td>
                <td>
                    {{ $declaration->reference }}
                </td>
            </tr>

            <tr>
                <td style="font-weight:bold;">
                    Déclarant
                </td>
                <td>
                    {{ $declaration->nom_prenoms }}
                </td>
            </tr>

            <tr>
                <td style="font-weight:bold;">
                    Matricule
                </td>
                <td>
                    {{ $declaration->matricule }}
                </td>
            </tr>

            <tr>
                <td style="font-weight:bold;">
                    Direction
                </td>
                <td>
                    {{ $declaration->direction ?? 'Non renseignée' }}
                </td>
            </tr>

            <tr>
                <td style="font-weight:bold;">
                    Date de soumission
                </td>
                <td>
                    {{ optional($declaration->date_soumission)->format('d/m/Y H:i') }}
                </td>
            </tr>

            @if($role)
                <tr>
                    <td style="font-weight:bold;">
                        Destinataire
                    </td>
                    <td>
                        {{ ucfirst($role) }}
                    </td>
                </tr>
            @endif

        </table>

        <p>
            Merci de vous connecter à la plateforme afin de consulter
            la déclaration et procéder à son traitement.
        </p>

        <div style="text-align:center; margin:30px 0;">
            <span style="
                display:inline-block;
                background:#F9B233;
                color:#033f1f;
                padding:12px 25px;
                border-radius:5px;
                font-weight:bold;
            ">
                Déclaration à traiter
            </span>
        </div>

        <p style="font-size:13px; color:#777;">
            Ceci est un message automatique envoyé par la plateforme
            de gestion des déclarations de conflits d’intérêts.
            Merci de ne pas répondre directement à cet e-mail.
        </p>

    </div>

    {{-- Pied de page --}}
    <div style="
        background:#f1f3f2;
        padding:15px;
        text-align:center;
        font-size:12px;
        color:#777;
    ">
        YAKO AFRICA ASSURANCES VIE<br>
        Plateforme de conformité
    </div>

</div>

</body>
</html>

