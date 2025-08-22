<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livres</title>
    <link rel="stylesheet" href="./public/style.css">
</head>

<body>
    <header>
        <?php if (isset($_SESSION["connected"])) : ?>
            <nav>
                <button><a href="/livres/index.php">Accueil</a></button>
                <button><a href="">ajouter un livre à sa collection</a></button>
                <button><a href="">afficher sa collection de livres</a></button>
                <button><a href="">Se deconnecter</a></button>
            </nav>
        <?php else : ?>
            <nav>
                <button><a href="/livres/index.php">Accueil</a></button>
                <button><a href="">S'inscrire</a></button>
                <button><a href="/livres/connexion.php">Se connecter</a></button>
            </nav>
        <?php endif ?>
    </header>
    <main>
        <form action="/livres/register.php" method="post">
            <h2>S'inscrire</h2>
            <?php $message = ""; ?>
            <p><?= $message ?></p>
            <input type="text" name="firstname" placeholder="votre prénom:">
            <input type="text" name="lastname" placeholder="votre nom:">
            <input type="email" name="email" placeholder="votre email:">
            <input type="password" name="password" placeholder="votre mot de passe:">
            <input type="submit" value="inscription" name="submit">
        </form>
    </main>
</body>

</html>

<?php
