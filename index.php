<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$jourValide = true;
$affiches = [];

if (!isset($_GET['jour'])) {
    $affiches = $ateliers;
} elseif ($_GET['jour'] == '1' || $_GET['jour'] == '2') {
    foreach ($ateliers as $atelier) {
        if ($atelier['jour'] == $_GET['jour']) {
            $affiches[] = $atelier;
        }
    }
} else {
    $jourValide = false;
}

$totalPlaces = 0;
foreach ($affiches as $atelier) {
    $totalPlaces = $totalPlaces + placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$aDecouvrir = null;
$i = 0;
while ($i < count($affiches) && $aDecouvrir == null) {
    if (placesRestantes($affiches[$i]['capacite'], $affiches[$i]['inscrits']) > 0) {
        $aDecouvrir = $affiches[$i];
    }
    $i++;
}

require PROJECT_ROOT . '/fragments/entete.php';
?>
<h2>Programme</h2>

<p>
    <a href="<?php echo BASE_URL; ?>index.php">Tous les jours</a>
    <?php for ($j = 1; $j <= 2; $j++) { ?>
        | <a href="<?php echo BASE_URL; ?>index.php?jour=<?php echo $j; ?>">Jour <?php echo $j; ?></a>
    <?php } ?>
</p>

<?php if ($jourValide == false) { ?>
    <p>Ce jour n’existe pas. Choisissez le jour 1 ou le jour 2.</p>
<?php } else { ?>
    <p><?php echo 'Ateliers affichés : ' . count($affiches); ?></p>
    <p><?php echo 'Places restantes au total : ' . $totalPlaces; ?></p>

    <ul>
        <?php foreach ($affiches as $atelier) { ?>
            <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
            <li>
                <?php echo $atelier['titre']; ?>
                - Jour <?php echo $atelier['jour']; ?>
                - Places restantes : <?php echo $places; ?>
                (<?php echo statut($places); ?>)
                - <a href="<?php echo BASE_URL; ?>ateliers/detail.php?id=<?php echo $atelier['id']; ?>">Voir la fiche</a>
            </li>
        <?php } ?>
    </ul>

    <h3>Atelier à découvrir</h3>
    <?php if ($aDecouvrir != null) { ?>
        <p><?php echo $aDecouvrir['titre']; ?></p>
    <?php } else { ?>
        <p>Aucun atelier disponible dans cette sélection.</p>
    <?php } ?>
<?php } ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
