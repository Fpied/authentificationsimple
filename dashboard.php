<?php
// dashboard.php
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true){
    header('Location: login.php');
    exit;
}

$bienvenu = "Bienvenu, " . $_SESSION['identifiant'];
$deconnexion = "<a href='logout.php'>Déconnexion";


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
</head>
<body>
    <h2><?php echo $bienvenu; ?></h2>
    <?php echo $deconnexion; ?>

    
</body>
</html>