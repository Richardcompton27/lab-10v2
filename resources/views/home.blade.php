<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Login: </h2>
    <div class="login">
       
        <form action="/login" method="POST">
            @csrf
            <input type="text" name="loginName" id="id" placeholder="username"><br>
            <input type="password" name="loginPassword" id="password" placeholder="password"><br>
            <button>Login</button>
        </form>
        <h3>Not a member yet? Please <a href="/register">Sign Up</a> here</h3>
    </div>
</body>
</html>