<section class="page-heading">
    <div class="dd-container center">
        <h1>{{ $title ?? 'Halaman Desa' }}</h1>
        @isset($subtitle)
            <p>{{ $subtitle }}</p>
        @endisset
    </div>
</section>
