<?php
require_once("../config/config.php");
require_once("side.php");

$allowedTables = ['auteur','livre','etudiant','theme','editeur','pret'];

$showTable = false;

$table = $_POST['table'] ?? '';
$keyword = $_POST['keyword'] ?? '';

if(isset($_POST['show']) || isset($_POST['search'])){
    $showTable = true;

    if(!in_array($table, $allowedTables)){
        die("Invalid table");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lister</title>
<link rel="stylesheet" href="../css/lister.css">
</head>

<body>

<div class="container">

<div class="box">

<!-- CHOOSE TABLE -->
<form method="POST" style="<?= $showTable ? 'display:none;' : '' ?>">

    <h2>📚 Choose Table</h2>

    <select name="table" required>
        <option value="auteur">Auteur</option>
        <option value="livre">Livre</option>
        <option value="etudiant">Etudiant</option>
        <option value="theme">Theme</option>
        <option value="editeur">Editeur</option>
        <option value="pret">Pret</option>
    </select>

    <button type="submit" name="show">Afficher</button>

</form>

<?php if($showTable){ ?>

<form method="POST" style="margin-top:15px;">

    <input type="hidden" name="table" value="<?= $table ?>">

    <input type="text" name="keyword" placeholder="Chercher...">

    <button type="submit" name="search">Rechercher</button>

</form>

<?php

$columns = $cnx->query("DESCRIBE $table")->fetchAll(PDO::FETCH_COLUMN);

if($keyword != ""){

    $search = [];
    foreach($columns as $col){
        $search[] = "$col LIKE :kw";
    }

    $sql = "SELECT * FROM $table WHERE " . implode(" OR ", $search);

    $stmt = $cnx->prepare($sql);
    $stmt->execute([':kw' => "%$keyword%"]);

}else{
    $stmt = $cnx->query("SELECT * FROM $table");
}

echo "<div class='table-box'>";
echo "<table>";
$first = true;

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    if($first){
        echo "<tr>";
        foreach(array_keys($row) as $col){
            echo "<th>$col</th>";
        }
        echo "</tr>";
        $first = false;
    }

    echo "<tr>";

    foreach($row as $col => $v){
        if($col == "photo" && !empty($v)){
            echo "<td><img src='$v' width='80'></td>";
        }
        else{
            echo "<td>$v</td>";
        }
    }

    echo "</tr>";
}

echo "</table>";
echo "</div>";

?>

<?php } ?>

</div>

</div>

</body>
</html>