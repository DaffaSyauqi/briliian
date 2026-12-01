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
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr><br> <img src=\"images/Icon_fail.png\">";
   print "<br>You are not authorized, Please login first<hr><br></center>";
   exit;
}
  $proc = $_REQUEST['proc']; 
  $userid= $_SESSION['str_user_id']; 
  require_once "config/db_function.php";
  require_once "include_function.php";

  $conn=db_function();
  $proc = $_REQUEST['proc']; 
  $tid = $_REQUEST['tid']; 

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

if($proc == "") { 
         $asal = $_REQUEST['asal'];
         print "<center><font size=4 face=\"arial\"><b> Create Login User </b></font><br>\n";
         print "<img src=\"images/icon_login_frm.png\"width=\"100\" ><br><br>";  
          
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_num</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_num\" value=\"$_REQUEST[id]\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Dosen</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_name\" value=\"$_REQUEST[nama]\" Readonly ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Userid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"userid\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Password</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"password\" name=\"user_password\" value=\"$isi\" ></td></tr>\n";
         print "<tr><td><font face=\"arial\" size=2 ><b>Group</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_group\" value=\"$_REQUEST[group]\" readonly></td></tr>\n"; 
         print " <input type=\"hidden\" name=\"user_source\" value=\"$_REQUEST[src]\" readonly > \n"; 
         print "<input type=\"hidden\" name=\"user_source_id\" value=\"$_REQUEST[id]\" >\n";  
         print "<input type=\"hidden\" name=\"user_prodi\" value=\"$_REQUEST[prodi]\" >\n";         
         print "<input type=\"hidden\" name=\"user_type\" value=\"$_REQUEST[group]\" readonly> \n";         
         print " <input type=\"hidden\" name=\"user_opr\" value=\"$userid\" readonly > \n";  
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_status\" value=\"Active\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
 
         print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>";
   print "Saving ....<br>\n"; 
   add_data ($conn,$_POST['user_group'],$_POST['userid'],$_POST['user_source'],$_POST['user_source_id'],$_POST['user_password'],$_POST['user_type'],$_POST['user_name'],$_POST['ser_opr'],$_POST['user_status'],$_POST['user_prodi'])   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n";

 }    
 
 //-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$user_group,$userid,$user_source,$user_source_id,$user_password,$user_type,$user_name,$user_opr,$user_status,$user_prodi)  { 
$userid2= $_SESSION['str_user_id'];
$encrypt_pass=md5($user_password);
$cmd_sql ="INSERT INTO user (user_group,userid,user_source,user_source_id,user_password,user_type,user_name,user_opr ,user_status,user_prodi) VALUE ('$user_group','$userid','$user_source','$user_source_id','$encrypt_pass','$user_type','$user_name','$userid2' ,'Active','$user_prodi') "; 
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       //print "Save OK.<br>";
       print "<img src=\"images/ok2.png\" width=\"150\"><br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }

?>
