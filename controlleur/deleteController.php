<?php
include_once './modele/formModele.php';

$id = $_GET['id'];
deleteContent($id);
header('Location: index.php?section-homepage');
exit;


?>