<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokémon Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Un petit ajustement pour que le site soit joli */
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .container { flex: 1; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand text-warning fw-bold" href="/pokemon_shop/index.php">Pokémon Shop</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        
        <li class="nav-item">
          <a class="nav-link" href="/pokemon_shop/views/produits/index.php">Catalogue</a>
        </li>

        <li class="nav-item">
          <a class="nav-link position-relative" href="/pokemon_shop/views/panier/index.php">
            🛒 Panier
            <?php 
              $nb_articles = 0;
              if(isset($_SESSION['panier'])) {
                  $nb_articles = array_sum($_SESSION['panier']);
              }
              if($nb_articles > 0): 
            ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $nb_articles ?>
                </span>
            <?php endif; ?>
          </a>
        </li>

        <li class="nav-item mx-2 text-secondary d-none d-lg-block">|</li>

        <?php if(isset($_SESSION['user_id'])): ?>
            
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link btn btn-warning text-dark fw-bold btn-sm mx-2 px-3" href="/pokemon_shop/views/admin/dashboard.php">
                        ⚙️ Admin
                    </a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <span class="nav-link text-light">Bonjour <strong><?= htmlspecialchars($_SESSION['user_nom']) ?></strong></span>
            </li>

            <li class="nav-item">
                <a class="nav-link btn btn-outline-danger btn-sm text-white ms-2" href="/pokemon_shop/controllers/UserController.php?action=logout">
                    Déconnexion
                </a>
            </li>

        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link" href="/pokemon_shop/views/users/register.php">Inscription</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-outline-light btn-sm ms-2" href="/pokemon_shop/views/users/login.php">Connexion</a>
            </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>

<div class="container">