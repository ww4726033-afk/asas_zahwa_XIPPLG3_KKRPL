@extends('layouts.app')
@section('title','Data Guru · PPLG SMKN 4 Tasikmalaya')
@section('content')
<section class="bg-white min-h-[560px] p-7 md:p-10 shadow-sm"><p class="font-bold text-sm mb-3">Data Guru</p><h1 class="text-4xl md:text-5xl font-black leading-tight mb-12">PPLG SMKN 4<br>TASIKMALAYA</h1>
<div class="overflow-x-auto max-w-4xl"><table class="w-full border-collapse text-center"><thead class="teal-head text-white"><tr><th class="p-3 border border-slate-700">No</th><th class="p-3 border border-slate-700">NIP</th><th class="p-3 border border-slate-700">Nama Guru</th><th class="p-3 border border-slate-700">Mata Pelajaran</th></tr></thead><tbody>@forelse($gurus as $i=>$guru)<tr class="soft-panel"><td class="p-5 border border-slate-700">{{ $i+1 }}.</td><td class="p-5 border border-slate-700">{{ $guru->nip }}</td><td class="p-5 border border-slate-700 font-semibold">{{ $guru->nama }}</td><td class="p-5 border border-slate-700">{{ $guru->mata_pelajaran ?: '-' }}</td></tr>@empty<tr><td colspan="4" class="p-8 border">Belum ada data guru.</td></tr>@endforelse</tbody></table></div></section>
@endsection
