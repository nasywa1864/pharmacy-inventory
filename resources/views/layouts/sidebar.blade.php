<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crystal Pharmacy</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />

    {{-- Font Awesome --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

    <div class="container">

        {{-- SIDEBAR --}}
        <div class="sidebar">

            {{-- LOGO --}}
            <div class="logo">
                Crystal Pharmacy
            </div>

            {{-- MENU --}}
            <div class="menu">

                <a href="{{ url('/dashboard') }}"
                    class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">

                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/obat') }}"
                    class="menu-item {{ request()->is('obat') ? 'active' : '' }}">

                    <i class="fa-solid fa-pills"></i>
                    <span>Data Obat</span>
                </a>

                <a href="{{ url('/pelanggan') }}"
                    class="menu-item {{ request()->is('pelanggan') ? 'active' : '' }}">

                    <i class="fa-solid fa-user"></i>
                    <span>Pelanggan</span>
                </a>

                <a href="{{ url('/stok') }}"
                    class="menu-item {{ request()->is('stok') ? 'active' : '' }}">

                    <i class="fa-solid fa-table-cells"></i>
                    <span>Stok Obat</span>
                </a>

                <a href="{{ url('/transaksi') }}"
                    class="menu-item {{ request()->is('transaksi') ? 'active' : '' }}">

                    <i class="fa-solid fa-dollar-sign"></i>
                    <span>Transaksi</span>
                </a>
            </div>
        </div>

        {{-- MAIN --}}
        <div class="main">

            {{-- TOPBAR --}}
            <div class="topbar">

                <div class="user-info">
                    <p>Pengguna</p>
                    <h3>{{ Auth::user()->name }}</h3>
                </div>

                <form action="/logout" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>

            </div>

            {{-- CONTENT --}}
            <div class="content">
                @yield('content')
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

</body>

</html>