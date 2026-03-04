<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>
        Registration Page
    </h2>
    <form action="{{route('admin.Adminregister')}}" method="POST">
        @csrf
        <label for="name">Fullname</label>
        <input type="text" name="name" id="name" placeholder="Enter your name" value="{{ old('name') }}" required> <br><br>

        <label for="email">E-mail</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" value="{{ old('email') }}" required> <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required> <br><br>

        <label for="password-confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password-confirmation" placeholder="Confirm your password" required> <br><br>

        <button type="submit">Register</button>
    </form>
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>