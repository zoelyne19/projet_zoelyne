<?php
// require 'Config.php'; si il y a un un config.php
// sinon 

$user = 'zoelyne_user'; // le nom user dans phpmyadmin
$password = '1234'; // le mot de passe dans phpmyadmin
try
{
 
    $bdd = new PDO('mysql:host=localhost;dbname=zoelyne_bdd;charset=utf8',$user,$password);
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
} 

?>