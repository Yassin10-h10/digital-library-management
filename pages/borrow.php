<?php
session_start();
require_once("../config/config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$pdo = new PDO(
    "mysql:host=$srv;dbname=$db;charset=utf8mb4",
    $user,
    $pw,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM pret WHERE id_pret = ?");
    $stmt->execute([$id]);

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$sql = "
SELECT
    p.id_pret,
    e.nom AS etudiant_nom,
    e.prenom AS etudiant_prenom,
    e.email,
    l.titre AS livre_titre,
    p.date_pret,
    p.date_retour,
    CASE
        WHEN p.date_retour < CURDATE() THEN 'Retour en retard'
        WHEN p.date_retour = CURDATE() THEN 'À rendre aujourd''hui'
        ELSE 'En cours'
    END AS statut
FROM pret p
LEFT JOIN etudiant e ON p.id_etud = e.id_etud
LEFT JOIN livre l ON p.id_livre = l.id_livre
ORDER BY p.date_pret DESC
";

$borrows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$total = count($borrows);
$en_cours = 0;
$retard = 0;
$today = 0;

foreach ($borrows as $b) {
    if ($b['statut'] === 'En cours') $en_cours++;
    if ($b['statut'] === 'Retour en retard') $retard++;
    if ($b['statut'] === "À rendre aujourd'hui") $today++;
}

$search = $_GET['search'] ?? '';

if ($search) {
    $borrows = array_filter($borrows, function($b) use ($search){
        return stripos($b['etudiant_nom'], $search) !== false ||
               stripos($b['etudiant_prenom'], $search) !== false ||
               stripos($b['livre_titre'], $search) !== false;
    });
}

function badge($s){
    return match($s){
        'Retour en retard' => 'danger',
        "À rendre aujourd'hui" => 'warning',
        default => 'success'
    };
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Emprunts</title>
<link rel="stylesheet" href="../css/br.css">
</head>
<body>

<header class="topbar">
    <div>
        <h1> Emprunts </h1>
        <p>Gestion intelligente des prêts</p>
    </div>
    <a href="menu1.php" class="btn-back">← Retour</a>
</header>

<main class="container">

<div class="grid">

    <div class="card">
        <h3><?= $en_cours ?></h3>
        <p>En cours</p>
    </div>

    <div class="card danger-card">
        <h3><?= $retard ?></h3>
        <p>En retard</p>
    </div>

    <div class="card warning-card">
        <h3><?= $today ?></h3>
        <p>Aujourd'hui</p>
    </div>

    <div class="card primary-card">
        <h3><?= $total ?></h3>
        <p>Total</p>
    </div>

</div>

<form method="GET" class="search">
    <input type="text" name="search" placeholder="Rechercher étudiant ou livre..." value="<?= htmlspecialchars($search) ?>">
</form>

<div class="table-container">

<table>

<thead>
<tr>
    <th>ID</th>
    <th>Étudiant</th>
    <th>Email</th>
    <th>Livre</th>
    <th>Emprunt</th>
    <th>Retour</th>
    <th>Statut</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php if(empty($borrows)): ?>
<tr>
    <td colspan="8" class="empty">Aucun résultat trouvé</td>
</tr>
<?php endif; ?>

<?php foreach($borrows as $b): ?>

<tr>

<td>#<?= $b['id_pret'] ?></td>

<td>
    <strong><?= htmlspecialchars($b['etudiant_nom']) ?></strong><br>
    <small><?= htmlspecialchars($b['etudiant_prenom']) ?></small>
</td>

<td><?= htmlspecialchars($b['email']) ?></td>

<td><?= htmlspecialchars($b['livre_titre']) ?></td>

<td><?= $b['date_pret'] ?></td>

<td><?= $b['date_retour'] ?></td>

<td>
    <span class="badge <?= badge($b['statut']) ?>">
        <?= $b['statut'] ?>
    </span>
</td>

<td>
<div class="actions">

<a href="?delete=<?= $b['id_pret'] ?>" class="btn-delete" onclick="return confirm('Supprimer cet emprunt ?')">🗑 Supprimer</a>

<?php if($b['statut'] === 'Retour en retard'): ?>
<a href="mailto:<?= htmlspecialchars($b['email']) ?>" class="btn-contact">✉ Contacter</a>
<?php endif; ?>

</div>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</main>

</body>
</html>