<?php
require_once("../config/config.php");
require_once("side.php");

$message = "";

if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

if(isset($_POST['save'])){

$t = $_POST['table'];

try {

    if($t == "auteur"){

        $stmt = $cnx->prepare("
            INSERT INTO auteur (nom, adresse)
            VALUES (:nom, :adresse)
        ");

        $stmt->execute([
            ':nom' => $_POST['nom'],
            ':adresse' => $_POST['adresse']
        ]);
    }

    elseif($t == "livre"){
        $photoName = time() . "_" . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoName);

        $photoPath = "uploads/" . $photoName;

        $stmt = $cnx->prepare("
            INSERT INTO livre (titre, annee, id_auteur, id_editeur, id_theme, photo)
            VALUES (:titre, :annee, :aut, :ed, :th, :photo)
        ");

        $stmt->execute([
            ':titre' => $_POST['titre'],
            ':annee' => $_POST['annee'],
            ':aut' => $_POST['auteur'],
            ':ed' => $_POST['editeur'],
            ':th' => $_POST['theme'],
            ':photo' => $photoPath
        ]);
    }

    elseif($t == "etudiant"){

        $stmt = $cnx->prepare("
            INSERT INTO etudiant (nom, prenom, adresse, email, password)
            VALUES (:nom, :prenom, :adresse, :email, :pass)
        ");

        $stmt->execute([
            ':nom' => $_POST['nom'],
            ':prenom' => $_POST['prenom'],
            ':adresse' => $_POST['adresse'],
            ':email' => $_POST['email'],
            ':pass' => $_POST['mdp']
        ]);
    }

    elseif($t == "theme"){

        $stmt = $cnx->prepare("
            INSERT INTO theme (intitule)
            VALUES (:intitule)
        ");

        $stmt->execute([
            ':intitule' => $_POST['intitule']
        ]);
    }

    elseif($t == "editeur"){

        $stmt = $cnx->prepare("
            INSERT INTO editeur (nom, adresse)
            VALUES (:nom, :adresse)
        ");

        $stmt->execute([
            ':nom' => $_POST['nom'],
            ':adresse' => $_POST['adresse']
        ]);
    }

    elseif($t == "pret"){

        $stmt = $cnx->prepare("
            INSERT INTO pret (id_etud, id_livre, date_pret, date_retour)
            VALUES (:etd, :livre, :datep, :dater)
        ");

        $stmt->execute([
            ':etd' => $_POST['etd'],
            ':livre' => $_POST['livre'],
            ':datep' => $_POST['datep'],
            ':dater' => $_POST['dater']
        ]);
    }

    $message = "Ajout réussi ";

} catch(Exception $e){
    $message = "Erreur : " . $e->getMessage();
}

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Service</title>
<link rel="stylesheet" href="../css/choi.css">
</head>

<body>

<div class="box">

<?php if(!isset($_POST['table']) && !isset($_POST['save'])) { ?>

<form method="POST" enctype="multipart/form-data">

    <h2>Choose Table</h2>

    <select name="table" required>
        <option value="auteur">Auteur</option>
        <option value="livre">Livre</option>
        <option value="etudiant">Etudiant</option>
        <option value="theme">Theme</option>
        <option value="editeur">Editeur</option>
        <option value="pret">Pret</option>
    </select>

    <button type="submit">Continuer</button>

</form>

<?php } else { ?>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="table" value="<?= $_POST['table'] ?>">

<h2>Ajouter <?= $_POST['table'] ?></h2>

<?php $t = $_POST['table']; ?>

<?php if($t == "auteur"){ ?>

<input type="text" name="nom" placeholder="Nom Auteur" required>
<input type="text" name="adresse" placeholder="Adresse" required>

<?php } elseif($t == "livre"){ ?>

<input type="text" name="titre" placeholder="Titre Livre" required>
<input type="number" name="auteur" placeholder="ID Auteur" required>
<input type="number" name="editeur" placeholder="ID Editeur" required>
<input type="number" name="theme" placeholder="ID Theme" required>
<input type="number" name="annee" placeholder="Année Edition" required>

<input type="file" name="photo" accept="image/*" required>

<?php } elseif($t == "etudiant"){ ?>

<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prenom" required>
<input type="text" name="adresse" placeholder="Adresse" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="mdp" placeholder="Password" required>

<?php } elseif($t == "theme"){ ?>

<input type="text" name="intitule" placeholder="Intitule Theme" required>

<?php } elseif($t == "editeur"){ ?>

<input type="text" name="nom" placeholder="Nom Editeur" required>
<input type="text" name="adresse" placeholder="Adresse" required>

<?php } elseif($t == "pret"){ ?>

<input type="number" name="etd" placeholder="ID Etudiant" required>
<input type="number" name="livre" placeholder="ID Livre" required>
<input type="date" name="datep" required>
<input type="date" name="dater" required>

<?php } ?>

<button type="submit" name="save">Ajouter</button>

</form>

<?php } ?>

<?php
if($message != ""){
    echo "<p style='text-align:center;color:yellow;margin-top:10px;'>$message</p>";
}
?>

</div>

</body>
</html>