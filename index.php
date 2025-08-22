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
                <button><a href="index.php">Accueil</a></button>
                <button><a href="">ajouter un livre à sa collection</a></button>
                <button><a href="">afficher sa collection de livres</a></button>
                <button><a href="">Se deconnecter</a></button>
            </nav>
            <h1>
                Mes livres
            </h1>
        <?php else : ?>
            <nav>
                <button><a href="">Accueil</a></button>
                <button><a href="http://localhost/livres/register.php">S'inscrire</a></button>
                <button><a href="/livres/connexion.php">Se connecter</a></button>
            </nav>
            <h1>
                Mes livres
            </h1>
        <?php endif ?>
    </header>
</body>

</html>