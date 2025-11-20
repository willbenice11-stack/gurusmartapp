@extends('layout.app')

@section('title', 'Dashboard Guru')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: main cards -->
    <div class="lg:col-span-2 space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded shadow">
          <div class="text-sm text-gray-500">Jam Mengajar Hari Ini</div>
          <div class="text-2xl font-semibold">4</div>
          <div class="text-xs text-gray-400 mt-2">Sisa 3 jam sampai jam 14:00</div>
        </div>

        <div class="bg-white p-4 rounded shadow">
          <div class="text-sm text-gray-500">Siswa Aktif</div>
          <div class="text-2xl font-semibold">120</div>
          <div class="text-xs text-gray-400 mt-2">Total di semua kelas</div>
        </div>

        <div class="bg-white p-4 rounded shadow">
          <div class="text-sm text-gray-500">Notifikasi</div>
          <div class="text-2xl font-semibold">3</div>
          <div class="text-xs text-gray-400 mt-2">2 SP1, 1 Import gagal</div>
        </div>
      </div>

      <div class="bg-white rounded shadow p-4">
        <div class="flex justify-between items-center mb-3">
          <h3 class="font-medium">Jadwal Hari Ini</h3>
          <div class="text-sm text-gray-500">Senin, 17 Nov 2025</div>
        </div>

        <!-- placeholder jadwal: fetch /api/guru/jadwal -->
        {{-- fetch daftar jadwal via GET /api/guru/jadwal?date=YYYY-MM-DD --}}
        <div class="divide-y">
          <div class="py-3 flex items-center justify-between">
            <div>
              <div class="font-medium">08:00 - 09:30</div>
              <div class="text-sm text-gray-500">Matematika — XI IPA 1</div>
            </div>
            <div>
              <button class="px-3 py-1 rounded bg-yellow-100 text-yellow-800 text-sm">Mulai</button>
            </div>
          </div>

          <div class="py-3 flex items-center justify-between">
            <div>
              <div class="font-medium">10:00 - 11:30</div>
              <div class="text-sm text-gray-500">DKV — XII DKV 1</div>
            </div>
            <div>
              <button class="px-3 py-1 rounded bg-blue-600 text-white text-sm" onclick="location.href='/guru/absensi?kelas=XII%20DKV%201'">Ambil Absensi</button>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-white rounded shadow p-4">
        <h3 class="font-medium mb-2">Aktivitas Terbaru</h3>
        <ul class="text-sm text-gray-600 space-y-2">
          <li>12:30 — Upload modul "Sketching Dasar" oleh Anda</li>
          <li>09:05 — Import siswa: 1 baris gagal (kolom NIS kosong)</li>
        </ul>
      </div>
    </div>

    <!-- Right column -->
    <div class="space-y-4">
      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-medium">Quick Actions</h4>
        <div class="mt-3 flex flex-col gap-2">
          <button class="w-full px-3 py-2 rounded bg-indigo-600 text-white" onclick="location.href='/guru/modul'">Buat Modul</button>
          <button class="w-full px-3 py-2 rounded bg-blue-600 text-white" onclick="location.href='/guru/absensi'">Ambil Absensi</button>
          <button class="w-full px-3 py-2 rounded border" onclick="openGlobalModal('Upload Excel', uploadExcelFormHtml(), () => { alert('proses'); })">Import Nilai</button>
        </div>
      </div>

      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-medium">Pengumuman</h4>
        <p class="text-sm text-gray-600 mt-2">Jadwal rapat guru: Jumat 09:00 (Ruang Multimedia)</p>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
    function uploadExcelFormHtml(){
      return `
        <div>
          <p class="text-sm text-gray-600">Pilih file Excel (.xlsx) berisi nilai. Template tersedia di tautan.</p>
          <input type="file" id="uploadFile" accept=".xlsx" class="mt-3">
        </div>
      `;
    }
  </script>
  @endpush
@endsection
