<?php 
//--------------------------------------------------------
//  Program File Name:admin_user.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  With Session:  
//  With Search capabilities on:  user_name,user_type 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//  Date :2015-Nov-18 
//  Version :1.20
//  Date :rgunawan@yahoo.com 
//--------------------------------------------------------
session_start();
$module_name= "user";

if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr width=\"80%\"><br> <img src=\"images/Icon_fail.png\">";
   print "<br><hr width=\"80%\"><br>You are not authorized, Please login first<br>\n";
   print "<a href=\"index.php\" target=\"_parent\">Back Login</a><hr width=\"80%\"></center>\n";
   exit;
}
  
  $proc = $_REQUEST['proc'] ?? '';
  $userid= $_SESSION['str_user_id']; 
  $type_user=$_SESSION['type_user'];
  require_once "config/db_function.php";
  require_once "include_function.php";

  $conn=db_function();
  $proc = $_REQUEST['proc'] ?? '';
  $tid = $_REQUEST['tid'] ?? '';
  list($add,$edit,$delete,$view,$report)=explode(";",get_access_module($conn,$module_name,$type_user));
  //print "$add,$edit,$delete,$view,$report";
if ($proc != "excel" AND $proc != "pdf") { 
?> 

<SCRIPT LANGUANGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">
function editWindow(nam) {
   leftPos=0 
   if(screen) {
     leftPos=screen.width - 255
    }
   edWindow = window.open(nam,'edwin','width=750,height=500,top=100,left=200,scrollbars=1') 
   edWindow.focus() 
}
function refreshParent(newUrl) {
   opener.document.location = newUrl 
}
function tutupWindow(newUrl) {
      refreshParent(newUrl)  
      window.close()
}
</SCRIPT>

<script type="text/javascript" src="calendarDateInput.js"> 

         /***********************************************
          * Jason's Date Input Calendar- By Jason Moon http://calendar.moonscript.com/dateinput.cfm
          * Script featured on and available at http://www.dynamicdrive.com
          * Keep this notice intact for use.
          * Untuk Calender copy kan java script pendukung ke directory yg sama:
          * calendarDateInput.js
          * prev.gif
          * next.gif
          * calendar.jpg
         ***********************************************/
 </script>

<?php 

} 
/* Contoh Perintah print "<script>DateInput('mail_date', true, 'YYYY/MM/DD')</script>"; */
//Jumlah list tiap page;
$JUM = 10;
if (($_REQUEST['awal'] ?? '') == "") {
   $AWAL=0; 
} 
else { 
   $AWAL = $_REQUEST['awal'] ?? 0;
} 


