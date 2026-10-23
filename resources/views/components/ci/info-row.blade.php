@props(['label', 'value' => null])

<div class="ci-info-row">
    <span class="ci-info-label">{{ $label }}</span>
    <span class="ci-info-value">{{ $value ?? $slot }}</span>
</div>
