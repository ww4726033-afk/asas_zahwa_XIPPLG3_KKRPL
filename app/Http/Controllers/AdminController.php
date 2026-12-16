<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $gurus = Guru::latest()->get();
        $about = About::query()->first();

        return view('admin.dashboard', compact('gurus', 'about'));
    }


    /** Tampilkan form About. Route ini wajib berada di middleware auth + admin. */
    public function editAbout()
    {
        // Ambil data About yang sama dengan halaman publik; buat data awal jika belum ada.
        $about = About::query()->first();

        if (!$about) {
            $about = About::create([
                'judul' => 'Profil Pembuat',
                'nama_pembuat' => 'Nama Pembuat',
                'kelas_jurusan' => 'XI PPLG',
                'deskripsi' => 'Tuliskan profil pembuat di sini.',
            ]);
        }

        return view('admin.edit-about', compact('about'));
    }

    /** Simpan perubahan About dan foto profil. Route ini wajib berada di middleware auth + admin. */
    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'nama_pembuat' => ['required', 'string', 'max:150'],
            'kelas_jurusan' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:50'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Gunakan record About pertama agar data yang diedit sama dengan yang ditampilkan publik.
        $about = About::query()->first();
        if (!$about) {
            $about = new About();
        }

        $oldPhoto = $about->foto;
        unset($validated['foto']);
        $about->fill($validated);

        if ($request->hasFile('foto')) {
            $newPhoto = $request->file('foto')->store('abouts', 'public');
            $about->foto = $newPhoto;
        }

        $about->save();

        // Hapus foto lama hanya setelah data baru berhasil disimpan.
        if ($request->hasFile('foto') && $oldPhoto && $oldPhoto !== $about->foto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'Halaman About berhasil diperbarui dan sudah tampil di website publik.');
    }
}
