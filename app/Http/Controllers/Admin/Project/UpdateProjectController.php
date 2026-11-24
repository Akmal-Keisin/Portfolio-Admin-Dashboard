<?php

namespace App\Http\Controllers\Admin\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Project\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UpdateProjectController extends Controller
{
    public function __invoke(UpdateProjectRequest $request, Project $project)
    {
        $validated = $request->validated();

        $replacement = null;
        unset($validated['thumbnail']);
        if ($request->hasFile('thumbnail')) {
            $replacement = $request->file('thumbnail')->store('projects', 'public');
            if ($replacement === false) {
                throw new \RuntimeException('Could not store the project thumbnail.');
            }
            $validated['thumbnail'] = $replacement;
        }

        try {
            $previous = DB::transaction(function () use ($validated, $project) {
                $current = Project::query()->lockForUpdate()->findOrFail($project->id);
                $previous = $current->thumbnail;
                $current->update($validated);

                if (isset($validated['tech_stacks'])) {
                    $current->techStacks()->sync($validated['tech_stacks']);
                }

                return $previous;
            });
        } catch (\Throwable $error) {
            if ($replacement !== null) {
                Storage::disk('public')->delete($replacement);
            }
            throw $error;
        }

        if ($replacement !== null && $previous) {
            DB::afterCommit(fn () => Storage::disk('public')->delete($previous));
        }

        return redirect()->route('project.index')
            ->with('success', 'Project updated successfully.');
    }
}
