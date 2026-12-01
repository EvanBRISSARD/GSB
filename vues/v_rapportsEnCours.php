<section class="bg-light">
    <div class="container pb-5">
        <div class="structure-hero pt-lg-5 pt-4">
            <h1 class="titre text-center">Rapports en cours de saisie</h1>
            <p class="text text-center">Reprenez un rapport existant ou créez-en un nouveau.</p>
        </div>

        <?php if (!empty($rapportError)): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($rapportError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="d-flex justify-content-end mb-3">
            <a class="btn btn-info text-white" href="index.php?uc=rapport&amp;action=formrapportdevisite&amp;nouveau=1">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Créer un nouveau rapport
            </a>
        </div>

        <?php if (empty($rapportsEnCours)): ?>
            <div class="alert alert-info text-center">Aucun rapport en cours de saisie.</div>
        <?php else: ?>
            <div class="table-responsive bg-white border rounded-3 shadow-sm">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>N°</th><th>Date de visite</th><th>Praticien</th><th>Motif</th><th>Date de saisie</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rapportsEnCours as $rapport): ?>
                            <tr>
                                <td><?= (int) $rapport['RAP_NUM'] ?></td>
                                <td><?= htmlspecialchars((string) ($rapport['RAP_DATEVISITE'] ?: 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(trim(($rapport['PRA_PRENOM'] ?? '') . ' ' . ($rapport['PRA_NOM'] ?? '')), ENT_QUOTES, 'UTF-8') ?: 'Non renseigné' ?></td>
                                <td><?= htmlspecialchars((string) ($rapport['libelle_motif'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $rapport['RAP_DATESAISIE'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-info" href="index.php?uc=rapport&amp;action=modifierRapport&amp;numero=<?= (int) $rapport['RAP_NUM'] ?>">Reprendre</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
