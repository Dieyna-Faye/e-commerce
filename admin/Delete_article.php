<?php
require_once '../config/Database.php';
require_once '../models/Articles.php'; 
require_once '../utils/Session.php';

Session::start();
Session::requireAdmin();

if(!isset($_GET['id'])) {
    header('Location: dasbord.php');
    exit();
}

$database = new Database();
$db = $database->connect();
$article = new Articles($db); 

$article->id = $_GET['id'];
$article->delete();

header('Location: dasbord.php');
exit();
?>
