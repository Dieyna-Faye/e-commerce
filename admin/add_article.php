<?php
require_once '../config/Database.php';
require_once '../models/Articles.php';
require_once '../utils/Session.php';

Session::start();
Session::requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $database = new Database();
    $db = $database->connect();
    $article = new Articles($db);

    $article->titre = $_POST['titre'];
    $article->prix = $_POST['prix'];
    $article->categorie = $_POST['categorie'];
    $article->date_publication = date('Y-m-d H:i:s');

    $categoriesAutorisees = ['robes', 'hauts', 'accessoires'];
    if (!in_array($article->categorie, $categoriesAutorisees)) {
        $error = 'Catégorie invalide';
    }

    
    if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $article->uploadImage($_FILES['image']);
        if ($image) {
            $article->image = $image;
        } else {
            $error = "Erreur lors de l'upload de l'image";
        }
    } else {
        $article->image = null;
    }

    
    if (empty($error) && $article->create()) {
        header('Location: dasbord.php');
        exit();
    } elseif (empty($error)) {
        $error = "Erreur lors de la création de l'article";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un article</title>
    <link rel="stylesheet" href="add_article.css">
</head>
<body>

<header>
    <h1>➕ Ajouter un article</h1>
</header>

<div class="container">

    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" name="titre" id="titre" required>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie *</label>
            <select name="categorie" id="categorie" required>
                <option value="">-- Sélectionner --</option>
                <option value="robes">👗 Robes</option>
                <option value="hauts">👚 Hauts</option>
                <option value="accessoires">👜 Accessoires</option>
            </select>
        </div>

       <div class="form-group">
            <label for="prix">Prix (FCFA) *</label>
            <input type="number" step="0.01" name="prix" id="prix" required>
        </div>


        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <div class="btn-container">
            <button type="submit" class="btn btn-primary">Publier</button>
            <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
        </div>

    </form>
</div>

</body>
</html>

