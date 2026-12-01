<?php
session_start();
$q = $_GET['q'];
include "config/db_function.php";
include "include_function.php";
$conn=db_function();
list($ppmid,$sts)=explode(";",$q);
$rtn=change_status_ppm2($conn,$ppmid,$sts);
//print "status changed to $ppmid $sts $rtn";
?>
