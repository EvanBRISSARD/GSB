<?php
$confirmation = $confirmation ?? [];
$motif        = (string) ($confirmation['motif'] ?? '');
$data         = is_array($confirmation['data'] ?? null) ? $confirmation['data'] : [];
$speList      = is_array($data['specialites'] ?? null) ? $data['specialites'] : [];

$valConfirmerType = ($motif === 'aucun_type') ? '1' : (string) ($data['confirmer_type'] ?? '0');
$valConfirmerSpe  = ($motif === 'aucune_spe') ? '1' : (string) ($data['confirmer_spe'] ?? '0');
$valConfirmerCp   = ($motif === 'cp_hors_region') ? '1' : (string) ($data['confirmer_cp'] ?? '0');
?>

<section class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9">

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4 p-md-5 bg-white rounded-3">

                        <h1 class="h3 fw-bold text-center mb-3">
                            Confirmation requise
                        </h1>

                        <?php if ($motif === 'aucun_type'): ?>
                            <div class="alert alert-warning text-center">
                                Vous n'avez sélectionné <strong>aucun type de praticien</strong>.
                                Souhaitez-vous continuer malgré tout ?
                            </div>
                        <?php elseif ($motif === 'aucune_spe'): ?>
                            <div class="alert alert-warning text-center">
                                Vous n'avez sélectionné <strong>aucune spécialité</strong> pour ce praticien.
                                Souhaitez-vous continuer malgré tout ?
                            </div>
                        <?php elseif ($motif === 'cp_hors_region'): ?>
                            <div class="alert alert-warning text-center">
                                Le code postal <strong><?= htmlspecialchars((string) ($data['cp'] ?? '')) ?></strong>
                                n'appartient pas à votre région (ou secteur).
                                Souhaitez-vous continuer malgré tout ?
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="index.php?uc=gestionPraticiens&action=validerCreerPraticien">
                            <input type="hidden" name="confirmer_type" value="<?= htmlspecialchars($valConfirmerType) ?>">
                            <input type="hidden" name="confirmer_spe" value="<?= htmlspecialchars($valConfirmerSpe) ?>">
                            <input type="hidden" name="confirmer_cp" value="<?= htmlspecialchars($valConfirmerCp) ?>">

                            <input type="hidden" name="num" value="<?= htmlspecialchars((string) ($data['num'] ?? '')) ?>">
                            <input type="hidden" name="nom" value="<?= htmlspecialchars((string) ($data['nom'] ?? '')) ?>">
                            <input type="hidden" name="prenom" value="<?= htmlspecialchars((string) ($data['prenom'] ?? '')) ?>">
                            <input type="hidden" name="adresse" value="<?= htmlspecialchars((string) ($data['adresse'] ?? '')) ?>">
                            <input type="hidden" name="cp" value="<?= htmlspecialchars((string) ($data['cp'] ?? '')) ?>">
                            <input type="hidden" name="ville" value="<?= htmlspecialchars((string) ($data['ville'] ?? '')) ?>">
                            <input type="hidden" name="coef" value="<?= htmlspecialchars((string) ($data['coef'] ?? '')) ?>">
                            <input type="hidden" name="coefConfiance" value="<?= htmlspecialchars((string) ($data['coefConfiance'] ?? '')) ?>">
                            <input type="hidden" name="type" value="<?= htmlspecialchars((string) ($data['type'] ?? '')) ?>">
                            <input type="hidden" name="specialite" value="<?= htmlspecialchars((string) ($data['specialite'] ?? ($speList[0] ?? ''))) ?>">

                            <?php foreach ($speList as $codeSpe): ?>
                                <input type="hidden" name="specialites[]" value="<?= htmlspecialchars((string) $codeSpe) ?>">
                            <?php endforeach; ?>

                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <a href="index.php?uc=gestionPraticiens&action=annulerConfirmationCreation"
                                   class="btn btn-outline-secondary px-4">
                                    Non, revenir au formulaire
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    Oui, continuer
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>