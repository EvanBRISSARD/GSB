<section class="bg-light">
    <div class="container pb-5">
        <div class="structure-hero pt-lg-5 pt-4">
            <h1 class="titre text-center"><?= htmlspecialchars($formTitle ?? 'Rédiger un rapport de visite', ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text text-center">
                <?= !empty($isViewing) ? 'Consultez les informations de la visite et son bilan.' : 'Renseignez les informations de la visite et son bilan.' ?>
            </p>
        </div>

        <?php if (!empty($rapportError)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($rapportError, ENT_QUOTES, 'UTF-8') ?>
            </div>
            <a class="btn btn-outline-secondary" href="<?= !empty($depuisRegion) ? 'index.php?uc=rapport&amp;action=rapportregion' : 'index.php?uc=rapport&amp;action=mesrapports' ?>">
                Retour à la liste
            </a>
        <?php else: ?>
        <?php if (!empty($isViewing) && !empty($_SESSION['alert'])): ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['alert']['type'], ENT_QUOTES, 'UTF-8') ?>" role="alert">
                <?= htmlspecialchars($_SESSION['alert']['text'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['alert']); ?>
        <?php endif; ?>
        <?php if (!empty($isViewing) && ($editingReport['RAP_ETAT'] ?? '') === 'V'): ?>
            <div class="alert alert-info" role="status">Ce rapport est définitif. Sa modification est verrouillée.</div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-12">
                <form class="rapport-formulaire" action="<?= htmlspecialchars($formAction ?? 'index.php?uc=rapport&amp;action=formrapportdevisite', ENT_QUOTES, 'UTF-8') ?>" method="post">
                    <?php if (empty($isViewing)): ?>
                        <p class="text-muted mb-3"><span class="text-danger">*</span> Champs obligatoires</p>
                    <?php endif; ?>
                    <?php if (!empty($formError)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($formError, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($formWarning)): ?>
                        <div class="alert alert-warning" role="alert" id="confirmationAbsence">
                            <?= htmlspecialchars($formWarning, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="confirmNoMedicament" id="confirmNoMedicament" value="<?= ($needsConfirmation ?? '') === 'medicament' ? '0' : '' ?>">
                    <input type="hidden" name="confirmNoQuantite" id="confirmNoQuantite" value="<?= ($needsConfirmation ?? '') === 'quantite' ? '0' : '' ?>">

                    <div class="row g-4 align-items-stretch">
                        <div class="col-12 col-lg-7">
                            <section class="bg-white border rounded-3 shadow-sm p-3 p-md-4 h-100">
                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="assets/img/rapport.png" alt="Logo de rapport" class="img-fluid rounded-3 shadow-sm p-2 bg-light" style="width: 60px; height: 60px; object-fit: contain;">
                                        <div>
                                            <h2 class="h4 mb-1">Informations du rapport</h2>
                                            <p class="text-muted mb-0">Les informations principales de votre visite.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="numeroRapport">Numéro de rapport <span class="text-danger">*</span></label>
                                        <input class="form-control" type="number" id="numeroRapport" name="numeroRapport" min="1"
                                            <?= !empty($isEditing) || !empty($isViewing) ? 'readonly' : '' ?>
                                            value="<?= htmlspecialchars((string) ($formValues['numeroRapport'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="dateVisite">Date de visite <span class="text-danger">*</span></label>
                                        <input class="form-control" type="date" id="dateVisite" name="dateVisite"
                                            <?= !empty($isViewing) ? 'readonly' : '' ?>
                                            value="<?= htmlspecialchars((string) ($formValues['dateVisite'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="matriculeCollaborateur">Matricule du collaborateur</label>
                                        <input class="form-control" type="text" id="matriculeCollaborateur" name="matriculeCollaborateur"
                                            value="<?= htmlspecialchars((string) ($formValues['matriculeCollaborateur'] ?? $_SESSION['matricule'] ?? $_SESSION['login'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                            readonly>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="dateSaisie">Date de saisie</label>
                                        <input class="form-control" type="date" id="dateSaisie" name="dateSaisie"
                                            value="<?= htmlspecialchars((string) ($editingReport['RAP_DATESAISIE'] ?? date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>" readonly>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="motif">Motif <span class="text-danger">*</span></label>
                                        <select class="form-select" id="motif" name="motif" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                            <option value="" disabled <?= empty($formValues['motif']) ? 'selected' : '' ?>>Choisissez un motif</option>
                                            <?php foreach ($motifs as $motif): ?>
                                                <option value="<?= htmlspecialchars((string) $motif['id_motif'], ENT_QUOTES, 'UTF-8') ?>"
                                                    <?= (string) ($formValues['motif'] ?? '') === (string) $motif['id_motif'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($motif['libelle_motif'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12" id="motifAutreGroupe">
                                        <label class="form-label" for="motifAutre">Motif autre <span class="text-danger" id="motifAutreObligatoire">*</span></label>
                                        <input class="form-control" type="text" id="motifAutre" name="motifAutre" maxlength="255"
                                            <?= !empty($isViewing) ? 'readonly' : '' ?>
                                            value="<?= htmlspecialchars((string) ($formValues['motifAutre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="praticien">Praticien concerné <span class="text-danger">*</span></label>
                                        <select class="form-select" id="praticien" name="praticien" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                            <option value="" disabled <?= empty($formValues['praticien']) ? 'selected' : '' ?>>Choisissez un praticien</option>
                                            <?php foreach ($praticiens as $praticien): ?>
                                                <option value="<?= htmlspecialchars((string) $praticien['PRA_NUM'], ENT_QUOTES, 'UTF-8') ?>"
                                                    <?= (string) ($formValues['praticien'] ?? '') === (string) $praticien['PRA_NUM'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($praticien['PRA_NUM'] . ' - ' . $praticien['PRA_NOM'] . ' ' . $praticien['PRA_PRENOM'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="remplaçant">Remplaçant</label>
                                        <select class="form-select" id="remplaçant" name="remplaçant" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                            <option value="" <?= empty($formValues['remplaçant']) ? 'selected' : '' ?>>Aucun remplaçant</option>
                                            <?php foreach ($praticiens as $praticien): ?>
                                                <option value="<?= htmlspecialchars((string) $praticien['PRA_NUM'], ENT_QUOTES, 'UTF-8') ?>"
                                                    <?= (string) ($formValues['remplaçant'] ?? '') === (string) $praticien['PRA_NUM'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($praticien['PRA_NUM'] . ' - ' . $praticien['PRA_NOM'] . ' ' . $praticien['PRA_PRENOM'], ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label" for="bilan">Bilan du rapport <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="bilan" name="bilan" rows="6" maxlength="255" <?= !empty($isViewing) ? 'readonly' : '' ?>><?= htmlspecialchars((string) ($formValues['bilan'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="niveauConfiance">Niveau de confiance <span class="text-danger">*</span></label>
                                        <select class="form-select" id="niveauConfiance" name="niveauConfiance" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                            <option value="">Choisissez un niveau</option>
                                            <?php for ($niveau = 1; $niveau <= 5; $niveau++): ?>
                                                <option value="<?= $niveau ?>" <?= (string) ($formValues['niveauConfiance'] ?? '') === (string) $niveau ? 'selected' : '' ?>><?= $niveau ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="col-12 col-lg-5">
                            <section class="bg-white border rounded-3 shadow-sm p-3 p-md-4 mb-4">
                                <h2 class="h4 mb-3">Médicaments présentés</h2>
                                <p class="text-muted">Sélectionnez jusqu’à 2 médicaments présentés.</p>
                                <?php for ($index = 0; $index < 2; $index++): ?>
                                    <div class="mb-3">
                                        <label class="form-label" for="medicamentPresente<?= $index ?>">Médicament présenté <?= $index + 1 ?></label>
                                        <select class="form-select medicament-presente" id="medicamentPresente<?= $index ?>" name="medicamentsPresentes[]" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                            <option value="">Aucun médicament présenté</option>
                                            <?php foreach ($medicaments as $medicament): ?>
                                                <option value="<?= htmlspecialchars($medicament['MED_DEPOTLEGAL'], ENT_QUOTES, 'UTF-8') ?>"
                                                    <?= (string) ($formValues['medicamentsPresentes'][$index] ?? '') === (string) $medicament['MED_DEPOTLEGAL'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($medicament['MED_NOMCOMMERCIAL'] . ' (' . $medicament['MED_DEPOTLEGAL'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endfor; ?>
                            </section>
                            <section class="echantillons-panel bg-white border rounded-3 shadow-sm p-3 p-md-4">
                                <div class="echantillons-entete mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="assets/img/pillule.png" alt="Logo de rapport" class="img-fluid rounded-3 shadow-sm p-2 bg-light" style="width: 60px; height: 60px; object-fit: contain;">
                                        <div>
                                            <h2 class="h4 mb-1">Échantillons remis</h2>
                                            <p class="text-muted mb-0">Associez les produits et les quantités remis au praticien.</p>
                                        </div>
                                    </div>
                                    <span class="echantillons-compteur" id="echantillonsCompteur" aria-live="polite">0 produit</span>
                                </div>

                                <div id="echantillonsListe">
                                    <div class="row g-3 echantillon-ligne align-items-end mb-3">
                                        <div class="col-7">
                                            <label class="form-label" for="echantillonMedicament0">Médicament</label>
                                            <select class="form-select echantillon-medicament" id="echantillonMedicament0" name="echantillons[0][medicament]" <?= !empty($isViewing) ? 'disabled' : '' ?>>
                                                <option value="">Choisissez un médicament</option>
                                                <?php foreach ($medicaments as $medicament): ?>
                                                    <option value="<?= htmlspecialchars($medicament['MED_DEPOTLEGAL'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <?= htmlspecialchars($medicament['MED_NOMCOMMERCIAL'] . ' (' . $medicament['MED_DEPOTLEGAL'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <label class="form-label" for="echantillonQuantite0">Quantité</label>
                                            <input class="form-control echantillon-quantite" type="number" id="echantillonQuantite0"
                                                name="echantillons[0][quantite]" min="1" step="1" <?= !empty($isViewing) ? 'readonly' : '' ?>>
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <button class="btn btn-outline-secondary w-100 retirer-echantillon" type="button" aria-label="Retirer cet échantillon" title="Retirer cet échantillon" hidden>
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="echantillons-pied mt-4">
                                    <button class="btn btn-info text-white" type="button" id="ajouterEchantillon" <?= !empty($isViewing) ? 'hidden' : '' ?>>
                                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Ajouter un échantillon
                                    </button>
                                    <p class="small text-muted mb-0 mt-2">Chaque produit doit avoir une quantité entière supérieure à zéro.</p>
                                </div>
                            </section>
                        </div>

                        <template id="modeleEchantillon">
                            <div class="row g-3 echantillon-ligne align-items-end mb-3">
                                <div class="col-7">
                                    <label class="form-label" for="echantillonMedicament__INDEX__">Médicament</label>
                                    <select class="form-select echantillon-medicament" id="echantillonMedicament__INDEX__" name="echantillons[__INDEX__][medicament]">
                                        <option value="">Choisissez un médicament</option>
                                        <?php foreach ($medicaments as $medicament): ?>
                                            <option value="<?= htmlspecialchars($medicament['MED_DEPOTLEGAL'], ENT_QUOTES, 'UTF-8') ?>">
                                                <?= htmlspecialchars($medicament['MED_NOMCOMMERCIAL'] . ' (' . $medicament['MED_DEPOTLEGAL'] . ')', ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label class="form-label" for="echantillonQuantite__INDEX__">Quantité</label>
                                    <input class="form-control echantillon-quantite" type="number" id="echantillonQuantite__INDEX__"
                                        name="echantillons[__INDEX__][quantite]" min="1" step="1">
                                </div>
                                <div class="col-6 col-md-2">
                                    <button class="btn btn-outline-secondary w-100 retirer-echantillon" type="button" aria-label="Retirer cet échantillon" title="Retirer cet échantillon">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div class="col-12">
                            <div class="bg-white border rounded-3 shadow-sm p-3 p-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div class="form-check">
                                    <?php if (!empty($isViewing)): ?>
                                        <h4>
                                            <span class="badge <?= ($editingReport['RAP_ETAT'] ?? '') === 'V' ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= ($editingReport['RAP_ETAT'] ?? '') === 'V' ? 'Définitif' : 'En cours' ?>
                                            </span>
                                        </h4>
                                    <?php else: ?>
                                        <input class="form-check-input" type="checkbox" id="saisieDefinitive" name="saisieDefinitive" value="1"
                                            <?= isset($formValues['saisieDefinitive']) ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-semibold" for="saisieDefinitive">Saisie définitive</label>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex gap-2">
                                    <?php if (!empty($isViewing) && !empty($rapportEditable)): ?>
                                        <a class="btn btn-info text-light px-4"
                                            href="index.php?uc=rapport&amp;action=modifierRapport&amp;numero=<?= (int) $editingReport['RAP_NUM'] ?>">
                                            Modifier ce rapport
                                        </a>
                                    <?php elseif (empty($isViewing)): ?>
                                        <button class="btn btn-info text-light px-4" type="submit"><?= htmlspecialchars($formSubmitLabel ?? 'Enregistrer le rapport', ENT_QUOTES, 'UTF-8') ?></button>
                                    <?php endif; ?>
                                    <a class="btn btn-outline-secondary px-4"
                                        href="<?php if (!empty($isViewing)): ?><?= !empty($depuisRegion) ? 'index.php?uc=rapport&amp;action=rapportregion' : 'index.php?uc=rapport&amp;action=mesrapports' ?><?php elseif (!empty($isEditing)): ?>index.php?uc=rapport&amp;action=voirrapport&amp;matricule=<?= rawurlencode((string) ($_SESSION['matricule'] ?? '')) ?>&amp;numero=<?= (int) ($editingReport['RAP_NUM'] ?? 0) ?><?php else: ?>index.php?uc=rapport&amp;action=mesrapports<?php endif; ?>">
                                        <?= !empty($isViewing) ? 'Retour à la liste' : 'Retour' ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
    (() => {
        const liste = document.getElementById('echantillonsListe');
        const modele = document.getElementById('modeleEchantillon');
        const ajouter = document.getElementById('ajouterEchantillon');
        const compteur = document.getElementById('echantillonsCompteur');
        const lectureSeule = <?= !empty($isViewing) ? 'true' : 'false' ?>;
        if (!liste || !ajouter || !compteur) {
            return;
        }

        const synchroniserLignes = () => {
            const lignes = liste.querySelectorAll('.echantillon-ligne');
            const nombreProduits = Array.from(lignes).filter((ligne) =>
                ligne.querySelector('.echantillon-medicament').value !== ''
            ).length;
            lignes.forEach((ligne) => {
                ligne.querySelector('.retirer-echantillon').hidden = lectureSeule || lignes.length === 1;
            });
            compteur.textContent = nombreProduits + (nombreProduits > 1 ? ' produits' : ' produit');
        };

        liste.addEventListener('click', (event) => {
            const bouton = event.target.closest('.retirer-echantillon');
            if (bouton) {
                bouton.closest('.echantillon-ligne').remove();
                synchroniserLignes();
            }
        });

        const mettreAJourObligatoire = (event) => {
            if (event.target.matches('.echantillon-medicament, .echantillon-quantite')) {
                const ligne = event.target.closest('.echantillon-ligne');
                const medicament = ligne.querySelector('.echantillon-medicament');
                const quantite = ligne.querySelector('.echantillon-quantite');
                const saisieCommencee = medicament.value !== '' || quantite.value !== '';
                medicament.required = saisieCommencee;
                quantite.required = saisieCommencee;
                synchroniserLignes();
            }
        };
        liste.addEventListener('input', mettreAJourObligatoire);
        liste.addEventListener('change', mettreAJourObligatoire);

        ajouter.addEventListener('click', () => {
            if (liste.querySelectorAll('.echantillon-ligne').length >= 10) {
                window.alert('Un rapport ne peut contenir que 10 échantillons maximum.');
                return;
            }
            const index = Number(liste.dataset.prochainIndex || liste.querySelectorAll('.echantillon-ligne').length);
            const ligne = modele.content.firstElementChild.cloneNode(true);
            ligne.innerHTML = ligne.innerHTML.split('__INDEX__').join(String(index));
            liste.appendChild(ligne);
            liste.dataset.prochainIndex = String(index + 1);
            if (lectureSeule) {
                ligne.querySelector('.echantillon-medicament').disabled = true;
                ligne.querySelector('.echantillon-quantite').readOnly = true;
            }
            synchroniserLignes();
            if (!lectureSeule) {
                ligne.querySelector('.echantillon-medicament').focus();
            }
        });

        const valeursExistantes = <?= json_encode(array_values($formValues['echantillons'] ?? []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const premiereLigne = liste.querySelector('.echantillon-ligne');
        if (valeursExistantes.length > 0) {
            const select = premiereLigne.querySelector('.echantillon-medicament');
            const quantite = premiereLigne.querySelector('.echantillon-quantite');
            select.value = valeursExistantes[0].medicament || '';
            quantite.value = valeursExistantes[0].quantite || '';
            if (valeursExistantes[0].medicament || valeursExistantes[0].quantite) {
                select.required = false;
                quantite.required = false;
            }
            valeursExistantes.slice(1).forEach((echantillon) => {
                ajouter.click();
                const ligne = liste.lastElementChild;
                const selectAjoute = ligne.querySelector('.echantillon-medicament');
                const quantiteAjoutee = ligne.querySelector('.echantillon-quantite');
                selectAjoute.value = echantillon.medicament || '';
                quantiteAjoutee.value = echantillon.quantite || '';
                if (echantillon.medicament || echantillon.quantite) {
                    selectAjoute.required = false;
                    quantiteAjoutee.required = false;
                }
            });
        }

        const formulaire = liste.closest('form');
        if (formulaire && !lectureSeule) {
            formulaire.addEventListener('submit', (event) => {
                const lignes = liste.querySelectorAll('.echantillon-ligne');
                const produits = Array.from(lignes).filter((ligne) =>
                    ligne.querySelector('.echantillon-medicament').value !== ''
                );
                const quantitesManquantes = produits.length === 0 || produits.some((ligne) =>
                    ligne.querySelector('.echantillon-quantite').value === ''
                );

                const medicamentsPresentes = Array.from(document.querySelectorAll('.medicament-presente'))
                    .map((select) => select.value)
                    .filter((value) => value !== '');

                if (medicamentsPresentes.length === 0 && document.getElementById('confirmNoMedicament').value !== '1') {
                    if (!window.confirm('Aucun médicament présenté n’a été renseigné. Souhaitez-vous poursuivre sans médicament présenté ?')) {
                        event.preventDefault();
                        return;
                    }
                    document.getElementById('confirmNoMedicament').value = '1';
                }

                if (quantitesManquantes && document.getElementById('confirmNoQuantite').value !== '1') {
                    if (!window.confirm('Aucune quantité d’échantillon n’a été renseignée. Souhaitez-vous poursuivre sans quantité d’échantillon ?')) {
                        event.preventDefault();
                        return;
                    }
                    document.getElementById('confirmNoQuantite').value = '1';
                }

                const definitive = document.getElementById('saisieDefinitive');
                const motif = document.getElementById('motif');
                const motifAutre = document.getElementById('motifAutre');
                if (definitive && definitive.checked && motif && motif.selectedOptions[0]) {
                    const libelleMotif = motif.selectedOptions[0].text.trim();
                    if (libelleMotif === 'Autre' && motifAutre && motifAutre.value.trim() === '') {
                        window.alert('Veuillez saisir le motif autre.');
                        motifAutre.focus();
                        event.preventDefault();
                    }
                }
            });
        }

        synchroniserLignes();
    })();
</script>
