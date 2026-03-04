<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування користувача</title>
</head>
<body>
    <h1>Редагування користувача: {{ $user->name }}</h1>

    @if ($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT') <div>
            <label>Ім'я:</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}">
        </div>

        <div style="margin-top: 10px;">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
        </div>

        <div style="margin-top: 10px;">
            <label>Новий пароль (залиште порожнім, якщо не хочете змінювати):</label>
            <input type="password" name="password">
        </div>

        <div style="margin-top: 20px;">
            <button type="submit">Оновити</button>
            <a href="{{ route('users.index') }}">Скасувати</a>
        </div>
    </form>
</body>
</html>