<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <title>ஸ்ரீ ஐயப்பன் ஆலயம் | Shri Ayyappan Temple</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/temple.css') }}">
</head>

<body>

<!-- ===== TOP STRIP ===== -->
<div class="top-strip text-center">
    <h2>🛕 ஸ்வாமியே சரணம் ஐயப்பா 🛕</h2>
</div>

<!-- ===== HEADER ===== -->
<div class="container text-center py-3">
    <h2 class="fw-bold text-danger mb-0">
        ஸ்ரீ ஐயப்பன் ஆலயம்
    </h2>
    <small class="text-secondary">
        Shri Ayyappan Temple – Pattabiram
    </small>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-warning shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold text-dark">
            Ayyappan Temple
        </a>

        <div class="ms-auto">
            <a class="btn btn-dark btn-sm" href="/login">
                Admin
            </a>
        </div>

    </div>
</nav>

<!-- ===== NOTIFICATION ===== -->
 
<div class="notification-bar mt-2">
     Temple Construction Donation Ongoing – Kindly Support 
</div>

<!-- ===== AUTO SCROLL GALLERY ===== -->
<section class="py-4 bg-light">

    <div class="container-fluid">

        <h5 class="text-center text-warning fw-bold mb-3">
            Temple Gallery
        </h5>

        <div class="scroll-container">
            <div class="scroll-track">

                @php
                    $images = \App\Models\Gallery::latest()->get();
                @endphp

                {{-- Show images --}}
                @forelse($images as $img)
                    <img src="{{ asset('storage/' . $img->image) }}">
                @empty
                    {{-- If no images --}}
                    <img src="{{ asset('images/g1.jpg') }}">
                    <img src="{{ asset('images/g2.jpg') }}">
                @endforelse

                {{-- Duplicate for smooth scroll --}}
                @forelse($images as $img)
                    <img src="{{ asset('storage/' . $img->image) }}">
                @empty
                    <img src="{{ asset('images/g1.jpg') }}">
                    <img src="{{ asset('images/g2.jpg') }}">
                @endforelse

            </div>
        </div>

    </div>

</section>

<!-- ===== DONATION ===== -->
<section id="donation" class="container text-center py-4">

    <div class="donation-box">

        <h4 class="text-danger fw-bold">
            🙏 Temple Construction Donation
        </h4>

        <p>Scan & Pay via UPI</p>

        <!-- QR -->
        <img src="{{ asset('images/qr_code.jpeg') }}"
             class="qr-img">

        <div class="mt-3">

            <button class="btn btn-warning me-2">
                Donate via UPI
            </button>

            <button class="btn btn-dark" disabled>
                Razorpay (Coming Soon)
            </button>

        </div>

    </div>

</section>

<!-- ===== CONTACT ===== -->
<section id="contact" class="container text-center py-4">

    <h5 class="fw-bold">📍 Address</h5>

    <p>
        திலகர் தெரு, பாரதியார் நகர்,<br>
        பட்டாபிராம் – 600072
    </p>

    <p class="fw-bold">
        📞 91505 81536 / 98419 75694
    </p>

</section>

<!-- ===== FOOTER ===== -->
<div class="footer text-center">
    © 2026 Shri Ayyappan Temple – Pattabiram
</div>

</body>
</html>
