<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">
            Laravel Task Manager
        </a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>