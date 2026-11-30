<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
   <title><?= $title ?></title>
</head>
<body>
    <header>
        <nav>
            <a href="./">Accueil</a>
            <a href="./login">Connexion</a>
            <a href="./bikes">Vélos</a>
        </nav>
    </header>
    <main>
        <?= $contenu ?>
    </main>

    <footer>
        <p>Location de vélos</p>
    </footer>
</body>
</html>