<?php
// 1. Connexion à la base de données
try {
    $db = new PDO('mysql:host=localhost;dbname=portfolio3;charset=utf8', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur de connexion : ' . $e->getMessage());
}

// 2. CHOISIS TON IDENTIFIANT ET TON MOT DE PASSE ICI :
$mon_identifiant = "laure"; // Mets ce que tu veux (ex: ton prénom ou admin)
$mon_mot_de_passe = "Lau82308230"; // Choisis un mot de passe fort

// 3. Hachage avec Argon2id (le niveau de sécurité le plus élevé)
$hash_securise = password_hash($mon_mot_de_passe, PASSWORD_ARGON2ID);

try {
    // 4. Insertion directe dans la base de données
    $req = $db->prepare('INSERT INTO utilisateurs (identifiant, mot_de_passe) VALUES (?, ?)');
    $req->execute([$mon_identifiant, $hash_securise]);

    echo "<h2 style='color: #a855f7; font-family: sans-serif;'>✅ Succès !</h2>";
    echo "<p style='font-family: sans-serif; color: white; background: #2d2030; padding: 15px; border-radius: 5px; display: inline-block;'>
            L'utilisateur <strong>$mon_identifiant</strong> a bien été créé avec un mot de passe chiffré en Argon2id.<br><br>
            <strong style='color: #ff5555;'>⚠️ IMPORTANT : Supprime immédiatement le fichier 'creer_compte.php' de ton ordinateur pour des raisons de sécurité.</strong>
          </p>";
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        echo "<h2 style='color: #ff5555; font-family: sans-serif;'>❌ Cet identifiant existe déjà dans la base de données.</h2>";
    } else {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
