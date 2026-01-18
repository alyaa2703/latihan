<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontaks = Kontak::orderBy('created_at', 'desc')->get();
        return view('admin.kontaks.index', compact('kontaks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'pesan' => 'required',
        ]);

        $data = Kontak::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan
        ]);

        return redirect('/kontak')->with([
            'success_kirim' => 'Pesan berhasil dikirim!',
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan
        ]);
    }

    public function destroy($id)
    {
        Kontak::where('id', $id)->delete();

        return redirect()->route('admin.kontaks.index')->with('success', 'Pesan berhasil dihapus!');
    }
}
