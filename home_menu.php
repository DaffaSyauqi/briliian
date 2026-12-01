<?php
session_start();
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr><br>You are not authorized, Please login first<hr><br><small>modul home_menu.php</small></center>";
   exit;
}
$userid=$_SESSION['str_user_id'];
$type_user=$_SESSION['type_user'];
print "<center>";
print "<table border=0 cellspacing=5>";
print "<tr>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href=\"index.php?mnid=usulan\" target='_parent'><img src=\"images/icon_proposal.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Usulan Proposal</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href='index.php?mnid=proposal' target='_parent'\"><img src=\"images/download_icon-241x300.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Proposal Penelitian dan PKM</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "</tr>";
print "<tr>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href='index.php?mnid=monitor' target='_parent'><img src=\"images/Monitoring-Blue-Icon.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Monitoring</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href='index.php?mnid=review' target='_parent'><img src=\"images/review112.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Review Proposal</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "</tr>";
print "<tr>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\" ><tr><td>";
  print "<a href='index.php?mnid=dosen' target='_parent'><img src=\"images/contact-person-icon.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Profil Data Dosen</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href='index.php?mnid=report' target='_parent'><img src=\"images/Folder-URL-History-icon.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Laporan</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "</tr>";

print "<tr>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  print "<a href='logout.php' target='_parent'><img src=\"images/exit2.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Logout</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "<td width=\"175\" bgcolor=\"LIGHTGREY\">";
  print "<table width=\"100%\"><tr><td>";
  if($type_user=="admin" OR $type_user == "Admin" OR $type_user == "Superuser" ) {
     print "<a href=\"index.php?mnid=admin\" target='_parent'>";
  }
  print "<img src=\"images/admin-panel-icon.png\" width=48 height=48></a>";
  print "</td><td align=\"center\">";
  print "<font face=\"arial\">Admin</font>";
  print "</td></tr>";
  print "</table>";
print "</td>";
print "</tr>";
print "</table>";
print "</center>\n";

?>
