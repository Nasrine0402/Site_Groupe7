<!DOCTYPE html>
<html lang="en">
<?php
 session_start();
 require_once __DIR__ . "/connexbdd.php";
if (!isset($bdd)) {
    die("Connexion BD non établie");
}

if (isset($_POST['suivre'])) {
    header("Location: suivre-commande.php");
    exit();
}

if (isset($_POST["submit"])) {

    if (
        !empty($_POST["nom"]) &&
        !empty($_POST["prenom"]) &&
        !empty($_POST["email"]) &&
        !empty($_POST["telephone"]) &&
        !empty($_POST["age"]) &&
        !empty($_POST["sexe"]) &&
        !empty($_POST["marque"]) &&
        !empty($_POST["address"])
    ) {

        $nom        = htmlspecialchars(strtoupper($_POST["nom"]));
        $prenom     = htmlspecialchars(ucwords($_POST["prenom"]));
        $email      = htmlspecialchars($_POST["email"]);
        $telephone = preg_replace('/\s+/', '', $_POST["telephone"]);
        $address    = htmlspecialchars($_POST["address"]);
        $age        = (int) $_POST["age"];
        $sexe       = htmlspecialchars($_POST["sexe"]);
        $marque     = htmlspecialchars($_POST["marque"]);
        $date       = htmlspecialchars($_POST["date"]);
        $commentaire= htmlspecialchars($_POST["commentaire"]);
	
        $date_du_jour = date('Y-m-d');
        if ($date < $date_du_jour) {
            $_SESSION['sms'] = "La date de livraison doit être aujourd’hui ou ultérieure.";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
	if (!preg_match('/^[0-9]{10}$/', $telephone)) {
    	$_SESSION['sms'] = "Le numéro de téléphone doit contenir exactement 10 chiffres.";
    	header("Location: " . $_SERVER['PHP_SELF']);
    	exit();
	}


        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            if ($age >= 12 && $age <= 80) {

                $requete = $bdd->prepare(
                    "INSERT INTO formulaire
                    (nom, prenoms, mail, telephone, age, sexe, marque, date_livraison, addres, commentaire)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                $requete->execute([
                    $nom,
                    $prenom,
                    $email,
                    $telephone,
                    $age,
                    $sexe,
                    $marque,
                    $date,
                    $address,
                    $commentaire
                ]);

                $_SESSION['sms'] = "Commande envoyée avec succès ✅";

            } else {
                $_SESSION['sms'] = "Âge invalide";
            }

        } else {
            $_SESSION['sms'] = "Email invalide";
        }

    } else {
        $_SESSION['sms'] = "Veuillez remplir tous les champs";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div id="formulaire">
       
        <form method="POST" action="">
            <h2>Bienvenue sur le formulaire de commande en ligne</h2>
            <div style="text-align:center;">
                <?php
                if(isset($_SESSION['sms'])) {
                echo '<div id="message" class="message">'.$_SESSION['sms'].'</div>';
                unset($_SESSION['sms']);
                }
               ?>
            </div>
            <div class="inputs">
                <div class="input">
                <label for="Nom">Nom *</label>
                <input type="text" name="nom" id="Nom" placeholder="Entrez votre nom s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="Prénom">Prénom(s) *</label>
                <input type="text" name="prenom" id="Prénom" placeholder="Entrez votre Prénom(s) s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="Email">EMAIL *</label>
                <input type="email" name="email" id="Email" placeholder="Entrez votre Mail s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="Telephone">Téléphone(s)</label>
                <input type="number" name="telephone" id="Téléphone" placeholder="Entrez votre numéro de téléphone s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="Age">Age</label>
                <input type="number" name="age" id="Age" placeholder="Entrez votre age s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="sexe">Sexe *</label>
                <select name="sexe" id="Sexe" selected="" required>
                <option value="Masculin">Masculin</option>
                <option value="Feminin">Feminin</option>
                <option value="Autre">Autre</option>
                </select>
                </div>
                 <div class="input">
                <label for="marque">Marque *</label>
                <select name="marque" id="Marque" selected="" required>
                <option value="">Choisir une marque</option>
                <option value="apple">Apple</option>
                <option value="samsung">Samsung</option>
                <option value="xiaomi">Xiaomi</option>
                <option value="tecno">Tecno</option>
                <option value="infinix">Infinix</option>
                </select>
                </div>
                 <div class="input">
                <label for="date">Date de Livraison *</label>
                <input type="date" name="date" min="<?= date('Y-m-d') ?>" required>
                </div>
                 <div class="input">
                <label for="address">Address</label>
                <input type="address" name="address" id="Address" placeholder="Entrez votre address s'il vous plait" required/>
                </div>
                 <div class="input">
                <label for="Commentaire">Dites nous votre opinion sur notre marque</label>
                <textarea id="Commentaire" name="commentaire" required>

                </textarea>
                </div>
            
            </div>
            <input type="submit" name="submit" value="Valider">
            <button type="submit" name="suivre" formnovalidate>
            Suivre-commande
            </button>
        </form>
        
    </div>
</body>
</html>
