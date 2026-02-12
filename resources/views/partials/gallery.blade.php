<section id="gallery" class="section">
    <div class="container">

        <h3 class="text-center fw-bold mb-4">📸 Temple Gallery</h3>

        <div class="row g-3">
            @foreach(glob(public_path('storage/gallery/*')) as $img)
                <div class="col-6 col-md-3">
                    <img src="{{ asset('storage/gallery/'.basename($img)) }}"
                         class="img-fluid rounded shadow-sm">
                </div>
            @endforeach
        </div>

    </div>
</section>
