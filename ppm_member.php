<?php 
//--------------------------------------------------------
//  Program File Name:ppm_member.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  member_name,member_nidn 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//          change link add from  GET to POST method
//          change access db to complience with PHP 7.0
//  Download data with pDF format capabilities  
//  Date :2023-Feb-10 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "ppm_member.php";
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

function onChange(element) {
   var radioBtnDosen = document.getElementById("myCheckDosen");
   var radioBtnMahasiswa = document.getElementById("myCheckMahasiswa");

   if (radioBtnDosen.checked === true) {
      document.getElementById("bukanDosen").disabled = true;
      document.getElementById("pilihDosen").disabled = false;
      document.getElementById("tipeAnggota").value = "Dosen";
   } else if (radioBtnMahasiswa.checked === true) {
      document.getElementById("bukanDosen").disabled = false;
      document.getElementById("pilihDosen").disabled = true;
     document.getElementById("tipeAnggota").value = "Bukan Dosen";
   }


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
//List Table ppm_member 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"ppm_member.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_member.php\">";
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
      print "<form action=\"ppm_member.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_member.php\">";
      print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm_member.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_member.php\">";
      print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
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
         print "<center><font size=4 face=\"arial\"><b>Tambah Anggota Penelitian</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_seqn</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_seqn\" value=\"$isi\" ></td></tr>\n"; 
         if($ppmid == "") {
             $optppm = opt_ppmid($conn,$ppmid);
             print "<tr><td><font face=\"arial\" size=2 ><b>member_ppmid</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"member_ppmid\" value=\"$ppmid\" >$optppm</select></td></tr>\n";
         } else {
             print "<tr><td><font face=\"arial\" size=2 ><b>Projek Skema</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_project\" value=\"$project_code\" READONLY></td></tr>\n"; 
             print "<tr><td><font face=\"arial\" size=2 ><b>ID Skema</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ppmid\" value=\"$ppmid\" READONLY></td></tr>\n";
         } 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggota ke</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_number\" value=\"1\" size=\"2\"></td></tr>\n"; 
         $optdosen=opt_dosen($conn,"");
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Nama Anggota</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<font face='arial' size=2 ><input type='radio' name='radio' value='Dosen' onchange='onChange(this)' id='myCheckDosen'>Dosen</font><br>";
         print "<font face='arial' size=2 ><input type='radio' name='radio' value='Mahasiswa' onchange='onChange(this)' id='myCheckMahasiswa'>Mahasiswa</font><br>";
         print "<select name=\"member_name\" value id=\"pilihDosen\">$optdosen</select>";
         print "<input name=\"bukan_dosen\" type=\"text\" DISABLED id=\"bukanDosen\"></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_code\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keahlian/Jurusan</b></font></td><td bgcolor=\"#ffffc6\" >";
         print "<textarea name=\"member_ahli\" cols=\"50\" rows=\"4\" required ></textarea></td></tr>\n"; 
         // Otomatisasi  NIDN
         // $d_nidn =dosen_nidn_from_userid($conn,$opr);
         // print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_nidn\" value=\"$d_nidn\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN/NPM</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_nidn\" value=\"$isi\" required></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_type\" value=\"Dosen\" id=\"tipeAnggota\" READONLY></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_tm\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal']."?awal=0&ppmid=".$_REQUEST['ppmid']; 
         print "<a href=\"$asal\">";
         print "<input type=\"button\" name=proc1 value=\"Cancel\"></a>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $project_code=get_ppm_project($conn,$_POST['member_ppmid']);
   if($_POST['bukan_dosen'] != "") {
      $namaAnggota=$_POST['bukan_dosen'];
   } else {
      $namaAnggota=$_POST['member_name'];
   }
   add_data ($conn,$_POST['member_seqn'],$project_code,$_POST['member_ppmid'],$_POST['member_number'],$namaAnggota,$_POST['member_code'],$_POST['member_ahli'],$_POST['member_nidn'],$_POST['member_type'],$_POST['member_status'],$_POST['member_tm'],$opr)   ;
   $asal = $_REQUEST['asal']."?awal=0&ppmid=".$_REQUEST['member_ppmid']; 
   print "<br><a href=\"$asal\">";
   print "<input type=\"button\" name=proc1 value=\"Close\"></a>\n";
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   if($_POST['member_type'] == "Dosen") {
      $nama_anggota=dosen_name($conn,$_POST['member_code']);
   } else {
      $nama_anggota=$_POST['bukan_dosen'];
   }
   edit_data ($conn,$_POST['member_seqn'],$_POST['member_project'],$_POST['member_ppmid'],$_POST['member_number'],$nama_anggota,$_POST['member_code'],$_POST['member_ahli'],$_POST['member_nidn'],$_POST['member_type'],$_POST['member_status'],$_POST['member_tm'],$_POST['member_opr']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['member_ppmid'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_member  where member_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit Anggota Penelitian</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['member_seqn']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_seqn</b></font></td>"; 
         print "<input type=\"hidden\" name=\"member_seqn\" READONLY value=\"$isi\" >\n"; 
         $isi = $data['member_project']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_project</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_project\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_ppmid']; 
         $ppmid = $data['member_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ppmid\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['member_number']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggota ke</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_number\" value=\"$isi\" size=\"2\"></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggota</b></font></td>"; 
         if ($data['member_type'] == "Dosen") { 
            $optdosen=opt_dosen($conn,$data['member_code']); 
            print "<td bgcolor=\"#ffffc6\"><select name=\"member_code\">$optdosen</select></td></tr>\n";
         } else {
            $isi = $data['member_name'];
            print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"bukan_dosen\" value=\"$isi\" size=\"20\"></td></tr>\n";
            print "<input type=\"hidden\" name=\"member_code\" value=\"$data[member_code]\">"; 
         }
         $isi = $data['member_ahli']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keahlian/Jurusan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"member_ahli\" cols=\"50\" rows=\"4\">$isi</textarea></td></tr>\n"; 
         $isi = $data['member_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN/NPM</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_nidn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Type</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_type\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['member_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_tm</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_opr</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">";
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$ppmid; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
      print "</td></tr>\n"; 
      print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_member  where member_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['member_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_seqn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_seqn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_project</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_project\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_ppmid']; 
         $ppmid = $data['member_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_ppmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ppmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_number']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_number</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_number\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_name</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_name\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_code</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_ahli']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_ahli</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ahli\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_nidn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_nidn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_type</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_type\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['member_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>member_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"> \n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$ppmid; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
      print "</td></tr>\n"; 
      print "</table></form></center>\n";  
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM ppm_member   where member_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. This item permanently DELETED.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$ppmid; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM ppm_member   WHERE member_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['member_seqn']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>member_seqn</b></font></td>";
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_seqn\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Skema Projek</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_project\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_ppmid']; 
         $ppmid = $data['member_ppmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppmid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ppmid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_number']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggota ke</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_number\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Anggota</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kode Anggota</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_code\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_ahli']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Keahliian</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_ahli\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN/NPM</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_nidn\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tipe Anggota</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_type\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>TM</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['member_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"member_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$ppmid; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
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
->setCellValue($B,"ppm_member")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm_member"); 
 $nm_file="table_ppm_member.xlsx"; 
  $cmd_sql = "SELECT * from ppm_member  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE member_project ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE member_name LIKE '%$_REQUEST[kyw]%'  OR member_nidn LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (member_name LIKE '%$_REQUEST[kyw]%'  OR member_nidn LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_seqn");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_project");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_ppmid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_number");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_code");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_ahli");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_nidn");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_type");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","member_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_seqn]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_project]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_ppmid]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_number]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_name]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_code]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_ahli]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_nidn]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_type]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_status]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_tm]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[member_opr]");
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
  $cmd_sql = "SELECT DISTINCT(member_project) FROM ppm_member  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[member_project]\" ";  
        if ($clientid == "$data[member_project]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[member_project]</option>\n";  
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
  $cmd_sql = "SELECT * from ppm_member  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE member_project ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($ppmid != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE member_ppmid = '$ppmid' "; 
    }
    else {
     $cmd_count .= " AND member_ppmid = '$ppmid'";
   }
   $flag_first++; 
 }
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE member_name LIKE '%$kyw%'  OR member_nidn LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (member_name LIKE '%$kyw%'  OR member_nidn LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   //print "$cmd_sql";
   $cmd_sql_count = "SELECT count(*) as tot from ppm_member ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " ORDER BY member_number LIMIT $AWAL,$JUM"; 
   $penelitian=judul_ppmid($conn,$ppmid); 
   print "<br><font size=4><b>Anggota Penelitian:</b>$penelitian</font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   if ($ppmid == "") {
     print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
     print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
     $opt = opt_clientid($conn,$_REQUEST['filter']); 
     print "<select name=\"filter\">$opt</select>\n ";  
     print "<input type=\"submit\" name=\"qry\" value=\"Search\"> \n"; 
     print "</form>\n";
   } 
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
   print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">\n";  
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
   print "<input type=\"hidden\" name=\"ppmid\" value=\"$ppmid\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">ID</font></td>"; 
   if ($ppmid == "") {
     print "<td align=\"center\"><font size=\"2\" face=\"arial\">Project</font></td>"; 
     print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ppmid</font></td>"; 
   }
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Anggota ke</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kode</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Keahlian/Jurusan</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">NIDN</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Type</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">TM</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Action</font></td>"; 
   print "</tr>"; 
   $no = $AWAL;   
   $baris = 0;  
   //print "$cmd_sql";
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_seqn]</font></td> \n";  
     if ($ppmid == "") {
        print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_project]</font></td> \n";  
        print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_ppmid]</font></td> \n";
     }  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_number]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_name]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_code]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_ahli]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_nidn]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_type]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_status]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_tm]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_opr]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('ppm_member.php?id=$data[member_seqn]&proc=edit&asal=ppm_member.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_member.php?id=$data[member_seqn]&proc=viewdetail&asal=ppm_member.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_member.php?id=$data[member_seqn]&proc=delete&asal=ppm_member.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        //print "&nbsp;&nbsp;<a href=\"ppm_member.php?id=$data[member_seqn]&proc=pdf_view&asal=ppm_member.php&awal=$AWAL\">"; 
        //print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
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
function add_data ($conn,$member_seqn,$member_project,$member_ppmid,$member_number,$member_name,$member_code,$member_ahli,$member_nidn,$member_type,$member_status,$member_tm,$member_opr)  { 
if($member_type == "Dosen") {
   $nama_dosen=dosen_name($conn,$member_name);
   $member_code = $member_name;
} else {
   $nama_dosen = $member_name;
   $member_code = 0;
}
$cmd_sql ="INSERT INTO ppm_member ( member_project,member_ppmid,member_number,member_name,member_code,member_ahli,member_nidn,member_type,member_opr) VALUE ('$member_project','$member_ppmid','$member_number','$nama_dosen','$member_code','$member_ahli','$member_nidn','$member_type','$member_opr') "; 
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
function   edit_data ($conn,$member_seqn,$member_project,$member_ppmid,$member_number,$member_name,$member_code,$member_ahli,$member_nidn,$member_type,$member_status,$member_tm,$member_opr) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE ppm_member set member_number='$member_number',member_name='$member_name',member_code='$member_code',member_ahli='$member_ahli',member_nidn='$member_nidn',member_type='$member_type',member_status='$member_status' where member_seqn= '$id'";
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
  $cmd_sql = "SELECT * from ppm_member  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE member_project ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE member_name LIKE '%$kyw%'  OR member_nidn LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (member_name LIKE '%$kyw%'  OR member_nidn LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[member_seqn]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_project]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_ppmid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_number]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_code]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_ahli]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_nidn]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_type]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[member_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_member.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm_member",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_seqn",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_project",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_ppmid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_number",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_code",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_ahli",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_nidn",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_type",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"member_opr",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm_member  WHERE member_seqn ='$id' ";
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
       $pdf->Cell(0,1,"member_seqn",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_seqn]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_project",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_project]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_ppmid",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_ppmid]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_number",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_number]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_name",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_name]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_code",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_code]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_ahli",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_ahli]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_nidn",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_nidn]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_type",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_type]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_status]",0,1,"L"); 
       $yh=55;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_tm",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_tm]",0,1,"L"); 
       $yh=60;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"member_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[member_opr]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_member.pdf","D");
//-------------------------------------------
}   

?>
