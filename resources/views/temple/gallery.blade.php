<section id="gallery" class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-4">📸 Temple Gallery</h2>

        <div class="row g-3">
            @forelse($images ?? [] as $img)
                <div class="col-6 col-md-4 col-lg-3">
                    <img src="{{ asset('storage/gallery/'.$img->image) }}"
                         class="img-fluid rounded shadow-sm">
                </div>
            @empty
                <p class="text-center text-muted">
                    Gallery images will appear here
                </p>
            @endforelse
        </div>
    </div>
</section>
