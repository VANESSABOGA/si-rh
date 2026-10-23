@php

    $statuses = [
        'soumise' => [
            'label' => 'Soumise',
            'class' => 'bg-secondary-subtle text-secondary',
            'icon' => 'ri-send-plane-line',
        ],

        'a_traiter' => [
            'label' => 'À traiter',
            'class' => 'bg-warning-subtle text-warning',
            'icon' => 'ri-time-line',
        ],

        'en_cours' => [
            'label' => 'En cours',
            'class' => 'bg-info-subtle text-info',
            'icon' => 'ri-loader-4-line',
        ],

        'infos_demandees' => [
            'label' => 'Informations demandées',
            'class' => 'bg-warning-subtle text-warning',
            'icon' => 'ri-question-line',
        ],

        'validee' => [
            'label' => 'Validée',
            'class' => 'bg-success-subtle text-success',
            'icon' => 'ri-checkbox-circle-line',
        ],

        'rejetee' => [
            'label' => 'Rejetée',
            'class' => 'bg-danger-subtle text-danger',
            'icon' => 'ri-close-circle-line',
        ],

        'cloturee' => [
            'label' => 'Clôturée',
            'class' => 'bg-dark-subtle text-dark',
            'icon' => 'ri-archive-line',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Normalisation du statut
    |--------------------------------------------------------------------------
    */

    if ($statut instanceof \BackedEnum) {
        $statutKey = $statut->value;
    } elseif (is_string($statut)) {
        $statutKey = $statut;
    } else {
        $statutKey = (string) $statut;
    }

    /*
    |--------------------------------------------------------------------------
    | Statut correspondant
    |--------------------------------------------------------------------------
    */

    $status = $statuses[$statutKey] ?? [
        'label' => ucfirst(str_replace('_', ' ', $statutKey)),
        'class' => 'bg-secondary-subtle text-secondary',
        'icon' => 'ri-question-line',
    ];

@endphp

<span class="badge {{ $status['class'] }} rounded-pill px-3 py-2">

    <i class="{{ $status['icon'] }} me-1"></i>

    {{ $status['label'] }}

</span>