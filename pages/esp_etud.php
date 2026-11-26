<?php
session_start();
require_once("../config/config.php");
try {
    $pdo = new PDO(
        "mysql:host=$srv;dbname=$db;charset=utf8mb4",
        $user,
        $pw,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
if (!isset($_SESSION['id_etud'])) {
    header("Location: login.php");
    exit;
}

$id_etud = (int) $_SESSION['id_etud'];
$flash_success = "";
$flash_error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_livre    = (int) ($_POST['id_livre']    ?? 0);
    $date_pret   = trim($_POST['date_pret']    ?? '');
    $date_retour = trim($_POST['date_retour']  ?? '');

    $errors = [];

    if ($id_livre <= 0)  $errors[] = "Livre invalide";
    if (!$date_pret)     $errors[] = "Date d'emprunt obligatoire";
    if (!$date_retour)   $errors[] = "Date de retour obligatoire";

    if ($date_pret && $date_retour && $date_retour <= $date_pret) {
        $errors[] = "La date de retour doit être après la date d'emprunt";
    }
    if ($id_livre > 0) {
        $chk = $pdo->prepare("SELECT id_livre FROM livre WHERE id_livre = ?");
        $chk->execute([$id_livre]);
        if (!$chk->fetch()) $errors[] = "Livre introuvable";
    }
    if (empty($errors)) {
        $dup = $pdo->prepare("
            SELECT id_pret FROM pret
            WHERE id_etud = ? AND id_livre = ? AND date_retour >= CURDATE()
        ");
        $dup->execute([$id_etud, $id_livre]);
        if ($dup->fetch()) $errors[] = "Vous avez déjà emprunté ce livre";
    }
    if (empty($errors)) {
        $ins = $pdo->prepare("
            INSERT INTO pret (id_etud, id_livre, date_pret, date_retour)
            VALUES (?, ?, ?, ?)
        ");
        $ins->execute([$id_etud, $id_livre, $date_pret, $date_retour]);
        $flash_success = "Emprunt enregistré avec succès !";
    } else {
        $flash_error = implode("<br>", $errors);
    }
}
$livres = $pdo->query("
    SELECT
        l.id_livre,
        l.titre,
        l.annee,
        a.nom   AS auteur,
        e.nom   AS editeur,
        t.intitule AS theme
    FROM livre l
    LEFT JOIN auteur  a ON l.id_auteur  = a.id_auteur
    LEFT JOIN editeur e ON l.id_editeur = e.id_editeur
    LEFT JOIN theme   t ON l.id_theme   = t.id_theme
    ORDER BY l.titre ASC
")->fetchAll(PDO::FETCH_ASSOC);

$total = count($livres);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Étudiant — Bibliothèque</title>
    <link rel="stylesheet" href="../css/espace-etud.css">
</head>
<body>
<header class="header">
    <div class="logo">
        <span class="logo-mark">BS</span>
        <span class="logo-text">Boo_sTr</span>
    </div>
    <nav class="header-nav">
        <a href="emprunts.php" class="nav-chip">Mes emprunts</a>
        <a href="deconexionetude.php"       class="nav-chip">Déconnexion</a>
    </nav>
</header>
<div class="hero">
    <div class="hero-label">Espace Étudiant</div>
    <h1>Catalogue des <em>livres</em></h1>
    <p class="hero-sub">Parcourez le catalogue et empruntez en quelques secondes.</p>
</div>
<div class="flash">
    <?php if ($flash_success): ?>
        <div class="flash-success">✅ <?= htmlspecialchars($flash_success) ?></div>
    <?php endif; ?>
    <?php if ($flash_error): ?>
        <div class="flash-error">⚠️ <?= $flash_error /* already escaped per error */ ?></div>
    <?php endif; ?>
</div>
<div class="filter-bar">
    <div class="search-wrap">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
        </svg>
        <input
            class="search-input"
            type="text"
            id="searchInput"
            placeholder="Chercher un titre, auteur…"
            oninput="filterCards()"
        >
    </div>
    <div class="count-badge" id="countBadge"><?= $total ?> livre<?= $total !== 1 ? 's' : '' ?></div>
</div>
<div class="books-grid" id="booksGrid">

    <?php if (empty($livres)): ?>
        <div class="empty-state">
            <span style="font-size:3rem">📭</span>
            <p>Aucun livre dans le catalogue pour l'instant.</p>
        </div>
    <?php else: ?>
        <?php foreach ($livres as $l): ?>
        <div class="card"
             data-search="<?= strtolower(htmlspecialchars($l['titre'] . ' ' . $l['auteur'] . ' ' . $l['theme'])) ?>">

            <div style="display:flex; gap:14px; align-items:flex-start">
                <div class="card-thumb">📖</div>
                <div class="card-body">
                    <div class="card-title"><?= htmlspecialchars($l['titre']) ?></div>
                    <div class="card-meta">
                        <?php if ($l['auteur']): ?>
                        <div class="meta-row">
                            <span class="meta-icon">✍</span>
                            <?= htmlspecialchars($l['auteur']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($l['editeur']): ?>
                        <div class="meta-row">
                            <span class="meta-icon">🏢</span>
                            <?= htmlspecialchars($l['editeur']) ?>
                        </div>
                        <?php endif; ?>
                        <?php if ($l['theme']): ?>
                        <div class="meta-row">
                            <span class="meta-icon">🔖</span>
                            <?= htmlspecialchars($l['theme']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <?php if ($l['annee']): ?>
                    <span class="year-tag"><?= (int)$l['annee'] ?></span>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>

                <button
                    class="borrow-btn"
                    onclick="openModal(<?= (int)$l['id_livre'] ?>, <?= htmlspecialchars(json_encode($l['titre'])) ?>)"
                >
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Emprunter
                </button>
            </div>

        </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
<div class="modal-overlay" id="modalOverlay">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">

        <div class="modal-header">
            <div>
                <div class="modal-title" id="modalTitle">Emprunter</div>
                <div class="modal-book-name" id="modalBookName"></div>
            </div>
            <button class="modal-close" onclick="closeModal()" aria-label="Fermer">×</button>
        </div>

        <form method="POST">
            <input type="hidden" name="id_livre" id="id_livre">

            <div class="modal-body">
                <div class="field">
                    <label for="date_pret">Date d'emprunt</label>
                    <input type="date" name="date_pret" id="date_pret" required>
                </div>
                <div class="field">
                    <label for="date_retour">Date de retour</label>
                    <input type="date" name="date_retour" id="date_retour" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal()">Annuler</button>
                <button type="submit" class="btn-submit">✓ Confirmer l'emprunt</button>
            </div>
        </form>

    </div>
</div>

<script>
const today = new Date().toISOString().split('T')[0];
document.getElementById('date_pret').min   = today;
document.getElementById('date_retour').min = today;

document.getElementById('date_pret').addEventListener('change', function () {
    document.getElementById('date_retour').min = this.value || today;
});
function openModal(id, titre) {
    document.getElementById('id_livre').value   = id;
    document.getElementById('modalBookName').textContent = titre;
    document.getElementById('modalOverlay').classList.add('open');
    document.getElementById('date_pret').value    = '';
    document.getElementById('date_retour').value  = '';
}
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
}
document.getElementById('modalOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeModal();
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
});
function filterCards() {
    const q     = document.getElementById('searchInput').value.toLowerCase().trim();
    const cards = document.querySelectorAll('#booksGrid .card');
    let visible = 0;

    cards.forEach(card => {
        const match = !q || card.dataset.search.includes(q);
        card.style.display = match ? '' : 'none';
        if (match) visible++;
    });

    document.getElementById('countBadge').textContent =
        visible + ' livre' + (visible !== 1 ? 's' : '');
}
</script>

</body>
</html>