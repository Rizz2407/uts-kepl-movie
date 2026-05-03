<footer class="pt-5 pb-3 mt-5 text-dark" style="background: linear-gradient(90deg, #f8b6c9, #f4a6c1);">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <h4 class="fw-bold">
                    <i class="fas fa-clapperboard me-2"></i>
                    P2K<span class="text-white">Movie</span>
                </h4>
                <p class="mb-0">
                    Platform rekomendasi film terbaik untuk menemukan tontonan favoritmu.
                </p>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold mb-3 text-white">Menu</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-decoration-none text-dark">Home</a></li>
                    <li><a href="{{ url('/movies') }}" class="text-decoration-none text-dark">Semua Film</a></li>
                    <li><a href="{{ url('/movies/create') }}" class="text-decoration-none text-dark">Tambah Film</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold mb-3 text-white">Follow Us</h6>
                <a href="#" class="text-dark me-3"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="text-dark me-3"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="text-dark me-3"><i class="fab fa-twitter fa-lg"></i></a>
                <a href="#" class="text-dark"><i class="fab fa-youtube fa-lg"></i></a>
            </div>

        </div>

        <hr class="border-light my-4">

        <div class="text-center">
            <small>&copy; {{ date('Y') }} P2KMovie. All rights reserved.</small>
        </div>

    </div>
</footer>