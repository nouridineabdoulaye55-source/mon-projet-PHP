<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$errors = [];
$ageStatus = '';
$age = null;
$ageMessage = '';

// Vérifier l'âge si une date est soumise (même en GET pour affichage)
if (!empty($_POST['date_naissance']) || !empty($_GET['date_naissance'])) {
    $dateNaissance = !empty($_POST['date_naissance']) ? $_POST['date_naissance'] : $_GET['date_naissance'];

    $birthDate = new DateTime($dateNaissance);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;

    if ($age < 18) {
        $ageStatus = "mineur";
        $ageMessage = "⚠️ Vous avez {$age} ans - Vous êtes MINEUR";
    } else {
        $ageStatus = "majeur";
        $ageMessage = "✅ Vous avez {$age} ans - Vous êtes MAJEUR";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $poste = trim($_POST['poste'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';
    $experience = trim($_POST['experience'] ?? '');
    $motivation = trim($_POST['motivation'] ?? '');

    if (empty($poste)) {
        $errors[] = "Le poste souhaité est requis";
    }
    if (empty($date_naissance)) {
        $errors[] = "La date de naissance est requise";
    }
    if (empty($motivation)) {
        $errors[] = "La lettre de motivation est requise";
    }

    // Vérifier que l'utilisateur est majeur
    if ($ageStatus === 'mineur') {
        $errors[] = "Vous devez être majeur (18 ans ou plus) pour postuler";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO demande_emploi (user_id, poste, date_naissance, age, statut_age, experience, motivation, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");

        if ($stmt->execute([$_SESSION['user_id'], $poste, $date_naissance, $age, $ageStatus, $experience, $motivation])) {
            $success = "Votre demande d'emploi a été soumise avec succès ! Vous avez {$age} ans et vous êtes {$ageStatus}.";
        } else {
            $errors[] = "Erreur lors de la soumission";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande d'Emploi - Commerce Pro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h2>🏢 Commerce Pro</h2>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Accueil</a></li>
                <li><a href="profile.php">Mon Profil</a></li>
                <li><a href="emploi.php">Demande d'Emploi</a></li>
                <li><a href="logout.php" class="btn-logout">Déconnexion</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="form-container emploi-container">
            <h2>💼 Soumettre une demande d'emploi</h2>
            <p class="subtitle">Remplissez le formulaire ci-dessous pour postuler</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p>❌ <?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <p>✅ <?php echo htmlspecialchars($success); ?></p>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="emploi-form" id="emploiForm">
                <div class="form-group">
                    <label for="poste">Poste souhaité *</label>
                    <input type="text" id="poste" name="poste" required
                        placeholder="Ex: Vendeur, Caissier, Gestionnaire..."
                        value="<?php echo htmlspecialchars($_POST['poste'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="date_naissance">Date de naissance *</label>
                    <input type="date" id="date_naissance" name="date_naissance" required
                        max="<?php echo date('Y-m-d'); ?>"
                        value="<?php echo htmlspecialchars($_POST['date_naissance'] ?? $_GET['date_naissance'] ?? ''); ?>"
                        onchange="this.form.submit();">

                    <?php if ($ageMessage): ?>
                        <div class="age-display <?php echo $ageStatus === 'mineur' ? 'age-error' : 'age-success'; ?>">
                            <?php echo $ageMessage; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="experience">Expérience professionnelle</label>
                    <textarea id="experience" name="experience" rows="4"
                        placeholder="Décrivez votre expérience pertinente..."><?php echo htmlspecialchars($_POST['experience'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="motivation">Lettre de motivation *</label>
                    <textarea id="motivation" name="motivation" rows="6" required
                        placeholder="Expliquez pourquoi vous souhaitez rejoindre notre entreprise..."><?php echo htmlspecialchars($_POST['motivation'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Soumettre ma candidature</button>
            </form>
        </div>
    </div>
</body>

</html>