@extends('layout.app')

@section('title','Catatan Siswa')

@section('content')
  <div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-medium">Daftar Catatan Siswa</h3>
    <button class="px-3 py-2 bg-indigo-600 text-white rounded" onclick="openGlobalModal('Tambah Catatan', noteFormHtml(), saveNote)">Tambah</button>
  </div>

  <div class="bg-white rounded shadow p-4">
    {{-- GET /api/walikelas/notes --}}
    <ul class="divide-y">
      <li class="py-3">
        <div class="flex justify-between">
          <div>
            <div class="font-medium">Ali - Kedisiplinan</div>
            <div class="text-sm text-gray-500">12 Nov 2025 — Terlambat 3x</div>
          </div>
          <div class="text-sm text-gray-500">oleh: Budi</div>
        </div>
      </li>
      <li class="py-3">
        <div class="flex justify-between">
          <div>
            <div class="font-medium">Siti - Perkembangan</div>
            <div class="text-sm text-gray-500">10 Nov 2025 — Perbaikan nilai UKK</div>
          </div>
          <div class="text-sm text-gray-500">oleh: Budi</div>
        </div>
      </li>
    </ul>
  </div>

  @push('scripts')
  <script>
    function noteFormHtml(){
      return `
        <div>
          <label class="block text-sm">Pilih Siswa</label>
          <select id="noteStudent" class="w-full rounded border p-2 mt-1"><option>Ali</option><option>Siti</option></select>
          <label class="block text-sm mt-2">Catatan</label>
          <textarea id="noteText" class="w-full rounded border p-2 mt-1" rows="4"></textarea>
        </div>
      `;
    }
    async function saveNote(){
      const student = document.getElementById('noteStudent').value;
      const text = document.getElementById('noteText').value;
      const res = await fetch('/api/walikelas/notes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') },
        body: JSON.stringify({ student, text })
      });
      if (!res.ok) return alert('Gagal menyimpan catatan');
      alert('Catatan tersimpan');
      closeGlobalModal();
    }
  </script>
  @endpush
@endsection
