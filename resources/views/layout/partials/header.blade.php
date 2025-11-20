<!-- resources/views/layout/partials/header.blade.php -->
<header class="bg-white border-b p-4 flex items-center justify-between">
  <div class="flex items-center gap-4">
    <div class="hidden md:block text-gray-600">Selamat datang, <strong id="userName">Bapak/Ibu Guru</strong></div>
    <div>
      <input id="globalSearch" type="search" placeholder="Cari siswa, modul, mapel..." class="rounded border-gray-200 p-2 w-64">
    </div>
  </div>

  <div class="flex items-center gap-4">
    <div class="flex items-center gap-2">
      <span class="text-xs text-gray-500">Auto-sync</span>
      <label class="inline-flex items-center cursor-pointer">
        <input id="autosync" type="checkbox" class="hidden" checked onchange="toggleAutoSync(this.checked)">
        <span class="w-10 h-6 bg-gray-200 rounded-full relative">
          <span id="autosyncDot" class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition"></span>
        </span>
      </label>
    </div>

    <div class="relative">
      <button id="userMenuBtn" class="flex items-center gap-2 p-2 rounded hover:bg-gray-50" onclick="toggleUserMenu()">
        <img src="/avatar.png" class="h-8 w-8 rounded-full" alt="avatar">
        <span class="hidden md:block text-sm">Budi</span>
      </button>
      <div id="userMenu" class="absolute right-0 mt-2 w-48 bg-white border rounded shadow hidden">
        <a href="/settings/profile" class="block px-4 py-2 text-sm">Profil</a>
        <a href="/logout" class="block px-4 py-2 text-sm">Logout</a>
      </div>
    </div>
  </div>

  <script>
    function toggleUserMenu(){
      document.getElementById('userMenu').classList.toggle('hidden');
    }
    function toggleAutoSync(enabled){
      // persist to localStorage
      localStorage.setItem('gs_autosync', enabled ? '1':'0');
    }
    // restore user name from localStorage token (demo)
    const user = JSON.parse(localStorage.getItem('gs_user')||'{}');
    if (user && user.name) document.getElementById('userName').innerText = user.name;
  </script>
</header>
