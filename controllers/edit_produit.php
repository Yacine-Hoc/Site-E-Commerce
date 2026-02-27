<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Accès interdit.");
}
include_once '../../config/database.php';
include_once '../../models/Produit.php';

$database = new Database();
$db = $database->getConnection();
$produitModel = new Produit($db);

// On récupère l'ID du produit à modifier
$id = isset($_GET['id']) ? $_GET['id'] : die('ID manquant');
$produit = $produitModel->lireUn($id); // On récupère les infos actuelles

include '../templates/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-primary">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Modifier : <?= $produit['nom'] ?></h3>
                </div>
                <div class="card-body">

                    <form action="../../controllers/AdminController.php?action=edit" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $produit['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nom de la carte</label>
                            <input type="text" class="form-control" name="nom" value="<?= $produit['nom'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catégorie</label>
                            <select class="form-select" name="categorie_id" required>
                                <option value="3" <?= $produit['categorie_nom'] == 'Zénith Suprême' ? 'selected' : '' ?>>Zénith Suprême</option>
                                <option value="4" <?= $produit['categorie_nom'] == 'Flamme Blanc / Foudre Noire' ? 'selected' : '' ?>>Flamme Blanc / Foudre Noire</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix (€)</label>
                                <input type="number" step="0.01" class="form-control" name="prix" value="<?= $produit['prix'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" value="<?= $produit['stock'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?= $produit['description'] ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Changer l'image (Laisser vide pour garder l'actuelle)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Enregistrer les modifications</button>
                    </form>

                </div>
            </div>
            <div class="text-center mt-3">
                <a href="dashboard.php" class="text-muted">Annuler et retour au dashboard</a>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>