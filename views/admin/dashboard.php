<?php
session_start();
// Vérification Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include_once '../../config/database.php';
include_once '../../models/Produit.php';

$database = new Database();
$db = $database->getConnection();
$produit = new Produit($db);
$stmt = $produit->lireTout(); // On récupère toutes les cartes

include '../templates/header.php';
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion du Stock (Back-Office)</h1>
        <a href="add_produit.php" class="btn btn-warning">
            + Ajouter une carte
        </a>
    </div>

    <?php 
    if(isset($_SESSION['success'])){
        echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
        unset($_SESSION['success']);
    }
    ?>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Extension</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td>
                            <?php 
                                $img = !empty($row['image']) ? "../../public/images/produits/".$row['image'] : "https://via.placeholder.com/50"; 
                            ?>
                            <img src="<?= $img ?>" alt="img" width="50" height="70" style="object-fit:contain;">
                        </td>
                        <td class="fw-bold"><?= $row['nom'] ?></td>
                        <td><span class="badge bg-info text-dark"><?= $row['categorie_nom'] ?></span></td>
                        <td><?= $row['prix'] ?> €</td>
                        <td>
                            <?php if($row['stock'] < 5): ?>
                                <span class="badge bg-danger"><?= $row['stock'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-success"><?= $row['stock'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_produit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-2">Modifier</a>
                            
                            <a href="../../controllers/AdminController.php?action=delete&id=<?= $row['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette carte ?');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../templates/footer.php'; ?>