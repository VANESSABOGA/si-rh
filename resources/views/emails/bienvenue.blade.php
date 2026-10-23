<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue chez Yako Africa</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f4f7f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; -webkit-font-smoothing: antialiased;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%"
        style="background-color: #f4f7f5; padding: 40px 10px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%"
                    style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(3, 63, 31, 0.08);">

                    {{-- En-tête avec Logo --}}
                    <tr>
                        <td align="center" style="background-color: #033f1f; padding: 35px 20px;">
                            <img src="{{ asset('assets/images/logo-yako.png') }}" alt="Yako Africa" width="100"
                                style="display: block; margin-bottom: 15px;">
                            <h1
                                style="color: #ffffff; font-size: 22px; font-weight: 700; margin: 0; letter-spacing: 0.5px;">
                                Bienvenue dans l'équipe !</h1>
                        </td>
                    </tr>

                    {{-- Corps de l'email --}}
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="color: #2d3748; font-size: 16px; line-height: 1.6; margin-top: 0;">
                                Bonjour <strong>{{ $agent->prenom }} {{ $agent->nom }}</strong>,
                            </p>

                            <p style="color: #4a5568; font-size: 15px; line-height: 1.6;">
                                C'est un réel plaisir de vous compter parmi nous ! Votre processus d'intégration
                                (*onboarding*) est désormais finalisé et votre profil a été validé avec succès.
                            </p>

                            {{-- Bloc récapitulatif --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin: 25px 0;">
                                <tr>
                                    <td>
                                        <p
                                            style="margin: 0 0 10px 0; color: #033f1f; font-weight: 700; font-size: 14px; text-transform: uppercase;">
                                            Vos accès réseau & espace RH :
                                        </p>
                                        <ul
                                            style="margin: 0; padding-left: 20px; color: #4a5568; font-size: 14px; line-height: 1.8;">
                                            <li><strong>Identifiant :</strong> {{ $agent->email }}</li>
                                            <li><strong>Statut du dossier :</strong> Profil complet & Déontologie signée
                                            </li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>

                            {{-- Bloc Pièces jointes --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="background-color: #fff8e6; border: 1px solid #f9b233; border-radius: 8px; padding: 15px; margin: 20px 0;">
                                <tr>
                                    <td>
                                        <p style="margin: 0; color: #033f1f; font-weight: 600; font-size: 14px;">
                                            📎 Documents joints à ce message :
                                        </p>
                                        <ul
                                            style="margin: 5px 0 0 0; padding-left: 20px; color: #4a5568; font-size: 13px;">
                                            <li>Votre Code de déontologie signé</li>
                                            <li>Le Règlement intérieur de l'entreprise</li>
                                            <li>Le Guide du Dress Code & Image de marque</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>


                            <p style="color: #4a5568; font-size: 15px; line-height: 1.6;">
                                Vous pouvez dès à présent vous connecter à votre espace personnel pour consulter vos
                                documents, votre règlement intérieur et vos outils de travail.
                            </p>

                            {{-- Bouton d'action CTA --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="margin-top: 30px; margin-bottom: 20px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('login') }}" target="_blank"
                                            style="background-color: #033f1f; color: #ffffff; padding: 14px 28px; font-weight: 600; font-size: 15px; text-decoration: none; border-radius: 8px; display: inline-block; box-shadow: 0 4px 10px rgba(3, 63, 31, 0.2);">
                                            Accéder à mon espace
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p
                                style="color: #718096; font-size: 14px; line-height: 1.5; margin-top: 30px; border-top: 1px solid #edf2f7; padding-top: 20px;">
                                Si vous avez la moindre question, l'équipe des Ressources Humaines reste à votre entière
                                disposition.
                            </p>

                            <p style="color: #033f1f; font-weight: 600; font-size: 15px; margin-bottom: 0;">
                                Bien cordialement,<br>
                                <span style="color: #718096; font-weight: normal; font-size: 13px;">L'équipe RH — Yako
                                    Africa Assurances Vie</span>
                            </p>
                        </td>
                    </tr>

                    {{-- Pied de page --}}
                    <tr>
                        <td align="center"
                            style="background-color: #f8fafc; padding: 20px; border-top: 1px solid #edf2f7; color: #a0aec0; font-size: 12px;">
                            © {{ date('Y') }} Yako Africa Assurances Vie. Tous droits réservés.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>

</html>
