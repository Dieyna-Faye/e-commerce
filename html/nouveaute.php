





<?php
require_once '../config/Database.php';
require_once '../models/Articles.php';

 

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
    <link rel="stylesheet" href="../css/acceuil.css">
    <link rel="stylesheet" href="../css/nouveaute.css">

</head>
<body>
     <!-- <section class="promo-banner">
        <p>🎀 Livraison Gratuite dès 50.000 CFA • Retour sous 7 jours • Nouveaux arrivages chaque semaine 🎀</p>
    </section> -->
   
    <header class="header">
        <div class="container">
            <div class="div-header">
            <div class="logo">
                <img src="../uploads/CHIC BY DIEYNA (1).png" alt="">

            </div>
            <div class="menu">
                <ul>
                    <li><a href="acceuil.php">Acceuil</a></li>
                    <li><a href="nouveaute.php">Nouveautes</a></li>
                    <li><a href="Categorie.php">Categorie</a></li>
                    <li><a href="">Boutique</a></li>
                    <li><a href="">Contact</a></li>
                </ul>

            </div>
            <div class="icone">
                <a href="">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.5416 17.5417L22.4166 22.4167" stroke="#141B34" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M20.25 10.5C20.25 5.11522 15.8848 0.75 10.5 0.75C5.11522 0.75 0.75 5.11522 0.75 10.5C0.75 15.8848 5.11522 20.25 10.5 20.25C15.8848 20.25 20.25 15.8848 20.25 10.5Z" stroke="#141B34" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>

                </a>
                <a href="../login.php">
                    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="13" cy="13" r="10.8333" stroke="#141B34" stroke-width="1.5"/>
                    <path d="M8.125 18.4166C10.651 15.771 15.3218 15.6464 17.875 18.4166M15.703 10.2916C15.703 11.7874 14.4887 13 12.9908 13C11.4929 13 10.2786 11.7874 10.2786 10.2916C10.2786 8.79588 11.4929 7.58331 12.9908 7.58331C14.4887 7.58331 15.703 8.79588 15.703 10.2916Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>

                </a>
                <a href=""><svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8.66663 17.3333L18.1134 16.5461C21.0692 16.2998 21.7328 15.6542 22.0604 12.7063L22.75 6.5" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M6.5 6.5H7.58333M23.8333 6.5H21.6667" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M11.3912 2.58549C12.5532 1.89249 13.5675 2.17176 14.1767 2.61661C14.4266 2.799 14.5515 2.8902 14.625 2.8902C14.6985 2.8902 14.8234 2.799 15.0732 2.61661C15.6825 2.17176 16.6967 1.89249 17.8587 2.58549C19.3838 3.49498 19.7289 6.49541 16.2112 9.02677C15.5411 9.50892 15.2061 9.74999 14.625 9.74999C14.0438 9.74999 13.7088 9.50892 13.0388 9.02677C9.52104 6.49541 9.86612 3.49498 11.3912 2.58549Z" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="6.50004" cy="21.6667" r="2.16667" stroke="#141B34" stroke-width="1.5"/>
                    <circle cx="18.4167" cy="21.6667" r="2.16667" stroke="#141B34" stroke-width="1.5"/>
                    <path d="M8.66667 21.6667L16.25 21.6667" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M2.16663 2.16666H3.21313C4.23653 2.16666 5.12861 2.8433 5.37682 3.80783L8.60002 16.3328C8.76291 16.9658 8.62351 17.6364 8.22055 18.1583L7.18477 19.5" stroke="#141B34" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </a>

            </div>
        </div>
        </div>
    </header>

    
    <main class="main">
        <div class="jumbo">
            <div class="container">
                <div class="cataloge">
                    <h1>Découvrez l’art de vous démarquer</h1>
                    <p>Des vêtements qui allient confort, confiance et raffinement, parce que votre style mérite d’être aussi unique que vous</p>

            </div>
            </div>
        </div>
         <h2>Nouveautes</h2>
        <div class="container">
                <div class="articles-grid">
                    <?php while($row = $articles->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="article-card">

                        <div class="article-image">
                            <?php if(!empty($row['image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Article">
                            <?php else: ?>
                                <div class="no-image">Pas d'image</div>
                            <?php endif; ?>
                        </div>

                        <div class="article-content">
                            <h3><?php echo htmlspecialchars($row['titre']); ?></h3>

                            <p class="price">
                                <?php echo number_format($row['prix'], 0, ',', ' '); ?> FCFA
                            </p>

                            

                            <button class="btn-add">
                                Ajouter au Panier
                            </button>
                        </div>

                    </div>
                <?php endwhile; ?>
            </div>

        </div>



        
    </main>
    
</body>
</html>