if($proc == "") { 
//List Table user 
   print "<td>";
   if($add == 1 ) {
     print "<a href=\"javascript:editWindow('admin_user.php?proc=add&asal=admin_user.php')\">";  
     print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>";
   } 
   print "&nbsp;<a href=\"admin_menu.php\"><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=excel&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/excel_2007_color.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=pdf&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/iconpdf.png\" width=\"45\"></a> </font> ";  
   print " </td>";  
   $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
   //print "$hsl_list"; 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add User</b></font><br><br>\n";  
         print "<img src=\"images/icon_login_frm.png\"width=\"100\" ><br><br>";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>User Group</b></font></td><td bgcolor=\"#ffffc6\">";
         $opt_group = get_usergroup_option_not_dosen($conn,"");
         print "<select name=\"user_group\" >$opt_group</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"userid\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_source</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_source_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"password\" name=\"user_password\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>Type</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_type\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\">";
         $opt_prodi = opt_prodi($conn,"");
         print "<select name=\"user_prodi\" >$opt_prodi</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"user_opr\" value=\"$userid\" readonly ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"Active\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
         $asal = $_REQUEST['asal'] ?? '';
         print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>";
   print "Saving User Baru...<br>\n"; 
   if($_POST['user_source_id'] == "") {
     $sourceid = "0";
   }
   add_data ($conn,$_POST['user_num'],$_POST['user_group'],$_POST['userid'],$_POST['user_source'],$sourceid,$_POST['user_password'],$_POST['user_type'],$_POST['user_name'],$_POST['user_opr'],$_POST['user_tm'],$_POST['user_status'],$_POST['user_prodi'])   ;
   $asal = $_REQUEST['asal'] ?? '';
    
   if( $_REQUEST['id_proc']== "view_add_form") {
     print "<br><a href=\"$_SERVER[PHP_SELF]?proc=view_add_form&tid=$_POST[user_source_id]\">Back</a>\n";
   }
   else {
     print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n";
   } 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>";
   print "Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['user_num'],$_POST['user_group'],$_POST['userid'],$_POST['user_source'],$_POST['user_source_id'],$_POST['user_password'],$_POST['user_type'],$_POST['user_name'],$_POST['user_opr'],$_POST['user_tm'],$_POST['user_status']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   if( $_REQUEST['id_proc']== "view_add_form") {
     print "<br><a href=\"$_SERVER[PHP_SELF]?proc=view_add_form&tid=$_POST[user_source_id]\">Back</a>\n";
   }
   else {
     print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n";
   }     
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from user  where user_num ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit User ID</b></font><br><br>\n"; 
          print "<img src=\"images/icon_login_frm.png\"width=\"100\" ><br><br>";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['user_num']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_group']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Group</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_group\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['userid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"userid\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_source']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>User Source</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_source_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>User Source_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_password']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"password\" name=\"user_password\" value=\"$isi\" readonly ></td></tr>\n"; 
 $isi = $data['user_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tipe</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_type\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "change_pasword") { 
     $id = $_REQUEST['id']; 
     $src = $_REQUEST['src'];
     $asal = $_REQUEST['asal'] ?? '';
     $filter = $_REQUEST['filter'];
     print "<center><font size=4 face=\"arial\"><b> Change Password </b></font><br><br>\n"; 
     print "<br><img src=\"images/lock_key_icon.png\"width=\"100\" ><br>"; 
     $cmd_sql = "SELECT * from user  where user_source_id ='$id' AND user_source='$src'";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
           
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $id_num = $data['user_num']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_group']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Group</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"hidden\" name=\"user_group\" value=\"$isi\" readonly><font face=\"courier\" size=2 >$isi</font></td></tr>\n"; 
         $isi = $data['userid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"hidden\" name=\"userid\" value=\"$isi\" ><font face=\"courier\" size=2 >$isi</font></td></tr>\n"; 
 
         $isi = $data['user_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Name</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"hidden\" name=\"user_name\" value=\"$isi\" ><font face=\"courier\" size=2 >$isi</font></td></tr>\n"; 

 
         $isi = $data['user_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"hidden\" name=\"user_status\" value=\"$isi\" readonly><font face=\"courier\" size=2 >$isi</font></td></tr>\n";
         print "<tr><td><font face=\"arial\" size=2 ><b>New Password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_password\" value=\"\" ></td></tr>\n";  
         print "<tr><td><font face=\"arial\" size=2 ><b>Re-write Password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_password2\" value=\"\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"change_process\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id_num\">\n"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">\n";
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">\n"; 
         print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">\n"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Change\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }         
      $asal .= "?awal=".$_REQUEST['awal']."&filter=$filter"; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 } 
//-------- change Password Handler -------------------------- 
if($proc == "change_process") { 
   print "<center>";
   $asal = $_REQUEST['asal'] ?? '';
   $filter = $_REQUEST['filter'];
   print "Change Password ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $user_password=$_POST['user_password'];
   if($_POST['user_password'] == $_POST['user_password2']) {
       //change_pass($id,$_POST[user_group],$_POST[userid],$_POST[user_source],$_POST[user_password]);
       change_pass ($conn,$id,$user_group,$userid,$user_source,$user_password); 
   } else {
     print "<br><img src=\"images/stop48.png\" ><br>"; 
     print "<br>Both password entry not the same <br>";
   }
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']."&filter=$filter";  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n";
    
 } 
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from user  where user_num ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n"; 
          print "<img src=\"images/icon_login_frm.png\"width=\"100\" ><br><br>";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['user_num']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_group']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_group</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_group\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['userid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>userid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"userid\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_source']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_source</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_source_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_source_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_password']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_password\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_type</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_type\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['user_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM user   where user_num= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK. This item permanently DELETED.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\"> <br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "view_add_form") { 
   $id = $_REQUEST['id'] ?? '';
   $new = "";
   $nama_therapist=therapist_name($conn,$tid);
   $cmd_sql ="SELECT * FROM user   WHERE user_source_id= '$tid'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       //print "OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {    
         $user_num = $data['user_num'];  
         $user_group = $data['user_group'];
         $user_id = $data['userid']; 
         $user_source = $data['user_source']; 
         $user_source_id = $data['user_source_id'];
         $user_password = $data['user_password'];
         $user_type = $data['user_type']; 
         $user_name = $data['user_name']; 
         $user_opr = $data['user_opr']; 
         $user_tm = $data['user_tm']; 
         $user_status = $data['user_status'];
         $new = "Update";
       }   
    }  
         if ($new == "Update") {
           print "<center><font size=3 face=\"arial\"><b> Ubah Login Profil </b></font><br>\n"; 
         }
         else {
           print "<center><img src=\"images/lock_key_icon.png\" width=\"25\">";
           print "<font size=3 face=\"arial\"><b> Login Belum Active </b></font><br>\n"; 
         }  
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         
         print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$user_num\" readonly></td>\n"; 
         print "<td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"userid\" value=\"$user_id\" ";
         if ($new == "Update") {
             print "readonly ";
         }
         print " ></td>\n";
         if ($new == "Update") {
             print "<td><font face=\"arial\" size=2 ><b>Source</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"text\" name=\"user_source\" value=\"$user_source\" readonly></td></tr>\n";
             print "<tr><td><font face=\"arial\" size=2 ><b>User Source ID</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"text\" name=\"user_source_id\" value=\"$user_source_id\" readonly></td>\n";
             print "<td><font face=\"arial\" size=2 ><b>Group</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"text\" name=\"user_group\" value=\"$user_group\" readonly></td>\n"; 
  
             print "<td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"password\" name=\"user_password\" value=\"\" ></td></tr>\n"; 
         
             print "<tr><td><font face=\"arial\" size=2 ><b>User Type</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"text\" name=\"user_type\" value=\"$user_type\" readonly></td>\n"; 
             print "<td><font face=\"arial\" size=2 ><b>User Name</b></font></td><td bgcolor=\"#ffffc6\">";
             print "<input type=\"text\" name=\"user_name\" value=\"$user_name\" ></td>\n"; 
         } else {
            $user_source = "Therapist";
            if(therapist_type($conn,$tid) == "DR") {
               $user_group = "Dokter";
               $user_type = "Dokter";
            } else {
               $user_group = "Therapist";
               $user_type = "Therapist";
            }
            print "<td><font face=\"arial\" size=2 ><b>Source</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"text\" name=\"user_source\" value=\"$user_source\" readonly></td></tr>\n";
            print "<tr><td><font face=\"arial\" size=2 ><b>Source_id</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"text\" name=\"user_source_id\" value=\"$tid\" readonly></td>\n";
            print "<td><font face=\"arial\" size=2 ><b>User Group</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"text\" name=\"user_group\" value=\"$user_group\" readonly></td>\n"; 
  
            print "<td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"password\" name=\"user_password\" value=\"$user_password\" ></td></tr>\n"; 
         
            print "<tr><td><font face=\"arial\" size=2 ><b>User Type</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"text\" name=\"user_type\" value=\"$user_type\" readonly></td>\n"; 
            print "<td><font face=\"arial\" size=2 ><b>User Name</b></font></td><td bgcolor=\"#ffffc6\">";
            print "<input type=\"text\" name=\"user_name\" value=\"$nama_therapist\" ></td>\n"; 
         }  
         
         
         print "<td><font face=\"arial\" size=2 ><b>user_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_opr\" value=\"$user_opr\" readonly></td></tr>\n"; 
         
         print "<tr><td><font face=\"arial\" size=2 ><b>user_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_tm\" value=\"$user_tm\" readonly></td>\n"; 
          
         print "<td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"$user_status\" ></td>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
        
  
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"hidden\" name=\"id_proc\" value=\"$proc\">"; 
         if ($new == "Update") {
            print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
            print "<input type=\"hidden\" name=\"id\" value=\"$user_num\">";  
  
            print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
            print "<td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Update\"></td></tr>\n";   
         } 
         else {
            print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">";
            print "<td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n";           
         } 
      print "</table></form></center>\n";
      //print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM user   WHERE user_num= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       //print "OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> View Detail User ID</b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['user_num']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_group']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_group</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_group\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['userid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"userid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_source']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Source</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_source_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Source ID</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_source_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_password']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"password\" name=\"user_password\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Type</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_type\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"$isi\" readonly></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }   
//-------- Download in PDF Format -------------------------- 
if($proc == "pdf") { 
    /** Error reporting */
  $hsl_list=download_pdf($conn,($_REQUEST['filter'] ?? ''),($_REQUEST['kyw'] ?? ''),$AWAL,$JUM);
 }   
//-------- Download in Excel Format -------------------------- 
if($proc == "excel") { 
    /** Error reporting */
   date_default_timezone_set('Europe/London');
   if (PHP_SAPI == 'cli')
	die('This example should only be run from a Web Browser');
   /** Include PHPExcel */
   require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
// Create new PHPExcel object 
   $objPHPExcel = new PHPExcel();  
// Set document properties  
   $objPHPExcel->getProperties()->setCreator("Rudy Gunawan")
			     ->setLastModifiedBy("Rudy Gunawan")
			     ->setTitle("Office 2007 XLSX Test Document")
			     ->setSubject("Office 2007 XLSX Test Document")
			     ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
			     ->setKeywords("office 2007 openxml php")
			     ->setCategory("Test result file"); 
  $objPHPExcel->getDefaultStyle()->getFont()->setName('Arial'); 
  $objPHPExcel->getDefaultStyle()->getFont()->setSize(10);  
  $i=1;
  $A = "A$i";$B = "B$i";$C="C$i"; $D = "D$i";$G = "G$i";$I = "I$i";$Y = "Y$i";$X = "X$i";
  $objPHPExcel->setActiveSheetIndex(0) 
->setCellValue($A,"Table")
->setCellValue($B,"user")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("user"); 
 $nm_file="table_user.xlsx"; 
  $cmd_sql = "SELECT * from user  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE user_group ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE user_name LIKE '%$_REQUEST[kyw]%'  OR user_type LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (user_name LIKE '%$_REQUEST[kyw]%'  OR user_type LIKE '%$_REQUEST[kyw]%' )";
    }
    $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  $hasil = $conn->query($cmd_sql);

  $i=2;
   $CELL = "A"."$i"; 
   $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","No");
   $cell_awal=$CELL  ; 
    $CELL = "B"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_num");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_group");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","userid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_source");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_source_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_password");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_type");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","user_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc())  
   {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_num]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_group]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[userid]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_source]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_source_id]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_password]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_type]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_name]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_opr]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_tm]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[user_status]");
    }  
  $cell_akhir=$CELL  ; 
  $posisi_logo="A$i" ; 
