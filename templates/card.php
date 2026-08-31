<?php

    if($movie->image == null){
        $movie->image = "movie_cover.jpg";
    }

    $userDao = new UserDao($conn, $BASE_URL);

    $userData = $userDao->verifyToken();

?>
<div class="card movie-card">
    <div class="card-img-top" style="background-image: url('<?= $BASE_URL ?>img/movies/<?= $movie->image ?>')"></div>
    <div class="card-body">
        <p class="card-rating">
            <i class="fas fa-star"></i>
            <span class="rating"><?= $movie->rating ?></span>
        </p>
        <h5 class="card-title"><a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="text-decoration-none"><?= $movie->title ?></a></h5>
        
        <?php if($userData): ?>
            <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="btn btn-primary rate-btn">Avaliar</a>
        <?php endif; ?>
        
        <a href="<?= $BASE_URL ?>movie.php?id=<?= $movie->id ?>" class="btn btn-primary card-btn">Conhecer</a>
    </div>
</div>
