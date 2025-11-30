@extends('layouts.app')

@section ('content')
<div class="container">
    <h1>Todos</h1>
    @if (count($todos) > 0)
        @foreach ( $todos as $todo)
            <div class="card">
                <h2><a href="todo/{{ $todo->id }}">{{ $todo->title }}</a></h2>
                <h3>{{ $todo->content }}</h3>
                <span class="badge bg-danger">{{ $todo->due}}</span>
            </div>
        @endforeach
    @endif
</div>

@endsection