$styleThickBrownBorderOutline = array(
	'borders' => array(
		'outline' => array(
			'style' => PHPExcel_Style_Border::BORDER_THIN,
			'color' => array('argb' => 'FF993300'),
		),
	    ),
         ); 
 $objPHPExcel->getActiveSheet()->getStyle("$cell_awal:$cell_akhir")->applyFromArray($styleThickBrownBorderOutline); 
 $objPHPExcel->getActiveSheet()->getStyle("$cell_awal:$firstrow_akhir")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
 $objPHPExcel->getActiveSheet()->getStyle("$cell_awal:$firstrow_akhir")->getFill()->getStartColor()->setARGB('FF99CCFF'); 
      // Untuk menyimpan  gambar 
 // Redirect output to a client’s web browser (Excel2007) 
 header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); 
 header("Content-Disposition: attachment;filename=\"$nm_file\""); 
 header('Cache-Control: max-age=0'); 
 // If you're serving to IE 9, then the following may be needed 
 header('Cache-Control: max-age=1'); 
 // If you're serving to IE over SSL, then the following may be needed 
 header ('Expires: Mon, Jul 1997 05:00:00 GMT '); // Date in the past 
 header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified 
 header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1 
 header ('Pragma: public'); // HTTP/1.0 
 $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
 $objWriter->save('php://output'); 
 exit; 
 }   
