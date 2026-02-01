<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-Tiket Event')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-blue-600">E-Tiket Event</a>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="/" class="text-gray-700 hover:text-blue-600 transition duration-300">Home</a>
                    <a href="#events" class="text-gray-700 hover:text-blue-600 transition duration-300">Events</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 transition duration-300">Tentang</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 transition duration-300">Kontak</a>
                </div>
                <div class="flex space-x-4">
                    @auth
                        <span class="text-gray-700">Halo, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('user.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition duration-300">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('user.login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-300">Login</a>
                        <a href="{{ route('user.register') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition duration-300">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">E-Tiket Event</h3>
                    <p class="text-gray-400">Platform terpercaya untuk pembelian tiket event online di Indonesia.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Link Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition duration-300">Home</a></li>
                        <li><a href="#events" class="text-gray-400 hover:text-white transition duration-300">Events</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Dukungan</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">FAQ</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Bantuan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition duration-300">Kebijakan Privasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-400">&copy; 2026 E-Tiket Event. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Flash messages
        @if(session('success'))
            Swal.fire({
                html: '<div style="text-align: center; padding: 30px 20px;"><div style="font-size: 48px; margin-bottom: 20px;">✅</div><h2 style="color: #10b981; font-size: 28px; font-weight: bold; margin-bottom: 15px;">Berhasil!</h2><p style="color: #4b5563; font-size: 16px; line-height: 1.5;">{{ session("success") }}</p></div>',
                background: '#ffffff',
                showConfirmButton: true,
                confirmButtonText: 'OK',
                confirmButtonColor: '#10b981',
                timer: 3000,
                timerProgressBar: true,
                showClass: {
                    popup: 'swal2-noanimation'
                },
                customClass: {
                    popup: 'swal2-show'
                },
                didOpen: () => {
                    // Hapus semua icon default yang mungkin muncul
                    const icons = document.querySelectorAll('.swal2-icon');
                    icons.forEach(icon => icon.remove());
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                html: '<div style="text-align: center; padding: 30px 20px;"><div style="font-size: 48px; margin-bottom: 20px;">❌</div><h2 style="color: #ef4444; font-size: 28px; font-weight: bold; margin-bottom: 15px;">Error!</h2><p style="color: #4b5563; font-size: 16px; line-height: 1.5;">{{ session("error") }}</p></div>',
                background: '#ffffff',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#ef4444',
                customClass: {
                    popup: 'swal2-show'
                },
                didOpen: () => {
                    const icons = document.querySelectorAll('.swal2-icon');
                    icons.forEach(icon => icon.remove());
                }
            });
        @endif

        // Konfirmasi logout
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.querySelector('form[action*="logout"]');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: 'Anda akan keluar dari akun Anda',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Logout',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            logoutForm.submit();
                        }
                    });
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>