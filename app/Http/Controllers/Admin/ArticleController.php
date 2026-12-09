<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Speciality;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.articles.index', [
            'articles' => Article::with('speciality')
                ->when($request->q, fn ($q, $t) => $q->where('title', 'like', "%{$t}%"))
                ->latest()->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.articles.form', ['article' => new Article(['is_published' => true, 'icon' => 'fa-notes-medical']), ...$this->options()]);
    }

    public function store(Request $request)
    {
        Article::create($this->validated($request));

        return redirect()->route('admin.articles.index')->with('success', 'Article created.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', ['article' => $article, ...$this->options()]);
    }

    public function update(Request $request, Article $article)
    {
        $article->update($this->validated($request, $article));

        return redirect()->route('admin.articles.index')->with('success', 'Article updated.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('success', 'Article deleted.');
    }

    private function options(): array
    {
        return ['categories' => Article::CATEGORIES, 'specialities' => Speciality::orderBy('sort_order')->get(['id', 'name'])];
    }

    private function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'alpha_dash', 'max:200', Rule::unique('articles', 'slug')->ignore($article?->id)],
            'category' => ['required', Rule::in(Article::CATEGORIES)],
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^fa-[a-z0-9-]+$/'],
            'speciality_id' => ['nullable', 'exists:specialities,id'],
            'excerpt' => ['required', 'string', 'max:400'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['icon'] = ($data['icon'] ?? null) ?: 'fa-notes-medical';

        return $data;
    }
}
