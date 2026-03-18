<!DOCTYPE html>
<html>
<head>
    <title>Blog Proiect</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <nav class="mb-4">
        <a href="{{ route('articole.index') }}" class="btn btn-outline-primary">Acasa Blog</a>
    </nav>
    @yield('content')
</body>
</html>