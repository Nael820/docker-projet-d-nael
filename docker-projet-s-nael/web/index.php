<?php
$pdo = new PDO($dsn, $user, $pass, [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);


// Récupérer toutes les valeurs
$adjs = $pdo->query('SELECT word FROM adjectives')->fetchAll(PDO::FETCH_COLUMN);
$nouns = $pdo->query('SELECT word FROM nouns')->fetchAll(PDO::FETCH_COLUMN);


if (count($adjs) < 1 || count($nouns) < 1) {
$messages[] = 'Base de données vide ou mal initialisée.';
} else {
// Générer 10 noms aléatoires
for ($i = 0; $i < 10; $i++) {
$adj = $adjs[array_rand($adjs)];
$noun = $nouns[array_rand($nouns)];
$generated[] = "The $adj $noun";
}
}
} catch (Exception $e) {
$messages[] = 'Impossible de se connecter à la base de données';
}
}
}
?>


<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Générateur de noms de groupes</title>
</head>
<body>
<h1>Générateur de noms de groupes</h1>


<?php foreach ($messages as $m): ?>
<p><strong><?= htmlspecialchars($m) ?></strong></p>
<?php endforeach; ?>


<form method="post">
<button type="submit" name="test_connexion">Tester la connexion à la base</button>
<button type="submit" name="generer">Générer 10 noms</button>
</form>


<?php if (!empty($generated)): ?>
<h2>Résultats</h2>
<ol>
<?php foreach ($generated as $name): ?>
<li><?= htmlspecialchars($name) ?></li>
<?php endforeach; ?>
</ol>
<?php endif; ?>


</body>
</html>