<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<title>index</title>
</head>
<body>

    <?php
    include './modele/database.php'; 

    $section = $_GET['section'] ?? 'homepage'; 

    switch ($section){
        case 'homepage':
            include  './controlleur/homepageController.php';
            break;
         case 'form':
            include  './controlleur/formController.php';
            break;
        case 'edit':
            include  './controlleur/editController.php';
            break;
        case 'delete':
            include  './controlleur/deleteController.php';
            break;
    }





    ?>
    
</body>
</html>