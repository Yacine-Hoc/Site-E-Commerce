<?php
session_start();
// Vérification Admin simplifiée (pour l'affichage)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Accès interdit.");
}
include '../templates/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-warning">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">Ajouter une carte au catalogue</h3>
                </div>
                <div class="card-body">

                    <form action="../../controllers/AdminController.php?action=add" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label">Nom de la carte</label>
                            <input type="text" class="form-control" name="nom" required placeholder="Ex: Dracaufeu VMAX">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catégorie / Extension</label>
                            <select class="form-select" name="categorie_id" required>
                                <optgroup label="Épée et Bouclier">
                                    <option value="3">Zénith Suprême</option>
                                </optgroup>
                                <optgroup label="Écarlate et Violet">
                                    <option value="4">Flamme Blanc / Foudre Noire</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix (€)</label>
                                <input type="number" step="0.01" class="form-control" name="prix" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" value="1" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Image de la carte</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-warning w-100">Ajouter le produit</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>