<?php                  


$host = "localhost";
$db   = "commande";
$user = "siteuser";   // utilisateur MariaDB
$pass = "Kali@20267";       // mot de passe (vide par défaut sur Kali)

try {
    $bdd = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur connexion base de données : " . $e->getMessage());
}
?>
