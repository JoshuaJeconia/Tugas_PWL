<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Song; // gunakan model Song milik kamu

class PageController extends Controller
{
    // ========================================================
    // READ - Tampilkan semua lagu
    // ========================================================
    public function index()
    {
        // ambil semua data lagu dari database
        $songs = Song::orderBy('id', 'desc')->get();
        return view('songs', compact('songs'));
    }

    // ========================================================
    // CREATE - Form tambah lagu baru
    // ========================================================
    public function addForm()
    {
        return view('addsong');
    }

    // ========================================================
    // CREATE - Simpan lagu baru ke database
    // ========================================================
    public function saveSong(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'artist' => 'required',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        // upload gambar (poster)
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('posters'), $filename);
            $data['poster'] = 'posters/' . $filename;
        }

        Song::create($data);
        return redirect('/songs')->with('success', 'Lagu berhasil ditambahkan!');
    }

    // ========================================================
    // UPDATE - Form edit lagu berdasarkan ID
    // ========================================================
    public function editForm($id)
    {
        $song = Song::findOrFail($id);
        return view('songeditform', compact('song'));
    }

    // ========================================================
    // UPDATE - Simpan hasil edit lagu
    // ========================================================
    public function updateSong(Request $request, $id)
    {
        $song = Song::findOrFail($id);
        $data = $request->all();

        // upload poster baru jika ada
        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('posters'), $filename);
            $data['poster'] = 'posters/' . $filename;
        }

        $song->update($data);
        return redirect('/songs')->with('success', 'Lagu berhasil diperbarui!');
    }

    // ========================================================
    // DELETE - Hapus lagu berdasarkan ID
    // ========================================================
    public function deleteSong($id)
    {
        $song = Song::findOrFail($id);
        $song->delete();
        return redirect('/songs')->with('success', 'Lagu berhasil dihapus!');
    }
}
