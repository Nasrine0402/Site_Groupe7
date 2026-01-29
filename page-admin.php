<?php
ini_set('pcre.jit', '0');
require_once __DIR__ . "/connexbdd.php";

// Vérification connexion
if (!isset($bdd)) {
    die("Connexion BD non établie");
}
session_start();

// Vérifier si l'utilisateur est connecté
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$commandes = array();

// Récupérer toutes les commandes
    $requete = $bdd->prepare("SELECT * FROM formulaire ORDER BY identifiant DESC");
    $requete->execute();
    $commandes = $requete->fetchAll(PDO::FETCH_ASSOC);
    

// Modifier le statut d'une commande
if(isset($_POST["modifier_status"])) {
    if(!empty($_POST["commande_id"]) && !empty($_POST["nouveau_status"])) {
        $commande_id = htmlspecialchars($_POST["commande_id"]);
        $nouveau_status = htmlspecialchars($_POST["nouveau_status"]);
        
            $requete = $bdd->prepare("UPDATE formulaire SET statuts = ? WHERE identifiant = ?");
            $requete->execute(array($nouveau_status, $commande_id));
            $_SESSION['sms'] = "Statut de la commande mis à jour avec succès.";
            header("Location: ".$_SERVER["PHP_SELF"]);
            exit();
            // Rafraîchir la liste des commandes
            $requete = $bdd->prepare("SELECT * FROM formulaire ORDER BY identifiant DESC");
            $requete->execute();
            $commandes = $requete->fetchAll(PDO::FETCH_ASSOC);
            
    }
    
}

// Annuler une commande (Admin uniquement)
if(isset($_POST["annuler_commande"])) {
    if($_SESSION['admin_role'] !== 'admin') {
       $_SESSION['sms'] = "Vous n'avez pas la permission d'annuler une commande.";
    } else {
        if(!empty($_POST["commande_id"])) {
            $commande_id = htmlspecialchars($_POST["commande_id"]);
            
                $requete = $bdd->prepare("DELETE FROM formulaire WHERE identifiant = ?");
                $requete->execute(array($commande_id));
                $_SESSION['sms'] = "Commande annulée avec succès.";
                
                // Rafraîchir la liste des commandes
                $requete = $bdd->prepare("SELECT * FROM formulaire ORDER BY identifiant DESC");
                $requete->execute();
                $commandes = $requete->fetchAll(PDO::FETCH_ASSOC);
                
        }
        
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Déconnexion
if(isset($_POST["logout"])) {
    session_destroy();
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>page Administrateur</title>
    <style>
        * /* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* BODY */
body {
    background-color: #f4f6f9;
    color: #333;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: #fff;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header h1 {
    font-size: 24px;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* BADGE ROLE */
.role-badge {
    background-color: #ffc107;
    color: #000;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

/* BOUTON LOGOUT */
.logout-btn {
    background-color: #dc3545;
    border: none;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.logout-btn:hover {
    background-color: #b52a37;
}

/* CONTAINER */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 0 20px;
}

/* MESSAGE */
.message {
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: bold;
}

/* TABLE */
.table-responsive {
    background-color: #fff;
    border-radius: 10px;
    overflow-x: auto;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background-color: #f1f3f6;
}

th, td {
    padding: 14px 16px;
    text-align: left;
}

th {
    font-size: 14px;
    text-transform: uppercase;
    color: #555;
}

tbody tr {
    transition: background-color 0.2s;
}

tbody tr:hover {
    background-color: #f8f9fb;
}

/* STATUS BADGE */
.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: capitalize;
    display: inline-block;
}

/* Couleurs des statuts */
.status-en-cours {
    background-color: #fff3cd;
    color: #856404;
}

.status-traiter {
    background-color: #cfe2ff;
    color: #084298;
}

.status-livrer {
    background-color: #d1e7dd;
    color: #0f5132;
}

/* FORM ACTIONS */
.action-form {
    display: flex;
    gap: 8px;
    align-items: center;
}

.action-form select {
    padding: 6px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 13px;
}

/* BOUTONS ACTION */
.btn-update {
    background-color: #198754;
    border: none;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.btn-update:hover {
    background-color: #157347;
}

.btn-delete {
    background-color: #dc3545;
    border: none;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.btn-delete:hover {
    background-color: #bb2d3b;
}

/* AUCUNE DONNÉE */
.no-data {
    text-align: center;
    padding: 40px;
    font-size: 16px;
    color: #666;
}

         
        
    </style>
</head>
<body>
    <div class="header">
        <h1>Page Administrateur</h1>
        <div class="header-info">
            <span>Connecté en tant que : <strong><?php echo $_SESSION['admin_email']; ?></strong></span>
            <span class="role-badge"><?php echo $_SESSION['admin_role']; ?></span>
            <form method="POST" action="" style="margin: 0;">
                <button type="submit" name="logout" class="logout-btn">Déconnexion</button>
            </form>
        </div>
    </div>
    
    <div class="container">
       <?php
            if(isset($_SESSION['sms'])) {
            echo '<div id="message" class="message">'.$_SESSION['sms'].'</div>';
            unset($_SESSION['sms']);
            }
        ?>
        
        <div class="table-responsive">
            <?php if(count($commandes) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom(s)</th>
                            <th>Email</th>
                            <th>Marque</th>
                            <th>Date de Livraison</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($commandes as $commande): ?>
                            <tr>
                                <td>#<?php echo $commande['identifiant']; ?></td>
                                <td><?php echo $commande['nom']; ?></td>
                                <td><?php echo $commande['prenoms']; ?></td>
                                <td><?php echo $commande['mail']; ?></td>
                                <td><?php echo ucfirst($commande['marque']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($commande['date_livraison'])); ?></td>
                                <td>
                                <span class="status-badge status-<?php echo str_replace(' ', '-', $commande['statuts']); ?>">
                                <?php echo ucfirst($commande['statuts']); ?>
                                </span>
                                </td>
                                <td>
                                    <form method="POST" action="" class="action-form">
                                        <input type="hidden" name="commande_id" value="<?php echo $commande['identifiant']; ?>">
                                        <select name="nouveau_status" required>
                                            <option value="">Changer le statut</option>
                                            <option value="en cours">En cours</option>
                                            <option value="traiter">Traiter</option>
                                            <option value="livrer">Livrer</option>
                                        </select>
                                        <button type="submit" name="modifier_status" class="btn-update">Mettre à jour</button>
                                        
                                        <?php if($_SESSION['admin_role'] === 'admin'): ?>
                                            <button type="submit" name="annuler_commande" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">Annuler</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>Aucune commande trouvée.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
