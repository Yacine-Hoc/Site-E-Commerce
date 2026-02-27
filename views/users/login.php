<?php 
include '../templates/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h3 class="mb-0">Connexion</h3>
            </div>
            <div class="card-body">
                
                <form action="../../controllers/UserController.php?action=login" method="POST">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100">Se connecter</button>
                </form>

            </div>
            <div class="card-footer text-center">
                Pas encore de compte ? <a href="register.php">Inscrivez-vous ici</a>
            </div>
        </div>
    </div>
</div>

<?php 
include '../templates/footer.php'; 
?>