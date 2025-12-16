<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - X Adventure')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white">
    <div class="flex min-h-screen">
      
        <aside class="w-64 bg-white border-r border-gray-200 fixed h-full overflow-y-auto z-10">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-blue-600">Admin Panel</h2>
            </div>
            <nav class="p-4">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>
                 <a href="{{ route('admin.kategori.index') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.kategori.*') ? 'bg-orange-100 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fas fa-tags w-5"></i>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.inventory.*') ? 'bg-orange-100 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fas fa-box w-5"></i>
                    <span>Peralatan</span>
                </a>
                <a href="{{ route('admin.paket.index') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.paket.*') ? 'bg-orange-100 text-orange-600 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    <i class="fas fa-box-open w-5"></i>
                    <span>Paket</span>
                </a>   
                <a href="{{ route('admin.reporting') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.reporting') ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Reporting</span>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded mb-2 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-100 text-gray-900 font-semibold' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-file-alt w-5"></i>
                    <span>Order</span>
                </a>
            </nav>
            <div class="absolute bottom-6 left-6 right-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center justify-center gap-2 w-full bg-red-50 text-red-600 px-4 py-2 rounded hover:bg-red-100 transition">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

     
        <main class="flex-1 ml-64 p-8 bg-gray-50 min-h-screen">
       
            <button onclick="toggleMenu()" class="md:hidden mb-4 text-gray-600">
                <i class="fas fa-bars text-2xl"></i>
            </button>

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex items-center justify-between">
                <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex items-center justify-between">
                <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
    function toggleMenu() {
        document.querySelector('aside').classList.toggle('hidden');
    }
    </script>
</body>
</html>


