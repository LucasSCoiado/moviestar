<?php
require_once("templates/header.php");
require_once("models/User.php");
require_once("dao/UserDAO.php");

$user = new User();
$userDao = new UserDao($conn, $BASE_URL);

$userData = $userDao->verifyToken(true);

$fullName = $userDao->getFullName($userData);

if (empty($userData->image)) {
    $userData->image = "user.png";
}
?>
<div id="main-container" class="container-fluid edit-profile-page">
    <div class="col-md-12">
        <form action="<?= $BASE_URL ?>user_process.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="type" value="update">
            <input type="hidden" name="id" value="<?= $userData->id ?>">
            <div class="row">
                <div class="col-md-4">
                    <h1><?= $fullName ?></h1>
                    <p class="page-description">Altere seus dados no formulário abaixo:</p>
                    <div class="form-group mt-2">
                        <label for="name">Nome</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o seu nome" value="<?= $userData->name ?>">
                    </div>
                    <div class="form-group mt-2">
                        <label for="lastname">Sobrenome</label>
                        <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Digite o seu sobrenome" value="<?= $userData->lastname ?>">
                    </div>
                    <div class="form-group mt-2">
                        <label for="email">E-mail</label>
                        <input type="text" readonly class="form-control disabled" id="email" name="email" placeholder="Digite o seu e-mail" value="<?= $userData->email ?>">
                    </div>
                    <input type="submit" value="Alterar" class="btn card-btn btn-primary mt-2">
                </div>
                <div class="col-md-4">
                    <div id="profile-image-container" style="background-image: url('<?= $BASE_URL ?>img/users/<?= $userData->image ?>')"></div>
                    <div class="form-group">
                        <label for="image">Foto:</label>
                        <input type="file" class="form-control-file" name="image" id="image">
                    </div>
                    <div class="form-group mt-2">
                        <label for="bio">Sobre você</label>
                        <textarea class="form-control" rows="5" name="bio" id="bio" placeholder="Conte algo sobre você"><?= $userData->bio ?></textarea>
                    </div>
                </div>
        </form>
        <div class="row mt-3" id="change-password-container">
            <div class="col-md-4">
                <h2>Alterar senha</h2>
                <p class="page-description">Digite a nova senha e confirme, para alterar sua senha:</p>
                <form action="<?= $BASE_URL ?>user_process.php" method="POST">
                    <input type="hidden" name="type" value="changepassword">
                    <input type="hidden" name="id" value="<?= $userData->id ?>">
                    <div class="form-group">
                        <label for="password">Nova senha:</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Digite a sua nova senha">
                    </div>
                    <div class="form-group">
                        <label for="confirmpassword">Confirmação de senha:</label>
                        <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirme a sua nova senha">
                    </div>
                    <input type="submit" value="Alterar senha" class="btn card-btn btn-primary mt-2">
                </form>
            </div>
        </div>
    </div>
</div>
<?php
require_once("templates/footer.php");
?>