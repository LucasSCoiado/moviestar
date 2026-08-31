<?php

// Checar se tem usuário
if ($review->user) {

  $fullName = $review->user->getFullName();

  // Garantir que a imagem existe
  if (empty($review->user->image)) {
    $review->user->image = "user.png";
  }

  // Debug - remover depois
  $imagePath = $BASE_URL . 'img/users/' . $review->user->image;

}
?>

<div class="col-md-12 review">
  <div class="row">

    <?php if ($review->user): ?>

      <div class="col-md-1">
        <div class="profile-image-container review-image"
             style="background-image: url('<?= $BASE_URL ?>img/users/<?= $review->user->image ?>')">
        </div>
      </div>

      <div class="col-md-8 author-details-container">
        <h4 class="author-name">
          <a href="<?= $BASE_URL ?>profile.php?id=<?= $review->user->id ?>">
            <?= $fullName ?>
          </a>
        </h4>
        <p><i class="fas fa-star"></i> <?= $review->rating ?></p>
      </div>

    <?php else: ?>
        <p>Usuário não encontrado</p>
    <?php endif; ?>

    <div class="col-md-12 ">
      <p class="comment-title">Comentário:</p>
      <p><?= $review->review ?></p>
    </div>

  </div>
</div>