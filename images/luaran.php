<?php 
//--------------------------------------------------------
//  Program File Name:luaran.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  luaran_deskripsi,luaran_doc 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//          change link add from  GET to POST method
//          change access db to complience with PHP 7.0
//  Download data with pDF format capabilities  
//  Date :2023-Feb-26 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "luaran.php";
session_start();
require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr><br>You are not authorized, Please login first<hr><br></center>";
   exit;
}
$proc = $_REQUEST['proc']; 
$opr=$_SESSION['str_user_id'];
$ppmid=$_REQUEST['ppmid'];
$type_user=$_SESSION['type_user'];
$asal=$_REQUEST['asal'];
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
//List Table ppm_luaran 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"luaran.php\" method=\"POST\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      if($asal == "") {
         print "<form action=\"luaran.php\" method=\"POST\"  >\n";
      } else {
         print "<form action=\"$asal\" method=\"POST\"  >\n";
      } 
      print "<input type=\"submit\" name=\"sbm\" value=\"<< Back\">";
      print "</form>"; 
      print "</td>"; 
      /*
      print "<td>"; 
      print "<form action=\"luaran.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"luaran.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>"; 
      */
      print "</tr></table>\n";
      if($ppmid == "") {
          $ppmid = $_REQUEST['filter'];
      } 
     $hsl_list=list_data($conn,$ppmid,$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add Luaran PPM</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>luaran_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_id\" value=\"$isi\" ></td></tr>\n"; 
         $optppm = opt_ppmid($conn,$ppmid);
         print "<tr><td><font face=\"arial\" size=2 ><b>PPM ID</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"luaran_pmid\" value=\"$isi\" >$optppm</select></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Deskripsi Luaran</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea cols=\"70\" rows=\"3\"name=\"luaran_deskripsi\" ></textarea></td></tr>\n"; 
         $opt_luaran=opt_luaran($luaran);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenis Luaran</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"luaran_category\" value=\"$isi\" >$opt_luaran</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<script>DateInput('luaran_tanggal', true, 'YYYY/MM/DD')</script></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Link Luaran</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"luaran_link\" size=\"70\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Document Luaran</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"FILE\" name=\"luaran_doc\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>luaran_verify</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_verify\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>luaran_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_opr\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>luaran_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal']; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<a href=\"$asal\">"; 
         print "<input type=\"button\" name=proc1 value=\"Cancel\" >\n"; 
         print "</a>";
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
    //--------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["luaran_doc"]["name"];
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
      move_uploaded_file($_FILES["luaran_doc"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
   } 
   //-----------------
   add_data ($conn,$_POST['luaran_category'],$_POST['luaran_pmid'],$_POST['luaran_deskripsi'],$_POST['luaran_tanggal'],$_POST['luaran_link'],$pathfile1,$_POST['luaran_verify'],$opr,$_POST['luaran_tm'])   ;
   $asal = $_REQUEST['asal']; 
   print "<a href=\"$asal\">"; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\"  >\n";
   print "</a>";  
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   //-------------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["luaran_doc"]["name"];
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
   
      //echo "$file_result";
      $pathfile1 = "doc_archives/$file_result";
      move_uploaded_file($_FILES["luaran_doc"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
      if($_REQUEST["doc_attach"] == "add") {
          $pathfile1=$_REQUEST["luaran_doc_orig"].";".$pathfile1;
      }
   }
   else {
     $pathfile1 = $_REQUEST["luaran_doc_orig"];
   }
   //-------------------------
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['luaran_category'],$_POST['luaran_pmid'],$_POST['luaran_deskripsi'],$_POST['luaran_tanggal'],$_POST['luaran_link'],$pathfile1,$_POST['luaran_verify'],$opr,$_POST['luaran_tm']);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<a href=\"$asal\">"; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
   print "</a>"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_luaran  where luaran_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit Luaran Penelitian</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['luaran_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_pmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_pmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_deskripsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi Luaran</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"luaran_deskripsi\" cols=\"70\">$isi</textarea></td></tr>\n"; 
         
         $opt_luaran=opt_luaran($data['luaran_category']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenis Luaran</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"luaran_category\" value=\"$isi\" >$opt_luaran</select></td></tr>\n"; 
         $isi = $data['luaran_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal </b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('luaran_tanggal', true, 'YYYY/MM/DD','$isi')</script></td></tr>\n"; 
         $isi = $data['luaran_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Link Luaran</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_link\" value=\"$isi\" size=\"50\"></td></tr>\n"; 
         $isi = $data['luaran_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Document</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">\n"; 
          if($isi == "") {
             print "-- No file Document --<br>";
         }
         else {
             print "<input type=\"hidden\" name=\"luaran_doc_orig\" value=\"$isi\" size=\"30\"> \n";
             $a=explode (";", $isi);
             //print "<table border=0 width=\"100%\"><tr>";
             $i=0;
             foreach ($a as $nilai) {
                 $i++;
                 //print "$i. $nilai<br>";
                 print "$i.<a href=\"$nilai\"><img src=\"images/attachment-icon.png\" width=\"25\"></a> $nilai<br>";
             }
             print "<input type=\"radio\" name=\"doc_attach\" value=\"add\" Checked >Tambah&nbsp;\n";
             print "<input type=\"radio\" name=\"doc_attach\" value=\"change\"  >Ganti&nbsp;\n";
         } 
 
         print "<input type=\"FILE\" name=\"luaran_doc\" value=\"$isi\" ><font face=\"arial\" size=2>not more than 20MB</font></td></tr>\n"; 
         $isi = $data['luaran_verify']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Verifikasi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_verify\" value=\"$isi\" ";
         if($type_user != "admin") {
            print " READONLY ";
         }
         print "></td></tr>\n"; 
         $isi = $data['luaran_opr']; 
         $asal = $_REQUEST['asal']; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']."&ppmid=".$_REQUEST['ppmid']; 
      print "<a href=\"$asal\">"; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\"  >\n";
      print "</a>"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_luaran  where luaran_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['luaran_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_pmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_pmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_pmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_deskripsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_deskripsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_deskripsi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_tanggal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_tanggal\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_link</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_link\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_doc</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_doc\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_verify']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_verify</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_verify\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['luaran_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"> \n"; 
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM ppm_luaran   where luaran_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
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
   $cmd_sql ="SELECT * FROM ppm_luaran   WHERE luaran_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['luaran_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_pmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_pmid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_pmid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_deskripsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_deskripsi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_deskripsi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_tanggal</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_tanggal\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_link</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_link\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_doc</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_doc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_verify']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_verify</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_verify\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['luaran_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>luaran_tm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"luaran_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }   
//-------- Download in PDF Format -------------------------- 
if($proc == "pdf") { 
    /** Error reporting */
  $hsl_list=download_pdf($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
 }   
//-------- PDF Format View-------------------------- 
if($proc == "pdf_view") { 
    /** Error reporting */
  $hsl_list=pdf_view($conn,$_REQUEST['id']); 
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
->setCellValue($B,"ppm_luaran")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm_luaran"); 
 $nm_file="table_ppm_luaran.xlsx"; 
  $cmd_sql = "SELECT * from ppm_luaran  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($_REQUEST['filter'] != "") { 
    $cmd_count = " WHERE luaran_pmid ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if ($_REQUEST['kyw'] != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE luaran_deskripsi LIKE '%$_REQUEST[kyw]%'  OR luaran_doc LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (luaran_deskripsi LIKE '%$_REQUEST[kyw]%'  OR luaran_doc LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_pmid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_deskripsi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_tanggal");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_link");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_doc");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_verify");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","luaran_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_pmid]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_deskripsi]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_tanggal]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_link]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_doc]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_verify]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_opr]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[luaran_tm]");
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
  $cmd_sql = "SELECT DISTINCT(luaran_pmid) FROM ppm_luaran  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[luaran_pmid]\" ";  
        if ($clientid == "$data[luaran_pmid]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[luaran_pmid]</option>\n";  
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
  $asal=$_REQUEST['asal'];
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm_luaran  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE luaran_pmid ='$filter'\n"; 
    $flag_first++; 
 }  

 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE luaran_deskripsi LIKE '%$kyw%'  OR luaran_doc LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (luaran_deskripsi LIKE '%$kyw%'  OR luaran_doc LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm_luaran ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Luaran Penelitian/Pengabdian</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
   if($type_user == "admin") {
      // List filtered 
      print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
      print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
      $opt = opt_clientid($conn,$filter); 
      print "<select name=\"filter\">$opt</select>\n ";  
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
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
   print "<input type=\"hidden\" name=\"filter\" value=\"$filter\">  \n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$kyw\">\n"; 
   print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
   print "<input type=\"submit\" name=\"qry\" value=\"<\">\n"; 
   print "</form>\n";  
   print "</td><td valign=\"top\">\n";  
   $start = $AWAL+1;   
   print "<font face=\"arial\">$start - $sampai from $max </arial>";  
   print "</td><td>"; 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">";  
   print "<input type=\"hidden\" name=\"awal\" value=\"$next\">  \n";   
   print "<input type=\"hidden\" name=\"filter\" value=\"$filter\">  \n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$kyw\">\n"; 
   print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">luaran_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Penelitian ID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Jenis</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tanggal</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Link Luaran</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Document</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Verify</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tm</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_pmid]</font></td> \n"; 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_category]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_deskripsi]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_tanggal]</font></td> \n";  
     print "<td valign=\"top\">";
     if($data['luaran_link'] != "") {
         print "<font size=2 face=\"arial\" ><a href=\"$data[luaran_link]\">Link Luaran</a></font></td> \n";
     } 
     else {
          print "<font size=2 face=\"arial\" color=\"red\">Tidak ada</font></td> \n";
     } 
     print "<td valign=\"top\"><font size=2 face=\"arial\" > \n";  
     if($data['luaran_doc'] != "") 
     { 
       $a=explode (";", $data['luaran_doc']);
       print "<table border=0 width=\"100%\"><tr>";
       foreach ($a as $nilai) {
        // ambil extension file
        $nf = explode(".", $nilai);
        $akhir = count($nf);
        $extfile=$nf[$akhir-1];        
        switch ($extfile) {
           case "gif":
           case "png":
           case "jpeg":
           case "jpg": print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/icon-image-128.png\" width=32><br>$extfile</a></font></td>";
                       break;
           case "mp3": print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/icon_mp3-128.png\" width=32><br>$extfile</a></font></td>";
                       break;
                       
           case "pdf":
                       print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/icon_pdf2.png\" width=32><br>$extfile</a></font></td>";
                       break;
           case "xlsx":
           case "xls":
                       print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/excel_2007_color.png\" width=32><br>$extfile</a></font></td>";
                       break;
           case "docx":
           case "doc":
                       print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/icon_word_2.png\" width=32><br>$extfile</a></font></td>";
                       break;
           default :
                       print "<td><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\"><img src=\"images/attachment-icon.png\" width=32><br>$extfile</a></font></td>";
        }        
     }
     print "</tr></table>\n";
     } else {
        print "--no file--";
     }
     print "</font></td> ";
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_verify]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_opr]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[luaran_tm]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"luaran.php?id=$data[luaran_id]&proc=edit&asal=$asal&awal=$AWAL\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('luaran.php?id=$data[luaran_id]&proc=viewdetail&asal=luaran.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         //print "&nbsp;&nbsp;<a href=\"javascript:editWindow('luaran.php?id=$data[luaran_id]&proc=delete&asal=luaran.php&awal=$AWAL')\">";  
         //print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        print "&nbsp;&nbsp;<a href=\"luaran.php?id=$data[luaran_id]&proc=pdf_view&asal=luaran.php&awal=$AWAL\">"; 
        print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"10\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$luaran_category,$luaran_pmid,$luaran_deskripsi,$luaran_tanggal,$luaran_link,$luaran_doc,$luaran_verify,$luaran_opr,$luaran_tm)  { 
$cmd_sql ="INSERT INTO ppm_luaran ( luaran_pmid,luaran_deskripsi,luaran_tanggal,luaran_link,luaran_doc,luaran_opr,luaran_category) VALUE ('$luaran_pmid','$luaran_deskripsi','$luaran_tanggal','$luaran_link','$luaran_doc','$luaran_opr','$luaran_category') "; 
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
function   edit_data ($conn,$luaran_category,$luaran_pmid,$luaran_deskripsi,$luaran_tanggal,$luaran_link,$luaran_doc,$luaran_verify,$luaran_opr,$luaran_tm) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE ppm_luaran set luaran_category='$luaran_category', luaran_pmid='$luaran_pmid',luaran_deskripsi='$luaran_deskripsi',luaran_tanggal='$luaran_tanggal',luaran_link='$luaran_link',luaran_doc='$luaran_doc',luaran_verify='$luaran_verify',luaran_opr='$luaran_opr' where luaran_id= '$id'";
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
  $cmd_sql = "SELECT * from ppm_luaran  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE luaran_pmid ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE luaran_deskripsi LIKE '%$kyw%'  OR luaran_doc LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (luaran_deskripsi LIKE '%$kyw%'  OR luaran_doc LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[luaran_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_pmid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_deskripsi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_tanggal]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_link]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_doc]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_verify]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[luaran_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_luaran.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm_luaran",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_pmid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_deskripsi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_tanggal",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_link",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_doc",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_verify",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"luaran_tm",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm_luaran  WHERE luaran_id ='$id' ";
  $hasil = $conn->query($cmd_sql); 
  $pdf-> SetXY($xawal,$yawaldoc);
  $pdf->Cell(0,1,"Kepada :",0,1,"L"); 
  $pdf-> SetXY($xawal,$yawaldoc+4);
  $pdf->Cell(0,1,"Yth. Judul Surat",0,1,"L"); 
  $pdf-> SetXY($xawal,$yawaldoc+8);
  $pdf->Cell(0,1,"",0,1,"L"); 
  $pdf->Image('../invoice-logo.jpg',$xawal+145,$yawaldoc-5,10,10);
  $pdf-> SetXY($xawal+140,$yawaldoc+7);
  $pdf->Cell(0,1,"Nama Perusahaan",0,1,"L"); 
  $pdf-> SetXY($xawal+140,$yawaldoc+10);
  $pdf->Cell(0,1,"Alamat Perusahaan",0,1,"L"); 
  $pdf->SetFont('Arial','','15');
  $pdf-> SetXY($xawal,$yawaldoc);
  $pdf->Cell(0,1,"KOP SURAT",0,1,"C"); 
  $pdf->SetFont('Arial','',$fontsize);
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
       $pdf->Cell(0,1,"luaran_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_id]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_pmid",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_pmid]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_deskripsi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_deskripsi]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_tanggal",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_tanggal]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_link",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_link]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_doc",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_doc]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_verify",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_verify]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_opr]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"luaran_tm",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[luaran_tm]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_luaran.pdf","D");
//-------------------------------------------
}   

?>
