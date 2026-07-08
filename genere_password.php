<?php
// REMPLACE par l'identifiant et le mot de passe de ton choix :
$username = "admin";
$password = "TonMotDePasseSuperSecurise123!";

// Génération du hash avec Argon2id (Sécurité maximale)
$hash = password_hash($password, PASSWORD_ARGON2ID);

echo "<h3>Copie et exécute cette requête SQL dans PhpMyAdmin :</h3>";
echo "<pre>INSERT INTO utilisateurs (identifiant, mot_de_passe) VALUES ('$username', '$hash');</pre>";
?>