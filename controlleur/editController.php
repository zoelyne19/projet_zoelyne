<?php
include_once './modele/formModele.php';

$contentById = getContentById($_GET['id']);

$id = $_GET['id'];
$content = $_POST['texte'] ?? null;

if($content) {
    editContent($id, $content);
    header("Location: index.php?section=homepage");
    exit;
}

include_once './vue/editForm.php';
?>