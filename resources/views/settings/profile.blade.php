@extends('layout.app')

@section('title','Pengaturan Profil')

@section('content')
  <div class="bg-white rounded shadow p-4 max-w-3xl mx-auto">
    <h3 class="font-medium mb-3">Profil & Pengaturan</h3>

    <form onsubmit="event.preventDefault(); saveProfile()" class="space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <div>
          <label class="block text-sm">Nama</label>
          <input id="profileName" class="w-full rounded border p-2" value="Budi">
        </div>
        <div>
          <label class="block text-sm">Email</label>
          <input id="profileEmail" class="w-full rounded border p-2" value="budi@sekolah.edu">
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div>
          <label class="text-sm">Alarm</label>
          <div class="mt-2">
            <label class="inline-flex items-center">
              <input id="alarmToggle" type="checkbox" class="rounded border-gray-300">
              <span class="ml-2">Aktifkan Alarm Pembelajaran</span>
            </label>
          </div>
        </div>

        <div>
          <label class="text-sm">Auto-sync</label>
          <div class="mt-2">
            <label class="inline-flex items-center">
              <input id="autosyncSetting" type="checkbox" class="rounded border-gray-300" checked>
              <span class="ml-2">Sinkron otomatis</span>
            </label>
          </div>
        </div>
      </div>

      <div class="text-right">
        <button class="px-3 py-2 bg-blue-600 text-white rounded">Simpan</button>
      </div>
    </form>
  </div>

  @push('scripts')
  <script>
    async function saveProfile(){
      const payload = {
        name: document.getElementById('profileName').value,
        email: document.getElementById('profileEmail').value,
        alarm: document.getElementById('alarmToggle').checked,
        autosync: document.getElementById('autosyncSetting').checked,
      };
      const res = await fetch('/api/settings/profile', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + localStorage.getItem('gs_token') },
        body: JSON.stringify(payload)
      });
      if (!res.ok) return alert('Gagal menyimpan');
      alert('Profil tersimpan');
    }
  </script>
  @endpush
@endsection
