<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>GuruSmartApp — Register</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
  <div class="w-full max-w-2xl mx-auto p-6">
    <div class="text-center mb-6">
      <img src="/logo.png" alt="Logo" class="mx-auto h-12">
      <h2 class="text-xl font-semibold">Daftar Guru</h2>
      <p class="text-sm text-gray-500">Isi data lengkap. Akun akan diverifikasi admin.</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
      {{-- POST /api/auth/register -> expect { success, message } --}}
      <form id="registerForm" onsubmit="event.preventDefault(); submitRegister();" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm">Nama Lengkap</label>
          <input id="name" required class="mt-1 block w-full rounded-md border-gray-300 p-2">
        </div>

        <div>
          <label class="block text-sm">NIP</label>
          <input id="nip" required class="mt-1 block w-full rounded-md border-gray-300 p-2" placeholder="NIP / ID Pegawai">
        </div>

        <div>
          <label class="block text-sm">Email</label>
          <input id="email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 p-2">
        </div>

        <div>
          <label class="block text-sm">Password</label>
          <input id="password" type="password" required class="mt-1 block w-full rounded-md border-gray-300 p-2">
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm">Mapel (pilih beberapa)</label>
          <select id="mapel" multiple class="mt-1 block w-full rounded-md border-gray-300 p-2">
            <option>Matematika</option>
            <option>Bahasa Indonesia</option>
            <option>Bahasa Inggris</option>
            <option>Produktif DKV</option>
          </select>
          <p class="text-xs text-gray-400 mt-1">Tekan Ctrl / Cmd + klik untuk pilih banyak</p>
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm">Kelas Diajar (pilih beberapa)</label>
          <select id="kelasDiajar" multiple class="mt-1 block w-full rounded-md border-gray-300 p-2">
            <option>X IPA 1</option>
            <option>X IPS 2</option>
            <option>XI RPL 1</option>
            <option>XII DKV 1</option>
          </select>
        </div>

        <div class="md:col-span-2">
          <label class="flex items-center gap-2">
            <input type="checkbox" id="isWaliKelas" onchange="toggleKelasBinaan()" class="rounded border-gray-300">
            <span>Saya juga wali kelas</span>
          </label>
        </div>

        <div id="kelasBinaanContainer" class="md:col-span-2 hidden">
          <label class="block text-sm">Kelas Binaan</label>
          <select id="kelasBinaan" multiple class="mt-1 block w-full rounded-md border-gray-300 p-2">
            <option>X IPA 1</option>
            <option>X IPS 2</option>
            <option>XI RPL 1</option>
            <option>XII DKV 1</option>
          </select>
        </div>

        <div class="md:col-span-2">
          <button type="submit" class="w-full py-2 bg-green-600 text-white rounded-md">Daftar</button>
        </div>
      </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">&copy; 2025 GuruSmartApp</p>
  </div>

  <script>
    function toggleKelasBinaan(){
      const checked = document.getElementById('isWaliKelas').checked;
      document.getElementById('kelasBinaanContainer').classList.toggle('hidden', !checked);
    }

    async function submitRegister(){
      const payload = {
        name: document.getElementById('name').value,
        nip: document.getElementById('nip').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        mapel: Array.from(document.getElementById('mapel').selectedOptions).map(o=>o.value),
        kelas_diajar: Array.from(document.getElementById('kelasDiajar').selectedOptions).map(o=>o.value),
        is_wali_kelas: document.getElementById('isWaliKelas').checked,
        kelas_binaan: Array.from(document.getElementById('kelasBinaan').selectedOptions || []).map(o=>o.value)
      };
      try {
        const res = await fetch('/api/auth/register', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message || 'Gagal daftar');
        alert('Registrasi berhasil. Tunggu verifikasi admin.');
        location.href = '/login';
      } catch (err) {
        alert(err.message);
      }
    }
  </script>
</body>
</html>
