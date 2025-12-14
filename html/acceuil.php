

<?php
require_once '../config/Database.php';
require_once '../models/Articles.php';

$database = new Database();
$db = $database->connect();

$articleModel = new Articles($db);
$nouveautes = $articleModel->getLatest(4);



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/acceuil.css">
    <link rel="stylesheet" href="../css/nouveaute.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Asap:ital,wght@0,100..900;1,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Mulish:ital,wght@0,200..1000;1,200..1000&family=Pacifico&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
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
                    <li><a href="/nouveaute.php">Nouveautes</a></li>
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
        <section class="nouveautes">
            <h2> Nouveautés</h2>

            <div class="container">
                <div class="articles-grid">
                <?php while($row = $nouveautes->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="article-card">

                        <div class="article-image">
                            <?php if(!empty($row['image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="Article">

                            <?php endif; ?>
                        </div>

                        <div class="article-content">
                            <h3><?php echo htmlspecialchars($row['titre']); ?></h3>

                            <p class="price">
                                <?php echo number_format($row['prix'], 0, ',', ' '); ?> FCFA
                            </p>

                            <button class="btn-add"> Ajouter au panier</button>
                        </div>

                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </section>

        <section class="tendances">
            <h2>Les articles les plus aimees</h2>
            <div class="container">
                
                    <div class="articles-grid">
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                    <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.57_6ec892eb.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Robe Veste</h3>

                                    <p class="price">
                                         25000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                    
                    
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                    <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.57_cef9e9ef.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Robe Longue</h3>

                                    <p class="price">
                                        10000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                   
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                        <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.58_82927472.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Tailleur</h3>

                                    <p class="price">
                                         15000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                  
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                        <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.58_8d84fb7a.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Body Sweet</h3>

                                    <p class="price">
                                        5000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                    
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                        <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.58_a1f1aa44.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Chemise</h3>

                                    <p class="price">
                                        5000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                    
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                        <img src="../uploads/WhatsApp Image 2025-11-28 à 20.57.11_a9f9f5b5.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Longue manche</h3>

                                    <p class="price">
                                         5000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                    
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                        <img src="../uploads/WhatsApp Image 2025-08-28 à 16.47.58_9231fbcb.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Chemise rose</h3>

                                    <p class="price">
                                         5000 FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                   
                        
                        <div class="article-card">

                                <div class="article-image">
                                    
                                    <img src="../uploads/WhatsApp Image 2025-11-28 à 20.57.11_47ec16bb.jpg" alt="Article">

                                    
                                </div>

                                <div class="article-content">
                                    <h3>Body Sweet</h3>

                                    <p class="price">
                                       5000  FCFA
                                    </p>

                                    <button class="btn-add"> Ajouter au panier</button>
                                </div>

                        </div>
                        
                    </div>
                

            </div>
        </section>
        <section class="collection">
            <h2>Nos Collections</h2>
            <div class="container">
               <div class="collections">
                    <div class="collection1">
                        <h3>Hauts</h3>
                    </div>
                    <div class="collection2">
                        <h3>Robes</h3>
                    </div>
                    <div class="collection3">
                        <h3>Accessoires</h3>
                    </div>
               </div>
            </div>

        </section>
         <section class="testimonials">
            <h2 class="title">Elles témoignent</h2>
            <div class="container">
                <div class="testimonial-cards">
                    <div class="test-card">
                        <p>"J’adore cette boutique ! Les vêtements sont magnifiques et de super qualité."</p>
                        <span>- Awa</span>
                    </div>
                    <div class="test-card">
                        <p>"Livraison rapide, je suis vraiment satisfaite de ma robe."</p>
                        <span>- Mariama</span>
                    </div>
                    <div class="test-card">
                        <p>"Les ensembles sont juste 🔥🔥🔥 je recommande à 100%."</p>
                        <span>- Dior</span>
                    </div>
                </div>
                
            </div>
        
        </section>
        <section class="newsletter">
            <div class="container">
                <h2>Abonnez-vous à la Newsletter</h2>
                <p>Recevez nos promos exclusives et nouveautés en avant-première.</p>
                <form>
                    <input type="email" placeholder="Votre email">
                    <button>S'abonner</button>
                </form>
            </div>
        </section>

    </main>
      <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="logo">
                    <img src="../uploads/CHIC BY DIEYNA (1).png" alt="">
                    <p>Votre boutique en ligne spécialisée dans la mode féminine.</p></p>
                </div>
                <div>
                    <h4>Liens utiles</h4>
                    <a href="#">Acceuil</a><br>
                    <a href="#">Nouveautes</a><br>
                    <a href="#">Categorie</a><br>
                    <a href="#">Boutique</a><br>
                    <a href="#">Contact</a><br>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p>Email : contact@CHICBYDIEYNA.com</p>
                    <p>WhatsApp : +221 xx xxx xx xx</p>
                </div>
            </div>
            <p class="copy">© 2025 CHIC BY DIEYNA • Tous droits réservés.</p>
        </div>
    </footer>

    
    
</body>
</html>
