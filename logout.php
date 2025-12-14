
<?php
require_once 'utils/Session.php';

Session::start();
Session::destroy();

header('Location: ./html/acceuil.php');
exit();
?>