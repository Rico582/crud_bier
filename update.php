<?php
// auteur: Rico
// functie: update bier

require_once('functions.php');

if (isset($_POST['btn_wzg'])) {
    if (updateRecord($_POST)) {
        echo "<script>alert('Bier is gewijzigd')</script>";
        echo "<script>location.replace('index.php');</script>";
    } else {
        echo "<script>alert('Bier is NIET gewijzigd')</script>";
    }
}

if (isset($_GET['id'])) {
    $row = getRecord($_GET['id']);
    $brouwers = getBrouwers();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <title>Wijzig Bier</title>
</head>
<body>

<h2>Wijzig Bier</h2>

<form method="post">

    <input type="hidden" name="id" value="<?= $row['biercode'] ?>">

    <label>Naam bier:</label>
    <input type="text" name="naam" value="<?= $row['naam'] ?>" required><br><br>

    <label>Soort:</label>
    <input type="text" name="soort" value="<?= $row['soort'] ?>" required><br><br>

    <label>Stijl:</label>
    <input type="text" name="stijl" value="<?= $row['stijl'] ?>" required><br><br>

    <label>Alcoholpercentage:</label>
    <input type="number" step="0.1" name="alcohol" value="<?= $row['alcohol'] ?>" required><br><br>

    <label>Brouwer:</label>
    <select name="brouwcode" required>
        <?php foreach ($brouwers as $b): ?>
            <option value="<?= $b['brouwcode'] ?>" 
                <?= ($b['brouwcode'] == $row['brouwcode']) ? 'selected' : '' ?>>
                <?= $b['naam'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <input type="submit" name="btn_wzg" value="Wijzig">

</form>

<br><br>
<a href="index.php">Home</a>

</body>
</html>

<?php
} else {
    echo "Geen id opgegeven";
}
?>
