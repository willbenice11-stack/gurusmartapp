<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>GuruSmartApp — @yield('title', 'Dashboard')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="GuruSmartApp Interface">
  <link rel="manifest" href="/manifest.json">
</head>
<body class="flex h-screen bg-gray-50">
  {{-- sidebar --}}
  @include('layout.partials.sidebar')

  <div class="flex-1 flex flex-col overflow-hidden">
    {{-- header --}}
    @include('layout.partials.header')

    <main class="flex-1 overflow-auto p-6">
      <div class="max-w-7xl mx-auto">
        @yield('content')
      </div>
    </main>

    <footer class="bg-white border-t p-3 text-sm text-gray-500">
      <div class="max-w-7xl mx-auto flex justify-between">
        <div>&copy; 2025 GuruSmartApp</div>
        <div>v0.1 — Frontend Preview</div>
      </div>
    </footer>
  </div>

  {{-- global modals --}}
  @include('layout.partials.modal-upload')

  <script>
    // global helper: get token
    function gsToken() {
      return localStorage.getItem('gs_token') || null;
    }
    // global fetch wrapper
    async function gsFetch(path, opts = {}) {
      const headers = opts.headers || {};
      const token = gsToken();
      if (token) headers['Authorization'] = 'Bearer ' + token;
      headers['Content-Type'] = headers['Content-Type'] || 'application/json';
      const res = await fetch('/api' + path, {...opts, headers});
      return res;
    }
  </script>

  @stack('scripts')
</body>
</html>
