@props(['label', 'value', 'icon', 'href' => null, 'tone' => 'indigo', 'hint' => null, 'alert' => false])
@php
    [$bg, $fg] = [
        'indigo' => ['#e0e7ff', '#3730a3'], 'blue' => ['#dbeafe', '#1e40af'],
        'green' => ['#dcfce7', '#166534'], 'amber' => ['#fef3c7', '#92400e'],
        'red' => ['#fee2e2', '#991b1b'],
    ][$tone];
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif class="card"
    style="text-decoration:none; color:inherit; display:block; margin:0; {{ $alert ? 'border-left:4px solid var(--c-danger);' : '' }}">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:1rem;">
        <div>
            <p class="muted" style="margin:0 0 .4rem; font-size:.85rem;">{{ $label }}</p>
            <div style="font-size:1.6rem; font-weight:700; line-height:1.1; color:{{ $alert ? 'var(--c-danger)' : 'var(--c-text)' }};">{{ $value }}</div>
            @if ($hint) <p class="muted" style="margin:.4rem 0 0; font-size:.8rem;">{{ $hint }}</p> @endif
        </div>
        <div style="background:{{ $bg }}; color:{{ $fg }}; width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas {{ $icon }}"></i>
        </div>
    </div>
</{{ $tag }}>