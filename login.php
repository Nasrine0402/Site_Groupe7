<!DOCTYPE html>
<html lang="en">
<?php
     ini_set('pcre.jit', '0');
     require_once __DIR__ . "/connexbdd.php";

// Vérification connexion
if (!isset($bdd)) {
    die("Connexion BD non établie");
}
	//démarage de la session
session_start();
	if(isset($_POST['login']))
	{
		if (!empty($_POST['email']) and !empty($_POST['mot_de_pass']))
		{
			$email=htmlspecialchars($_POST['email']);
			$mot_de_pass=htmlspecialchars($_POST['mot_de_pass']);

            $requete = $bdd->prepare("SELECT * FROM connexion WHERE email = ?");
            $requete->execute(array($email));
            $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
            
            if($utilisateur && $utilisateur['passwords'] === $mot_de_pass) {
                $_SESSION['admin_id'] = $utilisateur['id'];
                $_SESSION['admin_email'] = $utilisateur['email'];
                $_SESSION['admin_role'] = $utilisateur['role'];
                
                header("Location: page-admin.php");
                exit();
            } else {
                $_SESSION['sms'] = "Email ou mot de passe incorrect.";
            }
        }else {
			$_SESSION['sms']= "Veuillez remplir tous les champs.";
		}
		header("Location: ".$_SERVER['PHP_SELF']);
    	exit();

	}
	
 ?>


<style>
/* Reset rapide */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Corps de la page */
body {
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Conteneur principal */
.divInscription {
    background-color: #ffffff;
    padding: 40px 50px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    width: 350px;
}

/* Titre */
.divSalutation h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

/* Formulaire */
.FormInscription table {
    width: 100%;
}

.td {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.td label {
    margin-bottom: 8px;
    font-weight: bold;
    color: #555;
}

.td input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.td input:focus {
    border-color: #667eea;
    outline: none;
}

/* Bouton connexion */
#btnInscription {
    width: 100%;
    padding: 12px;
    background-color: #667eea;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 10px;
}

#btnInscription:hover {
    background-color: #5563d6;
}

/* Message */
.message {
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
    background-color: #f8d7da; /* rouge clair pour erreur */
    color: #721c24;
    font-weight: bold;
    text-align: center;
}

/* Centrer le message */
#message {
    margin-bottom: 20px;
}
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <content>
		<div class="divSalutation">
			<h1>Connexion</h1>
		</div>
		<div class="divInscription">
			<div style="text-align:center;font-size:30px;">
				<?php
                if(isset($_SESSION['sms'])) {
                echo '<div id="message" class="message">'.$_SESSION['sms'].'</div>';
                unset($_SESSION['sms']);
                }
               ?>
			</div>
			<form method="POST" action="" class="FormInscription">
				<table>
					<tbody>
						<tr>
							<td class="td">
								<label>Votre Address e-mail*</label><br>
								<input type="e-mail" name="email" required="">
							</td>

						</tr>
						<tr>
							<td class="td">
								<label>Votre Mot de pass*</label><br>
								<input type="password" name="mot_de_pass" required="">
							</td>
						</tr>
						<tr>
							
							<td class="td">
								<input type="submit" name="login" value="Connexion" id="btnInscription">
								
							</td>
						</tr>
					</tbody>
				</table>
			</form>
			
		</div>
	</content>

</body>
</html>
