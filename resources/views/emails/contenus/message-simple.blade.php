{{-- Contenu générique pour MailService / GenericMail : variables $titre, $corps (⚠️ $message est réservé par Laravel dans les emails), $actionUrl, $actionTexte --}}
@if (!empty($titre))
    <h2 style="margin:0 0 16px; font-size:18px; color:#033f1f;">{{ $titre }}</h2>
@endif

<p style="margin:0 0 14px; font-size:14px; color:#333; line-height:1.6; white-space:pre-line;">{{ $corps ?? '' }}</p>

@if (!empty($actionUrl))
    <div style="text-align:center; margin:26px 0;">
        <a href="{{ $actionUrl }}" style="background:#033f1f; color:#fff; padding:12px 26px; text-decoration:none; border-radius:6px; font-weight:bold; display:inline-block;">
            {{ $actionTexte ?? 'Consulter' }}
        </a>
    </div>
@endif
