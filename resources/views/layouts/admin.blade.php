<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- Custom styles for Islamic theme -->
    <style>
        .islamic-green { background-color: #22C55E; }
        .islamic-gold { background-color: #F59E0B; }
        .islamic-accent { background-color: #10B981; }
        .islamic-text { color: #22C55E; }
        .btn-primary { background-color: #22C55E; color: white; }
        .btn-primary:hover { background-color: #16A34A; }
        .btn-secondary { background-color: #F59E0B; color: white; }
        .btn-secondary:hover { background-color: #D97706; }
    </style>
    
    @yield('additional_head')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Mobile sidebar toggle button -->
        <div class="md:hidden fixed top-4 left-4 z-50">
            <button id="sidebar-toggle" data-sidebar-toggle class="p-2 rounded-md text-gray-700 bg-white shadow-md">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Desktop Sidebar -->
        <div class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 z-30">
            @include('admin.components.sidebar')
        </div>

        <!-- Mobile Sidebar -->
        <div id="mobile-sidebar" data-mobile-sidebar class="md:hidden fixed inset-y-0 left-0 w-64 z-40 bg-white shadow-lg -translate-x-full transition-transform duration-300 ease-in-out">
            @include('admin.components.sidebar')
        </div>

        <!-- Overlay for mobile -->
        <div id="sidebar-overlay" data-sidebar-overlay class="hidden md:hidden fixed inset-0 z-30 bg-black bg-opacity-50"></div>

        <!-- Main content -->
        <div class="md:pl-64 flex flex-col flex-1">
            @include('admin.components.header')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <h1 class="text-3xl font-bold text-gray-800">@yield('header')</h1>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 py-6">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-4 rounded-md bg-green-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">
                                        {{ session('success') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 rounded-md bg-red-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800">
                                        {{ session('error') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
    
    <!-- Mobile sidebar toggle script - Optimized Version -->
    <script>
        // Fungsi global untuk menutup sidebar secara manual (dipanggil oleh onclick di sidebar.blade.php)
        function closeSidebarManually() {
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            if (sidebar && overlay) {
                // Tutup sidebar
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
                // Sembunyikan overlay
                overlay.classList.add('hidden');
            } else {
                console.error('Gagal menutup sidebar: Elemen tidak ditemukan');
            }
        }

        // Gunakan DOMContentLoaded untuk inisialisasi lebih cepat
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOMContentLoaded: Initializing mobile sidebar');

            // Cari elemen penting
            const toggleBtn = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('mobile-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            // Validasi elemen
            if (!toggleBtn || !sidebar || !overlay) {
                console.error('Elemen sidebar penting tidak ditemukan di DOM saat inisialisasi.');
                // Jangan lanjutkan jika elemen tidak ada
                return;
            }

            // Fungsi toggle sidebar
            function toggleSidebar() {
                // Toggle kelas untuk menampilkan/menyembunyikan sidebar
                sidebar.classList.toggle('-translate-x-full');
                sidebar.classList.toggle('translate-x-0');
                // Toggle kelas untuk menampilkan/menyembunyikan overlay
                overlay.classList.toggle('hidden');
            }

            // Fungsi untuk menutup sidebar (digunakan oleh tombol close dan overlay)
            function closeSidebar() {
                // Tambahkan kelas untuk menyembunyikan sidebar
                sidebar.classList.remove('translate-x-0');
                sidebar.classList.add('-translate-x-full');
                // Tambahkan kelas untuk menyembunyikan overlay
                overlay.classList.add('hidden');
            }

            // Tambahkan event listener ke tombol toggle
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault(); // Cegah perilaku default jika ada
                console.log('Sidebar toggle button clicked'); // Log opsional untuk debugging
                toggleSidebar();
            });

            // Tambahkan event listener ke overlay
            overlay.addEventListener('click', function(e) {
                e.preventDefault(); // Cegah perilaku default jika ada
                console.log('Sidebar overlay clicked'); // Log opsional untuk debugging
                closeSidebar();
            });

            // Tambahkan event listener keyboard (Escape untuk menutup)
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    console.log('Tombol Escape ditekan'); // Log opsional untuk debugging
                    // Hanya tutup jika sidebar terbuka
                    if (!sidebar.classList.contains('-translate-x-full')) {
                         closeSidebar();
                    }
                }
            });

            console.log('Mobile sidebar initialized successfully.');
        });
    </script>
</body>
</html>