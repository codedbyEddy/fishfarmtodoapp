@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Todo</h1>
        <form method="post" action="/todo/{{ $todo->id }}">
        @csrf
        @method('')
            <div class="mb-3 mt-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter title" value="{{ $todo->title }}">
            </div>
            <div class="mb-3 mt-3">
                <label for="content" class="form-label">Content</label>
                <input type="text" class="form-control" name="content" id="content" placeholder="Enter content" value="{{ $todo->content }}">
            </div>
            <div class="mb-3 mt-3">
                <label for="due" class="form-label">Due</label>
                <input type="text" class="form-control" name="due" id="due" placeholder="Enter due" value="{{ $todo->due}}">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>    
@endsection