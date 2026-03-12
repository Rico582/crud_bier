<?php
// auteur: Rico
// functie: algemene functies tbv CRUD Bier

include_once "config.php";

function connectDb(){
    try {
        $conn = new PDO(
            "mysql:host=" . SERVERNAME . ";dbname=" . DATABASE,
            USERNAME,
            PASSWORD
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $conn;
    } catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

function crudMain(){
    echo "
    <h1>CRUD Bier</h1>
    <nav>
        <a href='insert.php'>Nieuw bier toevoegen</a>
    </nav><br>";

    $result = getData(CRUD_TABLE);
    printCrudTabel($result);
}

function getData($table){
    $conn = connectDb();
    $sql = "SELECT 
                bier.biercode AS id,
                bier.naam,
                bier.soort,
                bier.stijl,
                bier.alcohol,
                brouwer.naam AS brouwer
            FROM bier
            INNER JOIN brouwer ON bier.brouwcode = brouwer.brouwcode
            ORDER BY bier.biercode";
    $query = $conn->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function getRecord($id){
    $conn = connectDb();
    $sql = "SELECT * FROM bier WHERE biercode = :id";
    $query = $conn->prepare($sql);
    $query->execute([':id'=>$id]);
    return $query->fetch();
}

function getBrouwers(){
    $conn = connectDb();
    $sql = "SELECT brouwcode, naam FROM brouwer ORDER BY naam";
    $query = $conn->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function printCrudTabel($result){
    echo "<table border='1'><tr>";

    foreach(array_keys($result[0]) as $header){
        echo "<th>$header</th>";
    }

    echo "<th colspan='2'>Actie</th></tr>";

    foreach ($result as $row) {
        echo "<tr>";

        foreach ($row as $cell) {
            echo "<td>$cell</td>";
        }

        echo "
        <td><a href='update.php?id={$row['id']}'>Wzg</a></td>
        <td><a href='delete.php?id={$row['id']}'>Verwijder</a></td>
        </tr>";
    }

    echo "</table>";
}

function insertRecord($post){
    $conn = connectDb();
    $sql = "INSERT INTO bier (naam, soort, stijl, alcohol, brouwcode)
            VALUES (:naam, :soort, :stijl, :alcohol, :brouwcode)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':naam'=>$post['naam'],
        ':soort'=>$post['soort'],
        ':stijl'=>$post['stijl'],
        ':alcohol'=>$post['alcohol'],
        ':brouwcode'=>$post['brouwcode']
    ]);
    return $stmt->rowCount() == 1;
}

function updateRecord($post){
    $conn = connectDb();
    $sql = "UPDATE bier SET 
            naam = :naam,
            soort = :soort,
            stijl = :stijl,
            alcohol = :alcohol,
            brouwcode = :brouwcode
            WHERE biercode = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':naam'=>$post['naam'],
        ':soort'=>$post['soort'],
        ':stijl'=>$post['stijl'],
        ':alcohol'=>$post['alcohol'],
        ':brouwcode'=>$post['brouwcode'],
        ':id'=>$post['id']
    ]);
    return $stmt->rowCount() == 1;
}

function deleteRecord($id){
    $conn = connectDb();
    $sql = "DELETE FROM bier WHERE biercode = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id'=>$id]);
    return $stmt->rowCount() == 1;
}
?>
