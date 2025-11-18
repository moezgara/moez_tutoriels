<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des tutoriels</title>

  <link rel="stylesheet" href="../../public/assets/templatemo-cyborg-gaming.css">
  <link rel="stylesheet" href="../../public/assets/owl.css">
  <link rel="stylesheet" href="../../public/assets/animate.css">
  <link rel="stylesheet" href="../../public/assets/fontawesome.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body style="background:#1f2122;" class="p-4 text-light">

  <h2 class="mb-3">Gestion des tutoriels</h2>

  <a href="router.php?action=add" class="btn btn-primary mb-3">Ajouter</a>

  <table class="table table-dark table-striped">
    <tr>
      <th>ID</th>
      <th>Titre</th>
      <th>Catégorie</th>
      <th>Actions</th>
    </tr>

    <?php while($t = $data->fetch()): ?>
      <tr>
        <td><?= $t["id"] ?></td>
        <td><?= $t["title"] ?></td>
        <td><?= $t["category"] ?></td>
        <td>
          <a href="router.php?action=edit&id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
          <a href="router.php?action=delete&id=<?= $t['id'] ?>" 
             onclick="return confirm('Supprimer ?')" 
             class="btn btn-danger btn-sm">Supprimer</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
