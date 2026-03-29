<?php
session_start(); // On récupère la session (pour savoir si on est connecté)

// On définit un chemin pour inclure le header correctement depuis la racine
$path_to_templates = './views/templates/';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pokémon Shop - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">Pokémon Shop</a>
    <div class="collapse navbar-collapse">
      
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="views/produits/index.php">Catalogue</a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link text-info" href="views/panier/index.php">
                🛒 Panier 
                <span class="badge bg-info text-dark">
                    <?= isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0 ?>
                </span>
            </a>
        </li>

        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link text-warning" href="#">Bonjour <?= $_SESSION['user_nom'] ?></a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-danger btn-sm text-white" href="controllers/UserController.php?action=logout">Déconnexion</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="views/users/register.php">Inscription</a></li>
            <li class="nav-item"><a class="nav-link" href="views/users/login.php">Connexion</a></li>
        <?php endif; ?>
      </ul>

    </div>
  </div>
</nav>

<div class="container text-center mt-5">
    <h1 class="display-4">Bienvenue sur Pokémon Shop</h1>
    <p class="lead">Votre boutique de cartes : Épée & Bouclier / Écarlate & Violet</p>
    
    <div class="mt-4">
        <a href="views/produits/index.php" class="btn btn-primary btn-lg">Voir les cartes</a>
    </div>
</div>

</body>
</html>