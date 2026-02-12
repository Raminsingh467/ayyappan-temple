@php
$images = \App\Models\Gallery::latest()->get();
@endphp

<div class="scroll-container">
    <div class="scroll-track">

        @foreach($images as $img)
            <img src="{{ asset('storage/gallery/'.$img->image) }}">
        @endforeach

        {{-- Duplicate for smooth scroll --}}
        @foreach($images as $img)
            <img src="{{ asset('storage/gallery/'.$img->image) }}">
        @endforeach

    </div>
</div>
