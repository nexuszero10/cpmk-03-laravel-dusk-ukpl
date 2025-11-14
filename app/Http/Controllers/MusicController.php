<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    /**
     * Constructor
     * Middleware auth bisa diaktifkan jika sistem login sudah siap
     */
    public function __construct()
    {
        // Jika sistem login belum dibuat, komentari baris ini:
        // $this->middleware('auth');
    }

    /**
     * Menampilkan semua data musik
     */
    public function index()
    {
        $musics = Music::latest()->paginate(10);
        return view('musics.index', compact('musics'));
    }

    /**
     * Menampilkan form tambah musik
     */
    public function create()
    {
        return view('musics.create');
    }

    /**
     * Simpan data musik baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'artist' => 'nullable|max:255',
            'album' => 'nullable|max:255',
            'duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Music::create($data);

        return redirect()
            ->route('musics.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit musik
     */
    public function edit(Music $music)
    {
        return view('musics.edit', compact('music'));
    }

    /**
     * Update data musik yang ada
     */
    public function update(Request $request, Music $music)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'artist' => 'nullable|max:255',
            'album' => 'nullable|max:255',
            'duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $music->update($data);

        return redirect()
            ->route('musics.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Hapus data musik
     */
    public function destroy(Music $music)
    {
        $music->delete();

        return redirect()
            ->route('musics.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
