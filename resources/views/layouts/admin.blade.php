<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Sistem Inventaris</title>

    <meta name="description" content="" />
    @include('includes.style')
    @stack('css')
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            {{-- SIDEBAR DINAMIS BERDASARKAN ROLE --}}
            @auth
                @if(auth()->user()->role === 'siswa')
                    @include('includes.sidebar2') {{-- SIDEBAR SISWA --}}
                @else
                    @include('includes.sidebar') {{-- SIDEBAR ADMIN --}}
                @endif
            @endauth

            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('includes.navbar')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        {{-- Breadcrumb --}}
                        @hasSection('breadcrumb')
                            <nav aria-label="breadcrumb" class="mb-3">
                                <ol class="breadcrumb" style="--bs-breadcrumb-divider: '›';">

                                    {{-- Icon Home --}}
                                    <li class="breadcrumb-item">
                                        <a href="{{ auth()->user()->role === 'siswa'
                                            ? route('dashboard.siswa')
                                            : route('dashboard') }}"
                                           class="text-decoration-none">
                                            <i class="bx bx-home fs-10"></i>
                                        </a>
                                    </li>

                                    {{-- Dynamic Items --}}
                                    @yield('breadcrumb')
                                </ol>
                            </nav>
                        @endif

                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('includes.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

   @include('includes.script')
    @stack('js')


    <style>
        /* backdrop SweetAlert menutupi seluruh layar (navbar + sidebar) */
        .swal2-container {
            z-index: 20000 !important;
        }

        .swal2-backdrop-show {
            background: rgba(0, 0, 0, 0.35) !important;
            backdrop-filter: blur(2px);
        }
    </style>

</body>
</html>
