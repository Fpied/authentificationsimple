<?php

// Démarrage de la session
session_start();

$_SESSION = [];

$_SESSION['identifiant'] = "admin";
$_SESSION['password'] = "azerty";


$erreur = "";

if(isset($_POST['identifiant']) && isset($_POST['password'])){
    if(!empty($_POST['identifiant']) && !empty($_POST['password'])){
        if($_POST['identifiant'] === "admin" && $_POST['password'] === "azerty"){
            $_SESSION['loggedin'] = true;
            $_SESSION["date"] = date("d/m/Y H:i:s");
            header("Location: dashboard.php");
            exit;
        }
        else{
            $erreur = "Nom d'utilisateur ou mot de passe incorrect";
        }
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect";
    }
}



?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification simple</title>
</head>
<body>
    <form action="" method="POST">
        <label for="identifiant">identifiant</label>
        <input type="text" name="identifiant" id="identifiant">
        <label for="motdepasse">Mot de passe</label>
        <input type="password" name="password">
        <button type="submit">Envoyé</button>
    </form>
    <p style="color:red"><?php echo $erreur; ?></p>
    
</body>
</html>