//-------------------------------------------
//  FUNCTION
//-------------------------------------------
function opt_clientid($conn,$clientid) { 


  $cmd_sql = "SELECT DISTINCT(user_group) FROM user  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[user_group]\" ";  
        if ($clientid == "$data[user_group]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[user_group]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $module_name= "user";
  $userid= $_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
  list($add,$edit,$delete,$view,$report)=explode(";",get_access_module($conn,$module_name,$type_user));
  //print "$add,$edit,$delete,$view,$report";
  // Program Studi
  $prodi=get_user_prodi($conn,$userid);
  $cmd_sql = "SELECT * from user  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE user_group ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE user_name LIKE '%$kyw%'  OR user_type LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (user_name LIKE '%$kyw%'  OR user_type LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 if ($type_user == "Superuser") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE user_prodi='$prodi'";
    }
    else {
     $cmd_count .= " AND user_prodi='$prodi'";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from user ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Daftar User</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
   //$opt = opt_clientid(""); 
   print "<select name=\"filter\">$opt</select>\n ";  
   print "<input type=\"submit\" name=\"qry\" value=\"Search\"> $_REQUEST[filter]\n"; 
   print "</form>\n"; 
   print "</td><td>"; 
 // paging 
  $next=$AWAL+$JUM; 
  $prev=$AWAL-$JUM; 
  if($prev < 0 ) $prev=0;
  if($next >= $max ) {
       $next=$AWAL; 
       $sampai = $max; 
   }
   else { 
       $sampai = $next; 
   } 
   print "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"; 
   print "</td><td valign=\"top\"> \n"; 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">"; 
   print "<input type=\"hidden\" name=\"awal\" value=\"$prev\">  \n";  
   print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">  \n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\"<\">\n"; 
   print "</form>\n";  
   print "</td><td valign=\"top\">\n";  
   $start = $AWAL+1;   
   print "<font face=\"arial\">$start - $sampai from $max </arial>";  
   print "</td><td>"; 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">";  
   print "<input type=\"hidden\" name=\"awal\" value=\"$next\">  \n";   
   print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">  \n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Num</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Group</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Userid</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Source</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Source id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Program Studi</font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Password</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tipe User</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama User</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">TM</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Action</font></td>"; 
   print "</tr>"; 
   $no = $AWAL;   
   $baris = 0;  
   while($data = $hasil->fetch_assoc())  
   {  
       $no++;  
        if ($baris== 0) {  
          $baris = 1;   
            print "<tr onMouseOver=\"this.bgColor='gold';\" onMouseOut=\"this.bgColor='#FFFFFF';\" bgcolor=\"#FFFFFF\">";    
         }  
         else {   
            $baris = 0;   
             print "<tr onMouseOver=\"this.bgColor='gold';\" onMouseOut=\"this.bgColor='#F0F0F0';\" bgcolor=\"#F0F0F0\">";    
          }    
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$no</font></td>"; 
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_num]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_group]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[userid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_source]</font></td> \n";  
     print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >$data[user_source_id]</font></td> \n"; 
     $prodi_name=prodi_name($conn,$data['user_prodi']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$prodi_name</font></td> \n";   
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_password]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_type]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_opr]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_tm]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_status]</font></td> \n";  
     print "<td>";
     if($edit == 1 ) {
       print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_user.php?id=$data[user_num]&proc=edit&asal=admin_user.php&awal=$AWAL')\">";  
       print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     } else {
       print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_user.php?id=$data[user_num]&proc=viewdetail&asal=admin_user.php&awal=$AWAL')\">";  
       print "<font face=\"arial\" size=2 >View</font></a> ";
     }  
     if($delete == 1 ) {
       print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_user.php?id=$data[user_num]&proc=delete&asal=admin_user.php&awal=$AWAL')\">";  
       print "<font face=\"arial\" size=2 >Delete</font></a> ";
     }  
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$user_num,$user_group,$userid,$user_source,$user_source_id,$user_password,$user_type,$user_name,$user_opr,$user_tm,$user_status,$user_prodi)  { 
$userid2= $_SESSION['str_user_id'];
$encrypt_pass=md5($user_password);
if($user_type == "") $user_type = $user_group;
$cmd_sql ="INSERT INTO user ( user_group,userid,user_source,user_source_id,user_password,user_type,user_name,user_opr ,user_status,user_prodi) VALUE ('$user_group','$userid','$user_source','$user_source_id','$encrypt_pass','$user_type','$user_name','$userid2' ,'Active','$user_prodi') "; 
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       //print "Save OK.<br>";
       print "<img src=\"images/ok2.png\" width=\"100\"><br>"; 
   } 
   else {    
      print "<br><img src=\"images/stop48.png\" width=\"100\"><br>"; 
      print "Fail ! $cmd_sql<br>";  
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function edit_data ($conn,$user_num,$user_group,$userid,$user_source,$user_source_id,$user_password,$user_type,$user_name,$user_opr,$user_tm,$user_status) { 
   $id = $_REQUEST['id']; 
   $userid2= $_SESSION['str_user_id'];
  
$cmd_sql ="UPDATE user set user_num='$user_num',user_group='$user_group',userid='$userid',user_source='$user_source',user_source_id='$user_source_id',";
   if ($user_password != "") {
       $encrypt_pass=md5($user_password);
       //$cmd_sql .="user_password='$encrypt_pass',";
   }
   $cmd_sql .= "user_type='$user_type',user_name='$user_name',user_opr='$userid2', user_status='$user_status' where user_num= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       //print "OK.<br>"; 
       print "<img src=\"images/ok2.png\" width=\"100\"><br>";
   } 
   else {   
      print "<br><img src=\"images/stop48.png\" width=\"100\"><br>";  
      print "Fail ! $cmd_sql<br>";  
   } 
 }  
