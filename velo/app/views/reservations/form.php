
<h1>Réserver un vélo</h1>

<p>Choisissez un vélo ainsi que les dates de votre réservation</p>

<!-- si il y a une erreur dans le formulaire on l'affiche ici -->
<?php if ($erreur !== ''): ?>

    <p>
        <?= $erreur ?>
    </p>

<?php endif; ?>


<?php if (empty($velos)): ?>

    <p>Aucun vélo disponible pour le moment.</p>

<?php else: ?>

    <form method="post" action="index.php?page=reservation">

        <!-- Choix du vélo. -->
        <label for="bike_id">Choisir un vélo :</label>

        <select name="bike_id" id="bike_id" required>

            <option value="">Choisir un vélo</option>

            <?php foreach ($velos as $velo): ?>

                <option
                    value="<?= $velo['bike_id'] ?>"
                    <?= $bikeId === $velo['bike_id'] ? 'selected' : '' ?>
                >

                    <?= $velo['registration_number'] ?>

                </option>

            <?php endforeach; ?>

        </select>


        <!-- Choix de la date de début. -->
        <label for="start_date">Date de début :</label>

        <input
            type="datetime-local",id="start_date"
            name="start_date"
            min="<?= $minimumDate ?>"
            value="<?= $startInput ?>"
            required
        >


        <!-- Choix de la date de fin. -->
        <label for="end_date">Date de fin :</label>

        <input
            type="datetime-local"
            id="end_date"
            name="end_date"
            min="<?= $minimumDate?>"
            value="<?=$endInput?>"
            required
        >


        <!-- Envoi du formulaire. -->
        <button type="submit">
            Confirmer ma demande
        </button>

    </form>

<?php endif; ?>


<p>
    <a href="index.php?page=bikes">Retour à l'accueil</a>
</p>
