<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Content;

class DashboardKontenController extends Controller
{
    public function index()
    {
        $belumDibaca = Content::where('confirm', false)->get()->groupBy('type');
        $sudahDibaca = Content::where('confirm', true)->get()->groupBy('type');

        return view('components.pages.Konten', compact('belumDibaca', 'sudahDibaca'));
    }

    public function konfirmasi($id)
    {
        $konten = Content::findOrFail($id);
        $konten->confirm = true;
        $konten->save();

        return response()->json(['message' => 'Berhasil dikonfirmasi']);
    }

    public function hapusSemua()
    {
        $deleted = Content::where('confirm', 1)->delete();

        return response()->json([
            'message' => "$deleted konten berhasil dihapus."
        ]);
    }
}
