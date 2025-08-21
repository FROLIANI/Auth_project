<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>RBAC</title>
</head>
<body>
<form  action="" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Enter your name" required> <br>
    <input type="email" name="email" placeholder="Enter your email" required> <br>
    <input type="password" name="password" placeholder="Enter your password" required> <br>
    <input type="password" name="confirm_password" placeholder="Confirm your password" required> <br>
    <button type="submit">Register</button>
    <a href="{{ route('login') }}">Already have an account? Login</a>
    <a href="{{ route('home') }}">Go to Home</a>
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    @if(session('message'))
        <p style="color: green;">{{ session('message') }}</p>
    @endif      
</form>
</body>
</html>
