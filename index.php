<?php

$inmatat_lösernord = $_GET["password"];
$rätt_lösernord = "abc123";

if($inmatat_lösernord == $rätt_lösernord) {
    // loggar in användaren
    echo "DU HAR LOGGAT IN";
} else {
echo "fel lösernord";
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