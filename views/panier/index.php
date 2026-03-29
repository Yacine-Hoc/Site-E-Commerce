<?php
session_start();

// 1. Inclusion des fichiers nécessaires
include_once '../../config/database.php';

// 2. Connexion à la Base de Données
$database = new Database();
$db = $database->getConnection();

// On inclut le header
include '../templates/header.php';

// On récupère le panier depuis la session (s'il n'existe pas, on crée un tableau vide)
$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
$total_general = 0;
?>

<div class="container mt-5">
    <h2 class="mb-4 text-primary">Mon Panier</h2>

    <?php if (empty($panier)): ?>
        <div class="alert alert-info">
            Votre panier est vide. 
            <a href="../produits/index.php" class="alert-link">Retourner au catalogue</a> pour attraper des cartes !
        </div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Carte Pokémon</th>
                        <th class="text-center">Prix Unitaire</th>
                        <th class="text-center">Quantité</th>
                        <th class="text-end">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    <?php 
                    // On prépare la requête pour aller chercher les infos du produit
                    $query = "SELECT nom, prix FROM produits WHERE id = :id";
                    $stmt = $db->prepare($query);

                    // On parcourt chaque élément du panier
                    foreach ($panier as $id_produit => $quantite): 
                        // On exécute la requête pour cet ID précis
                        $stmt->bindParam(':id', $id_produit);
                        $stmt->execute();
                        
                        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                            $sous_total = $row['prix'] * $quantite;
                            $total_general += $sous_total;
                    ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= htmlspecialchars($row['nom']) ?></td>
                                <td class="text-center"><?= number_format($row['prix'], 2) ?> €</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary fs-6"><?= $quantite ?></span>
                                </td>
                                <td class="text-end fw-bold text-success"><?= number_format($sous_total, 2) ?> €</td>
                            </tr>
                    <?php 
                        endif;
                    endforeach; 
                    ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-end fw-bold fs-5">Total à payer :</td>
                        <td class="text-end fw-bold fs-4 text-danger"><?= number_format($total_general, 2) ?> €</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4 mb-5">
            <a href="../produits/index.php" class="btn btn-outline-secondary">← Continuer mes achats</a>
            <button class="btn btn-success btn-lg">Valider ma commande →</button>
        </div>

    <?php endif; ?>
</div>

<?php include '../templates/footer.php'; ?>