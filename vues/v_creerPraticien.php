<?php
$nextNum = $nextNum ?? '';
$types = $types ?? [];
$lesSpecialites = $lesSpecialites ?? [];
$old = $old ?? [];

$speSelectionnee = (string) (
    $old['specialite'] ??
    (is_array($old['specialites'] ?? null)
        ? ($old['specialites'][0] ?? '')
        : '')
);

$typeSelectionne = (string) ($old['type'] ?? '');
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <div class="text-center mb-4">
                    <h1 class="titre fw-bold mb-1">
                        Création d'un praticien
                    </h1>
                    <p class="text-muted mb-0">
                        Renseignez les informations du nouveau praticien.
                    </p>
                </div>

                <?php if (!empty($_SESSION['alert'])): ?>
                    <div class="alert alert-<?= htmlspecialchars((string) ($_SESSION['alert']['type'] ?? 'info')) ?> text-center mb-4">
                        <?= htmlspecialchars((string) ($_SESSION['alert']['text'] ?? '')) ?>
                    </div>
                    <?php unset($_SESSION['alert']); ?>
                <?php endif; ?>

                <?php if (!empty($_SESSION['erreurs'])): ?>
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            <?php foreach ($_SESSION['erreurs'] as $erreur): ?>
                                <li><?= htmlspecialchars((string) $erreur) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php unset($_SESSION['erreurs']); ?>
                <?php endif; ?>

                <div class="card border shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5">

                        <form method="POST"
                              action="index.php?uc=gestionPraticiens&action=validerCreerPraticien">

                            <div class="row g-3 mb-3">

                                <div class="col-md-4">
                                    <label for="num" class="form-label fw-semibold">
                                        Numéro du praticien
                                    </label>
                                    <input type="text"
                                           name="num"
                                           id="num"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['num'] ?? $nextNum)) ?>"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label for="nom" class="form-label fw-semibold">
                                        Nom
                                    </label>
                                    <input type="text"
                                           name="nom"
                                           id="nom"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['nom'] ?? '')) ?>"
                                           required>
                                </div>

                                <div class="col-md-4">
                                    <label for="prenom" class="form-label fw-semibold">
                                        Prénom
                                    </label>
                                    <input type="text"
                                           name="prenom"
                                           id="prenom"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['prenom'] ?? '')) ?>"
                                           required>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label for="adresse" class="form-label fw-semibold">
                                    Adresse
                                </label>
                                <input type="text"
                                       name="adresse"
                                       id="adresse"
                                       class="form-control"
                                       value="<?= htmlspecialchars((string) ($old['adresse'] ?? '')) ?>"
                                       required>
                            </div>

                            <div class="row g-3 mb-3">

                                <div class="col-md-3">
                                    <label for="cp" class="form-label fw-semibold">
                                        Code postal
                                    </label>
                                    <input type="text"
                                           name="cp"
                                           id="cp"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['cp'] ?? '')) ?>"
                                           maxlength="5"
                                           required>
                                </div>

                                <div class="col-md-3">
                                    <label for="ville" class="form-label fw-semibold">
                                        Ville
                                    </label>
                                    <input type="text"
                                           name="ville"
                                           id="ville"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['ville'] ?? '')) ?>"
                                           required>
                                </div>

                                <div class="col-md-3">
                                    <label for="coef" class="form-label fw-semibold">
                                        Coef. notoriété
                                    </label>
                                    <input type="text"
                                           name="coef"
                                           id="coef"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['coef'] ?? '')) ?>"
                                           required>
                                </div>

                                <div class="col-md-3">
                                    <label for="coefConfiance" class="form-label fw-semibold">
                                        Coef. confiance
                                    </label>
                                    <input type="text"
                                           name="coefConfiance"
                                           id="coefConfiance"
                                           class="form-control"
                                           value="<?= htmlspecialchars((string) ($old['coefConfiance'] ?? '')) ?>">
                                </div>

                            </div>
                                
                            <!-- TYPE DE PRATICIEN OBLIGATOIRE -->
                        
                            <div class="mb-3">
                                <label for="type" class="form-label fw-semibold">
                                    Type de praticien
                                </label>

                                <select name="type"
                                        id="type"
                                        class="form-select"
                                        required>

                                    <option value="">
                                        -- Sélectionner un type de praticien --
                                    </option>

                                    <?php foreach ($types as $unType): ?>

                                        <?php
                                        $codeType = (string) (
                                            $unType['TYP_CODE']
                                            ?? $unType['typ_code']
                                            ?? ''
                                        );

                                        $libelleType = (string) (
                                            $unType['TYP_LIBELLE']
                                            ?? $unType['typ_libelle']
                                            ?? ''
                                        );
                                        ?>

                                        <?php if ($codeType !== ''): ?>
                                            <option
                                                value="<?= htmlspecialchars($codeType) ?>"
                                                <?= ($codeType === $typeSelectionne) ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($libelleType) ?>
                                            </option>
                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </select>

                                <?php if (empty($types)): ?>
                                    <small class="text-danger">
                                        Aucun type de praticien n'a été récupéré depuis la base de données.
                                    </small>
                                <?php endif; ?>
                            </div>

                            <!-- SPECIALITE FACULTATIVE -->

                            <div class="mb-4">
                                <label for="specialite" class="form-label fw-semibold">
                                    Spécialité du praticien (facultatif)
                                </label>

                                <select name="specialite"
                                        id="specialite"
                                        class="form-select">

                                    <option value="">
                                        -- Aucune spécialité --
                                    </option>

                                    <?php foreach ($lesSpecialites as $uneSpe): ?>

                                        <?php
                                        $codeSpe = (string) (
                                            $uneSpe['SPE_CODE']
                                            ?? $uneSpe['spe_code']
                                            ?? ''
                                        );

                                        $libelleSpe = (string) (
                                            $uneSpe['SPE_LIBELLE']
                                            ?? $uneSpe['spe_libelle']
                                            ?? ''
                                        );
                                        ?>

                                        <?php if ($codeSpe !== ''): ?>
                                            <option
                                                value="<?= htmlspecialchars($codeSpe) ?>"
                                                <?= ($codeSpe === $speSelectionnee) ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($libelleSpe) ?>
                                            </option>
                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <!-- BOUTONS -->

                            <div class="d-flex justify-content-center gap-2">

                                <a href="index.php?uc=gestionPraticiens&action=formulaireGestion"
                                   class="btn btn-secondary">
                                    Retour
                                </a>

                                <button type="submit"
                                        class="btn btn-primary">
                                    Créer le praticien
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