//-------------------------------------------
//  FUNCTION CHANGE PASSWORD
//-------------------------------------------
function change_pass($conn,$user_num,$user_group,$userid,$user_source,$user_password)
{   
   $userid2= $_SESSION['str_user_id']; 
   $encrypt_pass=md5($user_password);
   $cmd_sql ="UPDATE user set ";
   $cmd_sql .= " user_password='$encrypt_pass',user_opr='$userid2' where user_num= '$user_num'";
   //print "Fail ! $cmd_sql<br>";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) {  
       print "<img src=\"images/ok2.png\" width=\"100\"><br>";
   } 
   else {  
      print "<br><img src=\"images/stop48.png\" width=\"100\"><br>";   
      print "Fail ! $cmd_sql<br>";  
   }
} 
//-------------------------------------------
//  FUNCTION PDF FORMAT
//-------------------------------------------
function download_pdf($conn,$filter,$kyw,$AWAL,$JUM) { 
    require_once "circle.php"; 
//-------------------------------------------
  $posX = "145";
  $posY = "93";
  $orientasi = "L";
  $spasi = "5";
  $rgt=5;
  $top=10;
  $lft=5;
  $fontsize=11;
  $xawal=20;
  $yawal=10;
  $jarak_kolom=25; 
  $jarak_baris=5; 
  $baris_per_halaman=30; 
  $wi=$jarak_baris/2;
//-------------------------------------------
  $pdf = new PDF_Ellipse($orientasi,'mm','A3');
//-------------------------------------------
$pdf->AliasNbPages();
$pdf->SetMargins($rgt,$top,$lft);
$pdf->SetAutoPageBreak(true, 5);
$pdf->SetFont('Arial','',$fontsize);
//-------------------------------------------
  $pdf->AddPage();
//-------------------------------------------
  $cmd_sql = "SELECT * from user  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE user_group ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE user_name LIKE '%$kyw%'  OR user_type LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (user_name LIKE '%$kyw%'  OR user_type LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  $hasil = $conn->query($cmd_sql);

   header_pdf($pdf,$xawal,$yawal); 
   $no = $AWAL;   
   $baris = 0;  
   while($data = $hasil->fetch_assoc())  
   {  
       $no++;  
       $baris++;  
//-------------------------------------------
//      Halaman Berikut
//-------------------------------------------
       if($baris > $baris_per_halaman) { 
             $baris=1;  
             $pdf->AliasNbPages();
             $pdf->SetMargins($rgt,$top,$lft);
             $pdf->SetAutoPageBreak(true, 5);
             $pdf->SetFont('Arial','',$fontsize);
             $pdf->AddPage();
             header_pdf($pdf,$xawal,$yawal); 
//-------------------------------------------
       }
       $yr =($baris*$jarak_baris)+$yawal+20; 
       $pdf->SetXY($xawal,$yr);
       $pdf->Cell(25,$wi-1,"$no",0,1,"C"); 
       $pdf->Line($xawal,$yr-$wi,$xawal,$yr+$wi); 
       $xr=25;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_num]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_group]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[userid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_source]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_source_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_password]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_type]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[user_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_user.pdf","D");
//-------------------------------------------
}   
//-------------------------------------------
//  FUNCTION HEADER PDF FORMAT
//-------------------------------------------
function header_pdf($pdf,$xawal,$yawal) { 
  $jarak_baris=5; 
  $jarak_kolom=25; 
  $fontsize=11;
  $wi=$jarak_baris/2;
   //-------------------------------------
   // Header Table 
   //-------------------------------------
  $pdf-> SetXY($xawal,$yawal);
  $pdf->Cell(0,1,"JUDUL-JUDUL",0,1,"L"); 
  $pdf-> SetXY($xawal,$yawal+5);
  $pdf->Cell(0,1,"List of user",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_num",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_group",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"userid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_source",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_source_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_password",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_type",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"user_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   

?>
