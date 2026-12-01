<?php

// =============================================
// CONNEXION A LA BASE DE DONNEES
// =============================================

include_once 'bd.inc.php';


// =============================================
// RECUPERATION DES PRATICIENS
// =============================================

function getAllNomPraticien()
{
    try {
        $pdo = connexionPDO();

        $req = "SELECT PRA_NUM, PRA_NOM, PRA_PRENOM
                FROM praticien
                ORDER BY PRA_NOM";

        return $pdo->query($req)->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Erreur SQL (getAllNomPraticien) : " . $e->getMessage());
    }
}


function getAllInformationPraticien($num)
{
    try {
        $pdo = connexionPDO();

        $req = "SELECT p.*, t.TYP_LIBELLE
                FROM praticien p
                LEFT JOIN type_praticien t
                    ON p.TYP_CODE = t.TYP_CODE
                WHERE p.PRA_NUM = :num
                ORDER BY p.PRA_NUM";

        $stmt = $pdo->prepare($req);
        $stmt->bindValue(":num", $num, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Erreur SQL (getAllInformationPraticien) : " . $e->getMessage());
    }
}


// =============================================
// TYPES DE PRATICIEN
// =============================================

function getAllTypesPraticien()
{
    try {
        $pdo = connexionPDO();

        return $pdo->query(
            "SELECT * FROM type_praticien ORDER BY TYP_LIBELLE"
        )->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Erreur SQL (getAllTypesPraticien) : " . $e->getMessage());
    }
}


// =============================================
// GESTION DES REGIONS
// =============================================

function getPraticiensDeLaRegion($regionSession)
{
    $pdo = connexionPDO();

    $sql = "SELECT p.PRA_NUM, p.PRA_NOM, p.PRA_PRENOM
            FROM praticien p
            JOIN departement d
                ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
            JOIN region r
                ON r.REG_CODE = d.REG_CODE
            WHERE r.REG_CODE = :regCode
               OR r.REG_NOM = :regNom
            ORDER BY p.PRA_NOM";

    $req = $pdo->prepare($sql);

    $req->bindValue(':regCode', $regionSession, PDO::PARAM_STR);
    $req->bindValue(':regNom', $regionSession, PDO::PARAM_STR);

    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}


function getCodeRegionDuCollaborateur($matricule)
{
    $pdo = connexionPDO();

    $sql = "SELECT REG_CODE
            FROM collaborateur
            WHERE COL_MATRICULE = :matricule";

    $req = $pdo->prepare($sql);

    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchColumn();
}


// =============================================
// GESTION DES SECTEURS
// =============================================

function getCodeSecteurDuCollaborateur($matricule)
{
    $pdo = connexionPDO();

    $sql = "SELECT COALESCE(c.SEC_CODE, r.SEC_CODE) AS SEC_CODE
            FROM collaborateur c
            LEFT JOIN region r
                ON r.REG_CODE = c.REG_CODE
            WHERE c.COL_MATRICULE = :matricule";

    $req = $pdo->prepare($sql);

    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->execute();

    return $req->fetchColumn();
}


function getPraticiensDuSecteur($secteurSession)
{
    $pdo = connexionPDO();

    $sql = "SELECT p.PRA_NUM, p.PRA_NOM, p.PRA_PRENOM
            FROM praticien p
            JOIN departement d
                ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
            JOIN region r
                ON r.REG_CODE = d.REG_CODE
            JOIN secteur s
                ON s.SEC_CODE = r.SEC_CODE
            WHERE r.SEC_CODE = :secCode
               OR s.SEC_LIBELLE = :secLibelle
            ORDER BY p.PRA_NOM";

    $req = $pdo->prepare($sql);

    $req->bindValue(':secCode', $secteurSession, PDO::PARAM_STR);
    $req->bindValue(':secLibelle', $secteurSession, PDO::PARAM_STR);

    $req->execute();

    return $req->fetchAll(PDO::FETCH_ASSOC);
}


// =============================================
// PRATICIENS ACCESSIBLES
// =============================================

function getPraticiensAccessiblesGestion($matricule, $habilitation)
{
    if ((int) $habilitation === 3) {

        $secteur = getCodeSecteurDuCollaborateur($matricule);

        if (empty($secteur)) {
            return [];
        }

        $praticiens = getPraticiensDuSecteur($secteur);

        return is_array($praticiens) ? $praticiens : [];
    }

    $region = getCodeRegionDuCollaborateur($matricule);

    if (empty($region)) {
        return [];
    }

    $praticiens = getPraticiensDeLaRegion($region);

    return is_array($praticiens) ? $praticiens : [];
}


// =============================================
// VERIFICATION DES DROITS
// =============================================

function praticienAccessibleGestion($num, $matricule, $habilitation)
{
    $pdo = connexionPDO();

    if ((int) $habilitation === 3) {

        $sql = "SELECT COUNT(*)
                FROM praticien p
                JOIN departement d
                    ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                LEFT JOIN region rCollaborateur
                    ON rCollaborateur.REG_CODE = c.REG_CODE
                WHERE p.PRA_NUM = :num
                  AND rPraticien.SEC_CODE = COALESCE(c.SEC_CODE, rCollaborateur.SEC_CODE)";

    } else {

        $sql = "SELECT COUNT(*)
                FROM praticien p
                JOIN departement d
                    ON d.NoDEPT = CAST(LEFT(LPAD(p.PRA_CP, 5, '0'), 2) AS UNSIGNED)
                JOIN region rPraticien
                    ON rPraticien.REG_CODE = d.REG_CODE
                JOIN collaborateur c
                    ON c.COL_MATRICULE = :matricule
                WHERE p.PRA_NUM = :num
                  AND rPraticien.REG_CODE = c.REG_CODE";
    }

    $req = $pdo->prepare($sql);

    $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
    $req->bindValue(':num', $num, PDO::PARAM_INT);

    $req->execute();

    return $req->fetchColumn() > 0;
}


// =============================================
// VERIFICATION DU CODE POSTAL
// =============================================

function codePostalDansRegion($cp, $matricule, $habilitation)
{
    try {

        $cpNettoye = preg_replace('/\s+/', '', (string) $cp);

        if (!preg_match('/^[0-9]{5}$/', $cpNettoye)) {
            return false;
        }

        $pdo = connexionPDO();

        $noDept = (int) substr($cpNettoye, 0, 2);

        if ((int) $habilitation === 3) {

            $sql = "SELECT COUNT(*)
                    FROM departement d
                    JOIN region rCp
                        ON rCp.REG_CODE = d.REG_CODE
                    JOIN collaborateur c
                        ON c.COL_MATRICULE = :matricule
                    LEFT JOIN region rCol
                        ON rCol.REG_CODE = c.REG_CODE
                    WHERE d.NoDEPT = :noDept
                      AND rCp.SEC_CODE = COALESCE(c.SEC_CODE, rCol.SEC_CODE)";

        } else {

            $sql = "SELECT COUNT(*)
                    FROM departement d
                    JOIN collaborateur c
                        ON c.COL_MATRICULE = :matricule
                    WHERE d.NoDEPT = :noDept
                      AND d.REG_CODE = c.REG_CODE";
        }

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':matricule', $matricule, PDO::PARAM_STR);
        $stmt->bindValue(':noDept', $noDept, PDO::PARAM_INT);

        $stmt->execute();

        return (int) $stmt->fetchColumn() > 0;

    } catch (PDOException $e) {
        die("Erreur SQL (codePostalDansRegion) : " . $e->getMessage());
    }
}


