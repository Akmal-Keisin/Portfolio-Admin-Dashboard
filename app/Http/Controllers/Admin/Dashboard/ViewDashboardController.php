<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Message;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ViewDashboardController extends Controller
{
    public function index(): Response
    {
        $inbox = Message::query()->where('status', 'inbox');
        $projects = Project::query()
            ->select(['title', 'slug', 'status', 'updated_at'])
            ->selectRaw("'project' as kind")
            ->toBase();

        $edits = Article::query()
            ->select(['title', 'slug', 'status', 'updated_at'])
            ->selectRaw("'article' as kind")
            ->toBase()
            ->unionAll($projects)
            ->orderByDesc('updated_at')
            ->orderBy('kind')
            ->orderBy('slug')
            ->limit(6)
            ->get();

        return Inertia::render('admin/dashboard/Index', [
            'counts' => [
                'articles' => Article::count(),
                'projects' => Project::count(),
                'unread' => (clone $inbox)->where('is_read', false)->count(),
            ],
            'edits' => $edits,
            'inbox' => $inbox->latest()->orderByDesc('id')->limit(5)
                ->get(['id', 'name', 'subject', 'is_read', 'created_at']),
        ]);
    }
}
