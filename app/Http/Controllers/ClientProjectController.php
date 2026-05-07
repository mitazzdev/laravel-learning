<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientProjectRequest;
use App\Http\Requests\UpdateClientProjectRequest;
use App\Models\ClientProject;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientProjectController extends Controller
{
    public function index(): View
    {
        $projects = ClientProject::query()
            ->latest()
            ->paginate(6);

        return view('client-projects.index', [
            'projects' => $projects,
            'statusOptions' => ClientProject::statusOptions(),
            'priorityOptions' => ClientProject::priorityOptions(),
        ]);
    }

    public function create(): View
    {
        return view('client-projects.create', $this->formOptions());
    }

    public function store(StoreClientProjectRequest $request): RedirectResponse
    {
        $project = ClientProject::create($request->validated());

        return redirect()
            ->route('client-projects.show', $project)
            ->with('status', 'Project created.');
    }

    public function show(ClientProject $clientProject): View
    {
        return view('client-projects.show', [
            'project' => $clientProject,
            'statusOptions' => ClientProject::statusOptions(),
            'priorityOptions' => ClientProject::priorityOptions(),
        ]);
    }

    public function edit(ClientProject $clientProject): View
    {
        return view('client-projects.edit', [
            'project' => $clientProject,
            ...$this->formOptions(),
        ]);
    }

    public function update(UpdateClientProjectRequest $request, ClientProject $clientProject): RedirectResponse
    {
        $clientProject->update($request->validated());

        return redirect()
            ->route('client-projects.show', $clientProject)
            ->with('status', 'Project updated.');
    }

    public function destroy(ClientProject $clientProject): RedirectResponse
    {
        $clientProject->delete();

        return redirect()
            ->route('client-projects.index')
            ->with('status', 'Project deleted.');
    }

    private function formOptions(): array
    {
        return [
            'statusOptions' => ClientProject::statusOptions(),
            'priorityOptions' => ClientProject::priorityOptions(),
        ];
    }
}
