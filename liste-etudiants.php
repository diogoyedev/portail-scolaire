<?php
require_once __DIR__ . '/shared/session.php';

$etudiants = $_SESSION['etudiants'];

$titre = 'Liste des étudiants';
require __DIR__ . '/shared/header.php';
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">
        Étudiants <span class="text-base font-normal text-slate-500">(<?= count($etudiants) ?>)</span>
    </h1>
    <a href="ajout-etudiant.php" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
        Ajouter un étudiant
    </a>
</div>

<?php if ($etudiants === []): ?>
    <p class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
        Aucun étudiant enregistré pour le moment.
    </p>
<?php else: ?>
    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="border-b border-slate-200 bg-slate-50">
                <tr>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Matricule</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Nom</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Prénom</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Email</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Filière</th>
                    <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Niveau</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($etudiants as $etudiant): ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($etudiant['matricule']) ?></td>
                        <td class="px-4 py-3 text-slate-700"><?= htmlspecialchars($etudiant['nom']) ?></td>
                        <td class="px-4 py-3 text-slate-700"><?= htmlspecialchars($etudiant['prenom']) ?></td>
                        <td class="px-4 py-3 text-slate-700"><?= htmlspecialchars($etudiant['email']) ?></td>
                        <td class="px-4 py-3 text-slate-700"><?= htmlspecialchars($etudiant['filiere']) ?></td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">
                                <?= htmlspecialchars($etudiant['niveau']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/shared/footer.php'; ?>
