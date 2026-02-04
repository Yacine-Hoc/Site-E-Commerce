<?php
session_start();
include_once '../../config/database.php';
include_once '../../models/Produit.php';

// 1. On récupère l'ID depuis l'URL (ex: show.php?id=12)
$id = isset($_GET['id']) ? $_GET['id'] : die('ERREUR : ID manquant.');

// 2. On va chercher les infos
$database = new Database();
$db = $database->getConnection();
$produitModel = new Produit($db);
$produit = $produitModel->lireUn($id);

// Si le produit n'existe pas
if(!$produit){
    die('Produit introuvable.');
}

include '../templates/header.php';
?>

<div class="container mt-5">
    <a href="index.php" class="btn btn-outline-secondary mb-4">← Retour au catalogue</a>

    <div class="row">
        <div class="col-md-5">
            <?php 
                $img_src = !empty($produit['image']) ? "../../public/images/produits/".$produit['image'] : "https://via.placeholder.com/400x550?text=Image+Manquante";
            ?>
            <img src="<?= $img_src ?>" class="img-fluid rounded shadow" alt="<?= $produit['nom'] ?>">
        </div>

        <div class="col-md-7">
            <h5 class="text-uppercase text-muted"><?= $produit['categorie_nom'] ?></h5>
            <h1 class="display-5 fw-bold"><?= $produit['nom'] ?></h1>
            
            <h3 class="text-success my-3"><?= number_format($produit['prix'], 2) ?> €</h3>

            <p class="lead"><?= $produit['description'] ?></p>
            
            <hr>

            <div class="d-flex align-items-center">
                <?php if($produit['stock'] > 0): ?>
                    <span class="badge bg-success me-3">En stock (<?= $produit['stock'] ?>)</span>
                    
                    <form class="d-flex">
                        <input type="number" class="form-control me-2" value="1" min="1" max="<?= $produit['stock'] ?>" style="width: 80px;">
                        <button type="button" class="btn btn-primary">Ajouter au panier</button>
                    </form>

                <?php else: ?>
                    <span class="badge bg-danger">Rupture de stock</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>