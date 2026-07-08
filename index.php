<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=portfolio3;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// NOUVEAU : On trie par l'ordre défini (plus petit au plus grand, ou inversement selon ta préférence)
$query = $db->query('SELECT * FROM projets ORDER BY ordre ASC, id DESC');
$projets = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - Projets</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .filter-section { margin-bottom: 40px; }
        .tech-tags { display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; }
        .tag-btn {
            background: #2d2030; border: 1px solid #38293b; color: white;
            padding: 6px 15px; border-radius: 20px; cursor: pointer; transition: 0.2s;
        }
        .tag-btn:hover, .tag-btn.active { background: #a855f7; border-color: #a855f7; }
        .filter-container input { width: 300px; padding: 10px 15px; background-color: #2d2030; border: none; border-radius: 5px; color: white; outline: none; }
    </style>
</head>
<body>

<div class="container">
    <nav class="sidebar">
        <div class="icon">🏠</div>
        <div class="icon active">📦</div>
        <div class="icon">📄</div>
        <div class="icon">💼</div>
        <div class="icon">💬</div>
    </nav>

    <main class="content">
        <h1>PROJETS</h1>

        <!-- SECTION FILTRES -->
        <div class="filter-section">
            <div class="search-wrapper">
                <button id="toggleSuggestions" class="arrow-btn">▲</button>
                <input type="text" id="techFilter" placeholder="Filtrer par technologie (ex: blender, html)..." autocomplete="off">

                <!-- Menu de suggestions masqué au départ -->
                <div id="suggestionsMenu" class="suggestions-list">
                    <div class="suggestion-item" data-value="">Toutes les technologies</div>
                    <div class="suggestion-item" data-value="html">HTML</div>
                    <div class="suggestion-item" data-value="css">CSS</div>
                    <div class="suggestion-item" data-value="js">JavaScript</div>
                    <div class="suggestion-item" data-value="blender">Blender</div>
                </div>
            </div>
        </div>

        <!-- Grille -->
        <div class="grid" id="projectsGrid">
            <?php foreach($projets as $projet): ?>
                <a href="projet.php?id=<?= $projet['id'] ?>" class="card-link" data-tech="<?= htmlspecialchars(strtolower($projet['technologies'])) ?>" style="text-decoration: none; color: inherit;">
                    <div class="card">
                        <img src="uploads/<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
                        <div class="card-title"><?= htmlspecialchars($projet['titre']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
</div>

<script src="script.js"></script>
</body>
</html>