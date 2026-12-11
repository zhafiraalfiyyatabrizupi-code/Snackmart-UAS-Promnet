<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"
           style="color: #B87578;">
            🍪 SnackMart
        </a>

        <!-- TOMBOL MENU MOBILE -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSnackMart"
                aria-controls="navbarSnackMart"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- MENU NAVIGASI -->
        <div class="collapse navbar-collapse" id="navbarSnackMart">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}"
                       style="color: #805B55;">
                        Dashboard
                    </a>
                </li>

            </ul>

            <!-- MENU PENGGUNA -->
            <div class="dropdown">

                <button class="btn btn-outline-secondary dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                    {{ Auth::user()->name }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <!-- PROFIL -->
                    <li>
                        <a class="dropdown-item"
                           href="{{ route('profile.edit') }}">
                            Profil
                        </a>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <!-- LOGOUT -->
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="dropdown-item text-danger">
                                Keluar
                            </button>
                        </form>
                    </li>

                </ul>

            </div>

        </div>

    </div>
</nav>