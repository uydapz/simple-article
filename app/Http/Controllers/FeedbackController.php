<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\{Content, Registration, Contents};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('components.pages.Feedback', [
            'title' => 'Feedback',
        ]);
    }

    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'type' => 'required',
            'ident' => 'required|string|max:255',
            'no_telp' => 'required|string',
            'konten' => 'required|string',
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
        ]);

        // Jika validasi gagal, kembalikan dengan error
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Mulai transaksi database
        DB::beginTransaction();
        try {
            // Simpan data ke database
            $contents = new Content();
            $contents->nama = $request->nama;
            $contents->type = $request->type;
            $contents->no_telp = $request->no_telp;
            $contents->ident = $request->ident;
            $contents->konten = $request->konten;
            $contents->confirm = 0;
            $contents->save();

            // Commit transaksi jika berhasil
            DB::commit();

            return redirect()->back()->with('success', 'Berhasil mengirim data');
        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();

            // Log error untuk debugging
            Log::error('Error saat menyimpan feedback: ' . $e->getMessage());

            return redirect()->back()->withErrors(['message' => 'Terjadi kesalahan, silakan coba lagi.']);
        }
    }

    public function destroy($id)
    {
        $content = Content::find($id);

        if ($content) {
            $content->delete();
            return redirect('/daftar')->with('success', 'Datamu berhasil dihapus 😊🙏.');
        }

        return redirect('/daftar')->withErrors(['message' => 'Data tidak ditemukan.']);
    }
}
