@extends('layouts.app')

@section('content')

<h2 class="mb-4">Create Task</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tasks.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text"
               name="title"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Category</label>

        <select name="category_id"
                class="form-control">

            <option value="">Select Category</option>

            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Due Date</label>

        <input type="date"
               name="due_date"
               class="form-control">
    </div>

    <button type="submit"
            class="btn btn-primary">
        Save Task
    </button>

</form>

@endsection