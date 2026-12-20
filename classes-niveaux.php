<?php
require_once __DIR__ . '/shared/session.php';

// Deux formulaires sur la même page : le champ caché "formulaire" dit lequel a été envoyé.
$valeursNiveau = ['libelle_niveau' => ''];
$erreursNiveau = [];

$valeursClasse = [
    'nom' => '',
    'filiere' => '',
    'niveau' => '',
];
$erreursClasse = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formulaire = $_POST['formulaire'] ?? '';

    // ---------- Formulaire "Ajouter un niveau" ----------
    if ($formulaire === 'niveau') {
        // 1. On récupère le champ envoyé (sans les espaces au début et à la fin)
        $saisie = $_POST['libelle_niveau'] ?? '';
        $valeursNiveau['libelle_niveau'] = is_string($saisie) ? trim($saisie) : '';

        // 2. On valide
        if ($valeursNiveau['libelle_niveau'] === '') {
            $erreursNiveau['libelle_niveau'] = 'Le nom du niveau est obligatoire.';
        } elseif (mb_strlen($valeursNiveau['libelle_niveau']) > 20) {
            $erreursNiveau['libelle_niveau'] = 'Le niveau ne doit pas dépasser 20 caractères.';
        } else {
            foreach ($_SESSION['niveaux'] as $niveau) {
                if (mb_strtolower($niveau) === mb_strtolower($valeursNiveau['libelle_niveau'])) {
                    $erreursNiveau['libelle_niveau'] = 'Ce niveau existe déjà.';
                }
            }
        }

        // 3. Pas d'erreur : on enregistre en session puis on recharge la page
        if ($erreursNiveau === []) {
            $_SESSION['niveaux'][] = $valeursNiveau['libelle_niveau'];
            $_SESSION['message'] = ['texte' => 'Niveau ajouté avec succès.', 'type' => 'succes'];
            header('Location: classes-niveaux.php');
            exit;
        }
    }

    // ---------- Formulaire "Ajouter une classe" ----------
    if ($formulaire === 'classe') {
        // 1. On récupère les champs envoyés
        foreach (array_keys($valeursClasse) as $champ) {
            $saisie = $_POST[$champ] ?? '';
            $valeursClasse[$champ] = is_string($saisie) ? trim($saisie) : '';
        }

        // 2. On valide chaque champ
        if ($valeursClasse['nom'] === '') {
            $erreursClasse['nom'] = 'Le nom de la classe est obligatoire.';
        } elseif (mb_strlen($valeursClasse['nom']) > 50) {
            $erreursClasse['nom'] = 'Le nom ne doit pas dépasser 50 caractères.';
        } else {
            foreach ($_SESSION['classes'] as $classe) {
                if (mb_strtolower($classe['nom']) === mb_strtolower($valeursClasse['nom'])) {
                    $erreursClasse['nom'] = 'Cette classe existe déjà.';
                }
            }
        }

        if (!in_array($valeursClasse['filiere'], $_SESSION['filieres'], true)) {
            $erreursClasse['filiere'] = 'Choisissez une filière.';
        }

        if (!in_array($valeursClasse['niveau'], $_SESSION['niveaux'], true)) {
            $erreursClasse['niveau'] = 'Choisissez un niveau.';
        }

        // 3. Pas d'erreur : on enregistre en session puis on recharge la page
        if ($erreursClasse === []) {
            $_SESSION['classes'][] = [
                'nom' => $valeursClasse['nom'],
                'filiere' => $valeursClasse['filiere'],
                'niveau' => $valeursClasse['niveau'],
            ];
            $_SESSION['message'] = ['texte' => 'Classe ajoutée avec succès.', 'type' => 'succes'];
            header('Location: classes-niveaux.php');
            exit;
        }
    }
}

$niveaux = $_SESSION['niveaux'];
$classes = $_SESSION['classes'];

// Nombre d'étudiants par niveau
$effectifsNiveaux = [];
foreach ($niveaux as $niveau) {
    $effectifsNiveaux[$niveau] = 0;
}
foreach ($_SESSION['etudiants'] as $etudiant) {
    $effectifsNiveaux[$etudiant['niveau']]++;
}

// Nombre d'étudiants par classe (même filière et même niveau)
$effectifsClasses = [];
foreach ($classes as $numero => $classe) {
    $effectifsClasses[$numero] = 0;
    foreach ($_SESSION['etudiants'] as $etudiant) {
        if ($etudiant['filiere'] === $classe['filiere'] && $etudiant['niveau'] === $classe['niveau']) {
            $effectifsClasses[$numero]++;
        }
    }
}

