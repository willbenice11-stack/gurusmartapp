<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>GuruSmartApp — Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="Login GuruSmartApp">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="w-full max-w-md mx-auto p-6">
    <div class="text-center mb-6">
      <img src="/logo.png" alt="GuruSmartApp" class="mx-auto h-12 w-12">
      <h1 class="text-2xl font-semibold mt-2">GuruSmartApp</h1>
      <p class="text-sm text-gray-500">Manajemen pembelajaran sederhana untuk guru & wali kelas</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
      <!-- TODO: Form submission should POST to /api/auth/login -->
      {{-- POST /api/auth/login -> returns { token, user } --}}
      <form id="loginForm" onsubmit="event.preventDefault(); submitLogin();" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="email@sekolah.edu">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <input id="password" type="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="••••••••">
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2">
            <input type="checkbox" id="remember" class="rounded border-gray-300">
            <span>Ingat saya</span>
          </label>
          <a href="#" class="text-blue-600 hover:underline">Lupa password?</a>
        </div>

        <div>
          <button type="submit" class="w-full py-2 px-4 bg-blue-600 text-white rounded-md">Login</button>
        </div>

        <div class="text-center text-sm text-gray-600">
          Belum punya akun? <a href="/register" class="text-blue-600 hover:underline">Daftar</a>
        </div>
      </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">&copy; 2025 GuruSmartApp</p>
  </div>

  <script>
    async function submitLogin() {
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      // Example fetch to API login endpoint
      try {
        const res = await fetch('/api/auth/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password })
        });
        if (!res.ok) throw new Error('Login gagal');
        const data = await res.json();
        // Save token to localStorage for later API calls
        localStorage.setItem('gs_token', data.token);
        localStorage.setItem('gs_user', JSON.stringify(data.user));
        // Redirect based on role
        if (data.user.role === 'walikelas') location.href = '/walikelas/dashboard';
        else location.href = '/guru/dashboard';
      } catch (err) {
        alert(err.message || 'Gagal login');
      }
    }
  </script>
</body>
</html>
