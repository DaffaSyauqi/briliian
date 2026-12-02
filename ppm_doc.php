<?php 
//--------------------------------------------------------
//  Program File Name:ppm_doc.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  doc_pmid,doc_link 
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
$module_name= "ppm_doc.php";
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
$proj = $_REQUEST['proj'] ?? '';
$ppmid = $_REQUEST['ppmid'] ?? '';
$opr=$_SESSION['str_user_id'];
$type_user=$_SESSION['type_user'];
$asal = $_REQUEST['asal'] ?? '';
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
//List Table ppm_doc 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"ppm_doc.php\" method=\"POST\" target=\"_new\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm_doc.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"$asal\" method=\"POST\"  >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm_doc.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm_doc.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>"; 
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add Document</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $cat=$_REQUEST['cat'];
         $optppm = opt_ppmid($conn,$ppmid);
         if($cat != "") {
           $opt_cat=opt_laporan($cat);
         } else {
           $opt_cat=opt_laporan("SK");
         }
         print "<tr><td><font face=\"arial\" size=2 ><b>Katagori Dokumen</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"doc_category\"> $opt_cat</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppm ID</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"doc_pmid\" value=\"$isi\" >$optppm</select></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea name=\"doc_deskripsi\" cols=\"50\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal</b></font></td><td bgcolor=\"#ffffc6\"> \n"; 
         print "<script>DateInput('doc_tanggal', true, 'YYYY/MM/DD')</script></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Link Document</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_link\" value=\"$isi\" size=\"50\"></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Document</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"FILE\" name=\"doc_doc\" value=\"$isi\" ></td></tr>\n"; 
      
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal'] ?? '';
         print "&nbsp;<a href=\"$asal\"><input type=\"button\" name=proc1 value=\"Close\"></a>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
    //--------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["doc_doc"]["name"];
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
      move_uploaded_file($_FILES["doc_doc"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
   } 
   //-----------------
   add_data ($conn,$_POST['doc_id'],$_POST['doc_category'],$_POST['doc_pmid'],$_POST['doc_deskripsi'],$_POST['doc_tanggal'],$_POST['doc_link'],$pathfile1,$_POST['doc_verify'],$opr,$_POST['doc_tm'])   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><a href=\"$asal\"><input type=\"button\" name=proc1 value=\"Close\"></a>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   //-------------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["doc_doc"]["name"];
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
      move_uploaded_file($_FILES["doc_doc"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
      if($_REQUEST["doc_attach"] == "add") {
          $pathfile1=$_REQUEST["doc_doc_orig"].";".$pathfile1;
      }
   }
   else {
     $pathfile1 = $_REQUEST["doc_doc_orig"];
   }
   //-------------------------
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['doc_id'],$_POST['doc_category'],$_POST['doc_pmid'],$_POST['doc_deskripsi'],$_POST['doc_tanggal'],$_POST['doc_link'],$pathfile1,$_POST['doc_verify'],$opr,$_POST['doc_tm']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<a href=\"$asal\">";
   print "<br><input type=\"button\" name=proc1 value=\"Close\" >\n";
   print "</a>"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_doc  where doc_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit Document</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['doc_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>doc_id</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Katagori Dokumen</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_category\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['doc_pmid']; 
         $optppm = opt_ppmid($conn,$isi);
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppm ID</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><select name=\"doc_pmid\" value=\"$isi\" >$optppm</select></td></tr>\n"; 
         $isi = $data['doc_deskripsi']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"doc_deskripsi\" cols=\"50\" rows=\"3\"> $isi </textarea></td></tr>\n"; 
         $isi = $data['doc_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Tanggal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><script>DateInput('doc_tanggal', true, 'YYYY/MM/DD','$isi')</script></td></tr>\n";  
         $isi = $data['doc_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Link</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_link\" value=\"$isi\" size=\"50\"></td></tr>\n"; 
         $isi = $data['doc_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Document</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">\n"; 
         //------------------
          if($isi == "") {
             print "-- No file Document --<br>";
         }
         else {
             print "<input type=\"hidden\" name=\"doc_doc_orig\" value=\"$isi\" size=\"30\"> \n";
             $a=explode (";", $isi);
             //print "<table border=0 width=\"100%\"><tr>";
             $i=0;
             foreach ($a as $nilai) {
                 $i++;
                 //print "$i. $nilai<br>";
                 print "$i.<a href=\"$nilai\"><img src=\"images/attachment-icon.png\" width=\"25\"></a><font size=\"2\"> $nilai</font><br>";
             }
             print "<input type=\"radio\" name=\"doc_attach\" value=\"add\" Checked >Tambah&nbsp;\n";
             print "<input type=\"radio\" name=\"doc_attach\" value=\"change\"  >Ganti&nbsp;\n";
         } 
 
         print "<input type=\"FILE\" name=\"doc_doc\" value=\"$isi\" ><font face=\"arial\" size=2>not more than 20MB</font></td></tr>\n";
         //-----------------
         $isi = $data['doc_verify']; 
         print "<input type=\"hidden\" name=\"doc_verify\" value=\"$isi\" READONLY>\n"; 
         $isi = $data['doc_opr']; 

         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$_REQUEST[asal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<a href=\"$asal\">";
      print "<input type=\"button\" name=proc1 value=\"Cancel\" >\n";
      print "</a>"; 
      print "</td></tr>\n"; 
      print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm_doc  where doc_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['doc_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_category</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_category\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_pmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_pmid</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_pmid\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_deskripsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_deskripsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_deskripsi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_tanggal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_tanggal\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_link</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_link\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_doc</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_doc\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_verify']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_verify</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_verify\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['doc_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_tm</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_tm\" value=\"$isi\" ></td></tr>\n"; 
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
   $cmd_sql ="DELETE FROM ppm_doc   where doc_id= '$id'";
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
   $cmd_sql ="SELECT * FROM ppm_doc   WHERE doc_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['doc_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_category']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_category</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_category\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_pmid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_pmid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_pmid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_deskripsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_deskripsi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_deskripsi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_tanggal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_tanggal</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_tanggal\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_link']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_link</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_link\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_doc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_doc</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_doc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_verify']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_verify</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_verify\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['doc_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>doc_tm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"doc_tm\" value=\"$isi\" readonly></td></tr>\n"; 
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
->setCellValue($B,"ppm_doc")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm_doc"); 
 $nm_file="table_ppm_doc.xlsx"; 
  $cmd_sql = "SELECT * from ppm_doc  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE doc_category ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE doc_pmid LIKE '%$_REQUEST[kyw]%'  OR doc_link LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (doc_pmid LIKE '%$_REQUEST[kyw]%'  OR doc_link LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_category");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_pmid");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_deskripsi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_tanggal");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_link");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_doc");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_verify");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","doc_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_category]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_pmid]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_deskripsi]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_tanggal]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_link]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_doc]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_verify]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_opr]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[doc_tm]");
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
  $cmd_sql = "SELECT DISTINCT(doc_category) FROM ppm_doc  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[doc_category]\" ";  
        if ($clientid == "$data[doc_category]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[doc_category]</option>\n";  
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
  $cmd_sql = "SELECT * from ppm_doc  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE doc_category ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE doc_pmid LIKE '%$kyw%'  OR doc_link LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (doc_pmid LIKE '%$kyw%'  OR doc_link LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm_doc ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Document PPM</b></font><br> \n"; 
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
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">doc_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Katagori</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">PPMID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tanggal</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Link</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Dokumen</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Verikasi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">TM</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_category]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_pmid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_deskripsi]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_tanggal]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" ><a href=\"$data[doc_link]\">Tautan</a></font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >  \n"; 
      if($data['doc_doc'] != "") 
     { 
       $a=explode (";", $data['doc_doc']);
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_verify]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_opr]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_tm]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('ppm_doc.php?id=$data[doc_id]&proc=edit&asal=ppm_doc.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_doc.php?id=$data[doc_id]&proc=viewdetail&asal=ppm_doc.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_doc.php?id=$data[doc_id]&proc=delete&asal=ppm_doc.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        print "&nbsp;&nbsp;<a href=\"ppm_doc.php?id=$data[doc_id]&proc=pdf_view&asal=ppm_doc.php&awal=$AWAL\">"; 
        print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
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
function add_data ($conn,$doc_id,$doc_category,$doc_pmid,$doc_deskripsi,$doc_tanggal,$doc_link,$doc_doc,$doc_verify,$doc_opr,$doc_tm)  { 
$cmd_sql ="INSERT INTO ppm_doc ( doc_category,doc_pmid,doc_deskripsi,doc_tanggal,doc_link,doc_doc,doc_opr) VALUE ('$doc_category','$doc_pmid','$doc_deskripsi','$doc_tanggal','$doc_link','$doc_doc','$doc_opr') "; 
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
function   edit_data ($conn,$doc_id,$doc_category,$doc_pmid,$doc_deskripsi,$doc_tanggal,$doc_link,$doc_doc,$doc_verify,$doc_opr,$doc_tm) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE ppm_doc set doc_category='$doc_category',doc_pmid='$doc_pmid',doc_deskripsi='$doc_deskripsi',doc_tanggal='$doc_tanggal',doc_link='$doc_link',doc_doc='$doc_doc',doc_verify='$doc_verify',doc_opr='$doc_opr' where doc_id= '$id'";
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
  $cmd_sql = "SELECT * from ppm_doc  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE doc_category ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE doc_pmid LIKE '%$kyw%'  OR doc_link LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (doc_pmid LIKE '%$kyw%'  OR doc_link LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[doc_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_category]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_pmid]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_deskripsi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_tanggal]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_link]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_doc]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_verify]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[doc_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_doc.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm_doc",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_category",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_pmid",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_deskripsi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_tanggal",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_link",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_doc",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_verify",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"doc_tm",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm_doc  WHERE doc_id ='$id' ";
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
       $pdf->Cell(0,1,"doc_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_id]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_category",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_category]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_pmid",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_pmid]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_deskripsi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_deskripsi]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_tanggal",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_tanggal]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_link",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_link]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_doc",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_doc]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_verify",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_verify]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_opr]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"doc_tm",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[doc_tm]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm_doc.pdf","D");
//-------------------------------------------
}   

?>
