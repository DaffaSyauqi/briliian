<?php
  $desc = "About Program";

  require_once "config/db_function.php";
  require_once "include_function.php";
  session_start();
  $conn=db_function();
  $version=get_application_version($conn);
  $judulprg=get_application_name($conn); 
  $logo=get_application_logo($conn);
  $app_desc=get_application_description($conn);
  $comp_name=get_company_name($conn);
  $comp_logo=get_company_logo($conn); 
  $desc_application = "Aplikasi ini adalah bagian dari Sistem Informasi Management Kampus.\nLebih tepatnya kita sebut Sistem Informasi Administrasi Program Studi.\nProgram aplikasi dibagi berdasarkan modul-modul program.\n Modul tersedian pada version $version ini adalah dua modul: \n1. Modul pengelolaan administrasi tenaga pengajar. \n2. Modul pengelolaan tugas akhir/skripsi mahasiswa dan bimbingan dosen. ";
  $desapp = nl2br($desc_application);
  //---------- Tampilan ------------------------------------
  print "<center>";
  print "<font size=3 face=\"arial\">$desc</font><br>\n";
  print "<table><tr><td>";
  print "<img src=\"images/$logo\" width=\"100\">";
  print "</td><td>";
  print "<font size=4 face=\"arial\"> $judulprg $version<br>$app_desc</font><br>\n";
  print "</td></tr>";
  print "<tr><td align=\"center\" colspan=\"2\"><font size=3 face=\"arial\">";
  print "$app_desc";
  print "</font></td></tr>";
  print "<tr><td   colspan=\"2\"><font size=3 face=\"arial\">";
  print "$desapp";
  print "</font></td></tr>";
  print "<tr><td  align=\"center\" valign=\"top\"><font size=2 face=\"arial\"><br>";
  print "Design for<br><img src=\"images/$comp_logo\" width=\"100\"><br><br>$comp_name";
  print "</td>";
  print "<td  align=\"center\" align=\"center\" valign=\"top\"><font size=2 face=\"arial\"><br>";
  print "Colaborate with<br><img src=\"images/rgn_logo.png\" width=\"150\"><br>Reksa Gaya Numandri<br>rgunawan@yahoo.com 2016";
  print "</font></td></tr>";
  print "</table>\n";
  print "</center>\n";
?>
