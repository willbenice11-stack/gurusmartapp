<!-- resources/views/layout/partials/sidebar.blade.php -->
<aside class="w-64 bg-white border-r hidden md:block">
  <div class="h-full flex flex-col">
    <div class="p-4 border-b">
      <img src="/logo.png" class="h-10 inline-block" alt="logo">
      <span class="ml-2 font-semibold">GuruSmartApp</span>
    </div>

    <nav class="p-4 flex-1 overflow-auto">
      <!-- NOTE: controller should provide active state via blade variable -->
      <a href="/guru/dashboard" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">
        <span>🏠</span><span>Dashboard</span>
      </a>

      <a href="/guru/jadwal" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">📅 Jadwal</a>
      <a href="/guru/modul" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">📚 Modul</a>
      <a href="/guru/materi" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">📝 Materi</a>
      <a href="/guru/absensi" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">🧾 Absensi</a>
      <a href="/guru/nilai" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">✍️ Nilai</a>

      <div class="border-t my-3"></div>
      <div class="text-xs text-gray-400 uppercase px-3">Wali Kelas</div>
      <a href="/walikelas/dashboard" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">👩‍🏫 Wali Kelas</a>
      <a href="/walikelas/siswa/import" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">📥 Import Siswa</a>
      <a href="/walikelas/notes" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">🗒️ Notes</a>
      <a href="/walikelas/warnings" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">⚠️ Warnings</a>

      <div class="border-t my-3"></div>
      <a href="/settings/profile" class="flex items-center gap-3 p-3 rounded hover:bg-gray-50">⚙️ Pengaturan</a>
    </nav>

    <div class="p-4 border-t">
      <div class="text-xs text-gray-500">Role</div>
      <!-- switch role indicator -->
      <div class="mt-2 flex items-center justify-between">
        <div>
          <div class="text-sm font-medium">Guru</div>
          <div class="text-xs text-gray-400">Hak akses: mengajar</div>
        </div>
        <div class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">Active</div>
      </div>
    </div>
  </div>
</aside>

<!-- mobile top nav for small screens -->
<div class="md:hidden bg-white border-b p-3 flex items-center justify-between">
  <div class="flex items-center gap-2">
    <button onclick="document.getElementById('mobileSidebar').classList.toggle('hidden')" class="p-2 rounded bg-gray-100">☰</button>
    <img src="/logo.png" class="h-8" alt="logo"><span class="font-semibold">GuruSmartApp</span>
  </div>
  <div class="flex items-center gap-3">
    <a href="/settings/profile" class="text-sm">⚙️</a>
  </div>
</div>

<!-- mobile offcanvas -->
<div id="mobileSidebar" class="md:hidden hidden fixed inset-y-0 left-0 w-64 bg-white border-r z-50 p-4">
  <button onclick="document.getElementById('mobileSidebar').classList.add('hidden')" class="mb-4">Tutup ×</button>
  <!-- repeat nav items -->
  <nav class="flex flex-col gap-2">
    <a href="/guru/dashboard">Dashboard</a>
    <a href="/guru/jadwal">Jadwal</a>
    <a href="/guru/absensi">Absensi</a>
    <a href="/walikelas/siswa/import">Import Siswa</a>
  </nav>
</div>
