@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Task</h2>

<form action="{{ route('tasks.update', $task) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>

        <input type="text"
               name="title"
               value="{{ $task->title }}"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea name="description"
                  class="form-control">{{ $task->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Category</label>

        <select name="category_id"
                class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $task->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Due Date</label>

        <input type="date"
               name="due_date"
               value="{{ $task->due_date }}"
               class="form-control">
    </div>

    <button type="submit"
            class="btn btn-primary">
        Update Task
    </button>

</form>

@endsection