<!DOCTYPE html>
<html>

<head>
    <title>Kitab Studio</title>

    @vite('resources/css/app.css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body class="d-flex flex-column" style="min-height:100vh;">

    <nav class="bg-white shadow-sm position-relative py-2 px-3">

        {{-- HAMBURGER MOBILE --}}
        <button class="btn d-md-none position-absolute inset-s-0 top-50 translate-middle-y ms-2" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">

            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                viewBox="0 0 16 16">

                <path fill-rule="evenodd"
                    d="M2 12.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11A.5.5 0 0 1 2 4.5z" />
            </svg>

        </button>

        <div class="d-flex align-items-center justify-content-between">

            {{-- DESKTOP --}}
            <div class="fw-bold fs-4 text-success d-none d-md-block">
                Kitab Studio
            </div>

            {{-- MOBILE --}}
            <div class="fw-bold fs-5 text-success d-md-none mx-auto">
                Kitab Studio
            </div>

            {{-- AVATAR --}}
            <a href="{{ route('profile') }}" class="text-decoration-none">

                @if (auth()->user()->photo)
                    <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="rounded-circle"
                        style="width:40px;height:40px;object-fit:cover;">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white"
                        style="
                        width:40px;
                        height:40px;
                        background:linear-gradient(135deg,#198754,#20c997);
                    ">

                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}

                    </div>
                @endif

            </a>

        </div>

    </nav>

    {{-- MOBILE SIDEBAR --}}
    <div class="offcanvas offcanvas-start text-white" tabindex="-1" id="mobileSidebar" style="background:#198754;">

        <div class="offcanvas-header">

            <h5 class="offcanvas-title">
                Kitab Studio
            </h5>

            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas">
            </button>

        </div>

        <div class="offcanvas-body d-flex flex-column">

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/" class="nav-link text-white">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('upload.form') }}" class="nav-link text-white">
                        Upload
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('riwayat') }}" class="nav-link text-white">
                        Riwayat
                    </a>
                </li>

            </ul>

            <div class="mt-auto">

                <hr>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="btn btn-outline-light w-100">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- BODY --}}
    <div class="d-flex grow">

        {{-- SIDEBAR --}}
        <div class="sidebar text-white p-3 d-none d-md-flex flex-column" style="width:250px; flex-shrink:0;">

            <ul class="nav flex-column">

                <li class="nav-item mb-2">
                    <a href="/" class="nav-link text-white">Dashboard</a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('upload.form') }}" class="nav-link text-white">Upload</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('riwayat') }}" class="nav-link text-white">Riwayat</a>
                </li>

            </ul>

            {{-- PUSH KE BAWAH --}}
            <div class="mt-auto">

                <hr class="text-white">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="btn btn-outline-light w-100">
                        Logout
                    </button>
                </form>

            </div>
        </div>

        {{-- CONTENT --}}
        <div class="grow p-4 bg-light" style="min-height:100%;">
            @yield('content')
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#198754'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#dc3545'
                });
            });
        </script>
    @endif

</body>

</html>
