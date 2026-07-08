<?php
session_start();

// GESTION DE LA DÉCONNEXION
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy(); // Détruit la session
    header('Location: login.php'); // Redirige vers la page de login
    exit();
}

// BARRIÈRE DE SÉCURITÉ
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: login.php'); exit();
}

try {
    $db = new PDO('mysql:host=localhost;dbname=portfolio3;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// --- API AJAX : TRAITEMENT DE LA MISE À JOUR DE L'ORDRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (isset($data['id']) && isset($data['ordre'])) {
        $id = (int)$data['id'];
        $ordre = (int)$data['ordre'];

        $req = $db->prepare('UPDATE projets SET ordre = ? WHERE id = ?');
        $success = $req->execute([$ordre, $id]);

        echo json_encode(['success' => $success]);
        exit();
    }
}

// --- TRAITEMENT SUPPRESSION ---
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    $reqImg = $db->prepare('SELECT image FROM projets WHERE id = ?'); $reqImg->execute([$id]);
    $img = $reqImg->fetch(); if($img) @unlink("uploads/" . $img['image']);
    $db->prepare('DELETE FROM projets WHERE id = ?')->execute([$id]);
    header('Location: admin.php'); exit();
}

// --- TRAITEMENT ENREGISTRER (AJOUT / EDIT) ---
if (isset($_POST['enregistrer'])) {
    $titre = $_POST['titre']; $techs = $_POST['technologies']; $description = $_POST['description'];
    $lien_site = $_POST['lien_site']; $lien_figma = $_POST['lien_figma'];
    $id_projet = isset($_POST['id_projet']) ? (int)$_POST['id_projet'] : null;

    if ($id_projet) {
        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name']; move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . basename($imageName));
            $req = $db->prepare('UPDATE projets SET titre=?, image=?, technologies=?, description=?, lien_site=?, lien_figma=? WHERE id=?');
            $req->execute([$titre, $imageName, $techs, $description, $lien_site, $lien_figma, $id_projet]);
        } else {
            $req = $db->prepare('UPDATE projets SET titre=?, technologies=?, description=?, lien_site=?, lien_figma=? WHERE id=?');
            $req->execute([$titre, $techs, $description, $lien_site, $lien_figma, $id_projet]);
        }
    } else {
        $maxOrdre = $db->query("SELECT MAX(ordre) as max_o FROM projets")->fetch();
        $nouvelOrdre = $maxOrdre['max_o'] ? $maxOrdre['max_o'] + 1 : 1;

        $imageName = $_FILES['image']['name'];
        if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . basename($imageName))) {
            $req = $db->prepare('INSERT INTO projets(titre, image, technologies, description, lien_site, lien_figma, ordre) VALUES(?, ?, ?, ?, ?, ?, ?)');
            $req->execute([$titre, $imageName, $techs, $description, $lien_site, $lien_figma, $nouvelOrdre]);
        }
    }
    header('Location: admin.php'); exit();
}

$projet_a_modifier = null;
if (isset($_GET['modifier'])) {
    $id_mod = (int)$_GET['modifier'];
    $reqMod = $db->prepare('SELECT * FROM projets WHERE id = ?'); $reqMod->execute([$id_mod]);
    $projet_a_modifier = $reqMod->fetch(PDO::FETCH_ASSOC);
}

