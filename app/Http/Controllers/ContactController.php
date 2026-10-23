<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'nom'       => 'required|string|max:100',
            'email'     => 'required|email|max:150',
            'telephone' => 'nullable|string|max:30',
            'sujet'     => 'required|in:Conge,Paie,Document,Formation,Autre',
            'message'   => 'required|string|min:10|max:2000',
            'copie'     => 'nullable|boolean',
        ]);

        // 👉 Envoi du mail à la direction RH (adresse configurée dans le .env)
        $destinataires = config('sirh.emails.contact_rh', []);

        if (empty($destinataires)) {
            Log::error('Formulaire de contact : aucune adresse RH configurée (SIRH_EMAIL_CONTACT_RH).');

            return back()->withInput()->with('error', "Le service de messagerie RH n'est pas configuré. Merci de contacter les RH directement.");
        }

        try {
            Mail::raw(
                "Nouveau message RH\n\n" .
                "Nom : {$data['nom']}\n" .
                "Email : {$data['email']}\n" .
                "Téléphone : " . ($data['telephone'] ?? 'Non renseigné') . "\n" .
                "Sujet : {$data['sujet']}\n\n" .
                "Message :\n{$data['message']}",
                function ($mail) use ($data, $destinataires) {
                    $mail->to($destinataires)
                        ->replyTo($data['email'], $data['nom'])
                        ->subject('[RH] ' . $data['sujet'] . ' - ' . $data['nom']);

                    if (! empty($data['copie'])) {
                        $mail->bcc($data['email']);
                    }
                }
            );
        } catch (\Throwable $e) {
            Log::error('Formulaire de contact : échec d\'envoi', ['erreur' => $e->getMessage()]);

            return back()->withInput()->with('error', "Votre message n'a pas pu être envoyé. Veuillez réessayer plus tard.");
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Votre message a bien été envoyé aux RH. Une réponse vous parviendra sous 48h.');
    }
}
