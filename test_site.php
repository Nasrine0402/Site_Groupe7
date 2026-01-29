<?php
// Fichier de test de la base "commande"
$host = "localhost";
$db   = "commande";
$user = "siteuser";
$pass = "Kali@20267";  // remplace par ton mot de passe

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
echo "<h2>Connexion à la base réussie !</h2>";

// Liste des tables à tester
$tables = ["connexion", "formulaire"];

foreach ($tables as $table) {
    echo "<h3>Contenu de la table '$table'</h3>";
    $result = $conn->query("SELECT * FROM $table");
    
    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'><tr>";
        // Affiche les noms des colonnes
        while ($field = $result->fetch_field()) {
            echo "<th>{$field->name}</th>";
        }
        echo "</tr>";
        
        // Affiche les données
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $val) {
                echo "<td>$val</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Table vide</p>";
    }
}

$conn->close();
?>
