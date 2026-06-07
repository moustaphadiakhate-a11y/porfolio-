<?php

$page_courante = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio - Moustapha Diakhate</title>



    <link rel="stylesheet" href="../css/style.css">

   

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Roboto&display=swap" rel="stylesheet">

</head>

<body>



<header>

    <nav>

        <h1 class="logo">MD</h1>

        <ul>

            <li>

                <a href="../index.php"

                   class="<?php echo ($page_courante === 'index.php') ? 'actif' : ''; ?>">

                   Accueil

                </a>

            </li>

            <li>

                <a href="../pages/apropos.php"

                   class="<?php echo ($page_courante === 'apropos.php') ? 'actif' : ''; ?>">

                   À propos

                </a>

            </li>

            <li>

                <a href="../pages/projets.php"

                   class="<?php echo ($page_courante === 'projets.php') ? 'actif' : ''; ?>">

                   Projets

                </a>

            </li>

            <li>

                <a href="../pages/contact.php"

                   class="<?php echo ($page_courante === 'contact.php') ? 'actif' : ''; ?>">

                   Contact

                </a>

            </li>

        </ul>

    </nav>

</header> 