<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$atelier = null;
if (isset($_GET['id'])) {
    $atelier = trouverAtelier($ateliers, $_GET['id']);
}

if ($atelier == null) {
    http_response_code(404);
}

require PROJECT_ROOT . '/fragments/entete.php';
?>

<?php if ($atelier == null) { ?>
    <h2>Atelier introuvable</h2>
    <p>Cet atelier n’existe pas.</p>
<?php } else { ?>
    <?php $places = placesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
    <h2><?php echo $atelier['titre']; ?></h2>
    <ul>
        <li>Jour : <?php echo $atelier['jour']; ?></li>
        <li>Capacité : <?php echo $atelier['capacite']; ?></li>
        <li>Inscrits : <?php echo $atelier['inscrits']; ?></li>
        <li>Places restantes : <?php echo $places; ?></li>
        <li>Statut : <?php echo statut($places); ?></li>
    </ul>
    <?php if ($places > 0) { ?>
        <p><a href="<?php echo BASE_URL; ?>ateliers/participation.php?id=<?php echo $atelier['id']; ?>">Demander à participer</a></p>
    <?php } ?>
<?php } ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
