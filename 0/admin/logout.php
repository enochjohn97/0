<?php
ob_start(); // Start output buffering
ini_set("display_errors", "1");
ini_set("display_startup_errors", "1");
error_reporting(E_ALL);
?>

<?php require_once("include/sessions.php"); ?>

<?php require_once("include/Funtions.php"); ?>

<?php 

    $_SESSION["User_Id"]=null;

    session_destroy();

    Redirect_to("login.php");

?>