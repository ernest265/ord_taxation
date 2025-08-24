<?php
// Connexion à la base
$pdo = new PDO("mysql:host=localhost;dbname=ordonnancement;charset=utf8", "root", "");

// Lire les données JSON
$data = json_decode(file_get_contents("php://input"), true);

if (is_array($data)) {
    $stmt = $pdo->prepare("INSERT INTO notes (nom_comptable, numero_note, date_ordre, montant_ordre, montant_recu, utilisateur, date_soumission)
                           VALUES (?, ?, ?, ?, ?, ?, ?)");

    foreach ($data as $note) {
        $stmt->execute([
            $note['nom_comptable'],
            $note['numero_note'],
            $note['date_ordre'],
            $note['montant_ordre'],
            $note['montant_recu'],
            $note['utilisateur'],
            $note['date_soumission']
        ]);
    }

    echo "✅ Données enregistrées dans la base.";
} else {
    echo "❌ Données invalides.";
}
?>
