<?php
// controllers/UserController.php
session_start(); // Obligatoire pour utiliser $_SESSION (stocker l'utilisateur connecté)

// 1. On inclut la connexion et le modèle
include_once '../config/database.php';
include_once '../models/user.php';

// 2. On se connecte à la BDD
$database = new Database();
$db = $database->getConnection();

// 3. On prépare l'objet User
$user = new User($db);

// 4. On récupère l'action demandée (register, login ou logout) via l'URL
$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- INSCRIPTION --- //

if ($action == 'register' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // On récupère les deux mots de passe
    $password = $_POST['password'];
    $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

   // 1. VÉRIFICATION : Est-ce qu'ils correspondent ?
    if ($password !== $password_confirm) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
        header("Location: /pokemon_shop/views/users/register.php");
        
        exit(); 
    }

    // Si ça correspond, on continue normalement
    $user->nom = $_POST['nom'];
    $user->prenom = $_POST['prenom'];
    $user->email = $_POST['email'];
    $user->password = $password; // On donne le mot de passe validé au modèle

    // Vérification des champs vides
    if(empty($user->nom) || empty($user->email) || empty($user->password)){
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: /pokemon_shop/views/users/register.php");
        exit();
    }

    // La suite reste identique à avant...
    if($user->emailExists()){
        $_SESSION['error'] = "Cet email est déjà utilisé.";
        header("Location: /pokemon_shop/views/users/register.php");
    } else {
        if($user->create()){
            $_SESSION['success'] = "Compte créé ! Vous pouvez vous connecter.";
            header("Location: /pokemon_shop/views/users/login.php");
        } else {
            $_SESSION['error'] = "Une erreur est survenue.";
            header("Location: /pokemon_shop/views/users/register.php");
        }
    }
}

// ---------------------------------------------------------
// ACTION : CONNEXION (LOGIN)
// ---------------------------------------------------------
elseif ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // On assigne l'email à l'objet User pour chercher en BDD
    $user->email = $email;

    // 1. On vérifie si l'email existe (cela remplit les infos de $user si trouvé)
    if($user->emailExists()){
        
        // 2. On compare le mot de passe saisi avec le hash enregistré en BDD
        // Note: $user->password contient le hash récupéré par emailExists()
        if(password_verify($password, $user->password)){
            
            // SUCCÈS : On stocke les infos importantes en Session
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_nom'] = $user->nom;
            $_SESSION['user_role'] = $user->role; // 'admin' ou 'client'

            // Redirection selon le rôle
            if($user->role == 'admin'){
                header("Location: /pokemon_shop/views/admin/add_produit.php");
            } else {
                header("Location: /pokemon_shop/index.php");
            }
        } else {
            $_SESSION['error'] = "Mot de passe incorrect.";
            header("Location: ../views/users/login.php");
        }
    } else {
        $_SESSION['error'] = "Aucun compte trouvé avec cet email.";
        header("Location: ../views/users/login.php");
    }
}

// ---------------------------------------------------------
// ACTION : DÉCONNEXION (LOGOUT)
// ---------------------------------------------------------
elseif ($action == 'logout') {
    session_destroy(); // On détruit la session
    header("Location: ../views/users/login.php");
}

// Si aucune action reconnue, retour à l'accueil
else {
    header("Location: /pokemon_shop/views/users/login.php");
}
?>