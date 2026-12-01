<?php
session_start();
$q = $_GET['q'];
include "config/db_function.php";
$conn=db_function();
$_SESSION['type_user'] = $q;
print "role changed to $q";
?>
