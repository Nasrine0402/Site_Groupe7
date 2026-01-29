<?php
ini_set('pcre.jit', '0');
session_start();
require_once __DIR__ . "/connexbdd.php";

// Vérification connexion
if (!isset($bdd)) {
    die("Connexion BD non établie");
}
$commande = null;

if(isset($_POST["suivre"])) {
    if(!empty($_POST["email_suivi"])) {
        $email = htmlspecialchars($_POST["email_suivi"]);
        
        if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $requete = $bdd->prepare("SELECT * FROM formulaire WHERE mail = ? ORDER BY identifiant DESC LIMIT 1");
                $requete->execute(array($email));
                $commande = $requete->fetch(PDO::FETCH_ASSOC);
                
                if(!$commande) {
                   $_SESSION['sms'] = "Aucune commande trouvée avec cet email.";
                  
       
            
        }
    } else {
        $_SESSION['sms'] = "Veuillez entrer votre email.";
        
       
    }
}

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Suivi de Commande</title>
    <style>
        .suivi-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .suivi-form {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .suivi-form h2 {
            text-align: center;
            color: #333;
        }
        

     
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-label {
            font-weight: bold;
            color: #555;
        }
        
        .detail-value {
            color: #333;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
}
        
    
    </style>
</head>
<body>
    <div class="suivi-container">
        <div class="suivi-form">
            <h2>Suivi de Votre Commande</h2>
            <?php
                if(isset($_SESSION['sms'])) {
                echo '<div id="message" class="message">'.$_SESSION['sms'].'</div>';
                unset($_SESSION['sms']);
                }
               ?>
            
            <form method="POST" action="">
                <label for="email_suivi">Entrez votre email :</label>
                <input type="email" name="email_suivi" id="email_suivi" placeholder="exemple@email.com" required>
                <button type="submit" name="suivre">Suivre ma Commande</button>
            </form>
        </div>
        
        <?php if($commande): ?>
            <div class="commande-details">
                <h3>Détails de Votre Commande</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Numéro de Commande :</span>
                    <span class="detail-value">#<?php echo $commande['identifiant']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Nom :</span>
                    <span class="detail-value"><?php echo $commande['nom']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Prénom(s) :</span>
                    <span class="detail-value"><?php echo $commande['prenoms']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Email :</span>
                    <span class="detail-value"><?php echo $commande['mail']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Téléphone :</span>
                    <span class="detail-value"><?php echo $commande['telephone']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Marque :</span>
                    <span class="detail-value"><?php echo ucfirst($commande['marque']); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Date de Livraison :</span>
                    <span class="detail-value"><?php echo date('d/m/Y', strtotime($commande['date_livraison'])); ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Adresse :</span>
                    <span class="detail-value"><?php echo $commande['addres']; ?></span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Statut :</span>
                    <span class="detail-value">
                        <span class="status-badge status-<?php echo str_replace(' ', '-', $commande['statuts']); ?>">
                            <?php echo ucfirst($commande['statuts']); ?>
                        </span>
                    </span>
                </div>
            </div>
        <?php endif; ?>
        
        <a href="Commande_en_ligne.php" class="back-link">Retour au Formulaire</a>
    </div>
</body>
</html>
