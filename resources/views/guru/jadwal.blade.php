@extends('layout.app')

@section('title', 'Jadwal Mengajar')

@section('content')
  <div class="bg-white p-4 rounded shadow">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-medium">Jadwal Mingguan</h3>
      <div class="flex items-center gap-2">
        <select id="filterKelas" class="rounded border p-2">
          <option value="">Semua Kelas</option>
          <option>X IPA 1</option>
          <option>XI RPL 1</option>
        </select>
        <button class="px-3 py-1 rounded bg-green-600 text-white">Tambah</button>
      </div>
    </div>

    {{-- GET /api/guru/jadwal?week=YYYY-WW --}}
    <div class="overflow-auto">
      <table class="w-full text-left">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-3">Hari</th>
            <th class="p-3">Waktu</th>
            <th class="p-3">Mapel</th>
            <th class="p-3">Kelas</th>
            <th class="p-3">Ruang</th>
            <th class="p-3">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <!-- placeholder rows -->
          <tr class="border-b">
            <td class="p-3">Senin</td>
            <td class="p-3">08:00 - 09:30</td>
            <td class="p-3">Matematika</td>
            <td class="p-3">XI IPA 1</td>
            <td class="p-3">Lab 1</td>
            <td class="p-3">
              <button class="px-2 py-1 rounded bg-blue-600 text-white">Edit</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
@endsection