// =============================================
// MODIFICATION D'UN PRATICIEN
// =============================================

function updatePraticien($num, $nom, $prenom, $adresse, $cp, $ville, $coef, $coefConfiance, $type)
{
    try {

        $pdo = connexionPDO();

        $req = "UPDATE praticien SET
                PRA_NOM = :nom,
                PRA_PRENOM = :prenom,
                PRA_ADRESSE = :adresse,
                PRA_CP = :cp,
                PRA_VILLE = :ville,
                PRA_COEFNOTORIETE = :coef,
                PRA_COEFCONFIANCE = :coefConfiance,
                TYP_CODE = :type
                WHERE PRA_NUM = :num
                AND PRA_CP = :ancienCp";

        $stmt = $pdo->prepare($req);

        $stmt->execute([
            ":nom" => $nom,
            ":prenom" => $prenom,
            ":adresse" => $adresse,
            ":cp" => $cp,
            ":ville" => $ville,
            ":coef" => $coef,
            ":coefConfiance" => $coefConfiance,
            ":type" => $type,
            ":num" => $num,
            ":ancienCp" => getAncienCpPraticien($num)
        ]);

        return $stmt->rowCount() > 0;

    } catch (PDOException $e) {
        die("Erreur SQL (updatePraticien) : " . $e->getMessage());
    }
}


function getAncienCpPraticien($num)
{
    $pdo = connexionPDO();

    $stmt = $pdo->prepare(
        "SELECT PRA_CP FROM praticien WHERE PRA_NUM = :num"
    );

    $stmt->execute([":num" => $num]);

    return $stmt->fetchColumn();
}


// =============================================
// GESTION DES SPECIALITES
// =============================================

function getAllSpecialites()
{
    $pdo = connexionPDO();

    return $pdo->query(
        "SELECT * FROM specialite ORDER BY SPE_LIBELLE"
    )->fetchAll(PDO::FETCH_ASSOC);
}


function getSpecialitesPraticien($num)
{
    $pdo = connexionPDO();

    $stmt = $pdo->prepare(
        "SELECT SPE_CODE FROM posseder WHERE PRA_NUM = :num"
    );

    $stmt->execute([":num" => $num]);

    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}


