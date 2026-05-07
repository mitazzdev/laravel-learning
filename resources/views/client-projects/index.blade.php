@extends('client-projects.layout')

@section('content')
    <section class="hero">
        <div>
            <h1>Client work, deadlines, and delivery status in one place.</h1>
            <p class="lead">
                A small Laravel portfolio project for managing client web application work from planning to review.
            </p>
        </div>

        <div class="stats">
            <div class="stat">
                <strong>{{ $projects->total() }}</strong>
                <span>Total projects</span>
            </div>
            <div class="stat">
                <strong>{{ $projects->where('status', 'completed')->count() }}</strong>
                <span>Completed on this page</span>
            </div>
        </div>
    </section>

    @if ($projects->count())
        <section class="grid">
            @foreach ($projects as $project)
                <article class="project-card">
                    <header>
                        <div>
                            <h2>{{ $project->name }}</h2>
                            <p class="meta">{{ $project->client_name }} · {{ $project->contact_email }}</p>
                        </div>
                    </header>

                    <p class="summary">{{ $project->summary }}</p>

                    <div class="progress" aria-label="Progress {{ $project->progress }} percent">
                        <span style="width: {{ $project->progress }}%"></span>
                    </div>

                    <div class="badge-row">
                        <span class="badge">{{ $statusOptions[$project->status] }}</span>
                        <span class="badge">{{ $priorityOptions[$project->priority] }} priority</span>
                        <span class="badge">
                            Due {{ $project->deadline ? $project->deadline->format('M d, Y') : 'not set' }}
                        </span>
                    </div>

                    <div class="actions">
                        <a class="link-button secondary" href="{{ route('client-projects.show', $project) }}">View</a>
                        <a class="link-button secondary" href="{{ route('client-projects.edit', $project) }}">Edit</a>
                    </div>
                </article>
            @endforeach
        </section>

        <div class="pagination">
            {{ $projects->links() }}
        </div>
    @else
        <section class="empty">
            <h2>No projects yet</h2>
            <p class="lead">Create the first project to start tracking client work.</p>
            <a class="link-button" href="{{ route('client-projects.create') }}">New project</a>
        </section>
    @endif
@endsection
