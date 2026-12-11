<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
}

$atelier = trouverAtelier($ateliers, $id);
$places = 0;
if ($atelier != null) {
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$prenom = '';
$quantite = '';
$erreur = '';
$succes = false;

if ($atelier == null) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $places > 0) {
    $prenom = trim($_POST['prenom']);
    $quantite = trim($_POST['quantite']);

    if ($prenom == '') {
        $erreur = 'Le prénom est obligatoire.';
    } elseif (!ctype_digit($quantite) || $quantite < 1 || $quantite > 3) {
        $erreur = 'Le nombre de places doit être un nombre entier entre 1 et 3.';
    } elseif ($quantite > $places) {
        $erreur = 'Il reste seulement ' . $places . ' places pour cet atelier.';
    } else {
        $succes = true;
    }
}

require PROJECT_ROOT . '/fragments/entete.php';
?>

<?php if ($atelier == null) { ?>
    <h2>Atelier introuvable</h2>
    <p>Cet atelier n’existe pas.</p>
<?php } else { ?>
    <h2>Participer à : <?php echo $atelier['titre']; ?></h2>

    <?php if ($places == 0) { ?>
        <p>Cet atelier est complet.</p>
    <?php } elseif ($succes) { ?>
        <h3>Récapitulatif</h3>
        <ul>
            <li>Prénom : <?php echo htmlspecialchars($prenom); ?></li>
            <li>Atelier : <?php echo $atelier['titre']; ?></li>
            <li>Places demandées : <?php echo htmlspecialchars($quantite); ?></li>
        </ul>
    <?php } else { ?>
        <?php if ($erreur != '') { ?>
            <p><?php echo $erreur; ?></p>
        <?php } ?>

        <form method="post" action="participation.php">
            <input type="hidden" name="id" value="<?php echo $atelier['id']; ?>">
            <p>
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?php echo htmlspecialchars($prenom); ?>">
            </p>
            <p>
                <label>Nombre de places (1 à 3)</label>
                <input type="text" name="quantite" value="<?php echo htmlspecialchars($quantite); ?>">
            </p>
            <button type="submit">Envoyer</button>
        </form>
    <?php } ?>
<?php } ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>
