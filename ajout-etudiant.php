<?php
require_once __DIR__ . '/shared/session.php';

$valeurs = [
    'matricule' => '',
    'nom' => '',
    'prenom' => '',
    'email' => '',
    'filiere' => '',
    'niveau' => '',
];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. On récupère les champs envoyés (sans les espaces au début et à la fin)
    foreach (array_keys($valeurs) as $champ) {
        $saisie = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($saisie) ? trim($saisie) : '';
    }

    // 2. On valide chaque champ
    if ($valeurs['matricule'] === '') {
        $erreurs['matricule'] = 'Le matricule est obligatoire.';
    } else {
        foreach ($_SESSION['etudiants'] as $etudiant) {
            if ($etudiant['matricule'] === $valeurs['matricule']) {
                $erreurs['matricule'] = 'Ce matricule est déjà utilisé.';
            }
        }
    }

    if ($valeurs['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    }

    if ($valeurs['prenom'] === '') {
        $erreurs['prenom'] = 'Le prénom est obligatoire.';
    }

    if ($valeurs['email'] === '') {
        $erreurs['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = "L'email n'est pas valide.";
    }

    if (!in_array($valeurs['filiere'], $_SESSION['filieres'], true)) {
        $erreurs['filiere'] = 'Choisissez une filière.';
    }

    if (!in_array($valeurs['niveau'], $_SESSION['niveaux'], true)) {
        $erreurs['niveau'] = 'Choisissez un niveau.';
    }

    // 3. Pas d'erreur : on enregistre en session puis on retourne à la liste
    if ($erreurs === []) {
        $_SESSION['etudiants'][] = [
            'id' => count($_SESSION['etudiants']) + 1,
            'matricule' => $valeurs['matricule'],
            'nom' => $valeurs['nom'],
            'prenom' => $valeurs['prenom'],
            'email' => $valeurs['email'],
            'filiere' => $valeurs['filiere'],
            'niveau' => $valeurs['niveau'],
        ];
        $_SESSION['message'] = ['texte' => 'Étudiant ajouté avec succès.', 'type' => 'succes'];
        header('Location: liste-etudiants.php');
        exit;
    }
}

// Champs affichés dans le formulaire
$champsTexte = [
    'matricule' => 'Matricule',
    'nom' => 'Nom',
    'prenom' => 'Prénom',
    'email' => 'Email',
];
$champsSelect = [
    'filiere' => 'Filière',
    'niveau' => 'Niveau',
];
$optionsSelect = [
    'filiere' => $_SESSION['filieres'],
    'niveau' => $_SESSION['niveaux'],
];

$titre = 'Ajouter un étudiant';
require __DIR__ . '/shared/header.php';
?>
<h1 class="text-2xl font-semibold">Ajouter un étudiant</h1>

<form method="post" action="ajout-etudiant.php" class="mt-6 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <?php foreach ($champsTexte as $nom => $libelle): ?>
        <div>
            <label for="champ-<?= $nom ?>" class="block text-sm font-medium text-slate-700"><?= $libelle ?></label>
            <input
                id="champ-<?= $nom ?>"
                name="<?= $nom ?>"
                type="text"
                value="<?= htmlspecialchars($valeurs[$nom]) ?>"
                class="mt-1 w-full rounded-lg border px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreurs[$nom])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreurs[$nom]) ? 'aria-invalid="true" aria-describedby="erreur-' . $nom . '"' : '' ?>
            >
            <?php if (isset($erreurs[$nom])): ?>
                <p id="erreur-<?= $nom ?>" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreurs[$nom]) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php foreach ($champsSelect as $nom => $libelle): ?>
        <div>
            <label for="champ-<?= $nom ?>" class="block text-sm font-medium text-slate-700"><?= $libelle ?></label>
            <select
                id="champ-<?= $nom ?>"
                name="<?= $nom ?>"
                class="mt-1 w-full rounded-lg border bg-white px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreurs[$nom])
                    ? 'border-red-500 focus:ring-red-300'
                    : 'border-slate-300 focus:ring-indigo-500' ?>"
                <?= isset($erreurs[$nom]) ? 'aria-invalid="true" aria-describedby="erreur-' . $nom . '"' : '' ?>
            >
                <option value="">-- Choisir --</option>
                <?php foreach ($optionsSelect[$nom] as $option): ?>
                    <option value="<?= htmlspecialchars($option) ?>" <?= $option === $valeurs[$nom] ? 'selected' : '' ?>><?= htmlspecialchars($option) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($erreurs[$nom])): ?>
                <p id="erreur-<?= $nom ?>" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreurs[$nom]) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Enregistrer
        </button>
        <a href="liste-etudiants.php" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            Retour à la liste
        </a>
    </div>
</form>
<?php require __DIR__ . '/shared/footer.php'; ?>
