<?php
// 1. Connexion BDD
try {
    $db = new PDO('mysql:host=localhost;dbname=portfolio3;charset=utf8', 'root', '');
} catch (Exception $e) { die('Erreur : ' . $e->getMessage()); }

// 2. Vérification et récupération de l'ID passé dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php'); // Redirection si pas d'ID
    exit();
}

$id = (int)$_GET['id'];

// 3. Récupération du projet spécifique
$req = $db->prepare('SELECT * FROM projets WHERE id = ?');
$req->execute([$id]);
$projet = $req->fetch(PDO::FETCH_ASSOC);

// Si le projet n'existe pas en BDD
if (!$projet) {
    header('Location: index.php');
    exit();
}

// Transformation de la chaîne de technos "html, css" en tableau PHP pour créer les badges
$badges = explode(',', $projet['technologies']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($projet['titre']) ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles spécifiques à la page description (Maquette 2) */
        .project-details-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 40px;
            margin-top: 40px;
        }
        .project-info {
            flex: 1;
        }
        .project-info h2 {
            font-size: 28px;
            font-weight: 300;
            line-height: 1.4;
            margin-bottom: 25px;
        }
        .badge-container {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .badge-tech {
            background-color: #2d2030;
            border: 1px solid #a855f7;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            color: #e2e8f0;
            text-transform: uppercase;
        }
        .project-mockup {
            width: 35%;
            aspect-ratio: 9 / 14; /* Ratio vertical de ton image */
            background-color: #38293b;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .project-mockup img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .back-btn {
            display: inline-block;
            color: #a855f7;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .btn-project {
            background-color: #3e3242;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 30px;
            border-radius: 25px;
            font-size: 18px;
            transition: background-color 0.2s, transform 0.2s;
            display: inline-block;
        }
        .btn-project:hover {
            background-color: #524257;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Menu latéral inchangé -->
    <nav class="sidebar">
        <a href="index.php" class="icon">🏠</a>
        <div class="icon active">📦</div>
        <div class="icon">📄</div>
        <div class="icon">💼</div>
        <div class="icon">💬</div>
    </nav>

    <!-- Contenu Principal -->
    <main class="content">
        <a href="index.php" class="back-btn">← Retour aux projets</a>

        <h1 style="text-align: center; font-size: 36px;"><?= htmlspecialchars($projet['titre']) ?></h1>

        <div class="project-details-container">
            <!-- Partie Gauche : Textes et Badges -->
            <!-- Partie Gauche : Textes, Badges et Liens -->
            <div class="project-info">
                <h2>
                    <?= nl2br(htmlspecialchars($projet['description'] ?? "Aucune description fournie pour le moment.")) ?>
                </h2>

                <!-- Affichage dynamique des badges -->
                <div class="badge-container">
                    <?php foreach($badges as $badge): ?>
                        <?php if(!empty(trim($badge))): ?>
                            <span class="badge-tech"><?= htmlspecialchars(trim($badge)) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>

                <!-- NOUVEAU : Affichage des boutons de liens s'ils existent -->
                <div class="links-container" style="display: flex; gap: 15px; margin-top: 20px;">
                    <?php if (!empty($projet['lien_site'])): ?>
                        <a href="<?= htmlspecialchars($projet['lien_site']) ?>" target="_blank" class="btn-project">Sites</a>
                    <?php endif; ?>

                    <?php if (!empty($projet['lien_figma'])): ?>
                        <a href="<?= htmlspecialchars($projet['lien_figma']) ?>" target="_blank" class="btn-project">Figma</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Partie Droite : Image de présentation verticale -->
            <div class="project-mockup">
                <img src="uploads/<?= htmlspecialchars($projet['image']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
            </div>
        </div>
    </main>
</div>

</body>
</html>
