# Bloc-note du projet : location de vélos

Explications simples, jour par jour, pour comprendre le projet et la POO (dernière mise à jour : samedi 28 novembre 2026)

## Comment lire ce bloc-note

Ce bloc-note explique le projet de A à Z, sans supposer que tu connais déjà la POO (la programmation orientée objet). Il y a trois parties : d’abord les idées de base, ensuite le journal du projet jour par jour, enfin ce qu’il reste à faire.

Tu n’as pas besoin de tout retenir d’un coup. L’important est de comprendre le chemin que suit une demande dans le site : c’est la partie « Suivre un clic de A à Z ». Si un mot te bloque, va voir le petit lexique à la fin.

## Le projet en une minute

C’est un site pour louer des vélos. Deux types de personnes l’utilisent :

- **Les clients** voient la liste des vélos disponibles (avec une photo) et font une demande de réservation. À la fin, ils doivent recevoir un numéro de réservation unique.
- **Les employés et l’administrateur** se connectent, voient les demandes en attente, les valident ou les refusent, ajoutent des vélos et consultent les comptes. L’administrateur peut en plus supprimer une réservation ou un compte.

Les données sont rangées dans une base MySQL qui s’appelle `velo`. Elle a trois tables : `users` (les comptes), `bikes` (les vélos) et `reservations` (les demandes de location).

## Les idées de base à connaître

### La POO : classe et objet

Imagine une recette de gâteau. La recette, c’est la **classe** : elle explique comment faire, mais ce n’est pas encore un gâteau. Le gâteau fabriqué, c’est l’**objet**.

Dans notre projet, `ReservationModel` est une classe (la recette). Quand on écrit `$reservationModel = new ReservationModel();`, on fabrique un objet (le gâteau) qu’on peut ensuite utiliser. Ce qu’un objet sait faire s’appelle une **méthode** : par exemple `updateStatus()` sait changer le statut d’une réservation. On l’appelle avec une flèche : `$reservationModel->updateStatus(...)`.

Pourquoi faire comme ça ? Pour ranger. Chaque classe a un seul travail, donc quand il y a un problème on sait où chercher.

### Le namespace et le use

Un namespace, c’est l’adresse d’une classe, comme une adresse postale (par exemple `App\Models\ReservationModel`). Ça évite que deux classes avec le même nom se mélangent. Le mot `use` sert à dire « je vais utiliser cette classe-là », pour ne pas réécrire l’adresse entière à chaque fois.

### Le MVC : trois rôles

Pense à un restaurant :

- Le **Modèle** (dossier Models) est la cuisine. Il va chercher les ingrédients, c’est-à-dire les données dans la base. Il ne s’occupe jamais de l’affichage.
- La **Vue** (dossier views) est l’assiette. C’est le HTML que la personne voit.
- Le **Contrôleur** (dossier Controllers) est le serveur. Il prend la commande, demande les données au modèle, puis les envoie à la vue.

Règle à retenir : le contrôleur décide, le modèle parle à la base, la vue affiche.

### La porte d’entrée : index.php

Toutes les pages passent par un seul fichier, `public/index.php`. Il lit dans l’adresse le nom de la page voulue (par exemple `index.php?page=login`), puis un `match` envoie vers la bonne méthode du bon contrôleur. C’est comme l’accueil d’un hôtel qui dirige chaque visiteur vers le bon bureau. Si la page n’existe pas, on affiche une erreur 404.

On écrit `$_GET['page'] ?? 'bikes'` : le `??` veut dire « sinon, prends cette valeur par défaut ». Donc si aucune page n’est demandée, on affiche l’accueil avec les vélos.

### L’autoload

Avec l’autoload de Composer, on n’écrit aucun `require` pour charger les classes. PHP les retrouve tout seul grâce à une règle : le namespace `App\Models\Database` correspond au fichier `app/Models/Database.php`. C’est pour ça que le nom de la classe doit être exactement le nom du fichier, avec les mêmes majuscules. Si on modifie `composer.json`, il faut relancer la commande `composer dump-autoload`.

