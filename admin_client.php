<?php 
//--------------------------------------------------------
//  Program File Name:admin_client.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  client_name,client_desc 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//          change link add from  GET to POST method
//          change access db to complience with PHP 7.0
//  Download data with pDF format capabilities  
//  Date :2023-Feb-13 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "admin_client.php";
session_start();
require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr><br>You are not authorized, Please login first<hr><br></center>";
   exit;
}
$proc = $_REQUEST['proc'] ?? '';
$opr=$_SESSION['str_user_id'];
if ($proc != "excel" AND $proc != "pdf" AND $proc != "pdf_view") { 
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
 
// ------------------------------------------------------------------------------------------------------ 
//    Access Control List 
//    1 = allow  0 = not allow 
//    add;edit;delete;view;report 
// ------------------------------------------------------------------------------------------------------ 
$ACL="1;1;1;1;1;"; 
// $ACL = get_access_module($module_name,$type_user); 
list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
// ------------------------------------------------------------------------------------------------------- 
if($proc == "") { 
 print "<table><tr>"; 
//List Table client 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"admin_client.php\" method=\"POST\" target=\"_new\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"admin_client.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"index.php\" method=\"POST\"  >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"admin_client.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"admin_client.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"admin_client.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"admin_client.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>"; 
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         print "<tr><td><font face=\"arial\" size=2 ><b>client_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_category</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_category\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_code\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_desc\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_address</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_address\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_phone</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_phone\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_city</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_city\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_state</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_state\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_country</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_country\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_fax</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_fax\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_zip</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_zip\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_email\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_web</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_web\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal'] ?? '';
         print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   add_data ($conn,$_POST['client_id'],$_POST['client_category'],$_POST['client_code'],$_POST['client_name'],$_POST['client_desc'],$_POST['client_address'],$_POST['client_phone'],$_POST['client_status'],$_POST['client_timestamp'],$_POST['client_city'],$_POST['client_state'],$_POST['client_country'],$_POST['client_fax'],$_POST['client_zip'],$_POST['client_email'],$_POST['client_web'],$opr)   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['client_id'],$_POST['client_category'],$_POST['client_code'],$_POST['client_name'],$_POST['client_desc'],$_POST['client_address'],$_POST['client_phone'],$_POST['client_status'],$_POST['client_timestamp'],$_POST['client_city'],$_POST['client_state'],$_POST['client_country'],$_POST['client_fax'],$_POST['client_zip'],$_POST['client_email'],$_POST['client_web'],$opr);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from client  where client_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['client_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_category</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_category\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_code</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_name</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_name\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_desc</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_desc\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_address</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_address\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_phone</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_phone\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_timestamp</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_city</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_city\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_state']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_state</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_state\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_country']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_country</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_country\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_fax</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_fax\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_zip</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_zip\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_email</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_email\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_web']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_web</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_web\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from client  where client_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['client_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_category</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_category\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_code</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_name</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_name\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_desc</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_desc\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_address</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_address\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_phone</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_phone\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_timestamp</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_city</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_city\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_state']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_state</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_state\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_country']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_country</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_country\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_fax</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_fax\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_zip</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_zip\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_email</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_email\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_web']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_web</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_web\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['client_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"> \n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM client   where client_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. This item permanently DELETED.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM client   WHERE client_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['client_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_category</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_category\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_code</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_code\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_name</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_desc</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_desc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_address</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_address\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_phone</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_phone\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_timestamp</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_timestamp\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_city</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_city\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_state']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_state</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_state\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_country']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_country</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_country\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_fax</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_fax\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_zip</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_zip\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_email</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_email\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_web']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_web</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_web\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['client_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>client_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"client_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }   
//-------- Download in PDF Format -------------------------- 
if($proc == "pdf") { 
    /** Error reporting */
  $hsl_list=download_pdf($conn,($_REQUEST['filter'] ?? ''),($_REQUEST['kyw'] ?? ''),$AWAL,$JUM);
 }   
