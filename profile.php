<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM agent WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name)) {
        $errors[] = "Le nom est requis";
    }
    if (empty($adresse)) {
        $errors[] = "L'adresse est requise";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE agent SET name = ?, adresse = ?, message = ? WHERE id = ?");
        if ($stmt->execute([$name, $adresse, $message, $_SESSION['user_id']])) {
            $_SESSION['user_name'] = $name;
            $success = "Profil mis à jour avec succès !";
            $user['name'] = $name;
            $user['adresse'] = $adresse;
            $user['message'] = $message;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Commerce Pro</title>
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
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                </div>
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>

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

            <form method="POST" action="" class="profile-form">
                <div class="form-group">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name" required
                        value="<?php echo htmlspecialchars($user['name']); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email (non modifiable)</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="adresse">Adresse</label>
                    <textarea id="adresse" name="adresse" rows="3" required><?php echo htmlspecialchars($user['adresse']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="message">Message / Bio</label>
                    <textarea id="message" name="message" rows="4" placeholder="Parlez-nous de vous..."><?php echo htmlspecialchars($user['message'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Mettre à jour le profil</button>
            </form>

            <div class="profile-info">
                <h3>Informations du compte</h3>
                <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                <p><strong>Membre depuis:</strong> <?php echo date('d/m/Y', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
    </div>
</body>

</html>