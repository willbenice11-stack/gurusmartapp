@extends('layout.app')

@section('title','Materi')

@section('content')
  <div class="flex justify-between items-center mb-4">
    <h3 class="text-lg font-medium">Materi Pelajaran</h3>
    <button class="px-3 py-2 bg-indigo-600 text-white rounded" onclick="location.href='/guru/materi/create'">Tambah Materi</button>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- cards placeholder -->
    <div class="bg-white p-4 rounded shadow">
      <h4 class="font-medium">Materi 1: Pengantar DKV</h4>
      <p class="text-sm text-gray-600 mt-2">PDF, Video</p>
      <div class="mt-3 flex gap-2">
        <button class="px-3 py-1 rounded bg-blue-600 text-white">Buka</button>
        <button class="px-3 py-1 rounded border">Edit</button>
      </div>
    </div>
    <div class="bg-white p-4 rounded shadow">
      <h4 class="font-medium">Materi 2: Teknik Sketsa</h4>
      <p class="text-sm text-gray-600 mt-2">Dokumen</p>
      <div class="mt-3 flex gap-2">
        <button class="px-3 py-1 rounded bg-blue-600 text-white">Buka</button>
        <button class="px-3 py-1 rounded border">Edit</button>
      </div>
    </div>
  </div>
@endsection
