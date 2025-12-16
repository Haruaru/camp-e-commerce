<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'X Adventure')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-orange-500 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <button onclick="toggleMenu()" class="text-white hover:text-orange-200 transition">
                <i class="fas fa-bars text-2xl"></i>
            </button>
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo-xadventure.png') }}" alt="X Adventure" class="h-10">
            </a>
            <a href="{{ route('keranjang.index') }}" class="text-white relative hover:text-orange-200 transition">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </a>
        </div>
    </header>


    <div id="hamburgerMenu" class="fixed inset-0 bg-black bg-opacity-10 z-40 hidden" onclick="closeSidebar(event)">

        <div class="bg-orange-500 text-white w-full max-w-8xl p-8 mt-16" onclick="event.stopPropagation()">

            <div class="grid grid-cols-2 gap-8">
        
                <div>
               
                    <div class="mb-8">
                        <h3 class="text-lg font-bold mb-4">Halaman</h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <a href="{{ route('home') }}" class="block hover:underline">Beranda</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.paket') }}" class="block hover:underline">Katalog Paket</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.peralatan') }}" class="block hover:underline">Katalog Peralatan</a>
                            </li>
                            <li>
                                <a href="{{ route('keranjang.index') }}" class="block hover:underline">Keranjang Belanja</a>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold mb-4">Pusat Bantuan</h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <a href="{{ route('tentang-kami') }}" class="block hover:underline">Tentang Kami</a>
                            </li>
                            <li>
                                <a href="#" class="block hover:underline">Beri Masukan</a>
                            </li>
                            <li>
                                <a href="#" class="block hover:underline">Layanan Pelanggan (WhatsApp)</a>
                            </li>
                        </ul>
                    </div>
                </div>

           
                <div class="relative">
                    <div class="absolute left-0 top-0 bottom-0 w-px bg-white opacity-30"></div>
                    
                    
                    <div class="pl-4">
                        <h3 class="text-lg font-bold mb-4">Kategori Peralatan</h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <a href="{{ route('katalog.peralatan') }}?kategori=1" class="block hover:underline">Tenda</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.peralatan') }}?kategori=2" class="block hover:underline">Bawaan</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.peralatan') }}?kategori=3" class="block hover:underline">Alat Tidur</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.peralatan') }}?kategori=4" class="block hover:underline">Alat Masak</a>
                            </li>
                            <li>
                                <a href="{{ route('katalog.peralatan') }}?kategori=5" class="block hover:underline">Penerangan</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <main>
        @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded flex justify-between items-center">
                <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="text-green-700 hover:text-green-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded flex justify-between items-center">
                <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="text-red-700 hover:text-red-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        @yield('content')
    </main>


    <footer class="bg-orange-500 text-white p-6 mt-12">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo-xadventure-white.png') }}" alt="X Adventure" class="h-12">
                    </div>
                    <p class="text-sm mb-4">Deskripsi brand rangkaian: Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis et tortor fringilla consequat tempor elit, sed ut ultrices magna augue mauris.</p>
                    <div class="space-y-2">
                        <p class="text-sm flex items-center gap-2">
                            <i class="fas fa-phone"></i> Tel 0896-0897-8986 (Ervina)
                        </p>
                        <p class="text-sm flex items-center gap-2">
                            <i class="fas fa-envelope"></i> instagram.com/@xadventure
                        </p>
                        <p class="text-sm flex items-center gap-2">
                            <i class="fas fa-map-marker-alt"></i> Jln Serma Ny I Gusti Ngurah Rai No 74100, Badung
                        </p>
                    </div>
                </div>
                <div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-bold mb-4">X Adventure</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ route('tentang-kami') }}" class="hover:underline">Tentang Kami</a></li>
                                <li><a href="{{ route('katalog.paket') }}" class="hover:underline">Alat Alat Kami</a></li>
                                <li><a href="{{ route('kebijakan.peminjaman') }}" class="hover:underline">Layanan Pelanggan (Kebijakan)</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold mb-4">Pusat Bantuan</h4>
                            <ul class="space-y-2 text-sm">
                                <li><a href="{{ route('proses.pembayaran') }}" class="hover:underline">Proses Pembayaran</a></li>
                                <li><a href="{{ route('proses.pengambilan') }}" class="hover:underline">Proses Pengambilan Peralatan</a></li>
                                <li><a href="{{ route('kebijakan.privasi') }}" class="hover:underline">Kebijakan Privasi</a></li>
                                <li><a href="{{ route('syarat.ketentuan') }}" class="hover:underline">Syarat dan Ketentuan</a></li>
                                <li><a href="#" class="hover:underline">Beri Kami Masukan</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center text-xs mt-6 pt-6 border-t border-white/20">
                Copyright © {{ date('Y') }}. All rights reserved
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('hamburgerMenu');
            menu.classList.toggle('hidden');
            
            
            if (!menu.classList.contains('hidden')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        function closeSidebar(event) {
            if (event.target.id === 'hamburgerMenu') {
                toggleMenu();
            }
        }


        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const menu = document.getElementById('hamburgerMenu');
                if (!menu.classList.contains('hidden')) {
                    toggleMenu();
                }
            }
        });
    </script>
</body>
</html>