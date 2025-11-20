@extends('layout.app')

@section('title','Upload Warnings (SP)')

@section('content')
  <div class="bg-white rounded shadow p-4 max-w-3xl mx-auto">
    <h3 class="font-medium mb-3">Upload Surat Peringatan (SP1 / SP2 / SP3)</h3>

    <form onsubmit="event.preventDefault(); uploadWarning()" class="space-y-4">
      <div>
        <label class="block text-sm">Pilih Siswa</label>
        <select id="warnStudent" class="w-full rounded border p-2 mt-1"><option>Ali</option><option>Siti</option></select>
      </div>

      <div>
        <label class="block text-sm">Tipe SP</label>
        <select id="warnType" class="w-full rounded border p-2 mt-1"><option>SP1</option><option>SP2</option><option>SP3</option></select>
      </div>

      <div>
        <label class="block text-sm">Upload File (PDF/JPG)</label>
        <input type="file" id="warnFile" accept=".pdf,image/*" class="mt-1">
      </div>

      <div class="flex justify-end">
        <button class="px-4 py-2 bg-green-600 text-white rounded">Upload</button>
      </div>
    </form>
  </div>

  @push('scripts')
  <script>
    async function uploadWarning(){
      const f = document.getElementById('warnFile').files[0];
      if (!f) return alert('Pilih file');
      const fd = new FormData();
      fd.append('student', document.getElementById('warnStudent').value);
      fd.append('type', document.getElementById('warnType').value);
      fd.append('file', f);
      const res = await fetch('/api/walikelas/warnings', { method: 'POST', body: fd, headers: { 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') } });
      if (!res.ok) return alert('Upload gagal');
      alert('Upload sukses');
    }
  </script>
  @endpush
@endsection
