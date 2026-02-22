<?php
include_once './modele/formModele.php';


$texte = $_POST['texte'] ?? null;

if ($texte) {
    addContent($texte);
    header("Location: index.php?section=homepage");
    exit;
}

include_once './vue/form.php';
?>


