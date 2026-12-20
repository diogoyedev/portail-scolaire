<?php
require_once __DIR__ . '/shared/session.php';

// Les cartes de la page d'accueil : un chiffre, un titre et un lien vers la page concernée
$cartes = [
    [
        'titre' => 'Étudiants',
        'total' => count($_SESSION['etudiants']),
        'lien' => 'liste-etudiants.php',
        'texte' => 'Voir la liste',
    ],
    [
        'titre' => 'Filières',
        'total' => count($_SESSION['filieres']),
        'lien' => 'filieres.php',
        'texte' => 'Gérer les filières',
    ],
    [
        'titre' => 'Niveaux',
        'total' => count($_SESSION['niveaux']),
        'lien' => 'classes-niveaux.php',
        'texte' => 'Gérer les niveaux',
    ],
    [
        'titre' => 'Classes',
        'total' => count($_SESSION['classes']),
        'lien' => 'classes-niveaux.php',
        'texte' => 'Gérer les classes',
    ],
];

$titre = 'Accueil';
require __DIR__ . '/shared/header.php';
?>
<h1 class="text-2xl font-semibold">Bienvenue sur le portail scolaire</h1>
<p class="mt-2 text-slate-600">
    Gérez les étudiants, les filières, les niveaux et les classes de l'établissement.
</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <?php foreach ($cartes as $carte): ?>
        <a href="<?= $carte['lien'] ?>" class="block rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:border-indigo-300">
            <p class="text-sm font-medium text-slate-500"><?= $carte['titre'] ?></p>
            <p class="mt-2 text-3xl font-semibold text-slate-900"><?= $carte['total'] ?></p>
            <p class="mt-4 text-sm font-medium text-indigo-600"><?= $carte['texte'] ?></p>
        </a>
    <?php endforeach; ?>
</div>

<a href="ajout-etudiant.php" class="mt-8 inline-block rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
    Ajouter un étudiant
</a>
<?php require __DIR__ . '/shared/footer.php'; ?>
