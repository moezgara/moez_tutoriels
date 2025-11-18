<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tutoriels Gaming</title>

  <link rel="stylesheet" href="../../public/assets/templatemo-cyborg-gaming.css">
  <link rel="stylesheet" href="../../public/assets/owl.css">
  <link rel="stylesheet" href="../../public/assets/animate.css">
  <link rel="stylesheet" href="../../public/assets/fontawesome.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background:#1f2122;">

<div class="container mt-5">
  <h2 class="text-light mb-4">Tutoriels disponibles</h2>

  <div class="row">
    <?php while($t = $data->fetch()): ?>
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="item">
          <div class="thumb">
            <iframe src="<?= $t['videoUrl'] ?>" allowfullscreen></iframe>
          </div>
          <h4><?= $t['title'] ?></h4>
          <p><?= substr($t['content'],0,60) ?>...</p>
          <a href="router.php?action=show&id=<?= $t['id'] ?>" class="btn btn-outline-light mt-2">Voir plus</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>
