@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h3 class="mb-4 fw-bold text-warning">
        🛕 Admin Dashboard
    </h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        {{-- Upload Banner --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold bg-warning text-dark">
                    Upload Home Banner
                </div>

                <div class="card-body">
                    <form method="POST"
                          action="/admin/banner"
                          enctype="multipart/form-data">
                        @csrf

                        <input type="file"
                               name="banner"
                               class="form-control mb-3"
                               accept="image/*"
                               required>

                        <button class="btn btn-dark w-100">
                            Upload Banner
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Upload Gallery --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold bg-success text-white">
                    Upload Gallery Image
                </div>

                <div class="card-body">
                    <form method="POST"
                          action="/admin/gallery"
                          enctype="multipart/form-data">
                        @csrf
                        

                        <input type="file"
                               name="image"
                               class="form-control mb-3"
                               accept="image/*"
                               required>

                        <button class="btn btn-success w-100">
                            Upload Image
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-4">
        <a href="/" class="btn btn-outline-secondary">
            ← View Website
        </a>
    </div>

</div>

{{-- Gallery List --}}
<div class="card shadow-sm mt-4">
    <div class="card-header bg-dark text-white fw-bold">
        Uploaded Gallery Images
    </div>

    <div class="card-body">

        <div class="row">

            @foreach(\App\Models\Gallery::latest()->get() as $img)

                <div class="col-md-3 text-center mb-3">

                    <img src="{{ asset('storage/'.$img->image) }}"
                         class="img-fluid rounded shadow-sm mb-2"
                         style="height:120px; object-fit:cover;">

                    {{-- Delete Button --}}
                    <form method="POST"
                          action="{{ route('gallery.delete',$img->id) }}"
                          onsubmit="return confirm('Delete this image?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm w-100">
                            Delete
                        </button>

                    </form>

                </div>

            @endforeach

        </div>

    </div>
</div>


@endsection
