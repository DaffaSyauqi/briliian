<?php 
//--------------------------------------------------------
//  Program File Name:ppm_review.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  review_dosenname,review_notes 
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
$module_name= "ppm_review.php";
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
$type_user=$_SESSION['type_user'];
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
</SCRIPT>
<style>
   .header {
      float:left;
      width:100%;
      height:135;
    }
   .footer {
      float:left;
      width:100%;
      height:45;
    }
   .menu {
      float:left;
      width:10%;
      height:73%;
    }
    .mainContent {
      float:left;
      width:100%;
      height:73%;
    }
  </style>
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
//List Table ppm_review 
   if($add == 1 AND $type_user=="admin") { 
      print "<td>"; 
      print "<form action=\"ppm_review.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_review.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"index.php\" method=\"POST\"  target=\"_parent\">"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
   if($type_user=="admin") {   
      print "<td>"; 
      print "<form action=\"ppm_review.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_review.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm_review.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_review.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>";
     }   
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Tambahkan Proposal Reviewer </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_id\" value=\"$isi\" ></td></tr>\n"; 
         $optppm = opt_ppmid($conn,$ppmid);
         print "<tr><td><font face=\"arial\" size=2 ><b>Proposal ID</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_ppmcode\" >$optppm</select></td></tr>\n"; 
        $optdosen =opt_dosen($conn,"");
         print "<tr><td><font face=\"arial\" size=2 ><b>Dosen Reviewer</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_dosenid\" >$optdosen </select></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenname</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenname\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_notes</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_notes\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_result</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_result\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_tm\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_nilai</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_nilai\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal'] ?? '';
         print "<a href=\"ppm_review.php\"><input type=\"button\" name=proc1 value=\"Cancel\"></a>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $nama_dosen=dosen_name($conn,$_POST['review_dosenid']);
   add_data ($conn,$_POST['review_id'],$_POST['review_ppmcode'],$_POST['review_dosenid'],$nama_dosen,$_POST['review_notes'],$_POST['review_result'],$_POST['review_tm'],$_POST['review_nilai'],$_POST['review_status'],$opr)   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><a href=\"ppm_review.php\"><input type=\"button\" name=proc1 value=\"Close\"></a>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Saving Review Proposal ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $nama_dosen=dosen_name($conn,$_POST['review_dosenid']);
   edit_data ($conn,$_POST['review_id'],$_POST['review_ppmcode'],$_POST['review_dosenid'],$nama_dosen,$_POST['review_notes'],$_POST['review_result'],$_POST['review_tm'],$_POST['review_nilai'],$_POST['review_status'],$opr);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_review  where review_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Proses Proposal Review</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['review_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_id</b></font></td>"; 
         print "<input type=\"hidden\" name=\"review_id\" value=\"$isi\" >\n"; 
         $isi = $data['review_ppmcode']; 
         $judul_proposal=judul_ppmid($conn,$data['review_ppmcode']); 
         $ppmid = $data['review_ppmcode'];
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Proposal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\" align=\"center\">$judul_proposal<br>[$isi]";
         print "<input type=\"hidden\" name=\"review_ppmcode\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_dosenid']; 
         $optdosen =opt_dosen($conn,$data['review_dosenid']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Dosen Reviewer</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_dosenid\" >$optdosen </select></td></tr>\n"; 
         //$isi = $data['review_dosenname']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenname</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenname\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_notes']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Catatan Reviewer</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"review_notes\" cols=\"50\" rows=\"4\">$isi</textarea></td></tr>\n"; 
         $isi = $data['review_result']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Result</b></font></td>"; 
         $opt_result=opt_result($data['review_result']) ;
         print "<td bgcolor=\"#ffffc6\"><select name=\"review_result\"  > $opt_result</select></td></tr>\n"; 
         $isi = $data['review_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_tm</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_nilai']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nilai</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_nilai\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_status']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>Review Status</b></font></td>"; 
         print "<input type=\"hidden\" name=\"review_status\" value=\"2\" > \n"; 
         
         $isi = $data['review_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_opr</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_opr\" value=\"$isi\" ></td></tr>\n"; 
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
         // Tampilkan proposal item
         print "<tr><td colspan=\"2\">";
         
         print "</td></tr>";
         print "</table></form></center>\n"; 
         print " <iframe class=\"mainContent\" name=\"mainContent\" src=\"ppm_view.php?ppmid=$ppmid\" style='border: none;'></iframe>\n";
 }    
 //-------- End Form -------------------------- 
if($proc == "end") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_review  where review_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> End of Review</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['review_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_id</b></font></td>"; 
         print "<input type=\"hidden\" name=\"review_id\" value=\"$isi\" >\n"; 
         $isi = $data['review_ppmcode']; 
         $judul_proposal=judul_ppmid($conn,$data['review_ppmcode']); 
         $ppmid = $data['review_ppmcode'];
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Proposal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\" align=\"center\">$judul_proposal<br>[$isi]";
         print "<input type=\"hidden\" name=\"review_ppmcode\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_dosenid']; 
         $optdosen =opt_dosen($conn,$data['review_dosenid']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Dosen Reviewer</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_dosenid\" >$optdosen </select></td></tr>\n"; 
         //$isi = $data['review_dosenname']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenname</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenname\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_notes']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Catatan Reviewer</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"review_notes\" cols=\"50\" rows=\"4\">$isi</textarea></td></tr>\n"; 
         $isi = $data['review_result']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Result</b></font></td>"; 
         $opt_result=opt_result($data['review_result']) ;
         print "<td bgcolor=\"#ffffc6\"><select name=\"review_result\"  > $opt_result</select></td></tr>\n"; 
         $isi = $data['review_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>review_tm</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_nilai']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nilai</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_nilai\" value=\"$isi\" ></td></tr>\n";  

         
         $isi = $data['review_opr']; 
 
         print "<input type=\"hidden\" name=\"proc\" value=\"end_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">";
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$data[review_ppmcode]\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         // Tampilkan proposal item
         print "<tr><td colspan=\"2\">";
         
         print "</td></tr>";
         print "</table></form></center>\n"; 
         //print " <iframe class=\"mainContent\" name=\"mainContent\" src=\"ppm_view.php?ppmid=$ppmid\" style='border: none;'></iframe>\n";
 }  
 //-------- Delete Handler -------------------------- 
if($proc == "end_handler") { 
   print "<center>END of review ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm_review SET review_status='3' where review_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "Terima kasih atas kerja samanya.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
       //cek apakah semua reviewer sudah selesai?
       $rtn=cek_status_all_reviewer($conn,$ppmid);
       if($rtn == 1) {
          print "All reviewer has been finish!";
          // Set status ppm to end review
          change_status_ppm($conn,$ppmid,'4');
       }
   } 
   else {    
       print "Fail ! $cmd_sql<br>";  
       print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>"; 
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 } 
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_review  where review_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['review_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_ppmcode']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_ppmcode</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_ppmcode\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_dosenid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_dosenname']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenname</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenname\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_notes']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_notes</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_notes\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_result']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_result</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_result\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_nilai']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_nilai</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_nilai\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['review_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_opr\" value=\"$isi\" ></td></tr>\n"; 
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
   $cmd_sql ="DELETE FROM ppm_review   where review_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. This item permanently DELETED.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
       print "Fail ! $cmd_sql<br>";
       print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>";   
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM ppm_review   WHERE review_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['review_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_ppmcode']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_ppmcode</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_ppmcode\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_dosenid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_dosenname']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_dosenname</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_dosenname\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_notes']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_notes</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_notes\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_result']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_result</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_result\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_tm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_nilai']; 
        
         print "<tr><td><font face=\"arial\" size=2 ><b>review_nilai</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_nilai\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['review_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>review_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"review_opr\" value=\"$isi\" readonly></td></tr>\n"; 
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
->setCellValue($B,"ppm_review")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm_review"); 
 $nm_file="table_ppm_review.xlsx"; 
  $cmd_sql = "SELECT * from ppm_review  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE review_ppmcode ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE review_dosenname LIKE '%$_REQUEST[kyw]%'  OR review_notes LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (review_dosenname LIKE '%$_REQUEST[kyw]%'  OR review_notes LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_ppmcode");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_dosenid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_dosenname");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_notes");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_result");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_nilai");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","review_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_ppmcode]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_dosenid]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_dosenname]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_notes]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_result]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_tm]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_nilai]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_status]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[review_opr]");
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
  $cmd_sql = "SELECT DISTINCT(review_ppmcode) FROM ppm_review  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[review_ppmcode]\" ";  
        if ($clientid == "$data[review_ppmcode]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[review_ppmcode]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM,$ACL) { 
  $opr=$_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm_review  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE review_ppmcode ='$filter'\n"; 
    $flag_first++; 
 }  
  if($type_user != "admin") {
    $id_dosen=dosen_name_from_userid($conn,$opr); 
    if($flag_first == 0) { 
     $cmd_count = " WHERE review_dosenid = '$id_dosen'  ";
    }
    else {
     $cmd_count .= " AND (review_dosenid = '$id_dosen') ";
   }
   $flag_first++; 
 }
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE review_dosenname LIKE '%$kyw%'  OR review_notes LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (review_dosenname LIKE '%$kyw%'  OR review_notes LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm_review ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Proposal Review</b></font><br> \n"; 
   print "<table><tr>\n"; 
   if($type_user == "admin") {
      // List filtered 
      print "<td>";
      print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
      print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
      $opt = opt_clientid($conn,$_REQUEST['filter']); 
      print "<select name=\"filter\">$opt</select>\n ";  
      print "<input type=\"submit\" name=\"qry\" value=\"Search\"> \n"; 
      print "</form>\n";    
      print "</td><td>\n"; 
      print "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"; 
   }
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
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">ID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Proposal ppmcode</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Dosen Reviewer</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Dosen Reviewer</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Catatan Reviewer</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">result</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">tm</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nilai</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">opr</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_id]</font></td> \n"; 
     $judul_proposal=judul_ppmid($conn,$data['review_ppmcode']); 
     print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\"> $judul_proposal<br> [$data[review_ppmcode]]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_dosenid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_dosenname]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" ><textarea cols=\"50\" rows=\"3\" readonly>$data[review_notes]</textarea></font></td> \n";  
     $nilai=status_result($data['review_result']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_result]-$nilai</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_tm]</font></td> \n";  
     
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_nilai]</font></td> \n";  
     $sts=status_review($data['review_status']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_status]-$sts</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[review_opr]</font></td> \n";  
        print "<td align=\"center\">";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('ppm_review.php?id=$data[review_id]&proc=edit&asal=ppm_review.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Review</font></a><br> ";  
     }    
   /*  if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_review.php?id=$data[review_id]&proc=viewdetail&asal=ppm_review.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     } */
        

         print "<br><a href=\"javascript:editWindow('ppm_review.php?id=$data[review_id]&proc=end&asal=ppm_review.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >End</font></a> ";  
        
     /* 
     if($report == 1) { 
        print "&nbsp;&nbsp;<a href=\"ppm_review.php?id=$data[review_id]&proc=pdf_view&asal=ppm_review.php&awal=$AWAL\">"; 
        print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    */
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"11\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$review_id,$review_ppmcode,$review_dosenid,$review_dosenname,$review_notes,$review_result,$review_tm,$review_nilai,$review_status,$review_opr)  { 
$cmd_sql ="INSERT INTO ppm_review ( review_ppmcode,review_dosenid,review_dosenname,review_notes,review_opr) VALUE ('$review_ppmcode','$review_dosenid','$review_dosenname','$review_notes','$review_opr') "; 
   //print "$cmd_sql";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "Save OK.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>"; 
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$review_id,$review_ppmcode,$review_dosenid,$review_dosenname,$review_notes,$review_result,$review_tm,$review_nilai,$review_status,$review_opr) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE ppm_review set review_ppmcode='$review_ppmcode',review_dosenid='$review_dosenid',review_dosenname='$review_dosenname',review_notes='$review_notes',review_result='$review_result',review_nilai='$review_nilai',review_status='$review_status',review_opr='$review_opr' where review_id= '$id'";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "OK.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>"; 
   } 
 } 
 function cek_status_all_reviewer($conn,$ppmid) {
  $rtn = 0; 
  $cmd_sql = "SELECT * FROM ppm_review WHERE review_ppmcode='$ppmid'  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      $rtn = 1;
      while($data = $hasil->fetch_assoc()) { 
          print "$data[review_dosenname] --> $data[review_status]<br>\n";
          if($data['review_status'] != '3') {
              $rtn=0;
          }
             
      }
   }
   return $rtn;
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
  $cmd_sql = "SELECT * from ppm_review  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE review_ppmcode ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE review_dosenname LIKE '%$kyw%'  OR review_notes LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (review_dosenname LIKE '%$kyw%'  OR review_notes LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[review_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_ppmcode]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_dosenid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_dosenname]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_notes]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_result]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_nilai]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[review_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_review.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm_review",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_ppmcode",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_dosenid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_dosenname",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_notes",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_result",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_nilai",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"review_opr",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm_review  WHERE review_id ='$id' ";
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
       $pdf->Cell(0,1,"review_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_id]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_ppmcode",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_ppmcode]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_dosenid",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_dosenid]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_dosenname",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_dosenname]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_notes",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_notes]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_result",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_result]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_tm",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_tm]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_nilai",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_nilai]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_status]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"review_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[review_opr]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_review.pdf","D");
//-------------------------------------------
}   

?>
