<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Code de vérification</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0;">
        <tr>
            <td align="center">
                <table width="480" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;padding:32px;">
                    <tr>
                        <td style="font-size:18px;font-weight:bold;color:#111827;padding-bottom:12px;">
                            Bienvenue sur le SI-RH
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:14px;color:#374151;padding-bottom:20px;">
                            Voici votre code de vérification pour créer votre compte :
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding-bottom:20px;">
                            <span style="display:inline-block;font-size:32px;letter-spacing:8px;font-weight:bold;color:#111827;background:#f3f4f6;padding:12px 24px;border-radius:6px;">
                                {{ $code }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size:13px;color:#6b7280;">
                            Ce code est valable {{ $dureeMinutes }} minutes. Si vous n'êtes pas à l'origine de cette demande, ignorez ce message.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
