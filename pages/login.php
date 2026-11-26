<?php
require_once("../config/config2.php");
session_start();

$message  = "";
$msg_form = "";

if(isset($_POST['login'])){
    $stmt = $cnx->prepare("SELECT * FROM admin WHERE id_admin = :id");
    $stmt->execute([':id' => $_POST['idadmin']]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$admin)                                      { $message = "ID incorrect";           $msg_form = "login"; }
    elseif($admin['email']    != $_POST['email'])    { $message = "Email incorrect";        $msg_form = "login"; }
    elseif($admin['username'] != $_POST['username']) { $message = "Username incorrect";     $msg_form = "login"; }
    elseif($admin['password'] != $_POST['password']) { $message = "Mot de passe incorrect"; $msg_form = "login"; }
    else {
        $_SESSION['admin'] = $admin['id_admin'];
        header("Location: menu1.php"); exit();
    }
}

if(isset($_POST['register'])){

    $check = $cnx->prepare("
        SELECT * FROM etudiant
        WHERE nom = :nom
        AND prenom = :prenom
        AND adresse = :adresse
        AND email = :email
        AND password = :password
    ");

    $check->execute([
        ':nom'      => $_POST['firstname'],
        ':prenom'   => $_POST['lastname'],
        ':adresse'  => $_POST['addre'],
        ':email'    => $_POST['email'],
        ':password' => $_POST['password_etd']
    ]);

    $etudiant = $check->fetch(PDO::FETCH_ASSOC);

    if($etudiant){

        $_SESSION['id_etud'] = $etudiant['id_etud'];
        header("Location: esp_etud.php");
        exit();

    }else{

        $insert = $cnx->prepare("
            INSERT INTO etudiant
            (nom, prenom, adresse, email, password)
            VALUES
            (:nom, :prenom, :adresse, :email, :password)
        ");

        $insert->execute([
            ':nom'      => $_POST['firstname'],
            ':prenom'   => $_POST['lastname'],
            ':adresse'  => $_POST['addre'],
            ':email'    => $_POST['email'],
            ':password' => $_POST['password_etd']
        ]);

        $_SESSION['id_etud'] = $cnx->lastInsertId();
        header("Location: esp_etud.php");
        exit();
    }
}

$active = ($msg_form === "register") ? "register" : "login";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bibliothèque — Connexion</title>
<link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="blob1"></div>
<div class="blob2"></div>
<div class="blob3"></div>

<div class="card">

    <div class="logo-row">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="#93C5FD" stroke-width="2" width="18" height="18">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
        </div>
        <div>
            <div class="logo-text">Bibliothèque</div>
            <div class="logo-sub">Système de gestion</div>
        </div>
    </div>

    <div class="tabs">
        <button class="tab" id="tab-login" onclick="show('login')">Connexion admin</button>
        <button class="tab" id="tab-register" onclick="show('register')">Espace étudiant</button>
    </div>

    <!-- LOGIN -->
    <div class="panel" id="panel-login">
        <div>
            <div class="section-title">Bon retour</div>
            <div class="section-sub">Connectez-vous à votre espace administrateur</div>
        </div>
        <div class="divider"></div>

        <?php if($msg_form === "login"): ?>
        <div class="msg-err"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <label>ID administrateur</label>
                <div class="finput">
                    <input type="number" name="idadmin" placeholder="Votre ID"
                           value="<?= $msg_form==='login' ? htmlspecialchars($_POST['idadmin']??'') : '' ?>" required>
                </div>
            </div>
            <div class="field">
                <label>Adresse e-mail</label>
                <div class="finput">
                    <input type="email" name="email" placeholder="admin@biblio.ma"
                           value="<?= $msg_form==='login' ? htmlspecialchars($_POST['email']??'') : '' ?>" required>
                </div>
            </div>
            <div class="field">
                <label>Nom d'utilisateur</label>
                <div class="finput">
                    <input type="text" name="username" placeholder="Username"
                           value="<?= $msg_form==='login' ? htmlspecialchars($_POST['username']??'') : '' ?>" required>
                </div>
            </div>
            <div class="field">
                <label>Mot de passe</label>
                <div class="finput">
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn btn-blue">Se connecter</button>
        </form>
        <div class="switch-txt">Espace étudiant ? <span onclick="show('register')">Accéder</span></div>
    </div>

    <!-- REGISTER -->
    <div class="panel" id="panel-register">
        <div>
            <div class="section-title">Espace étudiant</div>
            <div class="section-sub">Entrez vos informations pour accéder ou créer votre compte</div>
        </div>
        <div class="divider"></div>

        <?php if($msg_form === "register"): ?>
        <div class="msg-err"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="field">
                <label>Nom</label>
                <div class="finput">
                    <input type="text" name="firstname" placeholder="Nom de famille"
                           value="<?= $msg_form==='register' ? htmlspecialchars($_POST['firstname']??'') : '' ?>"
                           autocomplete="off" required>
                </div>
            </div>
            <div class="field">
                <label>Prénom</label>
                <div class="finput">
                    <input type="text" name="lastname" placeholder="Prénom"
                           value="<?= $msg_form==='register' ? htmlspecialchars($_POST['lastname']??'') : '' ?>"
                           autocomplete="off" required>
                </div>
            </div>
            <div class="field">
                <label>Adresse</label>
                <div class="finput">
                    <input type="text" name="addre" placeholder="Votre adresse"
                           value="<?= $msg_form==='register' ? htmlspecialchars($_POST['addre']??'') : '' ?>"
                           autocomplete="off" required>
                </div>
            </div>
            <div class="field">
                <label>Adresse e-mail</label>
                <div class="finput">
                    <input type="email" name="email" placeholder="etudiant@univ.ma"
                           value="<?= $msg_form==='register' ? htmlspecialchars($_POST['email']??'') : '' ?>"
                           autocomplete="off" required>
                </div>
            </div>
            <div class="field">
                <label>Mot de passe</label>
                <div class="finput">
                    <input type="password" name="password_etd" placeholder="••••••••"
                           autocomplete="new-password" required>
                </div>
            </div>
            <button type="submit" name="register" class="btn btn-green">Accéder / S'inscrire</button>
        </form>
        <div class="switch-txt"><a href="acceuil.php">&#8592; Retour a l'acceuil</a></div>
    </div>

</div>

<script>
const active = "<?= $active ?>";
function show(p){
    document.getElementById('panel-login').classList.toggle('show', p === 'login');
    document.getElementById('panel-register').classList.toggle('show', p === 'register');
    document.getElementById('tab-login').className    = 'tab' + (p === 'login'    ? ' active-blue'  : '');
    document.getElementById('tab-register').className = 'tab' + (p === 'register' ? ' active-green' : '');
}
show(active);
</script>

</body>
</html>