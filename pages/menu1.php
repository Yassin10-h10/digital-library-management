<?php
session_start();
require_once("../config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    $fields = [];
    $params = [];

    if (!empty($email)) {
        $fields[] = "email = ?";
        $params[] = $email;
    }

    if (!empty($password)) {
        $fields[] = "password = ?";
        $params[] = $password;
    }

    if (!empty($fields)) {
        $params[] = $_SESSION['admin'];

        $sql = "UPDATE admin SET " . implode(", ", $fields) . " WHERE id_admin = ?";
        $stmt = $cnx->prepare($sql);
        $stmt->execute($params);

        if (!empty($email)) {
            $_SESSION['admin_email'] = $email;
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

$students = $cnx->query("SELECT COUNT(*) FROM etudiant")->fetchColumn();
$books = $cnx->query("SELECT COUNT(*) FROM livre")->fetchColumn();
$admins = $cnx->query("SELECT COUNT(*) FROM admin")->fetchColumn();

$latest_students = $cnx->query("
SELECT nom, prenom, email
FROM etudiant
ORDER BY id_etud DESC
LIMIT 5
");

$latest_books = $cnx->query("
SELECT titre, photo
FROM livre
ORDER BY id_livre DESC
LIMIT 5
");

$adminStmt = $cnx->prepare("SELECT email FROM admin WHERE id_admin = ?");
$adminStmt->execute([$_SESSION['admin']]);
$adminData = $adminStmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
<link rel="stylesheet" href="../css/menu121.css">
</head>

<body>

<nav class="navbar">

<div class="logo">
<i class="fa-solid fa-layer-group"></i>
Boo_StR
</div>

<div class="nav-links">

<a onclick="showPage('home', event)" class="active">
<i class="fa-solid fa-house"></i> Home
</a>

<a onclick="showPage('profile', event)">
<i class="fa-solid fa-user"></i> Profile
</a>

<a href="choisire.php">
<i class="fa-solid fa-briefcase"></i> Services
</a>

<a href="borrow.php?table=pret">
<i class="fa-solid fa-book"></i> Borrows
</a>

<a href="login.php">
<i class="fa-solid fa-right-from-bracket"></i> Log out
</a>

</div>
</nav>

<section id="home" class="page active">

<h1>👋 Welcome Admin Dashboard</h1>

<div class="cards">

<div class="card">
<i class="fa-solid fa-user-graduate"></i>
<p>Students</p>
<h2><?= $students ?></h2>
</div>

<div class="card">
<i class="fa-solid fa-book"></i>
<p>Books</p>
<h2><?= $books ?></h2>
</div>

<div class="card">
<i class="fa-solid fa-user-shield"></i>
<p>Admins</p>
<h2><?= $admins ?></h2>
</div>

</div>

<div class="latest-container">

<div class="latest-box">
<h2><i class="fa-solid fa-user-clock"></i> Latest Students</h2>
<ul>
<?php while($s = $latest_students->fetch(PDO::FETCH_ASSOC)) { ?>
<li>
<b><?= $s['nom']." ".$s['prenom'] ?></b><br>
<small><?= $s['email'] ?></small>
</li>
<?php } ?>
</ul>
</div>

<div class="latest-box">
<h2><i class="fa-solid fa-book-medical"></i> Latest Books</h2>
<ul>
<?php while($b = $latest_books->fetch(PDO::FETCH_ASSOC)) { ?>
<li style="margin-bottom:15px;">
<img src="<?= $b['photo'] ?>" width="80">
<br>
<b><?= $b['titre'] ?></b>
</li>
<?php } ?>
</ul>
</div>

</div>

</section>

<section id="profile" class="page">

<div class="profile-container">

<div class="profile-card">


<h2>Admin</h2>
<p>Super Admin</p>

<p><?= $adminData['email'] ?? '' ?></p>

<a href="login.php">
<button>Logout</button>
</a>

</div>

<div class="settings">

<h2>⚙ Settings</h2>

<form method="POST">

<input type="email" name="email" placeholder="Change Email">
<input type="password" name="password" placeholder="Change Password">

<button type="submit">Update</button>

</form>

</div>

</div>

</section>

<script>
function showPage(page, event){
document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));
document.querySelectorAll(".nav-links a").forEach(link => link.classList.remove("active"));
event.target.classList.add("active");
document.getElementById(page).classList.add("active");
}
</script>

</body>
</html>

