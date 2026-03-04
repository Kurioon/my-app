<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список користувачів</title>
</head>
<body>
    <h1>Всі користувачі</h1>
    
    <a href="{{ route('users.create') }}">Додати нового користувача</a>

    <table border="1" cellpadding="10" style="margin-top: 20px; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><a href="{{ route('users.show', $user->id) }}">Переглянути</a>
                        <a href="{{ route('users.edit', $user->id) }}">Редагувати</a> 
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Ви дійсно хочете видалити цього користувача?');">
                            @csrf
                            @method('DELETE') <button type="submit" style="color: red;">Видалити</button>
                        </form>  
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $users->links() }}
    </div>
</body>
</html>