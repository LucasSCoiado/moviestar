<?php
require_once("templates/header.php");
require_once("models/User.php");
require_once("dao/MovieDAO.php");

$type = filter_input(INPUT_POST, "type");

$user = new User();
$userDao = new UserDao($conn, $BASE_URL);
$movieDao = new MovieDAO($conn, $BASE_URL);

$id = filter_input(INPUT_GET, "id");

if (empty($id)) {
    $message->setMessage("O filme não foi encontrado!", "error", "index.php");
} else {
    $movie = $movieDao->findById($id);

    if (!$movie) {
        $message->setMessage("O filme não foi encontrado!", "error", "index.php");
    }
}

$userData = $userDao->verifyToken(true);

if($movie->image == "") {
    $movie->image = "movie_cover.jpg";
}

?>

<div class="container-fluid" id="main-container">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-6 offset-md-1">
                <h1><?= $movie->title ?></h1>
                <p class="page-description">Altere os dados do filme no formulario abaixo:</p>
                <form id="edit-movie-form" action="<?= $BASE_URL ?>movie_proccess.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="type" value="update">
                    <input type="hidden" name="id" value="<?= $movie->id ?>">
                    <div class="form-group mb-3">
                        <label for="title">Título do filme:</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= $movie->title ?>" placeholder="Digite o título do filme">
                    </div>
                    <div class="form-group mb-3">
                        <label for="image">Imagem:</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                    <div class="form-group mb-3">
                        <label for="length">Duração:</label>
                        <input type="text" class="form-control" id="length" name="length" value="<?= $movie->length ?>" placeholder="Digite a duração do filme">
                    </div>
                    <div class="form-group mb-3">
                        <label for="category">Categoria:</label>
                        <select name="category"  id="category" class="form-control">
                            <option value="">Selecione</option>
                            <option value="Ação" <?= $movie->category == "Ação" ? "selected" : "" ?>>Ação</option>
                            <option value="Comédia" <?= $movie->category == "Comédia" ? "selected" : "" ?>>Comédia</option>
                            <option value="Terror" <?= $movie->category == "Terror" ? "selected" : "" ?>>Terror</option>
                            <option value="Suspence" <?= $movie->category == "Suspence" ? "selected" : "" ?>>Suspence</option>
                            <option value="Romance" <?= $movie->category == "Romance" ? "selected" : "" ?>>Romance</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="trailer">Trailer:</label>
                        <input type="text" class="form-control" id="trailer" name="trailer" value="<?= $movie->trailer ?>" placeholder="Insira o link do trailer do filme">
                    </div>
                    <div class="form-group mb-3">
                        <label for="description">Descrição:</label>
                        <textarea class="form-control" id="description" rows="5" name="description" placeholder="Insira a descrição do filme"><?= $movie->description ?></textarea>
                    </div>
                    <input type="submit" value="Editar Filme" class="btn card-btn">
                </form>
            </div>
            <div class="col-md-3">
                <div class="movie-image-container" style="background-image: url('<?= $BASE_URL ?>img/movies/<?= $movie->image ?>');"></div>
            </div>
        </div>
    </div>
</div>

<?php
require_once("templates/footer.php");
?>