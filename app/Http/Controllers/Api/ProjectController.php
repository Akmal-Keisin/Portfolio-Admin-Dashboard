<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Project\ProjectResource;
use App\Models\Project;
use App\Models\TechStack;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    /**
     * Display a paginated listing of completed projects.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $inputs = $request->validate(['q' => ['nullable', 'string'], 'stack' => ['nullable', 'string']]);
        $query = trim($inputs['q'] ?? '');
        $filter = trim($inputs['stack'] ?? '');
        $projects = Project::query()
            ->with(['techStacks'])
            ->where('status', 'completed')
            ->when($query !== '', fn ($builder) => $builder->whereRaw(
                "LOWER(title) LIKE LOWER(?) ESCAPE '!'",
                ['%'.strtr($query, ['!' => '!!', '%' => '!%', '_' => '!_']).'%']
            ))
            ->when($filter !== '', fn ($builder) => $builder->whereHas(
                'techStacks', fn ($related) => $related->where('name', $filter)
            ))
            ->when($request->query('sort') === 'featured', fn ($builder) => $builder->orderByDesc('featured'))
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $result = ProjectResource::collection($projects);
        if ($request->boolean('include_filters')) {
            $result->additional(['filters' => TechStack::query()
                ->whereHas('projects', fn ($builder) => $builder->where('status', 'completed'))
                ->orderBy('name')->pluck('name')]);
        }

        return $result;
    }

    /**
     * Display the specified project by slug.
     */
    public function show(Project $project): ProjectResource
    {
        $project->load(['techStacks']);

        return new ProjectResource($project);
    }
}
