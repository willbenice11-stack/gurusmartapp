@extends('layout.app')

@section('title', 'Dashboard Wali Kelas')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-4">
      <div class="bg-white p-4 rounded shadow">
        <h3 class="font-medium">Kelas Binaan</h3>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3">
          <div class="p-3 bg-gray-50 rounded">
            <div class="text-sm text-gray-500">XI RPL 1</div>
            <div class="font-semibold">34 siswa</div>
            <div class="text-xs text-gray-400 mt-2">Ketidakhadiran minggu ini: 4</div>
          </div>
          <div class="p-3 bg-gray-50 rounded">
            <div class="text-sm text-gray-500">XII DKV 1</div>
            <div class="font-semibold">28 siswa</div>
            <div class="text-xs text-gray-400 mt-2">Ketidakhadiran minggu ini: 2</div>
          </div>
        </div>
      </div>

      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-medium">Daftar Siswa Bermasalah</h4>
        <ul class="mt-3 space-y-2 text-sm text-gray-600">
          <li>Ali — 3 ketidakhadiran tanpa keterangan</li>
          <li>Siti — terlambat 5x</li>
        </ul>
      </div>
    </div>

    <div class="space-y-4">
      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-medium">Upload SP</h4>
        <button class="w-full py-2 bg-red-600 text-white rounded" onclick="location.href='/walikelas/warnings'">Upload SP1/SP2/SP3</button>
      </div>

      <div class="bg-white p-4 rounded shadow">
        <h4 class="font-medium">Quick Notes</h4>
        <button class="w-full py-2 border" onclick="location.href='/walikelas/notes'">Lihat semua catatan</button>
      </div>
    </div>
  </div>
@endsection
