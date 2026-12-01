<?php
session_start();
print "Program Test Session<br>";
$userid="Rudyg";
if(!$_SESSION['str_user_id']) {
$_SESSION['str_user_id'] = $userid;
} else {
   print "Session sudah ada....";
   print "$_SESSION[str_user_id]";
}


?>
