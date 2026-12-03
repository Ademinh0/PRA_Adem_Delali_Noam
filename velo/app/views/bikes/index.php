<link rel="stylesheet" href="style.css">
<h1>Nos vélos disponibles</h1>

<?php if (isset($_SESSION['user_id'])):  // on appelle le nom et le prénom de la personne connecté qui sont stockes dans la session ?>
   <p>
        Bonjour
        <?= $_SESSION['firstname'] ?>
        <?= $_SESSION['lastname'] ?>
    </p>

    <!-- se déconnecter. -->
    <nav class="menu-navigation">
        <a href="index.php?page=logout">Se déconnecter</a>
    </nav>

<?php else: ?>

    <!-- Si personne n'est connecté, on propose la connexion. -->
    <nav class="menu-navigation">
        <a href="index.php?page=login">Se connecter</a>
    </nav>

<?php endif; ?>



<?php if (empty($velos)): ?>

<p>Aucun vélo disponible pour le moment.</p>

<?php else: ?>

<?php foreach ($velos as $velo): ?>

    <div class="velo-card">

     <h2><?= $velo['registration_number'] ?></h2>

    <?php if (!empty($velo['photo'])): ?>
    <img class="photo-velo" src="images/<?= ($velo['photo']) ?>" alt="Photo du vélo">
        <?php endif; ?>

    <p>Disponibilité : Disponible</p>

    <!-- On transmet les infos du vélo a la page de réservations. -->
<nav class="menu-navigation">
    <a href="index.php?page=reservation&amp;bike_id=<?= (int) $velo['bike_id'] ?>">
        Réserver ce vélo
    </a>
</nav>

        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>
