@php
    $active = $active ?? 'penduduk';

    $tabs = [
        ['key' => 'penduduk', 'label' => 'Penduduk', 'url' => route('statistik'), 'icon' => 'fa-solid fa-users'],
        ['key' => 'apbdes', 'label' => 'APBDes', 'url' => route('apbdesa'), 'icon' => 'fa-solid fa-money-bill-wave'],
        ['key' => 'stunting', 'label' => 'Stunting', 'url' => route('stunting'), 'icon' => 'fa-solid fa-chart-column'],
        ['key' => 'bansos', 'label' => 'Bansos', 'url' => route('bansos'), 'icon' => 'fa-solid fa-box-open'],
        ['key' => 'idm', 'label' => 'IDM', 'url' => route('pembangunan'), 'icon' => 'fa-regular fa-star'],
    ];
@endphp

<div class="info-tabs">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['url'] }}" class="info-tab {{ $active === $tab['key'] ? 'active' : '' }}">
            <i class="{{ $tab['icon'] }}"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</div>
