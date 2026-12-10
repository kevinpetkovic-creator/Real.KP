<?php

session_start();


$inmatat_lösernord = $_GET["password"];
$rätt_lösernord = "abc123";

if(isset($_SESSION["logged_in"])) {
    echo "du är inloggad";
} else {
    if(isset($_GET["password"]))
        if($inmatat_lösernord == $rätt_lösernord) {
    // loggar in användaren
   $_SESSION["logged_in"] = true;
} else {
echo "fel lösernord";
}
else {
    echo "vänligen skriv ditt lösernord";
}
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
    
</body>
</html>