@props(['title' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'ci-card']) }}>
    @if($title)
        <div class="ci-card-header">
            <h6>
                @if($icon) <i class="bi bi-{{ $icon }}"></i> @endif
                {{ $title }}
            </h6>
            {{ $actions ?? '' }}
        </div>
    @endif
    <div class="ci-card-body">
        {{ $slot }}
    </div>
</div>
