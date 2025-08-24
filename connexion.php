<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <link rel="manifest" href="manifest.json">
  <!-- autres balises -->
</head>
<body>
<?php
session_start();
$conn = new PDO('mysql:host=localhost;dbname=ordonnancement', 'root', '');

// Récupération des identifiants
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = $_POST['login'];
  $motdepasse = $_POST['motdepasse'];

  // 🔍 Vérifier dans la table compte
  $stmt1 = $conn->prepare("SELECT * FROM compte WHERE login = ? AND motdepasse = ?");
  $stmt1->execute([$login, $motdepasse]);
  $user1 = $stmt1->fetch();

  if ($user1) {
    $_SESSION['utilisateur'] = $user1['login'];
    $_SESSION['type'] = 'compte';
    echo json_encode(['status' => 'ok', 'redirect' => 'enregloc.html']);
    exit;
  }

  // 🔍 Vérifier dans la table serveur
  $stmt2 = $conn->prepare("SELECT * FROM serveur WHERE login = ? AND motdepasse = ?");
  $stmt2->execute([$login, $motdepasse]);
  $user2 = $stmt2->fetch();

  if ($user2) {
    $_SESSION['utilisateur'] = $user2['login'];
    $_SESSION['type'] = 'serveur';
    echo json_encode(['status' => 'ok', 'redirect' => 'affichage_server.php']);
    exit;
  }

  // ❌ Aucun utilisateur trouvé
  echo json_encode(['status' => 'erreur']);
}
?>


  <!-- contenu -->
</body>
</html>
