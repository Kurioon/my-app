<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Створення користувача</title>
</head>
<body>
    <h1>Додати нового користувача</h1>

    @if ($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST">
        @csrf <div>
            <label>Ім'я:</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <div style="margin-top: 10px;">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div style="margin-top: 10px;">
            <label>Пароль:</label>
            <input type="password" name="password">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit">Зберегти</button>
            <a href="{{ route('users.index') }}">Скасувати</a>
        </div>
    </form>
</body>
</html>