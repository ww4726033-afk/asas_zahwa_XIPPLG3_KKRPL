<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:gurus,nip'],
            'nama' => ['required', 'string', 'max:150'],
            'mata_pelajaran' => ['nullable', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:150'],
        ]);

        Guru::create($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        return view('admin.gurus.edit', compact('guru'));
    }

    public function update(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('gurus', 'nip')->ignore($guru->id),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'mata_pelajaran' => ['nullable', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:150'],
        ]);

        $guru->update($data);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
