<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Article\ArticleResource;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    /**
     * Display a paginated listing of published articles.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $inputs = $request->validate(['q' => ['nullable', 'string'], 'category' => ['nullable', 'string']]);
        $query = trim($inputs['q'] ?? '');
        $filter = trim($inputs['category'] ?? '');
        $articles = Article::query()
            ->with(['author', 'category', 'tags'])
            ->where('status', 'published')
            ->when($query !== '', fn ($builder) => $builder->whereRaw(
                "LOWER(title) LIKE LOWER(?) ESCAPE '!'",
                ['%'.strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']).'%']
            ))
            ->when($filter !== '', fn ($builder) => $builder->whereHas(
                'category', fn ($related) => $related->where('name', $filter)
            ))
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $result = ArticleResource::collection($articles);
        if ($request->boolean('include_filters')) {
            $result->additional(['filters' => Category::query()
                ->whereHas('articles', fn ($builder) => $builder->where('status', 'published'))
                ->orderBy('name')->pluck('name')]);
        }

        return $result;
    }

    /**
     * Display the specified article by slug.
     */
    public function show(Article $article): ArticleResource
    {
        abort_unless($article->status === 'published', 404);
        $article->load(['author', 'category', 'tags']);

        return new ArticleResource($article);
    }
}
