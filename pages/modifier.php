<?php
require_once("../config/config.php");
require_once("side.php");

$message = "";

if(!is_dir("uploads")){
    mkdir("uploads",0777,true);
}

if(isset($_POST['update'])){

    $table = $_POST['table'];
    $id    = $_POST['id'];

    try{

        if($table == "livre"){

            $photo = $_POST['oldphoto'];
            if(!empty($_FILES['photo']['name'])){

                $img = time()."_".$_FILES['photo']['name'];

                move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    "uploads/".$img
                );

                $photo = "uploads/".$img;
            }

            $stmt = $cnx->prepare("
                UPDATE livre
                SET titre=?,
                    annee=?,
                    id_auteur=?,
                    id_editeur=?,
                    id_theme=?,
                    photo=?
                WHERE id_livre=?
            ");

            $stmt->execute([

                $_POST['titre'],
                $_POST['annee'],
                $_POST['auteur'],
                $_POST['editeur'],
                $_POST['theme'],
                $photo,
                $id
            ]);
        }
        elseif($table == "auteur"){

            $stmt = $cnx->prepare("
                UPDATE auteur
                SET nom=?,
                    adresse=?
                WHERE id_auteur=?
            ");

            $stmt->execute([
                $_POST['nom'],
                $_POST['adresse'],
                $id
            ]);
        }
elseif($table == "etudiant"){

            $stmt = $cnx->prepare("
                UPDATE etudiant
                SET nom=?,
                    prenom=?,
                    adresse=?,
                    email=?,
                    password=?
                WHERE id_etud=?
            ");

            $stmt->execute([

                $_POST['nom'],
                $_POST['prenom'],
                $_POST['adresse'],
                $_POST['email'],
                $_POST['mdp'],
                $id
            ]);
        }
 elseif($table == "theme"){

            $stmt = $cnx->prepare("
                UPDATE theme
                SET intitule=?
                WHERE id_theme=?
            ");

            $stmt->execute([
                $_POST['intitule'],
                $id
            ]);
        }
 elseif($table == "editeur"){

            $stmt = $cnx->prepare("
                UPDATE editeur
                SET nom=?,
                    adresse=?
                WHERE id_editeur=?
            ");

            $stmt->execute([
                $_POST['nom'],
                $_POST['adresse'],
                $id
            ]);
        }
   elseif($table == "pret"){

            $stmt = $cnx->prepare("
                UPDATE pret
                SET id_etud=?,
                    id_livre=?,
                    date_pret=?,
                    date_retour=?
                WHERE id_pret=?
            ");

            $stmt->execute([

                $_POST['etd'],
                $_POST['livre'],
                $_POST['datep'],
                $_POST['dater'],
                $id
            ]);
        }

        $message = "Modification réussie ✅";

    }catch(Exception $e){

        $message = "Erreur : ".$e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Modifier</title>

<link rel="stylesheet" href="../css/modifier.css">

</head>

<body>

<div class="container">

<h1>Gestion Modification</h1>
<form method="GET" class="choose">
<select name="table" required>
<option value="">Choisir Table</option>
<option value="livre">Livre</option>
<option value="auteur">Auteur</option>
<option value="etudiant">Etudiant</option>
<option value="theme">Theme</option>
<option value="editeur">Editeur</option>
<option value="pret">Pret</option>

</select>

<button type="submit">
Afficher
</button>

</form>

<?php
if(isset($_GET['table']) && !isset($_GET['id'])){

    $table = $_GET['table'];

    $req = $cnx->query("
        SELECT *
        FROM $table
    ");

    echo "<div class='cards'>";

    while($row = $req->fetch()){

        echo "<div class='card'>";
        if($table == "livre"){

            echo "
            <img src='".$row['photo']."'>
            <h3>".$row['titre']."</h3>
            <p>Année : ".$row['annee']."</p>
            ";
        }
        elseif($table == "auteur"){

            echo "
            <h3>".$row['nom']."</h3>
            <p>".$row['adresse']."</p>
            ";
        }
        elseif($table == "etudiant"){

            echo "
            <h3>".$row['nom']." ".$row['prenom']."</h3>
            <p>".$row['email']."</p>
            ";
        }
        elseif($table == "theme"){

            echo "
            <h3>".$row['intitule']."</h3>
            ";
        }
        elseif($table == "editeur"){

            echo "
            <h3>".$row['nom']."</h3>
            <p>".$row['adresse']."</p>
            ";
        }
        elseif($table == "pret"){

            echo "
            <h3>Prêt #".$row['id_pret']."</h3>
            <p>Date : ".$row['date_pret']."</p>
            ";
        }

        echo "
        <a class='btn'
        href='modifier.php?table=".$table."&id=".reset($row)."'>
        Modifier
        </a>
        ";

        echo "</div>";
    }

    echo "</div>";
}
if(isset($_GET['table']) && isset($_GET['id'])){

    $table = $_GET['table'];
    $id    = $_GET['id'];
    if($table == "livre"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM livre
            WHERE id_livre=?
        ");
    }
    elseif($table == "auteur"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM auteur
            WHERE id_auteur=?
        ");
    }

    elseif($table == "etudiant"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM etudiant
            WHERE id_etud=?
        ");
    }

    elseif($table == "theme"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM theme
            WHERE id_theme=?
        ");
    }

    elseif($table == "editeur"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM editeur
            WHERE id_editeur=?
        ");
    }

    elseif($table == "pret"){

        $stmt = $cnx->prepare("
            SELECT *
            FROM pret
            WHERE id_pret=?
        ");
    }

    $stmt->execute([$id]);

    $data = $stmt->fetch();

?>

<div class="form-box">

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="table" value="<?= $table ?>">
<input type="hidden" name="id" value="<?= $id ?>">

<h2>
Modifier <?= strtoupper($table) ?>
</h2>

<?php
if($table == "livre"){
?>

<input type="text"
name="titre"
value="<?= $data['titre'] ?>"
placeholder="Titre">

<input type="number"
name="annee"
value="<?= $data['annee'] ?>"
placeholder="Année">

<select name="auteur">

<?php
$aut = $cnx->query("SELECT * FROM auteur");

while($a = $aut->fetch()){
?>

<option value="<?= $a['id_auteur'] ?>"
<?php
if($a['id_auteur'] == $data['id_auteur']){
echo "selected";
}
?>
>
<?= $a['nom'] ?>
</option>

<?php } ?>

</select>

<select name="editeur">

<?php
$ed = $cnx->query("SELECT * FROM editeur");

while($e = $ed->fetch()){
?>

<option value="<?= $e['id_editeur'] ?>"
<?php
if($e['id_editeur'] == $data['id_editeur']){
echo "selected";
}
?>
>
<?= $e['nom'] ?>
</option>

<?php } ?>

</select>

<select name="theme">

<?php
$th = $cnx->query("SELECT * FROM theme");

while($t = $th->fetch()){
?>

<option value="<?= $t['id_theme'] ?>"
<?php
if($t['id_theme'] == $data['id_theme']){
echo "selected";
}
?>
>
<?= $t['intitule'] ?>
</option>

<?php } ?>

</select>

<input type="hidden"
name="oldphoto"
value="<?= $data['photo'] ?>">

<img src="<?= $data['photo'] ?>">

<input type="file" name="photo">

<?php
}
elseif($table == "auteur"){
?>

<input type="text"
name="nom"
value="<?= $data['nom'] ?>">

<input type="text"
name="adresse"
value="<?= $data['adresse'] ?>">

<?php
}

elseif($table == "etudiant"){
?>

<input type="text"
name="nom"
value="<?= $data['nom'] ?>">

<input type="text"
name="prenom"
value="<?= $data['prenom'] ?>">

<input type="text"
name="adresse"
value="<?= $data['adresse'] ?>">

<input type="email"
name="email"
value="<?= $data['email'] ?>">

<input type="password"
name="mdp"
value="<?= $data['password'] ?>">

<?php
}
elseif($table == "theme"){
?>

<input type="text"
name="intitule"
value="<?= $data['intitule'] ?>">

<?php
}
elseif($table == "editeur"){
?>

<input type="text"
name="nom"
value="<?= $data['nom'] ?>">

<input type="text"
name="adresse"
value="<?= $data['adresse'] ?>">

<?php
}
elseif($table == "pret"){
?>

<input type="number"
name="etd"
value="<?= $data['id_etud'] ?>">

<input type="number"
name="livre"
value="<?= $data['id_livre'] ?>">

<input type="date"
name="datep"
value="<?= $data['date_pret'] ?>">

<input type="date"
name="dater"
value="<?= $data['date_retour'] ?>">

<?php } ?>

<button type="submit" name="update">
Enregistrer
</button>

</form>

</div>

<?php } ?>

<?php
if($message != ""){
echo "<div class='msg'>$message</div>";
}
?>

</div>

</body>
</html>