@extends('layout.app')

@section('title','Nilai')

@section('content')
  <div class="bg-white rounded shadow p-4">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-medium">Nilai — XII DKV 1</h3>
      <div class="flex gap-2">
        <button class="px-3 py-1 rounded border" onclick="openGlobalModal('Import Nilai', importNilaiHtml(), () => alert('import'))">Impor Excel</button>
        <button class="px-3 py-1 rounded bg-blue-600 text-white">Eksport Excel</button>
      </div>
    </div>

    {{-- GET /api/guru/nilai?kelas=...&mapel=... --}}
    <div class="overflow-auto">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-2">No</th>
            <th class="p-2">NIS</th>
            <th class="p-2">Nama</th>
            <th class="p-2">Tugas</th>
            <th class="p-2">UTS</th>
            <th class="p-2">UAS</th>
            <th class="p-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-2">1</td><td class="p-2">12345</td><td class="p-2">Andi</td><td class="p-2">80</td><td class="p-2">75</td><td class="p-2">85</td>
            <td class="p-2"><button class="px-2 py-1 rounded border">Edit</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  @push('scripts')
  <script>
    function importNilaiHtml(){
      return `<div><p class="text-sm">Unggah file .xlsx sesuai template</p><input type="file" id="nilaiFile" accept=".xlsx" class="mt-3"></div>`;
    }
  </script>
  @endpush
@endsection
