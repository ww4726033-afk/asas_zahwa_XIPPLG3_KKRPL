@extends('layouts.admin')
@section('title','Dashboard Admin')
@section('content')
@if(session('success'))
    <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-800">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-rose-800">
        <p class="font-bold mb-1">Periksa kembali data yang dimasukkan:</p>
        <ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<div class="flex flex-wrap justify-between items-center gap-4 mb-7"><div><p class="text-sm text-teal-700 font-semibold">Selamat datang, {{ auth()->user()->name }}</p><h1 class="text-3xl font-black">Dashboard Admin</h1><p class="text-slate-500">Kelola data guru dan halaman About.</p></div><a href="{{ route('admin.about.edit') }}" class="rounded-lg bg-teal-700 text-white px-5 py-3 font-semibold">Edit About</a></div>
<section class="bg-white rounded-xl shadow-sm p-6 mb-7"><h2 class="text-xl font-bold mb-4">Tambah Data Guru</h2><form method="POST" action="{{ route('admin.guru.store') }}" class="grid md:grid-cols-2 xl:grid-cols-4 gap-4">@csrf<input name="nip" value="{{ old('nip') }}" required placeholder="NIP" class="border rounded-lg p-3"><input name="nama" value="{{ old('nama') }}" required placeholder="Nama Guru" class="border rounded-lg p-3"><input name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" placeholder="Mata Pelajaran" class="border rounded-lg p-3"><div class="flex gap-2"><input name="jabatan" value="{{ old('jabatan') }}" placeholder="Jabatan" class="border rounded-lg p-3 min-w-0 w-full"><button class="bg-slate-900 text-white rounded-lg px-5 font-semibold">Simpan</button></div></form></section>
<section class="bg-white rounded-xl shadow-sm p-6"><div class="flex justify-between items-center mb-4"><h2 class="text-xl font-bold">Daftar Data Guru</h2><span class="text-sm text-slate-500">{{ $gurus->count() }} guru</span></div><div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead class="bg-slate-100"><tr><th class="p-3">No</th><th class="p-3">NIP</th><th class="p-3">Nama</th><th class="p-3">Mata Pelajaran</th><th class="p-3">Jabatan</th><th class="p-3">Aksi</th></tr></thead><tbody class="divide-y">@forelse($gurus as $i=>$guru)<tr><td class="p-3">{{ $i+1 }}</td><td class="p-3">{{ $guru->nip }}</td><td class="p-3 font-semibold">{{ $guru->nama }}</td><td class="p-3">{{ $guru->mata_pelajaran ?: '-' }}</td><td class="p-3">{{ $guru->jabatan ?: '-' }}</td><td class="p-3 whitespace-nowrap"><a href="{{ route('admin.guru.edit',$guru) }}" class="text-teal-700 font-bold mr-3">Edit</a><form method="POST" action="{{ route('admin.guru.destroy',$guru) }}" class="inline" onsubmit="return confirm('Hapus data guru ini?')">@csrf @method('DELETE')<button class="text-rose-600 font-bold">Hapus</button></form></td></tr>@empty<tr><td colspan="6" class="p-6 text-center text-slate-500">Belum ada data guru.</td></tr>@endforelse</tbody></table></div></section>
@endsection