//-------- PDF Format View-------------------------- 
if($proc == "pdf_view") { 
    /** Error reporting */
  $hsl_list=pdf_view($conn,($_REQUEST['id'] ?? ''));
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
->setCellValue($B,"client")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("client"); 
 $nm_file="table_client.xlsx"; 
  $cmd_sql = "SELECT * from client  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE client_category ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE client_name LIKE '%$_REQUEST[kyw]%'  OR client_desc LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (client_name LIKE '%$_REQUEST[kyw]%'  OR client_desc LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_category");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_code");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_desc");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_address");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_phone");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_timestamp");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_city");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_state");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_country");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
    $CELL = "N"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_fax");
    $objPHPExcel->getActiveSheet()->getColumnDimension("N")->setAutoSize(true); 
    $CELL = "O"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_zip");
    $objPHPExcel->getActiveSheet()->getColumnDimension("O")->setAutoSize(true); 
    $CELL = "P"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_email");
    $objPHPExcel->getActiveSheet()->getColumnDimension("P")->setAutoSize(true); 
    $CELL = "Q"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_web");
    $objPHPExcel->getActiveSheet()->getColumnDimension("Q")->setAutoSize(true); 
    $CELL = "R"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","client_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("R")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_category]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_code]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_name]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_desc]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_address]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_phone]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_status]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_timestamp]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_city]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_state]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_country]");
       $CELL = "N"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_fax]");
       $CELL = "O"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_zip]");
       $CELL = "P"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_email]");
       $CELL = "Q"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_web]");
       $CELL = "R"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[client_opr]");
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
  $cmd_sql = "SELECT DISTINCT(client_category) FROM client  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[client_category]\" ";  
        if ($clientid == "$data[client_category]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[client_category]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM,$ACL) { 
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from client  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE client_category ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE client_name LIKE '%$kyw%'  OR client_desc LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (client_name LIKE '%$kyw%'  OR client_desc LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from client ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>List of client</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
   $opt = opt_clientid($conn,$_REQUEST['filter']); 
   print "<select name=\"filter\">$opt</select>\n ";  
   print "<input type=\"submit\" name=\"qry\" value=\"Search\"> \n"; 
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
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_category</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_code</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_name</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_desc</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_address</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_phone</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_status</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_timestamp</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_city</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_state</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_country</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_fax</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_zip</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_email</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_web</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">client_opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Action</font></td>"; 
   print "</tr>"; 
   $no = $AWAL;   
   $baris = 0;  
  $hasil = $conn->query($cmd_sql);  
   while($data = $hasil->fetch_assoc()) {  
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_category]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_code]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_desc]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_address]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_phone]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_status]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_timestamp]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_city]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_state]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_country]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_fax]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_zip]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_email]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_web]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[client_opr]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('admin_client.php?id=$data[client_id]&proc=edit&asal=admin_client.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_client.php?id=$data[client_id]&proc=viewdetail&asal=admin_client.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_client.php?id=$data[client_id]&proc=delete&asal=admin_client.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        print "&nbsp;&nbsp;<a href=\"admin_client.php?id=$data[client_id]&proc=pdf_view&asal=admin_client.php&awal=$AWAL\">"; 
        print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"18\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$client_id,$client_category,$client_code,$client_name,$client_desc,$client_address,$client_phone,$client_status,$client_timestamp,$client_city,$client_state,$client_country,$client_fax,$client_zip,$client_email,$client_web,$client_opr)  { 
$cmd_sql ="INSERT INTO client ( client_category,client_code,client_name,client_desc,client_address,client_phone,client_status,client_city,client_state,client_country,client_fax,client_zip,client_email,client_web,client_opr) VALUE ('$client_category','$client_code','$client_name','$client_desc','$client_address','$client_phone','$client_status','$client_city','$client_state','$client_country','$client_fax','$client_zip','$client_email','$client_web','$client_opr') "; 
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "Save OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$client_id,$client_category,$client_code,$client_name,$client_desc,$client_address,$client_phone,$client_status,$client_timestamp,$client_city,$client_state,$client_country,$client_fax,$client_zip,$client_email,$client_web,$client_opr) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE client set client_category='$client_category',client_code='$client_code',client_name='$client_name',client_desc='$client_desc',client_address='$client_address',client_phone='$client_phone',client_status='$client_status',client_city='$client_city',client_state='$client_state',client_country='$client_country',client_fax='$client_fax',client_zip='$client_zip',client_email='$client_email',client_web='$client_web',client_opr='$client_opr' where client_id= '$id'";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "OK.<br>"; 
   } 
   else {    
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
  $cmd_sql = "SELECT * from client  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE client_category ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE client_name LIKE '%$kyw%'  OR client_desc LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (client_name LIKE '%$kyw%'  OR client_desc LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
   $hasil = $conn->query($cmd_sql); 
   header_pdf($pdf,$xawal,$yawal); 
   $no = $AWAL;   
   $baris = 0;  
   while($data = $hasil->fetch_assoc()) {  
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
       $pdf->Cell(0,1,"$data[client_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_category]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_code]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_desc]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_address]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_phone]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_timestamp]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_city]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_state]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_country]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_fax]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_zip]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_email]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_web]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[client_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_client.pdf","D");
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
  $pdf->Cell(0,1,"List of client",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_category",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_code",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_desc",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_address",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_phone",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_timestamp",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_city",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_state",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_country",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_fax",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_zip",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_email",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_web",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"client_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   
//-------------------------------------------
//  FUNCTION View with PDF FORMAT
//-------------------------------------------
function pdf_view($conn,$id) { 
    require_once "circle.php"; 
//-------------------------------------------
  $posX = "145";
  $posY = "93";
  $orientasi = "P";
  $spasi = "5";
  $rgt=5;
  $top=10;
  $lft=5;
  $fontsize=11;
  $xawal=20;
  $yawal=10;
  $yawaldoc=20;
  $jarak_kolom=25; 
  $jarak_baris=5; 
  $baris_per_halaman=30; 
  $wi=$jarak_baris/2;
//-------------------------------------------
  $pdf = new PDF_Ellipse($orientasi,'mm','A4');
//-------------------------------------------
$pdf->AliasNbPages();
$pdf->SetMargins($rgt,$top,$lft);
$pdf->SetAutoPageBreak(true, 5);
$pdf->SetFont('Arial','',$fontsize);
//-------------------------------------------
  $pdf->AddPage();
//-------------------------------------------
  $cmd_sql = "SELECT * from client  WHERE client_id ='$id' ";
  $hasil = $conn->query($cmd_sql); 
  $pdf-> SetXY($xawal,$yawaldoc);
  $pdf->Cell(0,1,"Kepada :",0,1,"L"); 
  $pdf-> SetXY($xawal,$yawaldoc+4);
  $pdf->Cell(0,1,"Yth. Judul Surat",0,1,"L"); 
  $pdf-> SetXY($xawal,$yawaldoc+8);
  $pdf->Cell(0,1,"",0,1,"L"); 
  $logo_path = __DIR__ . '/images/ypkp3.png';
  if (file_exists($logo_path)) {
    $pdf->Image($logo_path,$xawal+145,$yawaldoc-5,10,10);
  }
  $pdf-> SetXY($xawal+140,$yawaldoc+7);
  $pdf->Cell(0,1,"Nama Perusahaan",0,1,"L"); 
  $pdf-> SetXY($xawal+140,$yawaldoc+10);
  $pdf->Cell(0,1,"Alamat Perusahaan",0,1,"L"); 
  $pdf->SetFont('Arial','','15');
  $pdf-> SetXY($xawal,$yawaldoc);
  $pdf->Cell(0,1,"KOP SURAT",0,1,"C"); 
  $pdf->SetFont('Arial','',$fontsize);
   $xr = 45;
   $no = 0;
   $baris = 0;  
   while($data = $hasil->fetch_assoc()) {  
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
//-------------------------------------------
       }
       $yr =($baris*$jarak_baris)+$yawal+30; 
       $pdf->SetXY($xawal,$yr);
       $pdf->Cell(25,$wi-1,"No",0,1,"L"); 
       $pdf->SetXY($xawal+45, $yr);
       $pdf->Cell(25,$wi-1,"$no",0,1,"L"); 
       $pdf->Line($xawal,$yr-$wi,$xawal,$yr+$wi); 
       $yh=5;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_id]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_category",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_category]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_code",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_code]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_name",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_name]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_desc",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_desc]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_address",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_address]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_phone",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_phone]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_status]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_timestamp",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_timestamp]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_city",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_city]",0,1,"L"); 
       $yh=55;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_state",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_state]",0,1,"L"); 
       $yh=60;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_country",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_country]",0,1,"L"); 
       $yh=65;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_fax",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_fax]",0,1,"L"); 
       $yh=70;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_zip",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_zip]",0,1,"L"); 
       $yh=75;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_email",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_email]",0,1,"L"); 
       $yh=80;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_web",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_web]",0,1,"L"); 
       $yh=85;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"client_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[client_opr]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_client.pdf","D");
//-------------------------------------------
}   

?>
