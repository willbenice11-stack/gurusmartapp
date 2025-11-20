@extends('layout.app')

@section('title','Absensi')

@section('content')
  <div class="bg-white rounded shadow p-4">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-medium">Absensi — XII DKV 1</h3>
      <div class="flex gap-2">
        <button class="px-3 py-1 rounded border" onclick="openUploadAbsensi()">Ambil Dari Excel</button>
        <button class="px-3 py-1 rounded bg-green-600 text-white" onclick="saveAbsensi()">Simpan Absensi</button>
      </div>
    </div>

    {{-- GET /api/guru/absensi?kelas=...&date=YYYY-MM-DD --}}
    <div class="overflow-auto">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-3">No</th>
            <th class="p-3">NIS</th>
            <th class="p-3">Nama</th>
            <th class="p-3">Hadir</th>
            <th class="p-3">Sakit</th>
            <th class="p-3">Izin</th>
            <th class="p-3">Alpha</th>
          </tr>
        </thead>
        <tbody id="absensiBody">
          <!-- placeholder rows -->
          <tr class="border-b">
            <td class="p-2">1</td>
            <td class="p-2">12345</td>
            <td class="p-2">Andi</td>
            <td class="p-2 text-center"><input type="radio" name="a1" value="hadir" checked></td>
            <td class="p-2 text-center"><input type="radio" name="a1" value="sakit"></td>
            <td class="p-2 text-center"><input type="radio" name="a1" value="izin"></td>
            <td class="p-2 text-center"><input type="radio" name="a1" value="alpha"></td>
          </tr>
          <tr class="border-b">
            <td class="p-2">2</td>
            <td class="p-2">12346</td>
            <td class="p-2">Siti</td>
            <td class="p-2 text-center"><input type="radio" name="a2" value="hadir"></td>
            <td class="p-2 text-center"><input type="radio" name="a2" value="sakit" checked></td>
            <td class="p-2 text-center"><input type="radio" name="a2" value="izin"></td>
            <td class="p-2 text-center"><input type="radio" name="a2" value="alpha"></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  @push('scripts')
  <script>
    function openUploadAbsensi(){
      const bodyHtml = `
        <div>
          <p class="text-sm text-gray-600">Pilih file Excel (.xlsx) berisi daftar hadir. Kolom minimal: NIS, Nama, Status</p>
          <input type="file" id="absUpload" accept=".xlsx" class="mt-3">
        </div>
      `;
      openGlobalModal('Import Absensi dari Excel', bodyHtml, async () => {
        const file = document.getElementById('absUpload').files[0];
        if (!file) return alert('Pilih file dulu');
        // Example: upload to /api/guru/absensi/import
        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch('/api/guru/absensi/import', { method: 'POST', body: fd, headers: { 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') } });
        if (!res.ok) return alert('Import gagal');
        alert('Import sukses');
        closeGlobalModal();
      }, 'Upload');
    }

    async function saveAbsensi(){
      // collectible from the table — example payload
      const rows = document.querySelectorAll('#absensiBody tr');
      const data = [];
      rows.forEach((r, idx) => {
        const nis = r.children[1].innerText.trim();
        const name = r.children[2].innerText.trim();
        const radios = r.querySelectorAll('input[type="radio"]');
        let status = 'hadir';
        radios.forEach(radio => { if (radio.checked) status = radio.value; });
        data.push({ nis, name, status });
      });
      try {
        const res = await fetch('/api/guru/absensi', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') },
          body: JSON.stringify({ kelas: 'XII DKV 1', date: new Date().toISOString().slice(0,10), data })
        });
        if (!res.ok) throw new Error('Gagal menyimpan');
        alert('Absensi tersimpan');
      } catch (err) {
        alert(err.message);
      }
    }
  </script>
  @endpush
