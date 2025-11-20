<!-- modal-upload.blade.php -->
<div id="globalModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
  <div class="bg-white rounded shadow-lg w-full max-w-xl p-6">
    <div class="flex justify-between items-center mb-4">
      <h3 id="globalModalTitle" class="text-lg font-medium">Upload</h3>
      <button onclick="closeGlobalModal()">✕</button>
    </div>

    <div id="globalModalBody">
      <!-- content inserted dynamically -->
    </div>

    <div class="mt-4 text-right">
      <button onclick="closeGlobalModal()" class="px-4 py-2 rounded border">Batal</button>
      <button id="globalModalPrimary" class="px-4 py-2 rounded bg-blue-600 text-white">Proses</button>
    </div>
  </div>
</div>

<script>
  function openGlobalModal(title = 'Upload', bodyHtml = '', primaryCallback = null, primaryText = 'Proses') {
    document.getElementById('globalModalTitle').innerText = title;
    document.getElementById('globalModalBody').innerHTML = bodyHtml;
    const btn = document.getElementById('globalModalPrimary');
    btn.innerText = primaryText;
    btn.onclick = primaryCallback || closeGlobalModal;
    document.getElementById('globalModal').classList.remove('hidden');
  }
  function closeGlobalModal() {
    document.getElementById('globalModal').classList.add('hidden');
  }
</script>