// =============================================
// MODIFICATION DES SPECIALITES
// SPECIALITES FACULTATIVES
// =============================================

function updateSpecialitesPraticien($num, $specialites = [])
{
    $pdo = connexionPDO();

    if (!is_array($specialites)) {
        $specialites = [];
    }

    $specialites = array_values(array_unique(array_filter(
        array_map('trim', array_map('strval', $specialites)),
        static fn($s) => $s !== ''
    )));

    try {

        $pdo->beginTransaction();

        // Suppression des anciennes spécialités
        $stmt = $pdo->prepare(
            "DELETE FROM posseder WHERE PRA_NUM = :num"
        );

        $stmt->execute([":num" => $num]);

        // Si aucune spécialité n'est choisie,
        // le praticien reste sans spécialité.
        if (!empty($specialites)) {

            $insert = $pdo->prepare(
                "INSERT INTO posseder
                (SPE_CODE, PRA_NUM, POS_DIPLOME, POS_COEFPRESCRIPTIO)
                VALUES (:spe, :num, '', 0)"
            );

            foreach ($specialites as $spe) {

                $insert->execute([
                    ":spe" => $spe,
                    ":num" => $num
                ]);
            }
        }

        $pdo->commit();

        return true;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        die("Erreur SQL (updateSpecialitesPraticien) : " . $e->getMessage());
    }
}


// =============================================
// RECUPERATION DES PRATICIENS DU COLLABORATEUR
// =============================================

function getPraticiensDuCollaborateur($matricule)
{
    $regionCode = getCodeRegionDuCollaborateur($matricule);

    return getPraticiensDeLaRegion($regionCode);
}


// =============================================
// CREATION D'UN PRATICIEN
// =============================================

function insererPraticien($num, $nom, $prenom, $adresse, $cp, $ville, $coef, $coefConfiance, $type)
{
    try {

        $pdo = connexionPDO();

        $sql = "INSERT INTO praticien
                (PRA_NUM, PRA_NOM, PRA_PRENOM, PRA_ADRESSE,
                 PRA_CP, PRA_VILLE, PRA_COEFNOTORIETE,
                 PRA_COEFCONFIANCE, TYP_CODE)
                VALUES
                (:num, :nom, :prenom, :adresse, :cp,
                 :ville, :coef, :coefConfiance, :type)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':num', $num, PDO::PARAM_INT);
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindValue(':adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindValue(':cp', $cp, PDO::PARAM_STR);
        $stmt->bindValue(':ville', $ville, PDO::PARAM_STR);
        $stmt->bindValue(':coef', $coef, PDO::PARAM_STR);

        $stmt->bindValue(
            ':coefConfiance',
            $coefConfiance,
            is_null($coefConfiance) ? PDO::PARAM_NULL : PDO::PARAM_STR
        );

        $stmt->bindValue(':type', $type, PDO::PARAM_STR);

        return $stmt->execute();

    } catch (PDOException $e) {
        die("Erreur SQL (insererPraticien) : " . $e->getMessage());
    }
}


// =============================================
// INSERTION DES SPECIALITES
// SPECIALITES FACULTATIVES
// =============================================

function insererSpecialitesPraticien($num, $specialites = [])
{
    $pdo = connexionPDO();

    // Aucune spécialité : aucune insertion nécessaire
    if (!is_array($specialites) || empty($specialites)) {
        return true;
    }

    $sql = "INSERT INTO posseder
            (SPE_CODE, PRA_NUM, POS_DIPLOME, POS_COEFPRESCRIPTIO)
            VALUES (:spe, :num, '', 0)";

    $stmt = $pdo->prepare($sql);

    foreach ($specialites as $spe) {

        $spe = trim((string) $spe);

        if ($spe === '') {
            continue;
        }

        $stmt->execute([
            ':spe' => $spe,
            ':num' => $num
        ]);
    }

    return true;
}


// =============================================
// NUMERO AUTOMATIQUE DU PRATICIEN
// =============================================

function getPraticienNum()
{
    $pdo = connexionPDO();

    $sql = "SELECT MAX(PRA_NUM) AS maxNum
            FROM praticien";

    $req = $pdo->query($sql);

    $row = $req->fetch(PDO::FETCH_ASSOC);

    return ($row['maxNum'] !== null)
        ? $row['maxNum'] + 1
        : 1;
}


// =============================================
// VERIFICATION DE L'EXISTENCE D'UN PRATICIEN
// =============================================

function praticienExiste($num)
{
    try {

        $pdo = connexionPDO();

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM praticien WHERE PRA_NUM = :num"
        );

        $stmt->execute([":num" => $num]);

        return $stmt->fetchColumn() > 0;

    } catch (PDOException $e) {
        die("Erreur SQL (praticienExiste) : " . $e->getMessage());
    }
}

?>
