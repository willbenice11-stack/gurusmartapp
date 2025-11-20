@extends('layout.app')

@section('title','Import Siswa')

@section('content')
  <div class="bg-white rounded shadow p-4 max-w-3xl mx-auto">
    <h3 class="font-medium mb-3">Import Daftar Siswa (Excel)</h3>
    <p class="text-sm text-gray-600 mb-4">Unggah file .xlsx. Contoh kolom: NIS, Nama, Kelas, TTL, Alamat.</p>

    <form id="importForm" onsubmit="event.preventDefault(); processImport();" class="space-y-4">
      <div>
        <label class="block text-sm">File Excel</label>
        <input id="importFile" type="file" accept=".xlsx" required class="mt-1">
      </div>

      <div>
        <label class="block text-sm">Mapping Kolom</label>
        <div class="grid grid-cols-2 gap-2 mt-2">
          <div>
            <label class="text-xs text-gray-500">Kolom NIS</label>
            <select id="colNIS" class="w-full rounded border p-2">
              <option value="A">A</option><option value="B">B</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Kolom Nama</label>
            <select id="colNama" class="w-full rounded border p-2">
              <option value="B">B</option><option value="C">C</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Kolom Kelas</label>
            <select id="colKelas" class="w-full rounded border p-2">
              <option value="C">C</option><option value="D">D</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Baris Header</label>
            <input id="rowHeader" type="number" min="1" value="1" class="w-full rounded border p-2">
          </div>
        </div>
      </div>

      <div class="flex justify-between items-center">
        <a href="/templates/siswa_template.xlsx" class="text-sm text-blue-600">Download Template</a>
        <div>
          <button class="px-3 py-2 rounded border mr-2" onclick="previewImport()">Preview</button>
          <button type="submit" class="px-3 py-2 rounded bg-green-600 text-white">Proses Import</button>
        </div>
      </div>
    </form>
  </div>

  @push('scripts')
  <script>
    function previewImport(){ alert('Preview feature placeholder'); }
    async function processImport(){
      const f = document.getElementById('importFile').files[0];
      if (!f) return alert('Pilih file');
      const fd = new FormData();
      fd.append('file', f);
      fd.append('col_nis', document.getElementById('colNIS').value);
      fd.append('col_nama', document.getElementById('colNama').value);
      fd.append('col_kelas', document.getElementById('colKelas').value);
      fd.append('row_header', document.getElementById('rowHeader').value);
      // POST to /api/walikelas/siswa/import
      const res = await fetch('/api/walikelas/siswa/import', { method: 'POST', body: fd, headers: { 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') } });
      if (!res.ok) return alert('Import gagal');
      alert('Import sukses');
    }
  </script>
  @endpush
