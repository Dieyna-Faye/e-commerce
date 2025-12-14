<?php
require_once 'config/Database.php';
require_once 'models/User.php';
require_once 'utils/Session.php';

Session::start();

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->connect();
    $user = new User($db);
    
    if($user->login($_POST['username'], $_POST['password'])) {
        Session::set('user_id', $user->id);
        Session::set('username', $user->username);
        Session::set('role', $user->role);
        
        if($user->isAdmin()) {
            header('Location: admin/dasbord.php');
        } else {
            header('Location: index.php');
        }
        exit();
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <h2>🔐 Connexion</h2>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Se connecter</button>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>