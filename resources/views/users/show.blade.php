<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Деталі користувача</title>
</head>
<body>
    <h1>Профіль користувача</h1>

    <ul>
        <li><strong>ID:</strong> {{ $user->id }}</li>
        <li><strong>Ім'я:</strong> {{ $user->name }}</li>
        <li><strong>Email:</strong> {{ $user->email }}</li>
    </ul>

    <a href="{{ route('users.index') }}">Повернутися до списку</a>
</body>
</html>