<?php
// Initialisation des variables
$nom = $email = $message = "";
$nomErr = $emailErr = $messageErr = "";
$successMessage = "";
$displayForm = true;

// Traitement du formulaire quand il est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $isValid = true;

    // Validation du nom
    if (empty($_POST["nom"])) {
        $nomErr = "Le nom est requis";
        $isValid = false;
    } else {
        $nom = test_input($_POST["nom"]);
        if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $nom)) {
            $nomErr = "Le nom ne peut contenir que des lettres et des espaces";
            $isValid = false;
        }
    }

    // Validation de l'email
    if (empty($_POST["email"])) {
        $emailErr = "L'email est requis";
        $isValid = false;
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Format d'email invalide";
            $isValid = false;
        }
    }

    // Validation du message
    if (empty($_POST["message"])) {
        $messageErr = "Le message est requis";
        $isValid = false;
    } else {
        $message = test_input($_POST["message"]);
        if (strlen($message) < 10) {
            $messageErr = "Le message doit contenir au moins 10 caractères";
            $isValid = false;
        }
    }

    // Si tout est valide, afficher le message
    if ($isValid) {
        $displayForm = false;
    }
}

// Fonction pour nettoyer les données
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Bannière supérieure -->
    <div class="top-banner">
        <span class="banner-left">Samuel Mwepu Nsenga</span>
        <span class="banner-right">Étudiant en Génie Logiciel</span>
    </div>

    <!-- Navigation principale -->
    <nav class="main-nav">
        <ul>
            <li><a href="index.html">Accueil</a></li>
            <li><a href="competences.html">Compétences</a></li>
            <li><a href="projets.html">Projets</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
        </ul>
    </nav>

    <main class="container">
        <div class="contact-page">
            <div class="contact-image">
                <img src="profil.jpg" alt="Contact">
                <div class="contact-overlay">
                    <h2>Restons en contact</h2>
                    <p>N'hésitez pas à m'écrire</p>
                </div>
            </div>

            <div class="contact-form-box">
                <h1>Me contacter</h1>

                <?php if (!$displayForm): ?>
                    <!-- Message de succès -->
                    <div class="success-message">
                        <h2>✓ Message envoyé avec succès !</h2>
                        <div class="message-details">
                            <p><strong>Nom :</strong> <?php echo $nom; ?></p>
                            <p><strong>Email :</strong> <?php echo $email; ?></p>
                            <p><strong>Message :</strong></p>
                            <div class="message-content">
                                <?php echo nl2br($message); ?>
                            </div>
                        </div>
                        <a href="contact.php" class="new-message-btn">Envoyer un nouveau message</a>
                    </div>
                <?php else: ?>
                    <!-- Formulaire de contact -->
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="contact-form">
                        <div class="form-group">
                            <label for="nom">Nom complet *</label>
                            <input type="text" id="nom" name="nom" value="<?php echo $nom; ?>" placeholder="Votre nom">
                            <span class="error"><?php echo $nomErr; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" value="<?php echo $email; ?>" placeholder="votre@email.com">
                            <span class="error"><?php echo $emailErr; ?></span>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="5" placeholder="Votre message..."><?php echo $message; ?></textarea>
                            <span class="error"><?php echo $messageErr; ?></span>
                        </div>

                        <button type="submit" class="submit-btn">Envoyer le message</button>
                    </form>
                <?php endif; ?>

                <!-- Informations de contact -->
                <div class="contact-details">
                    <p><strong>Email :</strong> samuelmwepu90@gmail.com</p>
                    <p><strong>Téléphone :</strong> +243 821 467 674</p>
                    <p><strong>Adresse :</strong> UNIVERSITE PROTESTANTE DE LUBUMBASHI</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>© samuelmwepu90@gmail.com</p>
    </footer>
</body>
</html>