<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    
    <h2>Register: </h2>
    <div class="registration">
       
        <form action="/register" method="POST">
            @csrf
            <input type="text" name="name" id="id" placeholder="username"><br>
            <input type="email" name="email" id="email" placeholder="email"><br>
            <input type="password" name="password" id="password" placeholder="password"><br>
            <button>Submit</button>
        </form>
    </div>

    <h3>If already a member return <a href="/">Here</a></h3>
</body>
</html>