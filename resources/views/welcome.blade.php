<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; /* Занимает всю высоту экрана */
            background-color: #f0f0f0ff; /* Светло-серый фон */
        }
        .container {
            text-align: center; /* Центрируем текст внутри контейнера */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Select Admin Panel</h1>
        <div class="d-grid gap-2">
            <a href="{{ route('students.index')}}" class="btn btn-outline-warning mt-2">Students Admin Panel</a>
            <a href="{{ route('city.index')}}" class="btn btn-outline-warning mt-2">Cities Admin Panel</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>