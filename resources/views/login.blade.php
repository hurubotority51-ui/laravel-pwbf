<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

@if ($errors->has('loginError'))
    <p style="color:red;">{{ $errors->first('loginError') }}</p>
@endif

<form action="/login" method="POST">
    @csrf

    <label>Username</label><br>
    <input type="text" name="username" value="{{ old('username') }}"><br><br>

    <label>Password</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
