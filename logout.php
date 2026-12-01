<?php
//-- Halaman logout
// 19 November 2002
//---------------------------------------------------------


 //cek user di database

// jika OK ada session
$encrypt_pass = md5($pass);
session_start();
require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();
$app_name=get_application_name($conn);
$app_logo=get_application_logo($conn);
$version=get_application_version($conn);
print "<html>";
print "<head><title>Log out</title>\n";
print "<meta http-equiv=\"REFRESH\" content=\"5;url=index.php\">";
print "</head>";
print "<body>\n";
print "<table width=100% cellpadding=0 cellspacing=0>";
print "<tr bgcolor=\"#4d79ff\"><td colspan=3 align=\"center\"><font size=4 color=\"#ffffff\" face=\"arial\">";
print "<b>$app_name Version $version</b></font></td></tr>";
print "</table>";
print "<center>";
if(!$_SESSION["str_user_id"])
{
 
  $message_str = "You are not login...No need to logout!";
 
}  
else {
   // Ambil Session
  $userid= $_SESSION['str_user_id'];        
  $type_user=$_SESSION['type_user'];
  $message_str ="User $userid/$type_user you has been  logout!";
  $message_str = $message_str."<br><br> Thank You";
  
  session_unset();
  session_destroy();

}
  print "<br><br><font size=4 face=\"arial\">$message_str <br><br>";
  print "<img src=\"images/$app_logo\" width=\"200\"><br><br>";
  print "<a href=\"index.php\">Back to Login Page</a></font>";
  print "<br><br><hr>";
  print "<center>\n";
  print "</body>\n";
  print "</html>\n";  




?>
