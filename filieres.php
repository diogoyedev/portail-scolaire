<?php
require_once __DIR__ . '/shared/session.php';

$valeurs = ['libelle' => ''];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. On récupère le champ envoyé (sans les espaces au début et à la fin)
    $saisie = $_POST['libelle'] ?? '';
    $valeurs['libelle'] = is_string($saisie) ? trim($saisie) : '';

    // 2. On valide
    if ($valeurs['libelle'] === '') {
        $erreurs['libelle'] = 'Le nom de la filière est obligatoire.';
    } elseif (mb_strlen($valeurs['libelle']) > 50) {
        $erreurs['libelle'] = 'Le nom ne doit pas dépasser 50 caractères.';
    } else {
        foreach ($_SESSION['filieres'] as $filiere) {
            if (mb_strtolower($filiere) === mb_strtolower($valeurs['libelle'])) {
                $erreurs['libelle'] = 'Cette filière existe déjà.';
            }
        }
    }

    // 3. Pas d'erreur : on enregistre en session puis on recharge la page
    if ($erreurs === []) {
        $_SESSION['filieres'][] = $valeurs['libelle'];
        $_SESSION['message'] = ['texte' => 'Filière ajoutée avec succès.', 'type' => 'succes'];
        header('Location: filieres.php');
        exit;
    }
}

$filieres = $_SESSION['filieres'];

// Nombre d'étudiants par filière
$effectifs = [];
foreach ($filieres as $filiere) {
    $effectifs[$filiere] = 0;
}
foreach ($_SESSION['etudiants'] as $etudiant) {
    $effectifs[$etudiant['filiere']]++;
}

$titre = 'Filières';
require __DIR__ . '/shared/header.php';
?>
<h1 class="text-2xl font-semibold">
    Filières <span class="text-base font-normal text-slate-500">(<?= count($filieres) ?>)</span>
</h1>

<form method="post" action="filieres.php" class="mt-6 max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <div>
        <label for="champ-libelle" class="block text-sm font-medium text-slate-700">Nom de la filière</label>
        <input
            id="champ-libelle"
            name="libelle"
            type="text"
            value="<?= htmlspecialchars($valeurs['libelle']) ?>"
            class="mt-1 w-full rounded-lg border px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 <?= isset($erreurs['libelle'])
                ? 'border-red-500 focus:ring-red-300'
                : 'border-slate-300 focus:ring-indigo-500' ?>"
            <?= isset($erreurs['libelle']) ? 'aria-invalid="true" aria-describedby="erreur-libelle"' : '' ?>
        >
        <?php if (isset($erreurs['libelle'])): ?>
            <p id="erreur-libelle" class="mt-1 text-sm text-red-600"><?= htmlspecialchars($erreurs['libelle']) ?></p>
        <?php endif; ?>
    </div>
    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
        Ajouter la filière
    </button>
</form>

<?php if ($filieres === []): ?>
    <p class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
        Aucune filière enregistrée pour le moment.
    </p>
<?php else: ?>
    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Filière</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Étudiants</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($filieres as $filiere): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($filiere) ?></td>
                        <td class="px-4 py-3 text-slate-700">
                            <?= $effectifs[$filiere] ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/shared/footer.php'; ?>
