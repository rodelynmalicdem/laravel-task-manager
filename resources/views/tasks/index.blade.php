<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            Laravel Task Manager
        </span>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Task List</h1>

        <a href="{{ route('tasks.create') }}"
           class="btn btn-success">
            Add Task
        </a>
    </div>

    <!-- FILTER -->
    <form method="GET" class="row mb-4">

        <div class="col-md-4">
            <select name="category" class="form-control">

                <option value="">
                    All Categories
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-4">

            <button class="btn btn-dark">
                Filter
            </button>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-secondary">
                Reset
            </a>

        </div>

    </form>

    <!-- PENDING TASKS -->
    <h2 class="mb-3">Pending Tasks</h2>

    <table class="table table-bordered mb-5">

        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Due Date</th>
                <th width="250">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($pendingTasks as $task)

            <tr>

                <td>{{ $task->title }}</td>

                <td>{{ $task->category->name }}</td>

                <td>
                    <span class="badge bg-warning">
                        Pending
                    </span>
                </td>

                <td>

                    {{ $task->due_date }}

                    @if($task->due_date < now()->toDateString())

                        <span class="badge bg-danger">
                            Overdue
                        </span>

                    @endif

                </td>

                <td class="d-flex gap-2">

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="btn btn-primary btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    </form>

                    <form action="{{ route('tasks.toggle', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-secondary btn-sm">

                            Complete

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="text-center">

                    No pending tasks found.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    <!-- COMPLETED TASKS -->
    <h2 class="mb-3">Completed Tasks</h2>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Due Date</th>
                <th width="250">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($completedTasks as $task)

            <tr class="table-success">

                <td>
                    <del>{{ $task->title }}</del>
                </td>

                <td>{{ $task->category->name }}</td>

                <td>
                    <span class="badge bg-success">
                        Completed
                    </span>
                </td>

                <td>
                    {{ $task->due_date }}
                </td>

                <td class="d-flex gap-2">

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="btn btn-primary btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">

                            Delete

                        </button>

                    </form>

                    <form action="{{ route('tasks.toggle', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-secondary btn-sm">

                            Undo

                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="text-center">

                    No completed tasks found.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

</body>
</html>