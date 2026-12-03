<?php


$username = $_POST["username"];
$password = $_POST["password"];

echo $username;
echo $password;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name ="usernme" placeholder="username">
        <input type="password" name="password" placeholder="password">
        <button type="submit">logga in</button>
</form>
</body>
</html>