### Le Singleton : une seule connexion à la base

On veut une seule connexion à la base de données pour tout le site, pas une nouvelle à chaque fois. Pour ça, la classe `Database` interdit de faire `new Database()` (son constructeur est privé) et propose une seule méthode : `Database::getInstance()`.

La première fois, elle crée la connexion. Les fois suivantes, elle renvoie la même. Imagine une clé unique d’un local : tout le monde se passe la même clé au lieu d’en refaire une à chaque fois.

Le `::` (au lieu de la flèche) veut dire qu’on appelle la méthode sur la classe elle-même, sans fabriquer d’objet. On dit que la méthode est `static`.

### PDO et les requêtes préparées

PDO est l’outil de PHP pour parler à MySQL. Pour éviter qu’une personne malveillante glisse du code SQL dans un formulaire, on n’écrit jamais ses mots directement dans la requête. On met des repères comme `:statut`, puis on les remplit ensuite avec `execute([...])`. C’est ce qu’on appelle une requête préparée.

### Mots de passe et sessions

Les mots de passe ne sont jamais stockés en clair. On les transforme avec `password_hash`, ce qui donne une chaîne illisible qui commence par `$2y$`. À la connexion, `password_verify` compare ce que la personne tape avec ce hash.

Une fois connectée, on retient qui est la personne dans `$_SESSION` (son numéro, son login, son rôle), après avoir appelé `session_start()`. Ensuite, chaque page protégée appelle une fonction « videur », par exemple `exigerEmploye()`, qui vérifie la session et renvoie vers la page de connexion si besoin.

## Où est quoi ? Le rôle de chaque fichier

Tout est dans le dossier `velo/`.

