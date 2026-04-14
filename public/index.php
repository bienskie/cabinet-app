<?php
session_start();

require_once '../app/config/database.php';
require_once '../app/models/Cabinet.php';
require_once '../app/core/Auth.php';
require_once '../routes.php';

$cabinets = (new Cabinet())->all();
$user = Auth::user();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Cabinet System</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>


</body>

</html>