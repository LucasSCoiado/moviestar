<?php
    require_once("templates/header.php");
    require_once("dao/MovieDAO.php");

    $movieDao = new MovieDAO($conn, $BASE_URL);

    $latestMovies = $movieDao->getLatestsMovies();

    $actionMovies = $movieDao->getMoviesByCategory("Ação");

    $comedyMovies = $movieDao->getMoviesByCategory("Comédia");

    $terrorMovies = $movieDao->getMoviesByCategory("Terror");
    
    $suspenceMovies = $movieDao->getMoviesByCategory("Suspence");
    
    $romanceMovies = $movieDao->getMoviesByCategory("Romance");
?>
    <div id="main-container" class="container-fluid">
        <h2 class="section-title">Filmes novos</h2>
        <p class="section-description">Veja as críticas dos últimos filmes no MovieStars</p>
        <div class="movies-container">
            <?php foreach($latestMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($latestMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes cadastrados</p>
            <?php endif; ?>
        </div>
        <h2 class="section-title">Ação</h2>
        <p class="section-description">Veja os melhores filmes de ação</p>
        <div class="movies-container">
            <?php foreach($actionMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($actionMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes de ação cadastrados</p>
            <?php endif; ?>
        </div>
        <h2 class="section-title">Comédia</h2>
        <p class="section-description">Veja os melhores filmes de comédia</p>
        <div class="movies-container">
            <?php foreach($comedyMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($comedyMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes de comédia cadastrados</p>
            <?php endif; ?>
        </div>
        <h2 class="section-title">Terror</h2>
        <p class="section-description">Veja os melhores filmes de terror</p>
        <div class="movies-container">
            <?php foreach($terrorMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($terrorMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes de terror cadastrados</p>
            <?php endif; ?>
        </div>
        <h2 class="section-title">Suspence</h2>
        <p class="section-description">Veja os melhores filmes de suspence</p>
        <div class="movies-container">
            <?php foreach($suspenceMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($suspenceMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes de suspence cadastrados</p>
            <?php endif; ?>
        </div>
        <h2 class="section-title">Romance</h2>
        <p class="section-description">Veja os melhores filmes de romance</p>
        <div class="movies-container">
            <?php foreach($romanceMovies as $movie): ?>
                <?php require("templates/card.php") ?>
            <?php endforeach; ?>
            <?php if(count($romanceMovies) === 0): ?>
                <p class="empty-list">Ainda não há filmes de romance cadastrados</p>
            <?php endif; ?>
        </div>
    </div>
<?php
    require_once("templates/footer.php");
?>