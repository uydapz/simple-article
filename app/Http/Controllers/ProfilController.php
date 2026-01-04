<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function visimisi()
    {
        return view('components.pages.Visimisi', [
            'title' => 'Visi Misi Sandya Abyakta',
        ]);
    }

    public function daftar()
    {
        return view('components.pages.Daftar', [
            'title' => 'Daftar Kabinet Sandya Abyakta',
        ]);
    }

    public function articles(Request $request)
    {
        $query = Article::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%");
        }

        $articles = $query->where('is_published', true)->paginate(9);

        return view('components.pages.Articles', compact('articles'));
    }

    public function article_dump($id)
    {
        $article = Article::where('is_published', true)->findOrFail($id);
        return view('components.pages.Article', compact('article'));
    }



    public function struktur()
    {
        return view('components.pages.Struktur', [
            'title' => 'Struktur Kabinet Sandya Abyakta',
        ]);
    }
}
