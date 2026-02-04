<?php
session_start();
// 1. Inclusion des fichiers nécessaires
include_once '../../config/database.php';
include_once '../../models/Produit.php';

// 2. Connexion à la Base de Données
$database = new Database();
$db = $database->getConnection();

// 3. Préparation du modèle
$produit = new Produit($db);

// 4. Est-ce qu'on a demandé une catégorie précise ? (Filtre)
$categorie_id = isset($_GET['categorie_id']) ? $_GET['categorie_id'] : null;

if($categorie_id){
    // Si oui, on ne charge que cette catégorie
    $stmt = $produit->lireParCategorie($categorie_id);
    $titre_page = "Catégorie sélectionnée";
} else {
    // Sinon, on charge tout
    $stmt = $produit->lireTout();
    $titre_page = "Toutes les cartes";
}

// On inclut le header (Attention au chemin ../../)
include '../templates/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="list-group">
                <a href="index.php" class="list-group-item list-group-item-action active">Tous les produits</a>
                <div class="list-group-item bg-light fw-bold">Épée et Bouclier</div>
                <a href="index.php?categorie_id=3" class="list-group-item list-group-item-action ps-4">Zénith Suprême</a>
                <div class="list-group-item bg-light fw-bold">Écarlate et Violet</div>
                <a href="index.php?categorie_id=4" class="list-group-item list-group-item-action ps-4">Flamme Blanc / Foudre Noire</a>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4 text-primary"><?= $titre_page ?></h2>
            
            <div class="row">
                <?php
                // On vérifie s'il y a des produits
                if($stmt->rowCount() > 0){
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        extract($row);
                        // $nom, $prix, $description... sont maintenant disponibles directement
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <?php 
                                    $img_src = !empty($image) ? "../../public/images/".$image : "https://via.placeholder.com/300x400?text=Pas+d'image";
                                ?>
                                <img src="<?= $img_src ?>" class="card-img-top p-3" alt="<?= $nom ?>" style="height: 300px; object-fit: contain;">
                                
                                <div class="card-body">
                                    <div class="badge bg-info text-dark mb-2"><?= $categorie_nom ?></div>
                                    <h5 class="card-title"><?= $nom ?></h5>
                                    <p class="card-text text-muted" style="font-size: 0.9rem;">
                                        <?= substr($description, 0, 50) ?>...
                                    </p>
                                    <h4 class="text-success fw-bold"><?= number_format($prix, 2) ?> €</h4>
                                </div>
                                <div class="card-footer bg-white border-top-0 d-grid">
                                    <a href="show.php?id=<?= $id ?>" class="btn btn-outline-primary">Voir détails</a>
                                    <button class="btn btn-warning mt-2">Ajouter au panier</button>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='alert alert-warning'>Aucun produit trouvé dans cette catégorie.</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>