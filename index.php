
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boutique en ligne</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        
        header {
            background: #333;
            color: #fff;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        nav a {
            color: #fff;
            text-decoration: none;
            margin-left: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        nav a:hover { background: #555; }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .article-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .article-content {
            padding: 1rem;
        }
        
        .article-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .article-text {
            color: #666;
            margin-bottom: 0.5rem;
        }
        
        .article-date {
            color: #999;
            font-size: 0.9rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <header>
        <h1>🛍️ Boutique en ligne</h1>
        <nav>
            <!-- <a href="index.php">Accueil</a>
            <?php if(Session::isAdmin()): ?>
                <a href="admin/dashboard.php">Administration</a>
                <a href="logout.php">Déconnexion</a>
            <?php elseif(Session::isLoggedIn()): ?>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </header> -->

    <div class="container">
        <h2>Nos Articles</h2>
        <div class="articles-grid">
            <?php while($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="article-card">
                    <?php if($row['image']): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" 
                             alt="<?php echo htmlspecialchars($row['titre']); ?>" 
                             class="article-image">
                    <?php else: ?>
                        <div class="article-image" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                            <span style="color: #999;">Pas d'image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="article-content">
                        <h3 class="article-title"><?php echo htmlspecialchars($row['titre']); ?></h3>
                        <p class="article-text"><?php echo substr(htmlspecialchars($row['contenu']), 0, 150); ?>...</p>
                        <p class="article-date">
                            📅 <?php echo date('d/m/Y', strtotime($row['date_publication'])); ?>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>