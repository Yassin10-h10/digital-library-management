<?php
require_once("../config/config.php");
require_once("side.php");

$allowedTables = ['auteur','livre','etudiant','theme','editeur','pret'];

$table = $_POST['table'] ?? '';
$keyword = $_POST['keyword'] ?? '';
$showTable = false;
if(isset($_POST['show']) || isset($_POST['search'])){

    if(!in_array($table,$allowedTables)){
        die("Invalid table");
    }

    $showTable = true;
}
if(isset($_GET['delete']) && isset($_GET['table'])){

    $tableDel = $_GET['table'];
    $id = $_GET['delete'];

    if(in_array($tableDel,$allowedTables)){

        $pk = $cnx->query("DESCRIBE $tableDel")
                  ->fetchAll(PDO::FETCH_COLUMN)[0];

        $stmt = $cnx->prepare("DELETE FROM $tableDel WHERE $pk = :id");
        $stmt->execute([':id'=>$id]);

    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Supprimer</title>

<link rel="stylesheet" href="../css/supprimer.css">

</head>

<body>

<div class="main-content">
<div class="box">

<?php if(!$showTable){ ?>
<form method="POST">

    <h2>Supprimer Data</h2>

    <select name="table" required>
        <option value="auteur">Auteur</option>
        <option value="livre">Livre</option>
        <option value="etudiant">Etudiant</option>
        <option value="theme">Theme</option>
        <option value="editeur">Editeur</option>
        <option value="pret">Pret</option>
    </select>

    <button name="show">Afficher</button>

</form>

<?php } else { ?>
<form method="POST">

    <input type="hidden" name="table" value="<?= $table ?>">

    <input type="text" name="keyword" placeholder="Chercher...">

    <button name="search">Search</button>

</form>

<?php

$cols = $cnx->query("DESCRIBE $table")->fetchAll(PDO::FETCH_COLUMN);
$pk = $cols[0];
if($keyword != ""){

    $where = [];
    foreach($cols as $c){
        $where[] = "$c LIKE :kw";
    }

    $stmt = $cnx->prepare("
        SELECT * FROM $table
        WHERE ".implode(" OR ",$where)
    );

    $stmt->execute([':kw'=>"%$keyword%"]);

}else{
    $stmt = $cnx->query("SELECT * FROM $table");
}
echo "<table>";

$first = true;

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    if($first){

        echo "<tr>";

        foreach(array_keys($row) as $col){
            echo "<th>$col</th>";
        }

        echo "<th>Action</th>";
        echo "</tr>";

        $first = false;
    }

    echo "<tr>";

    foreach($row as $colName => $value){
        if($colName == "photo" && !empty($value)){
            $value = str_replace("uploads/","",$value);

            echo "<td>
                    <img src='uploads/$value' width='60' height='80'>
                  </td>";

        } else {
            echo "<td>".htmlspecialchars($value)."</td>";
        }
    }

    $id = $row[$pk];

    echo "<td>
        <a href='supprimer.php?delete=$id&table=$table' id='a1'
           onclick=\"return confirm('Delete ?')\">
           Delete
        </a>
    </td>";

    echo "</tr>";
}

echo "</table>";

?>

<?php } ?>

</div>
</div>

</body>
</html>