<?php
require_once '../config/Database.php';
require_once '../models/Articles.php';
require_once '../utils/Session.php';

Session::start();
Session::requireAdmin();

if(!isset($_GET['id'])) {
    header('Location: dasbord.php');
    exit();
}

$database = new Database();
$db = $database->connect();
$article = new Articles($db);

if(!$article->getById($_GET['id'])) {
    header('Location: dasbord.php');
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {

  
    $article->id = $_GET['id'];

    $article->titre = $_POST['titre'];
    $article->prix = $_POST['prix'];
    $article->categorie = $_POST['categorie'];

    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $image = $article->uploadImage($_FILES['image']);
        if($image) {
            $article->image = $image;
        } else {
            $error = "Erreur lors de l'upload de l'image";
        }
    }

    if(empty($error) && $article->update()) {
        header('Location: dasbord.php');
        exit();
    } else {
        $error = "Erreur lors de la modification de l'article";
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>✏️ Modifier un article</title>
    <link rel="stylesheet" href="edit.css">
</head>
<body>
<header>
    <h1>✏️ Modifier un article</h1>
</header>

<div class="container">
    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="titre">Titre *</label>
            <input type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($article->titre); ?>" required>
        </div>

        <div class="form-group">
            <label for="prix">Prix (FCFA) *</label>
            <input type="number" id="prix" name="prix" step="0.01" min="0" value="<?php echo htmlspecialchars($article->prix); ?>" required>
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie *</label>
            <select id="categorie" name="categorie" required>
                <option value="robes" <?php echo ($article->categorie === 'robes') ? 'selected' : ''; ?>>👗 Robes</option>
                <option value="hauts" <?php echo ($article->categorie === 'hauts') ? 'selected' : ''; ?>>👚 Hauts</option>
                <option value="accessoires" <?php echo ($article->categorie === 'accessoires') ? 'selected' : ''; ?>>👜 Accessoires</option>
            </select>
        </div>

        <div class="form-group">
            <label for="image">Nouvelle image (optionnel)</label>
            <?php if($article->image): ?>
                <img src="../uploads/<?php echo htmlspecialchars($article->image); ?>" alt="Image actuelle" class="current-image">
                <p style="color:#666;">Image actuelle</p>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
            <small style="color:#666;">Laissez vide pour conserver l'image actuelle</small>
        </div>

        <div class="btn-container">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
