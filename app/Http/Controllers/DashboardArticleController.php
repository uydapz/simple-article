<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();
        return view('components.pages.DashboardArticle', compact('articles'));
    }

    public function create()
    {
        return view('components.pages.ArticleCreate');
    }

    public function store(Request $request)
    {
        // Validate inputs
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:articles,title,',
            'body' => 'required|string',
            'author' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'sometimes|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validated['image'] = $path;
        }

        // Set default for is_published if not present
        $validated['is_published'] = $request->has('is_published');

        // Create article
        Article::create($validated);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function edit($id)
    {
        // Find the article by ID
        $article = Article::findOrFail($id);
        // Return the edit view with the article data
        return view('components.pages.ArticleEdit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        // Validate request inputs
        $validated = $request->validate([
            'title' => '|string|max:255|unique:articles,title,' . $id,
            'body' => 'required|string',
            'author' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048', // optional image upload
            'is_published' => 'sometimes|boolean'
        ]);

        // Find the article or fail
        $article = Article::findOrFail($id);

        // Handle image upload if there is a new image
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $path = $request->file('image')->store('articles', 'public');
            $validated['image'] = $path;
        }

        $validated['is_published'] = $request->has('is_published');

        // Update the article with validated data
        $article->update($validated);

        // Redirect back to articles list with success message
        return redirect()->route('articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('components.pages.ArticleShow', compact('article'));
    }

    public function destroy($id)
    {
        // Cari artikel berdasarkan ID
        $article = Article::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        // Hapus artikel dari database
        $article->delete();

        // Redirect kembali ke halaman daftar artikel dengan pesan sukses
        return redirect()->back()->with('success', 'Artikel berhasil dihapus!');
    }
}
