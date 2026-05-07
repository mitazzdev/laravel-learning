@extends('client-projects.layout')

@section('content')
    <article class="panel">
        <div class="detail-head">
            <div>
                <h1>{{ $project->name }}</h1>
                <p class="lead">{{ $project->client_name }} · {{ $project->contact_email }}</p>
            </div>
            <div class="actions">
                <a class="link-button secondary" href="{{ route('client-projects.edit', $project) }}">Edit</a>
                <form method="POST" action="{{ route('client-projects.destroy', $project) }}">
                    @csrf
                    @method('DELETE')
                    <button class="button danger" type="submit">Delete</button>
                </form>
            </div>
        </div>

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
            <span class="badge">{{ $project->progress }}% complete</span>
        </div>
    </article>
@endsection
