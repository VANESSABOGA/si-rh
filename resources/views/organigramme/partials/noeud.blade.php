<div class="og-node">
    @include('organigramme.partials.mini-avatar', [
        'agent'   => $agent,
        'size'    => 'md',
        'showDot' => true,
    ])
    <div class="og-info">
        <p class="og-name">{{ $agent->nom }} {{ $agent->prenom }}</p>
        <p class="og-poste">{{ $agent->affectationActuelle?->poste?->libelle ?? 'Agent' }}</p>
    </div>
    ...
</div>
