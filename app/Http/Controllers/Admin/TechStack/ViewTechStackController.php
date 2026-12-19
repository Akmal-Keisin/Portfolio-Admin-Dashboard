<?php

namespace App\Http\Controllers\Admin\TechStack;

use App\Http\Controllers\Controller;
use App\Http\Resources\TechStack\TechStackResource;
use App\Models\TechStack;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ViewTechStackController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->string('q')->trim();
        $techStacks = TechStack::query()
            ->when($query->isNotEmpty(), fn ($builder) => $builder->whereLike('name', "%{$query}%"))
            ->orderBy('name', 'asc')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/tech-stack/Index', [
            'techStacks' => TechStackResource::collection($techStacks),
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/tech-stack/Create');
    }

    public function edit(TechStack $techStack)
    {
        return Inertia::render('admin/tech-stack/Edit', [
            'techStack' => new TechStackResource($techStack),
        ]);
    }
}
