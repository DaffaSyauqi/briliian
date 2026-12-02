<?php 
//--------------------------------------------------------
//  Program File Name:ppm_mitra.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  mitra_name,mitra_ketua 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//          change link add from  GET to POST method
//          change access db to complience with PHP 7.0
//  Download data with pDF format capabilities  
//  Date :2023-Feb-12 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "ppm_mitra.php";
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
$ppmid = $_REQUEST['ppmid'] ?? '';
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
//List Table ppm_mitra 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"ppm_mitra.php\" method=\"POST\" target=\"_new\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_mitra.php\">";
      print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"ppm.php\" method=\"POST\"  >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      /*print "<td>"; 
      print "<form action=\"ppm_mitra.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_mitra.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm_mitra.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_mitra.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>"; 
      */
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$ppmid,$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         $project_code=get_ppm_project($conn,$ppmid);
         print "<center><font size=4 face=\"arial\"><b> Add Mitra </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>mitra_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_id\" value=\"$isi\" ></td></tr>\n"; 
         if($ppmid == "") {
             $optppm = opt_ppmid($conn,$ppmid);
             print "<tr><td><font face=\"arial\" size=2 ><b>member_ppmid</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"mitra_ppmid\" value=\"$ppmid\" >$optppm</select></td></tr>\n";
         } else {
             print "<tr><td><font face=\"arial\" size=2 ><b>Project</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_project\" value=\"$project_code\" ></td></tr>\n"; 
             print "<tr><td><font face=\"arial\" size=2 ><b>Ppmid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ppmid\" value=\"$ppmid\" ></td></tr>\n";
         } 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Mitra</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ketua</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ketua\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Alamat</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_alamat\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kecamatan</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kecamatan\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kota/Kab</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kotakab\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Provinsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_provinsi\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>mitra_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>mitra_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_opr\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>mitra_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal']."?awal=0&ppmid=".$_REQUEST['ppmid']; 
         print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $project_code=get_ppm_project($conn,$_POST['mitra_ppmid']);
   add_data ($conn,$_POST['mitra_id'],$project_code,$_POST['mitra_ppmid'],$_POST['mitra_name'],$_POST['mitra_ketua'],$_POST['mitra_alamat'],$_POST['mitra_kecamatan'],$_POST['mitra_kotakab'],$_POST['mitra_provinsi'],$_POST['mitra_status'],$opr,$_POST['mitra_tm'])   ;
   $asal = $_REQUEST['asal']."?awal=0&ppmid=".$_REQUEST['mitra_ppmid']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['mitra_id'],$_POST['mitra_project'],$_POST['mitra_ppmid'],$_POST['mitra_name'],$_POST['mitra_ketua'],$_POST['mitra_alamat'],$_POST['mitra_kecamatan'],$_POST['mitra_kotakab'],$_POST['mitra_provinsi'],$_POST['mitra_status'],$opr,$_POST['mitra_tm']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['mitra_ppmid'];   
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_mitra  where mitra_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['mitra_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_project</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_project\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ppmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ppmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_name</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_name\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ketua</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ketua\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_alamat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_alamat</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_alamat\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_kecamatan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kecamatan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kecamatan\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_kotakab']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kotakab</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kotakab\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_provinsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_provinsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_provinsi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      //$asal .= "?awal=".$_REQUEST['awal']; 
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['mitra_ppmid'];  
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_mitra  where mitra_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['mitra_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_project</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_project\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ppmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ppmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_name</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_name\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ketua</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ketua\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_alamat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_alamat</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_alamat\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_kecamatan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kecamatan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kecamatan\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_kotakab']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kotakab</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kotakab\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_provinsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_provinsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_provinsi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['mitra_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"> \n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      //$asal .= "?awal=".$_REQUEST['awal']; 
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['mitra_ppmid'];  
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM ppm_mitra   where mitra_id= '$id'";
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
   $cmd_sql ="SELECT * FROM ppm_mitra   WHERE mitra_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['mitra_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_project</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_project\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ppmid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ppmid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_name</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_ketua</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_ketua\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_alamat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_alamat</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_alamat\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_kecamatan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kecamatan</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kecamatan\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_kotakab']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_kotakab</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_kotakab\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_provinsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_provinsi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_provinsi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['mitra_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>mitra_tm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"mitra_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal'] ?? '';
      //$asal .= "?awal=".$_REQUEST['awal']; 
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['mitra_ppmid']; 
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
->setCellValue($B,"ppm_mitra")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm_mitra"); 
 $nm_file="table_ppm_mitra.xlsx"; 
  $cmd_sql = "SELECT * from ppm_mitra  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE mitra_project ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_name LIKE '%$_REQUEST[kyw]%'  OR mitra_ketua LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (mitra_name LIKE '%$_REQUEST[kyw]%'  OR mitra_ketua LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_project");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_ppmid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_ketua");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_alamat");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_kecamatan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_kotakab");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_provinsi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","mitra_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_project]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_ppmid]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_name]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_ketua]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_alamat]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_kecamatan]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_kotakab]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_provinsi]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_status]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_opr]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[mitra_tm]");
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
  $cmd_sql = "SELECT DISTINCT(mitra_project) FROM ppm_mitra  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[mitra_project]\" ";  
        if ($clientid == "$data[mitra_project]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[mitra_project]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$ppmid,$AWAL,$JUM,$ACL) { 
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm_mitra  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE mitra_project ='$filter'\n"; 
    $flag_first++; 
 }  
  if ($ppmid != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_ppmid = '$ppmid' "; 
    }
    else {
     $cmd_count .= " AND mitra_ppmid = '$ppmid'";
   }
   $flag_first++; 
 }
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   //print "$cmd_sql";
   $cmd_sql_count = "SELECT count(*) as tot from ppm_mitra ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>List of ppm_mitra</b></font><br> \n"; 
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
   print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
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
   print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">ID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Project</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ppmid</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama Mitra</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ketua</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Alamat</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kecamatan</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kota/Kabupaten</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Provinsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tm</font></td>"; 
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_project]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_ppmid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_ketua]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_alamat]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_kecamatan]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_kotakab]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_provinsi]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_status]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_opr]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_tm]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('ppm_mitra.php?id=$data[mitra_id]&proc=edit&asal=ppm_mitra.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_mitra.php?id=$data[mitra_id]&proc=viewdetail&asal=ppm_mitra.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_mitra.php?id=$data[mitra_id]&proc=delete&asal=ppm_mitra.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        print "&nbsp;&nbsp;<a href=\"ppm_mitra.php?id=$data[mitra_id]&proc=pdf_view&asal=ppm_mitra.php&awal=$AWAL\">"; 
        print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"13\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$mitra_id,$mitra_project,$mitra_ppmid,$mitra_name,$mitra_ketua,$mitra_alamat,$mitra_kecamatan,$mitra_kotakab,$mitra_provinsi,$mitra_status,$mitra_opr,$mitra_tm)  { 
$cmd_sql ="INSERT INTO ppm_mitra ( mitra_project,mitra_ppmid,mitra_name,mitra_ketua,mitra_alamat,mitra_kecamatan,mitra_kotakab,mitra_provinsi,mitra_opr) VALUE ('$mitra_project','$mitra_ppmid','$mitra_name','$mitra_ketua','$mitra_alamat','$mitra_kecamatan','$mitra_kotakab','$mitra_provinsi','$mitra_opr') "; 
   print "$cmd_sql";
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
function   edit_data ($conn,$mitra_id,$mitra_project,$mitra_ppmid,$mitra_name,$mitra_ketua,$mitra_alamat,$mitra_kecamatan,$mitra_kotakab,$mitra_provinsi,$mitra_status,$mitra_opr,$mitra_tm) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE ppm_mitra set mitra_project='$mitra_project',mitra_ppmid='$mitra_ppmid',mitra_name='$mitra_name',mitra_ketua='$mitra_ketua',mitra_alamat='$mitra_alamat',mitra_kecamatan='$mitra_kecamatan',mitra_kotakab='$mitra_kotakab',mitra_provinsi='$mitra_provinsi',mitra_status='$mitra_status' where mitra_id= '$id'";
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
  $cmd_sql = "SELECT * from ppm_mitra  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE mitra_project ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[mitra_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_project]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_ppmid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_ketua]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_alamat]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_kecamatan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_kotakab]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_provinsi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[mitra_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_mitra.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm_mitra",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_project",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_ppmid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_ketua",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_alamat",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_kecamatan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_kotakab",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_provinsi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"mitra_tm",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm_mitra  WHERE mitra_id ='$id' ";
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
       $pdf->Cell(0,1,"mitra_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_id]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_project",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_project]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_ppmid",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_ppmid]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_name",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_name]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_ketua",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_ketua]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_alamat",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_alamat]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_kecamatan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_kecamatan]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_kotakab",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_kotakab]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_provinsi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_provinsi]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_status]",0,1,"L"); 
       $yh=55;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_opr]",0,1,"L"); 
       $yh=60;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"mitra_tm",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[mitra_tm]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_mitra.pdf","D");
//-------------------------------------------
}   

?>
