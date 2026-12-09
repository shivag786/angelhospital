<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::published()
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('title', 'like', "%{$t}%")->orWhere('excerpt', 'like', "%{$t}%")))
            ->paginate(9)->withQueryString();

        return view('pages.blog', [
            'articles' => $articles,
            'categories' => Article::CATEGORIES,
            'featured' => $request->hasAny(['category', 'q']) || $articles->currentPage() > 1 ? null : $articles->first(),
        ]);
    }

    public function show(Article $article)
    {
        abort_unless($article->is_published && $article->published_at?->isPast(), 404);

        // Count a view once per session per article.
        $key = "viewed_article_{$article->id}";
        if (! session()->has($key)) {
            $article->increment('views');
            session()->put($key, true);
        }

        return view('pages.article', [
            'article' => $article->load('speciality'),
            'related' => Article::published()->where('id', '!=', $article->id)
                ->orderByRaw('category = ? desc', [$article->category])->take(3)->get(),
        ]);
    }
}
