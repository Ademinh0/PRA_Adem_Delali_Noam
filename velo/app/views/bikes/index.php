<h1>Nos vélos disponibles</h1>

<a href="index.php?page=login">Se connecter</a>


<?php if (empty($velos)): ?>

<p>Aucun vélo disponible pour le moment.</p>

<?php else: ?>

<?php foreach ($velos as $velo): ?>

    <div>

     <h2><?= htmlspecialchars($velo['registration_number']) ?></h2>

    <?php if (!empty($velo['photo'])): ?>
    <img src="images/<?= ($velo['photo']) ?>"alt="Photo du vélo">
        <?php endif; ?>

    <p>Disponibilité : Disponible</p>

    <!-- On transmet les infos du vélo a la page de réservations. -->
<a href="index.php?page=reservation&amp;bike_id=<?= (int) $velo['bike_id'] ?>">
    Réserver ce vélo
</a>

        </div>

        <hr>

    <?php endforeach; ?>

<?php endif; ?>
