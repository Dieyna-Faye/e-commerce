
<?php
require_once '../config/Database.php';
require_once '../models/Articles.php';
require_once '../utils/Session.php';

 Session::start();
 Session::requireAdmin();

$database = new Database();
$db = $database->connect();
$article = new Articles($db);
$articles = $article->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="dasbord.css">
</head>
<body>
    <header>
        <h1>📊 Dashboard Admin</h1>
        <nav>
            <a href="../html/acceuil.html">Voir le site</a>
            <a href="../logout.php">Déconnexion</a>
        </nav>
    </header>

    <div class="container">
        <h2>Gestion des Articles</h2>
        <a href="add_article.php" class="btn-add">➕ Ajouter un article</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Titre</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo (int)$row['id']; ?></td>

                        <td>
                            <?php if(!empty($row['image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="article-image-thumb"
                                    alt="Article">
                            <?php else: ?>
                                <span>-</span>
                            <?php endif; ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['titre']); ?></td>
                        <td><?php echo htmlspecialchars($row['prix']); ?> FCFA</td>

                        
                        <td>
                            <?php
                                switch ($row['categorie']) {
                                    case 'robes':
                                        echo '👗 Robes';
                                        break;
                                    case 'hauts':
                                        echo '👚 Hauts';
                                        break;
                                    case 'accessoires':
                                        echo '👜 Accessoires';
                                        break;
                                    default:
                                        echo '-';
                                }
                            ?>
                        </td>

                        <td>
                            <?php echo date('d/m/Y', strtotime($row['date_publication'])); ?>
                        </td>

                        <td class="actions">
                            <a href="edit_article.php?id=<?php echo (int)$row['id']; ?>" class="btn-edit">
                                ✏️ Modifier
                            </a>

                            <a href="delete_article.php?id=<?php echo (int)$row['id']; ?>"
                            class="btn-delete"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                🗑️ Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>

        </table>
    </div>
    
</body>
</html>