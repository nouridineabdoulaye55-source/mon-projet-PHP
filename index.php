<?php
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entreprise Commerce Pro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h2>🏢 AB-SITE commerce</h2>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <?php if ($isLoggedIn): ?>
                    <li><a href="profile.php">Mon Profil</a></li>
                    <li><a href="emploi.php">Demande d'Emploi</a></li>
                    <li><a href="logout.php" class="btn-logout">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="login.php">Connexion</a></li>
                    <li><a href="register.php" class="btn-register">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h1>Bienvenue chez Commerce Pro</h1>
            <p class="subtitle">Votre plateforme de gestion commerciale et recrutement</p>

            <?php if ($isLoggedIn): ?>
                <div class="welcome-box">
                    <h2 id="greeting"></h2>
                    <button onclick="saluerUtilisateur()" class="btn-salut">👋 Saluer</button>
                    <p id="salutation" class="salutation-message"></p>
                </div>
            <?php else: ?>
                <div class="cta-buttons">
                    <a href="register.php" class="btn btn-primary">Créer un compte</a>
                    <a href="login.php" class="btn btn-secondary">Se connecter</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="features">
            <div class="feature-card">
                <div class="icon">📝</div>
                <h3>Inscription Facile</h3>
                <p>Créez votre compte en quelques clics</p>
            </div>
            <div class="feature-card">
                <div class="icon">💼</div>
                <h3>Demande d'Emploi</h3>
                <p>Postulez aux offres disponibles</p>
            </div>
            <div class="feature-card">
                <div class="icon">🔒</div>
                <h3>Sécurité Maximale</h3>
                <p>Vos données sont protégées</p>
            </div>
        </div>
    </div>

    <script>
        const userName = <?php echo json_encode($userName); ?>;

        function saluerUtilisateur() {
            const messages = [
                `Bonjour ${userName} ! 👋 Ravi de vous voir !`,
                `Salut ${userName} ! 🌟 Passez une excellente journée !`,
                `Hello ${userName} ! 😊 Comment allez-vous ?`,
                `Coucou ${userName} ! 🎉 Bienvenue sur votre espace !`
            ];
            const randomMessage = messages[Math.floor(Math.random() * messages.length)];
            document.getElementById('salutation').textContent = randomMessage;
            document.getElementById('salutation').style.display = 'block';
        }

        if (userName) {
            document.getElementById('greeting').textContent = `Bonjour, ${userName} !`;
        }
    </script>
</body>

</html>