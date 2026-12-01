<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <div class="text-center mb-4">
                    <h1 class="titre fw-bold mb-2">
                        Formulaire de gestion des praticiens
                    </h1>
                    <p class="text-muted mb-0">
                        Sélectionnez un praticien pour modifier sa fiche ou ajoutez-en un nouveau.
                    </p>
                </div>

                <?php if (!empty($_SESSION['alert'])): ?>
                    <div class="alert alert-<?= htmlspecialchars((string) ($_SESSION['alert']['type'] ?? 'info')) ?> text-center shadow-sm mb-4">
                        <?= htmlspecialchars((string) ($_SESSION['alert']['text'] ?? '')) ?>
                    </div>
                    <?php unset($_SESSION['alert']); ?>
                <?php endif; ?>

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5 bg-white rounded-3">

                        <form method="POST"
                              action="index.php?uc=gestionPraticiens&action=modifierPraticien">

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="praticien" class="form-label fw-semibold mb-0">
                                        Praticien
                                    </label>
                                    <a href="index.php?uc=gestionPraticiens&action=creerPraticien"
                                       class="btn btn-outline-success btn-sm rounded-pill px-3">
                                        + Créer un praticien
                                    </a>
                                </div>

                                <select name="praticien"
                                        id="praticien"
                                        class="form-select form-select-lg bg-light"
                                        required>
                                    <option value="" disabled selected>-- Sélectionner un praticien --</option>
                                    <?php if (!empty($result) && is_array($result)): ?>
                                        <?php foreach ($result as $unPraticien): ?>
                                            <?php
                                                $praNum    = (string) ($unPraticien['PRA_NUM'] ?? $unPraticien['pra_num'] ?? '');
                                                $praNom    = (string) ($unPraticien['PRA_NOM'] ?? $unPraticien['pra_nom'] ?? '');
                                                $praPrenom = (string) ($unPraticien['PRA_PRENOM'] ?? $unPraticien['pra_prenom'] ?? '');
                                            ?>
                                            <option value="<?= htmlspecialchars($praNum) ?>">
                                                <?= htmlspecialchars(trim($praNom . ' ' . $praPrenom)) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Aucun praticien trouvé</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    Valider la sélection
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>