$titre = 'Classes et niveaux';
require __DIR__ . '/shared/header.php';
?>
<h1 class="text-2xl font-semibold">Classes et niveaux</h1>

<section aria-labelledby="titre-niveaux" class="mt-8">
    <h2 id="titre-niveaux" class="text-xl font-semibold">
        Niveaux <span class="text-base font-normal text-slate-500">(<?= count($niveaux) ?>)</span>
    </h2>

    <form method="post" action="classes-niveaux.php" class="mt-4 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <input type="hidden" name="formulaire" value="niveau">
        <div>
            <label for="champ-libelle_niveau" class="block text-sm font-medium text-slate-700">Nom du niveau</label>
            <input
                id="champ-libelle_niveau"
                name="libelle_niveau"
                type="text"
                value="<?= htmlspecialchars($valeursNiveau['libelle_niveau']) ?>"
                class="mt-1 w-full rounded-lg border px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreursNiveau['libelle_niveau'])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreursNiveau['libelle_niveau']) ? 'aria-invalid="true" aria-describedby="erreur-libelle_niveau"' : '' ?>
            >
            <?php if (isset($erreursNiveau['libelle_niveau'])): ?>
                <p id="erreur-libelle_niveau" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreursNiveau['libelle_niveau']) ?></p>
            <?php endif; ?>
        </div>
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Ajouter le niveau
        </button>
    </form>

    <?php if ($niveaux === []): ?>
        <p class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
            Aucun niveau enregistré pour le moment.
        </p>
    <?php else: ?>
        <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Niveau</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Étudiants</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($niveaux as $niveau): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($niveau) ?></td>
                            <td class="px-4 py-3 text-slate-700"><?= $effectifsNiveaux[$niveau] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section aria-labelledby="titre-classes" class="mt-12">
    <h2 id="titre-classes" class="text-xl font-semibold">
        Classes <span class="text-base font-normal text-slate-500">(<?= count($classes) ?>)</span>
    </h2>

    <form method="post" action="classes-niveaux.php" class="mt-4 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <input type="hidden" name="formulaire" value="classe">

        <div>
            <label for="champ-nom" class="block text-sm font-medium text-slate-700">Nom de la classe</label>
            <input
                id="champ-nom"
                name="nom"
                type="text"
                value="<?= htmlspecialchars($valeursClasse['nom']) ?>"
                class="mt-1 w-full rounded-lg border px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreursClasse['nom'])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreursClasse['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?>
            >
            <?php if (isset($erreursClasse['nom'])): ?>
                <p id="erreur-nom" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreursClasse['nom']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="champ-filiere" class="block text-sm font-medium text-slate-700">Filière</label>
            <select
                id="champ-filiere"
                name="filiere"
                class="mt-1 w-full rounded-lg border bg-white px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreursClasse['filiere'])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreursClasse['filiere']) ? 'aria-invalid="true" aria-describedby="erreur-filiere"' : '' ?>
            >
                <option value="">-- Choisir --</option>
                <?php foreach ($_SESSION['filieres'] as $filiere): ?>
                    <option value="<?= htmlspecialchars($filiere) ?>" <?= $filiere === $valeursClasse['filiere'] ? 'selected' : '' ?>><?= htmlspecialchars($filiere) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreursClasse['filiere'])): ?>
                <p id="erreur-filiere" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreursClasse['filiere']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="champ-niveau" class="block text-sm font-medium text-slate-700">Niveau</label>
            <select
                id="champ-niveau"
                name="niveau"
                class="mt-1 w-full rounded-lg border bg-white px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreursClasse['niveau'])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreursClasse['niveau']) ? 'aria-invalid="true" aria-describedby="erreur-niveau"' : '' ?>
            >
                <option value="">-- Choisir --</option>
                <?php foreach ($niveaux as $niveau): ?>
                    <option value="<?= htmlspecialchars($niveau) ?>" <?= $niveau === $valeursClasse['niveau'] ? 'selected' : '' ?>><?= htmlspecialchars($niveau) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreursClasse['niveau'])): ?>
                <p id="erreur-niveau" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreursClasse['niveau']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Ajouter la classe
        </button>
    </form>

    <?php if ($classes === []): ?>
        <p class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
            Aucune classe enregistrée pour le moment.
        </p>
    <?php else: ?>
        <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Classe</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Filière</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Niveau</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Étudiants</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($classes as $numero => $classe): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($classe['nom']) ?></td>
                            <td class="px-4 py-3 text-slate-700"><?= htmlspecialchars($classe['filiere']) ?></td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">
                                    <?= htmlspecialchars($classe['niveau']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-700"><?= $effectifsClasses[$numero] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/shared/footer.php'; ?>
