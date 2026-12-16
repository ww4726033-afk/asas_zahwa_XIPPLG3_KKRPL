<?php
namespace App\Http\Controllers;
use App\Models\About;
use App\Models\Guru;
class PublicController extends Controller
{
    public function beranda() { return view('public.tv1'); }
    public function dataGuru() { $gurus = Guru::orderBy('nama')->get(); return view('public.tv2', compact('gurus')); }
    public function about() { $about = About::first(); return view('public.tv3', compact('about')); }
}
