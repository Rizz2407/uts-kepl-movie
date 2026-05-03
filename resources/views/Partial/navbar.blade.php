<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow" style="background: linear-gradient(90deg, #f8b6c9, #f4a6c1);">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4 text-dark" href="{{ url('/') }}">
            <i class="fas fa-clapperboard me-2"></i>
            P2K<span class="text-white">Movie</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse mt-3 mt-lg-0" id="navbarNav">

            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link text-dark fw-semibold" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-semibold" href="{{ url('/movies') }}">Semua Film</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark fw-semibold" href="{{ url('/movies/create') }}">Tambah Film</a>
                </li>
            </ul>

            <form action="{{ url('/search') }}" method="GET" class="d-flex">
                <div class="input-group">
                    <input class="form-control border-0" type="search" name="q" placeholder="Cari film..." value="{{ request('q') }}">
                    <button class="btn btn-light text-dark fw-semibold" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

        </div>
    </div>
</nav>
