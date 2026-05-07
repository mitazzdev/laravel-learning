@extends('client-projects.layout')

@section('content')
    <section class="hero">
        <div>
            <h1>Create a client project.</h1>
            <p class="lead">Add the basic scope, contact, deadline, and delivery status.</p>
        </div>
    </section>

    <form class="panel" method="POST" action="{{ route('client-projects.store') }}">
        @include('client-projects._form', ['buttonText' => 'Create project'])
    </form>
@endsection