- **public/index.php** : la porte d’entrée et le routeur (le `match`).
- **public/images/** : les photos des vélos.
- **composer.json** et **vendor/** : l’autoload.
- **app/config/config.php** : les paramètres de la base (hôte, port, nom, utilisateur, mot de passe).
- **app/Helper/fonction.php** : des petites fonctions utiles partout : `render()` (affiche une vue dans le gabarit commun), `estConnecte()`, `exigerConnexion()`, `exigerEmploye()` et `page404()`.
- **app/Models/Database.php** : le Singleton de connexion.
- **app/Models/UserModel.php**, **BikeModel.php**, **ReservationModel.php** : les requêtes SQL, une classe par table.
- **app/Controllers/UserController.php** : connexion, déconnexion, liste et suppression des comptes.
- **app/Controllers/BikeController.php** : page d’accueil publique et ajout d’un vélo.
- **app/Controllers/ReservationController.php** : liste des réservations, valider ou refuser, supprimer.
- **app/views/** : les pages HTML. `layout.php` est le gabarit commun, puis il y a les dossiers `users`, `bikes` et `reservations`.
- **script.sql** (à la racine du projet) : crée la base et y met des données de test.

Ordre de lecture conseillé pour comprendre le code : `index.php`, puis `UserController`, puis `UserModel`, puis `Database`, puis `liste.php`.

## Suivre un clic de A à Z

### Exemple 1 : un employé valide une réservation

1. Sur la page des réservations (la vue `liste.php`), il clique sur « Valider ». Le formulaire envoie vers `index.php?page=admin/reservations/traiter`, avec le numéro de la réservation (un champ caché) et le bouton cliqué (`status=accepted`).
2. `index.php` lit la valeur de `page`. Le `match` trouve la route et appelle `ReservationController::traiter()`.
3. `traiter()` commence par `exigerEmploye()`, qui vérifie qu’on est bien employé ou admin. Puis elle lit le numéro et le statut envoyés.
4. Elle demande au modèle de faire le travail : `ReservationModel::updateStatus()`. Le modèle fait la requête SQL `UPDATE`, mais seulement si le statut est `accepted` ou `rejected` et si la réservation est encore en attente (`pending`).
5. Le contrôleur écrit un message dans la session (« Réservation validée ») puis redirige vers la liste.
6. La liste se réaffiche : la réservation n’est plus dans les demandes en attente, et le message s’affiche une seule fois.

Pourquoi rediriger à la fin ? Pour qu’un rafraîchissement de la page ne renvoie pas le formulaire une deuxième fois.

### Exemple 2 : la connexion

La personne ouvre `index.php?page=login`. La méthode `login()` voit que c’est un simple affichage (une requête GET) et montre le formulaire.

Quand la personne l’envoie (une requête POST), `login()` cherche le compte avec `UserModel::findByLogin()`, vérifie le mot de passe avec `password_verify`, remplit `$_SESSION` et redirige vers la liste des réservations. Si c’est faux, le formulaire se réaffiche avec un message d’erreur. Le message est le même que le login existe ou non, pour ne pas aider quelqu’un qui chercherait des logins valides.

## Journal du projet jour par jour

### Lundi 23 novembre : le départ

**Ce que j’ai fait.** J’ai lu le sujet (le PDF) et regardé le script SQL fourni. Il y avait plusieurs erreurs :

- les `INSERT` venaient d’un autre projet, avec des colonnes qui n’existent pas dans mes tables ;
- le `login` était en nombre (`INT`) au lieu de texte ;
- le mot de passe était trop court pour contenir un hash ;
- il n’y avait aucun rôle pour distinguer un client, un employé et un admin ;
- la clé primaire de `reservations` empêchait un même client de réserver deux fois le même vélo.

J’ai donc mis `login` en `VARCHAR`, le mot de passe en `VARCHAR(255)`, ajouté une colonne `role`, et mis `res_num` en clé primaire auto-incrémentée : ce sera le numéro unique de la réservation. J’ai créé des comptes de test (un admin, des employés, des clients) avec mots de passe chiffrés, 6 vélos et quelques réservations.

Puis j’ai monté la structure MVC (Controllers, Models, Helper, views, config, public) et l’autoload avec Composer. J’ai écrit `Database.php` (le Singleton) et `config.php`, puis commencé le login et la fonction `render()`. **Premier commit à 15h43.**

**Ce qui a coincé.** J’ai eu l’erreur « Incorrect integer value for column login ». Ça voulait dire que l’ancienne table existait encore avec `login` en nombre. J’ai ajouté des `DROP TABLE` au début du script pour repartir proprement. Mon `composer.json` était aussi cassé : j’avais collé un objet JSON dans un autre.

### Entre le 23 et le 26 novembre : pas de commit

Je n’ai rien commité, mais j’ai relu mon code et trouvé pourquoi rien ne marchait :

- l’autoload ne chargeait aucune classe, car les chemins de `composer.json` ne correspondaient pas à mes dossiers ;
- il y avait du texte (même une ligne vide) avant `<?php` dans `index.php`, et mes routes n’avaient pas de `/` au début ;
- `render()` était placé dans la branche de succès du login, donc le formulaire ne s’affichait jamais ;
- un `namespace` dans `fonction.php` rendait `render()` introuvable.

J’ai aussi listé les étapes qui restaient, en suivant l’ordre du PDF.

### Jeudi 26 novembre : la grosse journée

**10h13, restructuration.** J’ai tout rangé dans `velo/app/` (Controllers, Models, Helper, config, views). J’ai mis `composer.json` et `vendor/` dans `velo/`, avec la règle d’autoload « `App\` correspond au dossier `app/` ».

**11h41, étapes 3 et 4.**

- Ajout d’un vélo : un formulaire avec l’immatriculation, une case « disponible » et le nom du fichier de la photo. J’ai décidé de ne pas faire d’envoi de fichier, car le sujet ne le demande pas. Les doublons d’immatriculation sont détectés grâce à la contrainte `UNIQUE` de la base (erreur SQL 23000).
- Réservations en attente : la requête fait un `JOIN` avec `users` et `bikes` (pour avoir le nom et l’immatriculation au lieu de simples numéros), garde `status = 'pending'` et trie par `start_date`. Pour afficher les dates, j’utilise `strtotime()` avant `date()`.

**12h27, débogage des étapes 3 et 4** (« chemin non reconnu »). J’ai changé mon routeur : il lit maintenant `$_GET['page']`, et mes adresses sont de la forme `index.php?page=login`. J’ai corrigé les liens et les formulaires pour que tout suive ce système.

**12h36, base de données et accueil public.** J’ai importé le script, réglé la connexion dans `config.php`, et créé la page d’accueil : `BikeController::index()`, `findAvailable()` (les vélos avec `availability = 1`) et la vue avec les photos.

**15h29, étapes 5 et 6.**

- Valider ou refuser : les deux boutons sont dans un seul formulaire, géré par `traiter()` et `updateStatus()`. Le statut reçu est contrôlé, et on ne modifie que les réservations encore en attente.
- Suppression d’une réservation, réservée à l’admin.
- Page de gestion des comptes, avec suppression réservée à l’admin. Quand on supprime un compte, on supprime d’abord ses réservations (à cause de la clé étrangère), dans une transaction (soit tout marche, soit rien n’est changé). On ne peut pas supprimer son propre compte.
- Les messages de retour sont gardés dans `$_SESSION['message']`.
- Ajout des images des vélos 1 à 3.

### Samedi 28 novembre : correction et nettoyage (pas encore commité)

- **`exigerEmploye()`** : ma condition avec `||` était toujours vraie, donc même l’admin était renvoyé dehors. Explication simple : écrire « différent de employé OU différent de admin » est toujours vrai, parce qu’un rôle ne peut pas être les deux à la fois. Il faut écrire « différent de employé ET différent de admin » (le `&&`).
- **`BikeController`** : `empty()` répond vrai ou faux, pas le texte tapé, et ma case « disponible » était inversée. J’utilise maintenant `trim($_POST[...] ?? '')` pour lire le texte et `isset()` pour la case.
- **Routeur** : j’avais deux systèmes pour valider ou refuser (`accepter` et `refuser` d’un côté, `traiter` de l’autre). J’ai gardé `traiter` seul et supprimé `accepter()`, `refuser()`, `changerStatut()`, leurs deux routes et `tableauDeBord()`.
- **`liste.php`** : un seul formulaire avec deux boutons (`name="status"`). Valider et Refuser n’apparaissent que si la demande est en attente, et Supprimer que pour l’admin. J’ai ajouté des commentaires pour comprendre chaque partie.
- **`script.sql`** : première ligne corrigée (`CHARACTER SET utf8mb4`).
- **Fichiers** : j’ai ajouté les images des vélos 4 à 6, supprimé `Bike.php` et `users/liste.php`, et écrit `User.php` et `Reservation.php` (avec getters et setters). Je ne les utilise pas encore.
- **Les dates de la table `reservations`** : `res_date` est la date de la demande (remplie toute seule par MySQL). `start_date` et `end_date` sont la période de location.

## Les erreurs rencontrées et comment les reconnaître

- **La classe est introuvable.** L’autoload ne la charge pas : vérifier `composer.json`, le nom du fichier, le namespace, puis relancer `composer dump-autoload`.
- **« headers already sent ».** Il y a du texte, même une ligne vide, avant `<?php`. Il faut supprimer cette ligne.
- **Page blanche sur le login.** `render()` était placé dans le `if` du succès, donc il ne s’exécutait jamais quand on arrivait sur la page.
- **On arrive toujours sur la page 404.** La route écrite dans le `match` n’est pas exactement celle de l’adresse (par exemple il manquait le `/`, ou le nom ne correspond pas à celui du formulaire).
- **L’immatriculation enregistrée est vide ou fausse.** `empty()` renvoie vrai ou faux, pas la valeur. Il faut `trim($_POST['champ'] ?? '')`.
- **L’admin est renvoyé à la connexion.** La condition avec `||` (voir plus haut) : il faut `&&`.
- **Une erreur sur `date()`.** `date()` attend un nombre, pas un texte comme `2026-12-01 09:00:00`. On passe d’abord par `strtotime()`.
- **Du texte bizarre s’affiche dans le tableau.** Un commentaire `//` a été écrit en dehors des balises PHP. Dans une vue, un commentaire PHP doit être dans `<?php // ... ?>`.
- **« Unknown column r.user\_id ».** On a utilisé l’alias `r` dans la requête mais on a oublié de le déclarer après `FROM reservations`.
- **« Incorrect integer value for column login ».** L’ancienne table (avec `login` en nombre) existait encore. Il faut la supprimer puis recréer la base avec le script.

## Ce qu’il reste à faire

- **Étape 9 : la réservation par le client.** Un lien « Réserver » sur chaque vélo de l’accueil, un formulaire (login, date de début, date de fin), la vérification que le vélo est libre sur ces dates, puis une page de confirmation avec le numéro de réservation (`res_num`). Question à valider avec le prof : comment le client s’identifie. L’idée actuelle est qu’il tape son login dans le formulaire.
- **Étape 7 : la recherche dynamique (AJAX).** Un champ de recherche sur la liste des réservations. Pendant qu’on tape, la page demande les résultats au serveur avec `fetch()` et met à jour le tableau, sans recharger la page.
- **Étape 10 : le responsive.** Un fichier CSS avec des media queries, pour que le site s’adapte au téléphone, à la tablette et à l’ordinateur.
- **Petits points.** Un `/` parasite dans `liste.php`, des heures à ajouter aux dates de réservation du script SQL, et décider quoi faire des classes `User` et `Reservation` (les utiliser ou les supprimer).
- **Faire un commit** du travail du 28 novembre, puis préparer le compte rendu et la démonstration.

### Idée de parcours pour la démonstration

1. Montrer l’accueil avec les vélos disponibles.
2. Se connecter en admin, voir la liste des réservations.
3. Valider une demande, en refuser une autre, et montrer les messages.
4. Ajouter un vélo, puis montrer qu’un doublon est refusé.
5. Ouvrir la gestion des comptes, supprimer une réservation ou un compte (admin seulement).
6. Une fois faits : réserver un vélo côté client, puis utiliser la recherche.

## Petit lexique

- **Classe** : le plan, la recette d’un type d’objet.
- **Objet** : un exemplaire fabriqué à partir d’une classe avec `new`.
- **Méthode** : une action que sait faire un objet (une fonction dans une classe).
- **Propriété** : une variable rangée dans une classe.
- **Static** : se dit d’une méthode ou d’une propriété qu’on utilise sur la classe elle-même, avec `::`, sans fabriquer d’objet.
- **Namespace** : l’adresse d’une classe.
- **Autoload** : le système qui charge les classes tout seul.
- **Singleton** : une classe dont on ne peut fabriquer qu’un seul exemplaire (ici la connexion à la base).
- **PDO** : l’outil de PHP pour parler à la base de données.
- **Requête préparée** : une requête SQL avec des repères (`:nom`) remplis ensuite, pour éviter l’injection SQL.
- **Hash** : un mot de passe transformé en chaîne illisible, impossible à retrouver.
- **Session** : la mémoire du serveur qui retient qui est connecté.
- **GET / POST** : deux façons d’envoyer des informations. GET passe par l’adresse, POST par le formulaire.
- **Redirection** : renvoyer le navigateur vers une autre page.
- **Route** : une adresse (`page=login`) associée à une méthode de contrôleur.
- **Vue** : un fichier qui affiche du HTML.
- **Gabarit (layout)** : la structure commune de toutes les pages.
- **AJAX** : demander des données au serveur sans recharger la page.
