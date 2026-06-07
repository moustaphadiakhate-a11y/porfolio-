<?php

if ((int)$_POST['id'] === (int)$_SESSION['admin_id']) {
    die("Erreur : Vous ne pouvez pas supprimer votre propre compte.");
}
?>