<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ViewCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->string('q')->trim();
        $categories = Category::query()
            ->when($query->isNotEmpty(), fn ($builder) => $builder->whereLike('name', "%{$query}%"))
            ->orderBy('name', 'asc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/category/Index', [
            'categories' => CategoryResource::collection($categories),
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/category/Create');
    }

    public function edit(Category $category)
    {
        return Inertia::render('admin/category/Edit', [
            'category' => new CategoryResource($category),
        ]);
    }
}
