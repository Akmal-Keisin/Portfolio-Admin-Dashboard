<?php

namespace App\Http\Controllers\Admin\Article;

use App\Http\Controllers\Controller;
use App\Http\Resources\Article\ArticleCollection;
use App\Http\Resources\Category\CategoryCollection;
use App\Http\Resources\Tag\TagCollection;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ViewArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->string('q')->trim();
        $articles = Article::query()
            ->when($query->isNotEmpty(), fn ($builder) => $builder->whereLike('title', "%{$query}%"))
            ->with(['author', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/article/Index', [
            'articles' => new ArticleCollection($articles),
        ]);
    }

    public function create()
    {
        $categories = new CategoryCollection(Category::all());
        $tags = new TagCollection(Tag::all());

        return Inertia::render('admin/article/Create', [
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function edit(Article $article)
    {
        // Eager load the tags relationship to be passed to the view
        $article->load('tags', 'category');

        $categories = new CategoryCollection(Category::all());
        $tags = new TagCollection(Tag::all());

        return Inertia::render('admin/article/Edit', [
            'article' => $article,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }
}
