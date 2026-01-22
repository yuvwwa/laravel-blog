<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой Блог</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #dba5e2ff;
            color: #333;
            line-height: 1.6;
        }

        header {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        h1 {
            margin-bottom: 15px;
        }

        nav a {
            margin-right: 15px;
            color: #0066cc;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .alert {
            background: #d4edda;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 5px;
        }

        .post {
            padding: 20px 0;
            border-bottom: 1px solid #ddd;
        }

        .post:last-child {
            border-bottom: none;
        }

        .post h2 a {
            color: #333;
            text-decoration: none;
        }

        .post h2 a:hover {
            color: #0066cc;
        }

        .post-meta {
            color: #666;
            font-size: 14px;
            margin: 10px 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            margin-top: 10px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .btn:hover {
            background: #0052a3;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #218838;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        .form-group textarea {
            min-height: 120px;
        }

        .comment {
            background: #f9f9f9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
            border-left: 3px solid #ddd;
        }

        .comment.pending {
            border-left-color: orange;
        }

        .comment.approved {
            border-left-color: green;
        }

        .comment-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Мой Блог</h1>
        <nav>
            <a href="{{ route('posts.index') }}">Главная</a>
            <a href="{{ route('posts.create') }}">Создать статью</a>
        </nav>
    </header>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="content">
        @yield('content')
    </div>
</body>
</html>