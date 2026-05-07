@extends('client-projects.layout')

@section('content')
    <section class="hero">
        <div>
            <h1>Edit project.</h1>
            <p class="lead">Update the scope, progress, or delivery status after client feedback.</p>
        </div>
    </section>

    <form class="panel" method="POST" action="{{ route('client-projects.update', $project) }}">
        @method('PUT')
        @include('client-projects._form', ['buttonText' => 'Save changes'])
    </form>
@endsection
