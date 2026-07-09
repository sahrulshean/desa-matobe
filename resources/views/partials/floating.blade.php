<div class="visit-widget">
    @include('partials.icon', ['name' => 'building'])
    <strong>38</strong>
    <span>Kunjungan<br>Hari Ini</span>
</div>
<a class="complaint-float" href="{{ route('pengaduan') }}">
    @include('partials.icon', ['name' => 'megaphone'])
    <span>Pengaduan</span>
</a>
