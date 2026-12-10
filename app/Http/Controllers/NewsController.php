<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // Display all news articles
    public function index()
    {
        $news = News::all();

        return view('news.index', compact('news'));
    }

    // Display one news article
    public function show($id)
    {
        $article = News::findOrFail($id);

        return view('news.show', compact('article'));
    }

    // Display the form for creating an article
    public function create()
    {
        return view('news.create');
    }

    // Save a new article
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string',
        ]);

        $validated['author_id'] = auth()->id();

        News::create($validated);

        return redirect()->route('news.index');
    }

    // Display the form for editing an article
    public function edit($id)
    {
        $article = News::findOrFail($id);

        return view('news.edit', compact('article'));
    }

    // Update an existing article
    public function update(Request $request, $id)
    {
        $article = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string',
        ]);

        $article->update($validated);

        return redirect()->route('news.index');
    }

    // Delete an article
    public function destroy($id)
    {
        $article = News::findOrFail($id);

        $article->delete();

        return redirect()->route('news.index');
    }
}
