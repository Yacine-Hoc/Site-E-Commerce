<?php
session_start();

// 1. On s'assure que le panier existe dans la session
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

// 2. On vérifie quelle action est demandée
if (isset($_POST['action'])) {
    
    // Action : Ajouter un produit
    if ($_POST['action'] === 'add' && isset($_POST['id_produit'])) {
        
        $id_produit = $_POST['id_produit'];
        $quantite = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

        // Si la carte est déjà dans le panier, on additionne la quantité
        if (isset($_SESSION['panier'][$id_produit])) {
            $_SESSION['panier'][$id_produit] += $quantite;
        } else {
            // Sinon, on l'ajoute au tableau
            $_SESSION['panier'][$id_produit] = $quantite;
        }

        // On redirige l'utilisateur vers le catalogue après l'ajout
        header('Location: ../views/produits/index.php?message=ajoute');
        exit;
    }
    // Action : Vider tout le panier
    if ($_POST['action'] === 'clear') {
        $_SESSION['panier'] = [];
        header('Location: ../views/panier/index.php');
        exit;
    }
    // Tu pourras ajouter d'autres actions ici plus tard (comme 'remove' ou 'clear')
}

// Si on accède à cette page par erreur sans action, on redirige vers l'accueil
header('Location: ../index.php');
exit;
?>