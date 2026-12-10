<?php
$user = $_GET["user"];
echo $user;

if($user == 1){
    echo "<h1> HEJ $user 1 </h1>"
}

if($user == 2){
    echo "<h1> HEJ $user 2 </h1>"
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Välkommen <?php echo $namn; ?> <?php echo $namn; ?>.</h1>
</body>
</html>