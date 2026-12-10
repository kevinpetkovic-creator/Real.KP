<?php

session_start();

$namn = "";


$inmatat_lösernord = $_GET["password"];
$rätt_lösernord = "abc123";

if(isset($_SESSION["logged_in"])) {
    $namn =$_SESSION["name"];
    echo "Välkommen $namn";
} else {
    $namn = $_GET["name"];
    if(isset($_GET["password"]))
        if($inmatat_lösernord == $rätt_lösernord) {
    // loggar in användaren
   $_SESSION["logged_in"] = true;
   $_SESSION["name"] = $namn;
} else {
echo "fel lösernord";
}
else {
    echo "vänligen skriv ditt lösernord";
}1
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