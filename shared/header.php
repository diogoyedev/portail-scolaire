<?php
// En-tête commun. Chaque page doit définir $titre avant d'inclure ce fichier.

$liens = [
    'index.php' => 'Accueil',
    'liste-etudiants.php' => 'Étudiants',
    'filieres.php' => 'Filières',
    'classes-niveaux.php' => 'Classes et niveaux',
];
$pageCourante = basename($_SERVER['SCRIPT_NAME']);

// On lit le message puis on l'efface : il ne s'affiche qu'une seule fois.
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titre) ?> — Portail scolaire</title>
    <link rel="stylesheet" href="styles/output.css">
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="index.php" class="text-lg font-semibold text-indigo-600">Portail scolaire</a>
            <nav aria-label="Navigation principale">
                <ul class="flex flex-wrap items-center gap-1 text-sm font-medium">
                    <?php foreach ($liens as $lien => $libelle): ?>
                        <li>
                            <?php if ($lien === $pageCourante): ?>
                                <a href="<?= $lien ?>" aria-current="page" class="rounded-md bg-indigo-50 px-3 py-1.5 text-indigo-700">
                                    <?= $libelle ?>
                                </a>
                            <?php else: ?>
                                <a href="<?= $lien ?>" class="rounded-md px-3 py-1.5 text-slate-600 hover:bg-slate-100">
                                    <?= $libelle ?>
                                </a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-5xl px-4 py-8">
        <?php if ($message !== null): ?>
            <div class="mb-6 rounded-lg border p-4 <?= $message['type'] === 'succes'
                ? 'border-green-200 bg-green-50 text-green-800'
                : 'border-red-200 bg-red-50 text-red-800' ?>" role="<?= $message['type'] === 'succes' ? 'status' : 'alert' ?>">
                <?= htmlspecialchars($message['texte']) ?>
            </div>
        <?php endif; ?>