// Récupération triée par ordre numérique croissant
$projets = $db->query('SELECT * FROM projets ORDER BY ordre ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-box { background: #2d2030; padding: 20px; border-radius: 10px; margin-bottom: 20px; max-width: 500px;}
        input, textarea, button { display: block; width: 100%; margin-bottom: 10px; padding: 8px; border-radius: 5px; border: none; box-sizing: border-box;}
        input, textarea { background: #1a121c; color: white; }
        button { background: #a855f7; color: white; cursor: pointer; font-weight: bold; padding: 12px;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { padding: 10px; border-bottom: 1px solid #38293b; text-align: left;}

        /* Styles Drag & Drop */
        tbody tr { cursor: grab; transition: background 0.2s; }
        tbody tr:active { cursor: grabbing; }
        tbody tr.dragging { opacity: 0.5; background: #38293b; }
        .handle { font-size: 20px; padding-right: 10px; color: #a855f7; cursor: grab; user-select: none;}

        /* Style input nombre */
        .order-input { width: 60px; padding: 5px; text-align: center; border-radius: 4px; border: 1px solid #38293b; background: #1a121c; color: white; display: inline-block; margin: 0; }
        .btn-edit { color: #a855f7; text-decoration: none; font-weight: bold;}
        .btn-del { color: #ff5555; text-decoration: none; margin-left: 10px;}
    </style>
</head>
<body style="padding: 40px;">

<h1>Gestion de l'Espace Projets</h1>

<!-- BARRE DE NAVIGATION ADMIM -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: #1a121c; padding: 15px; border-radius: 8px; border: 1px solid #38293b;">
    <a href="index.php" style="color: #a855f7; text-decoration: none; font-weight: bold;"><- Retour au site vitrine</a>
    <!-- Ce lien force l'action logout en haut du script PHP -->
    <a href="admin.php?action=logout" style="background: #ff3333; color: white; text-decoration: none; padding: 8px 18px; border-radius: 5px; font-weight: bold; font-size: 14px; transition: background 0.2s;" onmouseover="this.style.background='#cc0000'" onmouseout="this.style.background='#ff3333'">
        🚪 Se déconnecter
    </a>
</div>
<!-- FORMULAIRE -->
<div class="admin-box">
    <h3><?= $projet_a_modifier ? "✏️ Modifier le projet" : "➕ Ajouter un Projet" ?></h3>
    <form action="admin.php" method="POST" enctype="multipart/form-data">
        <?php if ($projet_a_modifier): ?><input type="hidden" name="id_projet" value="<?= $projet_a_modifier['id'] ?>"><?php endif; ?>
        <input type="text" name="titre" placeholder="Titre" value="<?= htmlspecialchars($projet_a_modifier['titre'] ?? '') ?>" required>
        <input type="text" name="technologies" placeholder="Technologies" value="<?= htmlspecialchars($projet_a_modifier['technologies'] ?? '') ?>" required>
        <textarea name="description" placeholder="Résumé..." rows="4" required><?= htmlspecialchars($projet_a_modifier['description'] ?? '') ?></textarea>
        <input type="url" name="lien_site" placeholder="Lien Site" value="<?= htmlspecialchars($projet_a_modifier['lien_site'] ?? '') ?>">
        <input type="url" name="lien_figma" placeholder="Lien Figma" value="<?= htmlspecialchars($projet_a_modifier['lien_figma'] ?? '') ?>">
        <input type="file" name="image" accept="image/*" style="background: transparent; color: white;">
        <button type="submit" name="enregistrer">Sauvegarder</button>
    </form>
</div>

<!-- TABLEAU -->
<h3>Projets Existants <span style="font-size: 13px; font-weight: normal; color: #aaa; margin-left: 15px;">(Glissez-déposez les lignes ou changez le nombre pour réordonner)</span></h3>
<table>
    <thead>
    <tr>
        <th></th>
        <th>Position (Ordre)</th>
        <th>Aperçu</th>
        <th>Titre</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody id="draggable-table">
    <?php foreach($projets as $p): ?>
        <tr draggable="true" data-id="<?= $p['id'] ?>">
            <td><span class="handle">☰</span></td>
            <td>
                <!-- Saisie du nombre pour modifier directement la place -->
                <input type="number" class="order-input" value="<?= $p['ordre'] ?>" data-id="<?= $p['id'] ?>">
            </td>
            <td><img src="uploads/<?= htmlspecialchars($p['image']) ?>" width="40" height="40" style="object-fit: cover; border-radius: 5px;"></td>
            <td><?= htmlspecialchars($p['titre']) ?></td>
            <td>
                <a class="btn-edit" href="admin.php?modifier=<?= $p['id'] ?>">✏️ Modifier</a>
                <a class="btn-del" href="admin.php?supprimer=<?= $p['id'] ?>" onclick="return confirm('Supprimer ?')">❌ Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<script>
    const tbody = document.getElementById('draggable-table');

    // --- 1. SÉCURISATION ET MISE À JOUR EN BASE DE DONNÉES (AJAX) ---
    function updateOrderInDB(idProject, newOrderValue) {
        fetch('admin.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: idProject, ordre: newOrderValue })
        })
            .then(response => response.json())
            .then(data => {
                if(!data.success) alert("Erreur lors de la sauvegarde du positionnement.");
            });
    }

    // Réattribue les numéros d'ordre de haut en bas après un Drag & Drop
    function recalculateAllOrders() {
        const rows = tbody.querySelectorAll('tr');
        rows.forEach((row, index) => {
            const newOrder = index + 1;
            const input = row.querySelector('.order-input');
            input.value = newOrder; // Met à jour le champ visuel
            updateOrderInDB(row.getAttribute('data-id'), newOrder); // Enregistre en BDD
        });
    }

    // --- 2. LOGIQUE DU TEXTE / CHAMP NUMÉRIQUE MANUEL ---
    tbody.addEventListener('change', function(e) {
        if (e.target.classList.contains('order-input')) {
            const id = e.target.getAttribute('data-id');
            const newOrderValue = parseInt(e.target.value) || 0;

            // Enregistre la valeur tapée directement
            updateOrderInDB(id, newOrderValue);

            // Recharge doucement la page pour réordonner visuellement le tableau proprement
            setTimeout(() => { window.location.reload(); }, 300);
        }
    });

    // --- 3. LOGIQUE DU DRAG AND DROP (GLISSER-DÉPOSER) ---
    let dragSrcEl = null;

    tbody.addEventListener('dragstart', function(e) {
        if(e.target.tagName === 'TR') {
            dragSrcEl = e.target;
            e.target.classList.add('dragging');
        }
    });

    tbody.addEventListener('dragend', function(e) {
        if(e.target.tagName === 'TR') {
            e.target.classList.remove('dragging');
            recalculateAllOrders();
        }
    });

    tbody.addEventListener('dragover', function(e) {
        e.preventDefault();
        const draggingRow = tbody.querySelector('.dragging');
        const currentTarget = e.target.closest('tr');

        if (currentTarget && currentTarget !== draggingRow) {
            const bounding = currentTarget.getBoundingClientRect();
            const offset = e.clientY - bounding.top;

            // Détermine si on glisse vers le haut ou vers le bas de l'élément cible
            if (offset > bounding.height / 2) {
                currentTarget.after(draggingRow);
            } else {
                currentTarget.before(draggingRow);
            }
        }
    });
</script>
</body>
</html>