<!-- table-row-student.blade.php -->
{{-- expects $student variable from controller --}}
<tr class="border-b">
  <td class="p-2">{{ $loop->index + 1 ?? '1' }}</td>
  <td class="p-2">{{ $student['nis'] ?? '12345' }}</td>
  <td class="p-2">{{ $student['name'] ?? 'Nama Siswa' }}</td>
  <td class="p-2">{{ $student['kelas'] ?? 'X IPA 1' }}</td>
  <td class="p-2">{{ $student['last_absent'] ?? '-' }}</td>
  <td class="p-2">
    <button class="px-3 py-1 rounded bg-blue-600 text-white text-sm">Detail</button>
  </td>
</tr>
