<?php
// auteur: Rico
// functie: insert bier

echo "<h1>Nieuw Bier Toevoegen</h1>";

require_once('functions.php');

$brouwers = getBrouwers();

if (isset($_POST['btn_ins'])) {
    if (insertRecord($_POST)) {
        echo "<script>alert('Bier is toegevoegd')</script>";
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo "<script>alert('Bier is NIET toegevoegd')</script>";
    }
}
?>
<html>
<body>

<form method="post">

    <label>Naam bier:</label>
    <input type="text" name="naam" required><br><br>

    <label>Soort:</label>
    <input type="text" name="soort" required><br><br>

    <label>Stijl:</label>
    <input type="text" name="stijl" required><br><br>

    <label>Alcoholpercentage:</label>
    <input type="number" step="0.1" name="alcohol" required><br><br>

    <label>Brouwer:</label>
    <select name="brouwcode" required>
        <option value="">-- Kies een brouwer --</option>
        <?php foreach ($brouwers as $b): ?>
            <option value="<?= $b['brouwcode'] ?>"><?= $b['naam'] ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="submit" name="btn_ins" value="Toevoegen">

</form>

<br><br>
<a href="index.php">Home</a>

</body>
</html>

