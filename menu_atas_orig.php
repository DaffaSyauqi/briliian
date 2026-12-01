<?php
 session_start();

 $userid= $_SESSION['str_user_id'];        
 $type_user=$_SESSION['type_user'];
 $nama=$_SESSION['nama_agent'];
?>
<!doctype html>
<html lang=''>
<head>
   <meta charset='utf-8'>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="cssmenu/styles.css">
   <script src="cssmenu/jquery-latest.min.js" type="text/javascript"></script>
   <script src="cssmenu/script.js"></script>
   <title>CSS MenuMaker</title>
</head>
<body>
<script>
function showUser(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
      location.reload()
    }
  }
  xmlhttp.open("GET","rolechange.php?q="+str,true);
  xmlhttp.send();
}
</script>
<?php 
include "config/db_function.php";
include "include_function.php";
$conn=db_function();
$nama_app=get_application_name($conn);
$desc_app=get_application_description($conn);
$logo_app=get_application_logo($conn);
$logo_company=get_company_logo($conn);
$module_name="menu_atas";
?>
<!-- <table width="100%" bgcolor="#4d79ff"> -->
<table width="100%" background="images/abstractorange.jpg">
<tr><td>
<?php 
echo "<img src='images/$logo_app' height='60'></TD>";
echo "<TD><font face='arial' size='5'>$nama_app<br></font><font face='arial' size='2'>$desc_app</font></td>"; 
echo "<TD align='RIGHT'><img src='images/$logo_company' height='60'>&nbsp;<br>"; 
$mnatas = $_REQUEST['mnatas'];
?>
</td></tr>
</table>
<div id='cssmenu'>
<ul>
<?php
 if(isset($_SESSION['str_user_id']))
 {
    $userid = $_SESSION['str_user_id'];
   //print "<center><br><hr><br>You are not authorized, Please login first<hr><br></center>";
   //exit;

    if ($mnatas == "home" OR $mnatas == "") {
       print " <li class='active'><a href='index.php?mnid=home' target='_parent'>Home</a></li>\n";
    }
    else {
       print " <li ><a href='index.php?mnid=home' target='_parent'>Home</a></li>\n";
    }
    //--------------
   // if ($mnatas == "news") {
   //    print " <li class='active'><a href='index.php?mnid=news' target='_parent'>News</a></li>\n";
   // }
   // else {
   //    print " <li ><a href='index.php?mnid=news' target='_parent'>News</a></li>\n";
   // } 
    //--------------
    if ($mnatas == "dosen") {
      print " <li class='active'><a href='index.php?mnid=dosen' target='_parent'>Dosen</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=dosen' target='_parent'>Dosen</a></li>\n";
    } 
    //--------------
    if ($mnatas == "project") {
       print " <li class='active'><a href='index.php?mnid=project' target='_parent'>Project</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=project' target='_parent'>Project</a></li>\n";
    } 
    //--------------
    if ($mnatas == "usulan") {
       print " <li class='active'><a href='index.php?mnid=usulan' target='_parent'>Usulan</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=usulan' target='_parent'>Usulan</a></li>\n";
    } 
     //--------------
    if($type_user == "Admin" OR $type_user == "admin" OR $type_user == "Superuser"   ) { 
      if ($mnatas == "proposal") {
         print " <li class='active'><a href='index.php?mnid=proposal' target='_parent'>Proposal</a></li>\n";
      }
      else {
         print " <li><a href='index.php?mnid=proposal' target='_parent'>Proposal</a></li>\n";
      } 
    }
    //--------------
    
    if ($mnatas == "review") {
      print " <li class='active'><a href='index.php?mnid=review' target='_parent'>Review</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=review' target='_parent'>Review</a></li>\n";
    }      
    //--------------
    if ($mnatas == "report") {
      print " <li class='active'><a href='index.php?mnid=report' target='_parent'>Laporan</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=report' target='_parent'>Laporan</a></li>\n";
    } 
    /*
    //--------------
     if ($mnatas == "kurikulum") {
      print " <li class='active'><a href='index.php?mnid=kurikulum' target='_parent'>Kurikulum</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=kurikulum' target='_parent'>Kurikulum</a></li>\n";
    }
    //--------------
   
    //--------------
    if ($mnatas == "monitor") {
      print " <li class='active'><a href='index.php?mnid=monitor' target='_parent'>Monitoring</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=monitor' target='_parent'>Monitoring</a></li>\n";
    }
    //--------------
    
    if($type_user == "admin") {
      if ($mnatas == "surat-surat") {
        print " <li class='active'><a href='index.php?mnid=surat-surat' target='_parent'>Document</a></li>\n";
      }
      else {
        print " <li><a href='index.php?mnid=surat-surat' target='_parent'>Document</a></li>\n";
      } 
    }
    */
    //--------------
    if($type_user == "Admin" OR $type_user == "admin" OR $type_user == "Superuser"   ) {
       if ($mnatas == "admin" ) {
          print " <li class='active'><a href='index.php?mnid=admin' target='_parent'>Admin</a></li>\n";
       }
       else {
         print " <li ><a href='index.php?mnid=admin' target='_parent'>Admin</a></li>\n";
       } 
    }
    //--------------
    //print "   <li><a href='logout.php' target='_parent'>Logout</a></li>\n";
   
    //print "   <li><a href='document/help.pdf' target='_parent'>Help</a></li>\n";
    //--------------
    if ($mnatas == "help") {
      print " <li class='active'><a href='index.php?mnid=help' target='_parent'>Help</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=help' target='_parent'>Help</a></li>\n";
    }
    //--------------
     //print "   <li><a href='about_program.php' target='_parent'>User:$userid $type_user</a></li>\n";
    if ($mnatas == "about") {
      print " <li class='active'><a href='index.php?mnid=about' target='_parent'>User:$userid $type_user</a></li>\n";
    }
    else {
      print " <li><a href='index.php?mnid=about' target='_parent'>User:$userid $type_user</a></li>\n";
    }
    $optrule = opt_user_roles($conn,$userid,$type_user);
    print "<div id=\"txtHint\"><font size=\"2\">Peran User</font></div>";
    print "<form>";
    print "<select name=\"role\" onchange=\"showUser(this.value)\">\n";
    print "$optrule";
    print "</select>";
    print "</form>";
    //print "<div id=\"txtHint\">Peran User</div>";
    print "</ul>\n";
  }
  else {
    print "&nbsp;";
  }
?>
 

   
</div>

</body>
<html>
