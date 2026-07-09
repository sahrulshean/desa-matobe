<section class="page-header">
    <div class="container">
        <h1>{{ $title ?? 'Halaman Desa' }}</h1>
        @isset($subtitle)
            <p>{{ $subtitle }}</p>
        @endisset
        <div class="breadcrumb"><a href="{{ route('beranda') }}">Beranda</a> / {{ $title ?? 'Halaman' }}</div>
    </div>
</section>
