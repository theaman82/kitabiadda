<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller | @yield('title', 'Panel')</title>
  @vite('resources/css/app.css')
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-p6O1sFZl2tA0GpTH4F8ZFiTfFgx0iHz9We5Fpr0z7bYz0pLxoPzogMknmAoBsr3yG+XDJJBO6PjXh5JwE1f5lw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
</head>

<body class="bg-gray-100">
  <div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside id="sidebar"
      class="w-64 bg-[#2E4057] text-gray-100 flex flex-col transition-all duration-300">
      <div class="flex items-center justify-center h-16 border-b border-gray-600">
        <h1 class="text-xl font-bold">{{ env('APP_NAME') }} | SELLER</h1>
      </div>

      <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="{{ route('seller.dashboard') }}" wire:navigate
          class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-[#3C5068] transition-all {{ request()->routeIs('seller.dashboard') ? 'bg-[#3C5068]' : '' }}">
          <i class="fa-solid fa-chart-line"></i>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('seller.books.list') }}" wire:navigate
          class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-[#3C5068] transition-all {{ request()->routeIs('seller.books.list') ? 'bg-[#3C5068]' : '' }}">
          <i class="fa-solid fa-book"></i>
          <span>My Books</span>
        </a>
        <a href="{{ route('seller.order.manage') }}" wire:navigate
          class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-[#3C5068] transition-all">
          <i class="fa-solid fa-box"></i>
          <span>Orders</span>
        </a>
        <a href="{{ route('seller.manage.payment') }}" wire:navigate
          class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-[#3C5068] transition-all">
          <i class="fa-solid fa-credit-card"></i>
          <span>Payments</span>
        </a>
        <a href="{{ route('seller.profile') }}" wire:navigate
          class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-[#3C5068] transition-all">
          <i class="fa-solid fa-gear"></i>
          <span>Settings</span>
        </a>
      </nav>

      <div class="border-t border-gray-600 text-center py-3 text-xs text-gray-400">
        &copy; {{ date('Y') }} KitabiAdda | Seller
      </div>
    </aside>

    <!-- Main Section -->
    <div class="flex flex-col flex-1">

      <!-- Header -->
      <header class="flex items-center justify-between bg-[#1B3C53] text-white px-6 py-4 shadow">
        <div class="flex items-center gap-3">
          <button id="toggleSidebar" class="lg:hidden text-white focus:outline-none">
            <i class="fa-solid fa-bars"></i>
          </button>
          <h2 class="text-lg font-semibold">Seller Panel</h2>
        </div>

        @auth
        <div class="flex items-center gap-4">
          <span class="font-medium">{{ auth()->user()->name }}</span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
              class="text-sm text-red-400 hover:text-red-600 transition flex items-center gap-2">
              <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
          </form>
        </div>
        @endauth
      </header>

      <!-- Main Content -->
      <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
        {{ $slot }}
      </main>
    </div>
  </div>

  <!-- Notyf -->
  <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
  <script>
    window.notyf = new Notyf({
      duration: 3000,
      dismissible: true,
      position: { x: 'right', y: 'top' }
    });

    document.addEventListener('livewire:init', () => {
      Livewire.on('notify', (event) => notyf.success(event.message));
      Livewire.on('notify-error', (event) => notyf.error(event.message));
    });

    // Sidebar toggle for small screens
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');
    toggleBtn?.addEventListener('click', () => {
      sidebar.classList.toggle('-translate-x-64');
    });
  </script>
</body>

</html>
