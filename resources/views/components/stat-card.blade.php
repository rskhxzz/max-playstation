@props([
'label',
'value',
'icon' => null,
'tone' => 'primary',
'href' => null,
'sm' => false,
'money' => false,
])
@php($tag = $href ? 'a' : 'div')
<{{ $tag }} @if($href) href="{{ $href }}" @endif
    class="mx-stat mx-tone-{{ $tone }} {{ $href ? 'mx-stat-link' : '' }}">
    <div class="mx-stat-body">
        <div class="mx-stat-label">{{ $label }}</div>
        <div class="mx-stat-value {{ $sm ? 'is-sm' : '' }} {{ $money ? 'is-money' : '' }}">{{ $value }}</div>
    </div>
    @if($icon)
    <span class="mx-stat-icon"><i class="bi bi-{{ $icon }}"></i></span>
    @endif
</{{ $tag }}>