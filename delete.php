<?php
// auteur: Rico
// functie: verwijder bier

include 'functions.php';

if (isset($_GET['id'])) {

    if (deleteRecord($_GET['id'])) {
        echo "<script>alert('Bier met ID {$_GET['id']} is verwijderd')</script>";
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo "<script>alert('Bier is NIET verwijderd')</script>";
    }
}
?>
