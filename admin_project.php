<?php 
//--------------------------------------------------------
//  Program File Name:admin_project.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.21
//  With Session:  YES
//  With Search capabilities on:  project_title,project_description 
//  Date :2016-Aug-30 
//  Date :rgunawan@yahoo.com 
//--------------------------------------------------------
session_start();
require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr width=\"80%\"><br> <img src=\"images/Icon_fail.png\">";
   print "<br><hr width=\"80%\"><br>You are not authorized, Please login first<br>\n";
   print "<a href=\"index.php\" target=\"_parent\">Back Login</a><hr width=\"80%\"></center>\n";
   exit;
}
$proc = $_REQUEST['proc']; 
$opr=$_SESSION['str_user_id'];
$ppmid=$_REQUEST['ppmid'];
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
if ($_REQUEST['awal'] == "") { 
   $AWAL=0; 
} 
else { 
   $AWAL = $_REQUEST['awal']; 
} 
 
$opr=$_SESSION['str_user_id'];
if($proc == "") { 
   //List project 
   if($type_user =="admin") {
      print "<td><a href=\"javascript:editWindow('admin_project.php?proc=add&asal=admin_project.php')\">"; 
      print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>";    
      print "&nbsp;<a href=\"admin_menu.php\" ><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";  
      print " </td>";
   }  
   $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
   print "$hsl_list"; 
   //print "END";
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
            
         print "<center><font size=4 face=\"arial\"><b> Add a New Skema</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";  
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td>project_id</td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font size=3 face=\"arial\">Nama Mitra</font></td><td bgcolor=\"#ffffc6\">";
         print "<select  name=\"project_clientid\" >";          
         get_clientid_option($conn,"");
         print "</select></td></tr>\n"; 
         print "<tr><td><font size=3 face=\"arial\">Judul Skema</font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_title\" value=\"$isi\" ></td></tr>\n";
         print "<tr><td><font size=3 face=\"arial\">Kode Skema</font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_code\" value=\"$isi\" >Buat Kode yang unik</td></tr>\n";
         $optjenis=opt_jenisproject($conn,'');
         print "<tr><td><font face=\"arial\" >Jenis Skema</font></td><td bgcolor=\"#ffffc6\"><select name=\"project_jenis\" >$optjenis</select></td></tr>\n"; 
         print "<tr><td valign=\"top\" ><font size=3 face=\"arial\">Deskripsi Singkat</td>";
         print "<td bgcolor=\"#ffffc6\"><textarea cols=\"30\" rows=\"5\" name=\"project_description\">";
         print "</textarea></td></tr>\n"; 
         print "<tr><td><font size=3 face=\"arial\">Waktu Mulai Skema</td>";
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_startdate\" size=\"10\" id=\"inputField\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_startdate', true, 'YYYY/MM/DD')</script></td></tr>"; 
         print "<tr><td><font size=3 face=\"arial\">Waktu Berakhir Skema</td>";
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_enddate\" size=\"10\" id=\"inputField2\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_enddate', true, 'YYYY/MM/DD')</script></td></tr>"; 
         print "<tr><td><font size=3 face=\"arial\">Estimasi Biaya(Rp)</td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_estimate_value\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td>project_status</td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td>project_opr</td><td bgcolor=\"#ffffc6\"><input type=\"hidden\" name=\"project_opr\" value=\"$opr\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
         $asal = $_REQUEST['asal']; 
         print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   add_data ($conn,$_POST['project_code'],$_POST['project_clientid'],$_POST['project_title'],$_POST['project_description'],$_POST['project_startdate'],$_POST['project_enddate'],$_POST['project_jenis'],$_POST['project_status'],$_POST['project_priority'],$_POST['project_estimate_value'],$opr)   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['project_jenis'],$_POST['project_clientid'],$_POST['project_title'],$_POST['project_description'],$_POST['project_startdate'],$_POST['project_enddate'],$_POST['project_timestamp'],$_POST['project_status'],$_POST['project_priority'],$_POST['project_estimate_value'],$opr);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from project  where project_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit Skema</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['project_id']; 
         print "<input type=\"hidden\" name=\"project_id\" value=\"$isi\" READONLY >\n"; 
 $isi = $data['project_clientid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Skema</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"project_clientid\" >\n"; 
         get_clientid_option($conn,$isi);
         print "</select></td></tr>";
 $isi = $data['project_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Judul Skema</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_title\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['project_jenis']; 
         $optjenis=opt_jenisproject($conn,$data['project_jenis']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenis Skema</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"project_jenis\" >$optjenis</select></td></tr>\n"; 
 $isi = $data['project_description']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_description\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_startdate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal Mulai</b></font></td>";
         //<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_startdate\" value=\"$isi\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_startdate', true, 'YYYY/MM/DD','$isi')</script></td></tr>"; 
         //print "<tr><td><font size=3 face=\"arial\">Project Selesai</td>";
 $isi = $data['project_enddate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal Tutup</b></font></td>";
         //<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_enddate\" value=\"$isi\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_enddate', true, 'YYYY/MM/DD','$isi')</script></td></tr>"; 
         
 $isi = $data['project_timestamp']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>project_timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['project_status']; 
         $sts_proj=opt_projsts($data['project_status']); 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"project_status\">$sts_proj</select></td></tr>\n"; 
 $isi = $data['project_priority']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prioritas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_priority\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_estimate_value']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggaran</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_estimate_value\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }  
//--------- Upload document template -------- 
if($proc == "addoc") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from project  where project_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Add Document Skema</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['project_id']; 
         print "<input type=\"hidden\" name=\"project_id\" value=\"$isi\" READONLY >\n"; 
 $isi = $data['project_clientid']; 
        
 $isi = $data['project_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Judul Skema</b></font></td><td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         $isi = $data['project_jenis']; 
          
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenis Skema</b></font></td><td bgcolor=\"#ffffc6\"> $data[project_jenis]</td></tr>\n"; 
 $isi = $data['project_description']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
 $isi = $data['project_startdate']; 
         
         $doc = $data['project_document']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Document</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<font size=\"2\">";
         if($data['project_document'] != "") {
             //print "<a href=\"$doc\"> Doc template</a>";
             print "<input type=\"hidden\" name=\"ppm_uploadfile_orig\" value=\"$doc\" size=\"30\"> \n";
             $a=explode (";", $doc);
             //print "<table border=0 width=\"100%\"><tr>";
             $i=0;
             foreach ($a as $nilai) {
                if($nilai != "") {
                   $i++;
                   list($ket,$lnk)=explode ("::", $nilai);
                   //print "$i. $nilai<br>";
                   print "<input type=\"checkbox\" name=\"doc$i\" value=\"$nilai\" CHECKED>";
                   print "$i.$ket <a href=\"$lnk\"><img src=\"images/attachment-icon.png\" width=\"16\"></a><br>\n";
                } 
             }
             print "<input type=\"hidden\" name=\"jml\" value=\"$i\">"; 
         } else {
            print "no file";
            print "<input type=\"hidden\" name=\"jml\" value=\"0\">";
         }
         print "</font></td></tr>\n"; 
  
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Upload Document</b></font></td><td bgcolor=\"#ffffc6\">";
         //-------------------------
             print "<font size=\"2\">Desc:<input type=\"text\" name=\"file_desc\" value=\"isi keterangan singkat contoh: template,juknis\" size=\"30\"> \n";
             //print "<input type=\"radio\" name=\"doc_attach\" value=\"add\" Checked >Tambah&nbsp;\n";
             //print "<input type=\"radio\" name=\"doc_attach\" value=\"change\"  >Ganti&nbsp;\n";
         //------------------------    
         print "<br><input type=\"FILE\" name=\"project_document\"  ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"addoc_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 } 
//------------Addoc Handler (Nama dokumen)--------------------------------  
if($proc == "addoc_handler") { 
   print "<center>Saving ....<br>\n";
   //--------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["project_document"]["name"];
   if ($ufile_name != "") {
      $time_tag = date(".dmY.His");
      // cek extention sebelum ditambah tanggal
      $file_result ="";
      $nf = explode(".", $ufile_name);
      $akhir = count($nf);
      for($i=0;$i<$akhir;$i++) {        
         if($i == $akhir-1) {
           $file_result .= $time_tag;          
         }  
         if($i== 0)  $file_result .= "$nf[$i]";
         else $file_result .= ".$nf[$i]";
      }
      $pathfile1 = "doc_archives/$file_result";
      move_uploaded_file($_FILES["project_document"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
   } 
   // Simpan ke database
   print "SIMPAN ....<br>\n"; 
   $jml = $_REQUEST['jml']; 
   $id = $_REQUEST['id']; 
   $ket = $_REQUEST['file_desc']; 
   if($pathfile1 != "") {
     $isidoc="$ket::$pathfile1";
   } else {
     $isidoc="";
   }
   $lnk="";
   if($jml > 0) {
      for($i=1;$i<=$jml;$i++) {
         $b = "doc$i"; 
         $cek[$i] = $_REQUEST[$b];
         //print "$cek[$i]";
         if($cek[$i] != "") {
            $lnk.="$cek[$i];";
         }
      }
   }
   $lnk .= $isidoc;
   //print "$lnk<br>";
   $cmd_sql ="UPDATE project SET   project_document='$lnk'  where project_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
       print "OK. Document sudah disimpan.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
}
   //-----------------
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from project  where project_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['project_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_clientid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_clientid</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_clientid\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_title</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_title\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_description']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_description</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_description\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_startdate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_startdate</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_startdate\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_enddate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_enddate</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_enddate\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_timestamp\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_status\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_priority']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_priority</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_priority\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_estimate_value']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_estimate_value</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_estimate_value\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM project   where project_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK. This item permanently DELETED.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM project   WHERE project_id= '$id'";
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
         print "<center><font size=4 face=\"arial\"><b>View Skema</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['project_id']; 
         print "<input type=\"hidden\" name=\"project_id\" value=\"$isi\" READONLY >\n"; 
 $isi = $data['project_clientid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Skema</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"project_clientid\" >\n"; 
         get_clientid_option($conn,$isi);
         print "</select></td></tr>";
 $isi = $data['project_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Judul Skema</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_title\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['project_jenis']; 
         $optjenis=opt_jenisproject($conn,$data['project_jenis']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenis Skema</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"project_jenis\" >$optjenis</select></td></tr>\n"; 
 $isi = $data['project_description']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_description\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_startdate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal Mulai</b></font></td>";
         //<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_startdate\" value=\"$isi\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_startdate', true, 'YYYY/MM/DD','$isi')</script></td></tr>"; 
         //print "<tr><td><font size=3 face=\"arial\">Project Selesai</td>";
 $isi = $data['project_enddate']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal Tutup</b></font></td>";
         //<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_enddate\" value=\"$isi\" ></td></tr>\n"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('project_enddate', true, 'YYYY/MM/DD','$isi')</script></td></tr>"; 
         
 $isi = $data['project_timestamp']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>project_timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['project_status']; 
         $sts_proj=opt_projsts($data['project_status']); 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"project_status\">$sts_proj</select></td></tr>\n"; 
 $isi = $data['project_priority']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prioritas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_priority\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_estimate_value']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Anggaran</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_estimate_value\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['project_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>project_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"project_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         //print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }   
//-------------------------------------------
//  FUNCTION
//-------------------------------------------
function opt_clientid($conn,$clientid) { 
  $cmd_sql = "SELECT DISTINCT(project_clientid) FROM project  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $client_code=get_code_client($conn,$data['project_clientid']);
        $opt .= "<option value=\"$data[project_clientid]\" ";  
        if ($clientid == "$data[project_clientid]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[project_clientid] $client_code</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $opr=$_SESSION['str_user_id'];
  $ppmid=$_REQUEST['ppmid'];
  $type_user=$_SESSION['type_user'];
  $cmd_sql = "SELECT * from project  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE project_clientid ='$filter'\n"; 
    $flag_first++; 
 }  
if($type_user != "admin") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE project_status = '1'  ";
    }
    else {
     $cmd_count .= " AND (project_status = '1') ";
   }
   $flag_first++; 
 }
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE project_title LIKE '%$kyw%'  OR project_description LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (project_title LIKE '%$kyw%'  OR project_description LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from project ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " ORDER BY project_status DESC LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Skema</b></font><br> \n"; 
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
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">ID</font></td>"; 
   // print "<td align=\"center\"><font size=\"2\" face=\"arial\">Sumber</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Judul Skema</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Jenis</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Mulai</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Berakhir</font></td>"; 
   if($type_user =="admin") {
       print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
       print "<td align=\"center\"><font size=\"2\" face=\"arial\">Value (Rp)</font></td>"; 
   }
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Pra-syarat</font></td>"; 
   if($type_user =="admin") {
       print "<td align=\"center\"><font size=\"2\" face=\"arial\">Proposal</font></td>"; 
   }
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Action</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Document</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_id]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_clientid] $data[project_codeclient]</font></td> \n";  
   //   print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_codeclient]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_title]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_jenis]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[project_description]</font></td> \n"; 
     //ganti urutan tgl, bulan, tahun
     list ($tahun,$bulan,$tanggal)= explode ("-",$data['project_startdate']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$tanggal-$bulan-$tahun</font></td> \n";  
     list ($tahun,$bulan,$tanggal)= explode ("-",$data['project_enddate']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$tanggal-$bulan-$tahun</font></td> \n";  
     if($type_user =="admin") { 
        print "<td valign=\"top\" align=\"center\">";
        if($data['project_status'] == 0) {
            print "<font size=2 face=\"arial\" color=\"RED\">Close</font> \n";   
        } else {
            print "<font size=2 face=\"arial\" >$data[project_status]</font> \n";
        } 
        print "</td> \n";         
        $nilaiproject = number_format($data['project_estimate_value'],2,",",".");	 
        print "<td valign=\"top\" align=\"right\"><font size=2 face=\"arial\" > $nilaiproject</font></td> \n"; 
     } 
     $syarat = get_prasyarat($conn,$data['project_code']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$syarat</font><br> \n";  
	
     if($type_user =="admin") {
        $jum = cek_jumlah_usulan($conn,$data['project_code']);
        print "<a href=\"prasyarat.php?proj=$data[project_code]&asal=admin_project.php\">";
        print "<input type=\"button\" style=\"background-color:yellow\" value=\"Prasyarat\"></a>";
	print "</td>";
	print "<td align=\"center\">";
	print "$jum";
	print "</td>";
        print "<td>&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_project.php?id=$data[project_id]&proc=edit&asal=admin_project.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
        //print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_project.php?id=$data[project_id]&proc=viewdetail&asal=admin_project.php&awal=$AWAL')\">";  
        //print "<font face=\"arial\" size=2 >View</font></a> ";        
        print "</td>\n";
     }  
     if($type_user =="Dosen") {
        print "</td>"; 
        $dosenid=dosen_name_from_userid($conn,$opr);
        $eligible = cek_elgible_dosen($conn,$dosenid,$data['project_code']);
        $jml=cek_usulan_project($conn,$data['project_code'],$dosenid);
        print "<td align=\"CENTER\">";
        if ($eligible == 1) {
           
           if($jml > 0) {
              print "$jml-";
              print "<img src=\"images/checked.png\" width=\"16\">";
           } else {
              print "<font color=\"BLUE\" size=\"2\" face=\"arial\">\n";
              print "<b>ELIGIBLE</b><br>";
              print "</font>";
              print "<a href=\"ppm.php?proc=add&proj=$data[project_code]&asal=admin_project.php\">";
              print "<img src=\"images/bluebuttondaftar.png\" height=\"25\"></a>";
           }
        } else {  
            print "<font color=\"RED\" size=\"2\" face=\"arial\">\n";
            print "Sorry you are NOT<br>ELIGIBLE<br>";
            print "</font>\n";
        }
        print "</td>";
     }
     print "<td align=\"left\"><font size=\"2\">";
     //-----------------
         $doc = $data['project_document']; 
         print "<font size=\"2\">";
         if($data['project_document'] != "") {
             //print "<a href=\"$doc\"> Doc template</a>";
             print "<input type=\"hidden\" name=\"ppm_uploadfile_orig\" value=\"$doc\" size=\"30\"> \n";
             $a=explode (";", $doc);
             //print "<table border=0 width=\"100%\"><tr>";
             $i=0;
             foreach ($a as $nilai) {
                if($nilai != "") {
                   $i++;
                   list($ket,$lnk)=explode ("::", $nilai);
                   //print "<input type=\"checkbox\" name=\"doc$i\" value=\"$nilai\" CHECKED>";
                   print "$i.$ket <a href=\"$lnk\"><img src=\"images/attachment-icon.png\" width=\"16\"></a><br>\n";
                } 
             }
             print "<input type=\"hidden\" name=\"jml\" value=\"$i\">"; 
         } else {
            print "no file<br>";
            print "<input type=\"hidden\" name=\"jml\" value=\"0\">";
         }
     //-----------------

     print "</font>";
     if($type_user =="admin") {
        print "<a href=\"javascript:editWindow('admin_project.php?proc=addoc&id=$data[project_id]&asal=admin_project.php')\">";
        print "<img src=\"images/Upload-Button-PNG-Image.png\" height=\"25\"></a>";
     }
     print "</td>";
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$project_code,$project_clientid,$project_title,$project_description,$project_startdate,$project_enddate,$project_jenis,$project_status,$project_priority,$project_estimate_value,$project_opr)  { 
$client_code=get_code_client($conn,$project_clientid);
$cmd_sql ="INSERT INTO project ( project_code,project_clientid,project_codeclient,project_title,project_description,project_startdate,project_enddate,project_status,project_estimate_value,project_opr,project_jenis) VALUE ('$project_code','$project_clientid','$client_code','$project_title','$project_description','$project_startdate','$project_enddate','1','$project_estimate_value','$project_opr','$project_jenis') "; 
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
function   edit_data ($conn,$project_jenis,$project_clientid,$project_title,$project_description,$project_startdate,$project_enddate,$project_timestamp,$project_status,$project_priority,$project_estimate_value,$project_opr) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE project set project_jenis='$project_jenis', project_clientid='$project_clientid',project_title='$project_title',project_description='$project_description',project_startdate='$project_startdate',project_enddate='$project_enddate',project_status='$project_status',project_priority='$project_priority',project_estimate_value='$project_estimate_value',project_opr='$project_opr' where project_id= '$id'";

   //print "$cmd_sql";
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

?>
