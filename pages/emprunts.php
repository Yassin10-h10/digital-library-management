<?php
session_start();
require_once("../config/config.php");

$pdo = new PDO(
    "mysql:host=$srv;dbname=$db;charset=utf8mb4",
    $user,
    $pw,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

if (!isset($_SESSION['id_etud'])) {
    header("Location: login.php");
    exit;
}

$id_etud = (int) $_SESSION['id_etud'];

$sql = "
SELECT 
    p.id_pret,
    l.titre,
    p.date_pret,
    p.date_retour,
    CASE
        WHEN p.date_retour < CURDATE() THEN 'En retard'
        WHEN p.date_retour = CURDATE() THEN 'Aujourd\'hui'
        ELSE 'En cours'
    END AS statut
FROM pret p
JOIN livre l ON l.id_livre = p.id_livre
WHERE p.id_etud = ?
ORDER BY p.date_pret DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_etud]);
$emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mes emprunts</title>
    <link rel="stylesheet" href="../css/espa.css">
</head>
<body>

<header class="header">
    <div class="logo">
        Mes emprunts
    </div>

    <nav class="header-nav">
        <a href="esp_etud.php" class="nav-chip">&#8592;Back</a>
        <a href="deconexionetude.php" class="nav-chip">Déconnexion</a>
    </nav>
    <style>
@import url('https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Outfit:wght@300;400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap');

:root {
  --bg: #070a1c;
  --card: rgba(255, 255, 255, 0.05);
  --card-hover: rgba(255, 255, 255, 0.08);
  --border: rgba(255, 255, 255, 0.1);
  --text: #eaf0ff;
  --muted: #9aa7c7;
  --blue: #4f8ef7;
  --green: #2ee59d;
  --red: #ff5a7a;
  --radius: 16px;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  min-height: 100vh;
  color: var(--text);
  font-family: 'Outfit', sans-serif;
  background:
    radial-gradient(ellipse at 12% 0%, rgba(79, 142, 247, 0.2), transparent 40%),
    radial-gradient(ellipse at 90% 100%, rgba(46, 229, 157, 0.1), transparent 40%),
    linear-gradient(135deg, #070a1c, #101a3c 55%, #070a1c);
  background-attachment: fixed;
}

.header {
  position: sticky;
  z-index: 10;
  top: 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 40px;
  border-bottom: 1px solid var(--border);
  background: rgba(10, 14, 40, 0.72);
  backdrop-filter: blur(20px);
}

.logo {
  font-size: 18px;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.header-nav {
  display: flex;
  gap: 10px;
}

.nav-chip {
  padding: 8px 14px;
  border: 1px solid var(--border);
  border-radius: 999px;
  color: var(--muted);
  font-size: 13px;
  text-decoration: none;
  transition: 0.25s ease;
}

.nav-chip:hover {
  border-color: var(--blue);
  background: var(--card);
  color: var(--text);
}

.container {
  width: min(1100px, calc(100% - 40px));
  margin: 0 auto;
  padding: 48px 0;
}

h2 {
  margin-bottom: 20px;
  font-family: 'Instrument Serif', serif;
  font-size: clamp(30px, 5vw, 42px);
  font-weight: 400;
}

table {
  width: 100%;
  margin-top: 20px;
  overflow: hidden;
  border: 1px solid var(--border);
  border-collapse: separate;
  border-spacing: 0;
  border-radius: var(--radius);
  background: var(--card);
  backdrop-filter: blur(12px);
}

th,
td {
  padding: 15px 18px;
  text-align: left;
}

th {
  border-bottom: 1px solid var(--border);
  background: rgba(255, 255, 255, 0.04);
  color: var(--muted);
  font-family: 'DM Mono', monospace;
  font-size: 12px;
  font-weight: 500;
}

td {
  border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  font-size: 14px;
}

tr:last-child td {
  border-bottom: 0;
}

tbody tr {
  transition: background 0.2s ease;
}

tbody tr:hover {
  background: var(--card-hover);
}

td:last-child {
  font-weight: 600;
}

.status-retard {
  color: var(--red);
}

.status-ok {
  color: var(--green);
}

.status-today {
  color: var(--blue);
}

.empty {
  padding: 40px;
  color: var(--muted);
  text-align: center;
}

@media (max-width: 768px) {
  .header {
    padding: 14px 20px;
  }

  .container {
    width: min(100% - 24px, 1100px);
    padding: 32px 0;
  }

  table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }

  th,
  td {
    padding: 12px;
  }
}
    </style>
</header>

<div class="container" style="padding:40px">

    <h2>Mes livres empruntés</h2>

    <table style="width:100%; margin-top:20px; border-collapse:collapse">
        <tr>
            <th>Livre</th>
            <th>Date emprunt</th>
            <th>Date retour</th>
            <th>Statut</th>
        </tr>

        <?php foreach ($emprunts as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['titre']) ?></td>
            <td><?= $e['date_pret'] ?></td>
            <td><?= $e['date_retour'] ?></td>
            <td><?= $e['statut'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>