<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['login'])) {
    include("vues/v_accesInterdit.php");
    exit;
}

include ('modele/praticien.modele.inc.php');

$matricule = $_SESSION['matricule'] ?? $_SESSION['login'];

$habilitation = isset($_SESSION['habilitation'])
    ? (int) $_SESSION['habilitation']
    : 1;

$action = $_REQUEST['action'] ?? 'formulaireGestion';

$verifierGestion = function () use ($habilitation) {
    if ($habilitation === 1) {
        include("vues/v_accesInterdit.php");
        exit;
    }
};

switch ($action) {

    case 'formulairepraticien':

        $matricule = $_SESSION['login'];
        $result = getAllNomPraticien();
        include("vues/v_formulairePraticien.php");
        break;


    case 'afficherpraticien':

        if (!empty($_REQUEST['praticien'])) {

            $pra = $_REQUEST['praticien'];
            $info = getAllInformationPraticien($pra);
            include("vues/v_afficherPraticien.php");

        } else {

            $_SESSION['erreur'] = true;
            header("Location: index.php?uc=praticiens&action=formulairepraticien");
            exit;
        }

        break;


    case 'formulaireGestion':

        $verifierGestion();

        $result = getPraticiensAccessiblesGestion(
            $matricule,
            $habilitation
        );

        include("vues/v_formulaireGererPraticien.php");
        break;


    case 'modifierPraticien':

        $verifierGestion();

        if (!empty($_POST['praticien'])) {
            $num = trim((string) $_POST['praticien']);
        } elseif (!empty($_GET['num'])) {
            $num = trim((string) $_GET['num']);
        } else {

            $_SESSION['alert'] = [
                "type" => "warning",
                "text" => "Veuillez sélectionner un praticien."
            ];

            header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
            exit;
        }

        $lesTypes = getAllTypesPraticien();
        $lesSpecialites = getAllSpecialites();

        if (
            !empty($_SESSION['tempForm']) &&
            !empty($_SESSION['tempForm']['num']) &&
            (string) $_SESSION['tempForm']['num'] === (string) $num
        ) {

            $val = $_SESSION['tempForm'];

            $praticien = [
                'PRA_NUM' => $val['num'],
                'PRA_NOM' => $val['nom'],
                'PRA_PRENOM' => $val['prenom'],
                'PRA_ADRESSE' => $val['adresse'],
                'PRA_CP' => $val['cp'],
                'PRA_VILLE' => $val['ville'],
                'PRA_COEFNOTORIETE' => $val['coef'],
                'PRA_COEFCONFIANCE' => $val['coefConfiance'] ?? '',
                'TYP_CODE' => $val['type'] ?? null
            ];

            $specialitesPraticien = $val['specialites'] ?? [];

            unset($_SESSION['tempForm']);

        } else {

            $praticien = getAllInformationPraticien($num);

            if (!$praticien) {

                $_SESSION['alert'] = [
                    "type" => "danger",
                    "text" => "Le praticien demandé n'existe pas."
                ];

                header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
                exit;
            }

            if (!praticienAccessibleGestion($num, $matricule, $habilitation)) {

                $_SESSION['alert'] = [
                    "type" => "danger",
                    "text" => "Vous ne pouvez pas modifier ce praticien."
                ];

                header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
                exit;
            }

            $specialitesPraticien = getSpecialitesPraticien($num);
        }

        include("vues/v_modifiePraticien.php");
        break;


    case 'validerPraticien':

        $verifierGestion();

        $num = trim((string) ($_POST['num'] ?? ''));
        $nom = trim((string) ($_POST['nom'] ?? ''));
        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $adresse = trim((string) ($_POST['adresse'] ?? ''));
        $cp = trim((string) ($_POST['cp'] ?? ''));
        $ville = trim((string) ($_POST['ville'] ?? ''));

        $coef = str_replace(',', '.', trim((string) ($_POST['coef'] ?? '0')));

        $coefConfiance = str_replace(
            ',',
            '.',
            trim((string) ($_POST['coefConfiance'] ?? '0'))
        );

        $type = trim((string) ($_POST['type'] ?? ''));

        // Les spécialités sont facultatives
        $spe = $_POST['specialites'] ?? [];

        if (!is_array($spe)) {
            $spe = [];
        }

        $spe = array_values(array_filter(
            array_map('trim', array_map('strval', $spe)),
            static fn($v) => $v !== ''
        ));

        if (!praticienExiste($num)) {

            $_SESSION['alert'] = [
                "type" => "danger",
                "text" => "Impossible de modifier : praticien inexistant."
            ];

            header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
            exit;
        }

        if (!praticienAccessibleGestion($num, $matricule, $habilitation)) {

            $_SESSION['alert'] = [
                "type" => "danger",
                "text" => "Vous ne pouvez pas modifier ce praticien."
            ];

            header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
            exit;
        }

        if ($type === '') {

            $_SESSION['alert'] = [
                "type" => "danger",
                "text" => "Vous devez sélectionner un type de praticien."
            ];

            header("Location: index.php?uc=gestionPraticiens&action=modifierPraticien&num=" . urlencode($num));
            exit;
        }

        $ancienCp = getAncienCpPraticien($num);

        if ($ancienCp !== null && $ancienCp !== $cp) {

            $pdo = connexionPDO();

            $depAncien = substr($ancienCp, 0, 2);
            $depNouveau = substr($cp, 0, 2);

            $sql = "SELECT r.REG_CODE
                    FROM departement d
                    JOIN region r ON r.REG_CODE = d.REG_CODE
                    WHERE d.NoDEPT = :dep";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([":dep" => $depAncien]);
            $regionAncienne = $stmt->fetchColumn();

            $stmt->execute([":dep" => $depNouveau]);
            $regionNouvelle = $stmt->fetchColumn();

            if ($regionNouvelle !== $regionAncienne) {

                $_SESSION['alert'] = [
                    "type" => "danger",
                    "text" => "Impossible de modifier le code postal : le praticien sortirait de sa région."
                ];

                $_SESSION['tempForm'] = [
                    "num" => $num,
                    "nom" => $nom,
                    "prenom" => $prenom,
                    "adresse" => $adresse,
                    "cp" => $cp,
                    "ville" => $ville,
                    "coef" => $coef,
                    "coefConfiance" => $coefConfiance,
                    "type" => $type,
                    "specialites" => $spe
                ];

                header("Location: index.php?uc=gestionPraticiens&action=modifierPraticien&num=" . urlencode($num));
                exit;
            }
        }

        updatePraticien(
            $num,
            $nom,
            $prenom,
            $adresse,
            $cp,
            $ville,
            $coef,
            $coefConfiance,
            $type
        );

        updateSpecialitesPraticien($num, $spe);

        $_SESSION['alert'] = [
            "type" => "success",
            "text" => "Modifications enregistrées avec succès."
        ];

        header("Location: index.php?uc=gestionPraticiens&action=formulaireGestion");
        exit;


    case 'creerPraticien':

        $verifierGestion();

        $nextNum = getPraticienNum();
        $types = getAllTypesPraticien();
        $lesSpecialites = getAllSpecialites();

        $old = $_SESSION['old'] ?? [];

        unset($_SESSION['old']);

        include("vues/v_creerPraticien.php");
        break;


    case 'validerCreerPraticien':

        $verifierGestion();

        $num = trim((string) ($_POST['num'] ?? ''));
        $nom = trim((string) ($_POST['nom'] ?? ''));
        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $adresse = trim((string) ($_POST['adresse'] ?? ''));
        $cp = trim((string) ($_POST['cp'] ?? ''));
        $ville = trim((string) ($_POST['ville'] ?? ''));

        $coef = str_replace(',', '.', trim((string) ($_POST['coef'] ?? '')));

        $coefConfiance = str_replace(
            ',',
            '.',
            trim((string) ($_POST['coefConfiance'] ?? ''))
        );

        $type = trim((string) ($_POST['type'] ?? ''));

        $confirmeCp = isset($_POST['confirmer_cp'])
            && $_POST['confirmer_cp'] === '1';

        // =============================================
        // SPECIALITES FACULTATIVES
        // =============================================

        $spe = [];

        if (isset($_POST['specialites']) && is_array($_POST['specialites'])) {

            $spe = array_values(array_filter(
                array_map('trim', array_map('strval', $_POST['specialites'])),
                static fn($v) => $v !== ''
            ));

        } elseif (!empty($_POST['specialite'])) {

            $speChoisie = trim((string) $_POST['specialite']);

            if ($speChoisie !== '') {
                $spe[] = $speChoisie;
            }
        }

        $data = [
            'num' => $num,
            'nom' => $nom,
            'prenom' => $prenom,
            'adresse' => $adresse,
            'cp' => $cp,
            'ville' => $ville,
            'coef' => $coef,
            'coefConfiance' => $coefConfiance,
            'type' => $type,
            'specialite' => $spe[0] ?? '',
            'specialites' => $spe
        ];

        // =============================================
        // VALIDATION
        // =============================================

        $erreurs = [];

        if ($num === '') {
            $erreurs[] = "Le numéro du praticien est obligatoire.";
        }

        if ($nom === '') {
            $erreurs[] = "Le nom du praticien est obligatoire.";
        }

        if ($prenom === '') {
            $erreurs[] = "Le prénom du praticien est obligatoire.";
        }

        if ($adresse === '') {
            $erreurs[] = "L'adresse du praticien est obligatoire.";
        }

        if (!preg_match('/^[0-9]{5}$/', $cp)) {
            $erreurs[] = "Le code postal doit contenir 5 chiffres.";
        }

        if ($ville === '') {
            $erreurs[] = "La ville est obligatoire.";
        }

        if ($coef === '' || !is_numeric($coef)) {
            $erreurs[] = "Le coefficient de notoriété doit être numérique.";
        }

        if ($coefConfiance !== '' && !is_numeric($coefConfiance)) {
            $erreurs[] = "Le coefficient de confiance doit être numérique.";
        }

        // Le type reste obligatoire
        if ($type === '') {
            $erreurs[] = "Vous devez sélectionner un type de praticien.";
        }

        // Aucune vérification obligatoire des spécialités

        if (!empty($erreurs)) {

            $_SESSION['erreurs'] = $erreurs;
            $_SESSION['old'] = $data;

            header("Location: index.php?uc=gestionPraticiens&action=creerPraticien");
            exit;
        }

        if (praticienExiste($num)) {

            $_SESSION['erreurs'] = [
                "Le numéro de praticien « $num » existe déjà."
            ];

            $_SESSION['old'] = $data;

            header("Location: index.php?uc=gestionPraticiens&action=creerPraticien");
            exit;
        }

        // =============================================
        // VERIFICATION DE LA REGION
        // =============================================

        if (!$confirmeCp) {

            $cpDansRegion = codePostalDansRegion(
                $cp,
                $matricule,
                $habilitation
            );

            if (!$cpDansRegion) {

                $_SESSION['confirmation_creation'] = [
                    'motif' => 'cp_hors_region',
                    'data' => $data
                ];

                header("Location: index.php?uc=gestionPraticiens&action=confirmerCreationPraticien");
                exit;
            }
        }

        $coefConfianceBdd = ($coefConfiance !== '')
            ? $coefConfiance
            : null;

        insererPraticien(
            $num,
            $nom,
            $prenom,
            $adresse,
            $cp,
            $ville,
            $coef,
            $coefConfianceBdd,
            $type
        );

        // Insertion seulement si une spécialité a été choisie
        if (!empty($spe)) {
            insererSpecialitesPraticien($num, $spe);
        }

        unset(
            $_SESSION['confirmation_creation'],
            $_SESSION['tempForm'],
            $_SESSION['old']
        );

        $_SESSION['alert'] = [
            "type" => "success",
            "text" => "Praticien créé avec succès."
        ];

        header("Location: index.php?uc=gestionPraticiens&action=modifierPraticien&num=" . urlencode($num));
        exit;


    case 'confirmerCreationPraticien':

        $verifierGestion();

        if (empty($_SESSION['confirmation_creation'])) {

            header("Location: index.php?uc=gestionPraticiens&action=creerPraticien");
            exit;
        }

        $confirmation = $_SESSION['confirmation_creation'];

        include(__DIR__ . "/../vues/v_confirmerCreationPraticien.php");
        break;


    case 'annulerConfirmationCreation':

        $verifierGestion();

        if (!empty($_SESSION['confirmation_creation']['data'])) {
            $_SESSION['old'] = $_SESSION['confirmation_creation']['data'];
        }

        unset($_SESSION['confirmation_creation']);

        header("Location: index.php?uc=gestionPraticiens&action=creerPraticien");
        exit;


    default:

        $verifierGestion();

        $result = getPraticiensAccessiblesGestion(
            $matricule,
            $habilitation
        );

        include("vues/v_formulaireGererPraticien.php");
        break;
}