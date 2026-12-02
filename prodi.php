<?php 
//--------------------------------------------------------
//  Program File Name:prodi.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  With Session:  YES
//  With Search capabilities on:  prodi_name,prodi_notes 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//  Date :2016-Feb-16 
//  Version :1.20
//  Date :rgunawan@yahoo.com 
//--------------------------------------------------------
session_start();
if(!isset($_SESSION['str_user_id']))
{
   print "<center><br><hr width=\"80%\"><br> <img src=\"images/Icon_fail.png\">";
   print "<br><hr width=\"80%\"><br>You are not authorized, Please login first<br>\n";
   print "<a href=\"index.php\" target=\"_parent\">Back Login</a><hr width=\"80%\"></center>\n";
   exit;
}
$_REQUEST += [
  'proc' => '',
  'filter' => '',
  'kyw' => '',
  'awal' => '',
  'id' => '',
  'asal' => '',
];
$proc = $_REQUEST['proc'] ?? '';
$id = $_REQUEST['id'];
$isi = "";
$userid=$_SESSION['str_user_id']; 
require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();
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
//List Table prodi 
   print "<td><a href=\"javascript:editWindow('prodi.php?proc=add&asal=prodi.php')\">";  
   print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>"; 
   print " &nbsp;<a href=\"admin_menu.php\"  ><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=excel&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/excel_2007_color.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=pdf&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/iconpdf.png\" width=\"45\"></a> </font> ";  
   print " </td>";  
  $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
  print "$hsl_list"; 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Tambah Program Studi</b></font><br><br>\n";   
         print "<img src=\"images/office-clipart-business-office-7.jpg\" width=\"100\">";
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>prodi_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_id\" value=\"$isi\" ></td></tr>\n"; 
         $opt_fakultas=opt_fakultas($conn,$id);
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"prodi_fakultas\" >$opt_fakultas</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_desc\" value=\"$isi\" ></td></tr>\n"; 
         $opt_jenjang=opt_jenjang($conn,"");
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenjang</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_jenjang\">$opt_jenjang</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Catatan</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_notes\" value=\"$isi\" ></td></tr>\n"; 
         $opt_dosen = opt_dosen($conn,$id);
         print "<tr><td><font face=\"arial\" size=2 ><b>Ketua</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_ketua\">$opt_dosen</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Sekretaris</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_sekretaris\"  >$opt_dosen</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Format Surat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"prodi_format_surat\" value=\"\$number/---/\$bulan/\$tahun\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kop Surat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"FILE\" name=\"prodi_kop_surat\"  ></td></tr>\n";
      print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
      print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
$asal = $_REQUEST['asal'] ?? '';
print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $ufile_name = $_FILES["prodi_kop_surat"]["name"];  
   if ($ufile_name != "") {
       $aa=explode(".",$ufile_name);
       $timetag= date("Ymdhis");
       $ufile_name = $aa[0].$timetag.".".$aa[1];
       $pathfile = "logo/$ufile_name";
       move_uploaded_file($_FILES["prodi_kop_surat"]["tmp_name"],$pathfile);
       print "<center><br>Upload Nama File:  $pathfile</font><br>\n";
   }
   add_data ($conn,$_POST['prodi_id'],$_POST['prodi_fakultas'],$_POST['prodi_name'],$_POST['prodi_desc'],$_POST['prodi_jenjang'],$_POST['prodi_ketua'],$_POST['prodi_sekretaris'],$_POST['prodi_format_surat'],$pathfile,$_POST['prodi_notes'],$_POST['prodi_tm'],$userid,"Active")   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $ufile_name = $_FILES["prodi_kop_surat2"]["name"];  
   if ($ufile_name != "") {
           $aa=explode(".",$ufile_name);
           $timetag= date("Ymdhis");
           $ufile_name = $aa[0].$timetag.".".$aa[1];
           $pathfile = "logo/$ufile_name";
           move_uploaded_file($_FILES["prodi_kop_surat2"]["tmp_name"],$pathfile);
           print "<center><br>Nama File:  $pathfile</font><br>\n";
   }
   else {
      $pathfile = $_POST['prodi_kop_surat'];
   } 
   edit_data ($conn,$_POST['prodi_id'],$_POST['prodi_fakultas'],$_POST['prodi_name'],$_POST['prodi_desc'],$_POST['prodi_jenjang'],$_POST['prodi_ketua'],$_POST['prodi_sekretaris'],$_POST['prodi_format_surat'],$pathfile,$_POST['prodi_notes'],$_POST['prodi_tm'],$userid,$_POST['prodi_status']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from stru_prodi  where prodi_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit prodi Profile </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['prodi_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_id\" value=\"$isi\" READONLY></td></tr>\n"; 
         $opt_fakultas=opt_fakultas($conn,$data['prodi_fakultas']); 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_fakultas</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_fakultas\">$opt_fakultas</select></td></tr>\n"; 
 $isi = $data['prodi_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_desc\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_notes']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_notes</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_notes\" value=\"$isi\" ></td></tr>\n"; 
         $opt_jenjang=opt_jenjang($conn,$data['prodi_jenjang']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jenjang</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_jenjang\">$opt_jenjang</select></td></tr>\n"; 
         $opt_dosen = opt_dosen($conn,$data['prodi_ketua']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Ketua</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_ketua\">$opt_dosen</select></td></tr>\n"; 
         $opt_dosen = opt_dosen($conn,$data['prodi_sekretaris']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Sekretaris</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"prodi_sekretaris\"  >$opt_dosen</select></td></tr>\n";
         print "<tr><td><font face=\"arial\" size=2 ><b>Format Surat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"prodi_format_surat\" value=\"$data[prodi_format_surat]\" ></td></tr>\n"; 
         $isi = $data['prodi_kop_surat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kop Surat</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_kop_surat\" value=\"$isi\" ><input type=\"FILE\" name=\"prodi_kop_surat2\"   ></td></tr>\n";
         $isi = $data['prodi_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>prodi_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['prodi_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from stru_prodi  where prodi_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br>\n";
         print "<img src=\"images/Warning.png\" width=\"50\">";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['prodi_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prodi id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_fakultas']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_fakultas\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_desc\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_notes']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Catatan</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_notes\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['prodi_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center><br>";
   print "DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM stru_prodi   where prodi_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK. This item permanently DELETED.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\"> <br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/delete_error.png\" width=\"100\"> <br>";
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM stru_prodi   WHERE prodi_id= '$id'";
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
         print "<center><font size=4 face=\"arial\"><b> View Detail Program Studi</b></font><br><br>\n";  
         print "<img src=\"images/office-clipart-business-office-7.jpg\" width=\"100\">"; 
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['prodi_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ID</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_fakultas']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_fakultas\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_desc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_notes']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Catatan</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_notes\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>prodi_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['prodi_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"prodi_status\" value=\"$isi\" readonly></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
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
->setCellValue($B,"prodi")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("prodi"); 
 $nm_file="table_prodi.xlsx"; 
  $cmd_sql = "SELECT * from stru_prodi  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE prodi_fakultas ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE prodi_name LIKE '%$_REQUEST[kyw]%'  OR prodi_notes LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (prodi_name LIKE '%$_REQUEST[kyw]%'  OR prodi_notes LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_fakultas");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_desc");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_notes");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","prodi_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc())  
   {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_fakultas]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_name]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_desc]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_notes]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_tm]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_opr]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[prodi_status]");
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
 
  $cmd_sql = "SELECT DISTINCT(prodi_fakultas) FROM stru_prodi  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[prodi_fakultas]\" ";  
        if ($clientid == "$data[prodi_fakultas]") {   
            $opt .= "SELECTED " ;  
        } 
        $fakultas = fakultas_name_dari_prodi($conn,$data['prodi_fakultas']);
        $opt .= " >$fakultas</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $cmd_count = "";
  $cmd_sql = "SELECT * from stru_prodi  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE prodi_fakultas ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE prodi_name LIKE '%$kyw%'  OR prodi_notes LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (prodi_name LIKE '%$kyw%'  OR prodi_notes LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from stru_prodi ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Daftar Program Studi</b></font><br> \n"; 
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
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Fakultas</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Program Studi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Jenjang</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ketua</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Sekretaris</font></td>";
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Notes</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Format Nomor Surat</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kop Surat</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_id]</font></td> \n"; 
     $fak=fakultas_name_dari_prodi($conn,$data['prodi_fakultas']) ;
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$fak</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_desc]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_jenjang]</font></td> \n";  
     $ketua=dosen_name($conn,$data['prodi_ketua']); 
     $sekretaris=dosen_name($conn,$data['prodi_sekretaris']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$ketua</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$sekretaris</font></td> \n"; 
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data['prodi_notes']</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_format_surat]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >";
     if($data['prodi_kop_surat'] != "") {
       print "<img src=\"$data[prodi_kop_surat]\" width=\"100\">  \n";
     } 
     else {
        
     }
     print "</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[prodi_status]</font></td> \n";  
     print "<td>&nbsp;&nbsp;<a href=\"javascript:editWindow('prodi.php?id=$data[prodi_id]&proc=edit&asal=prodi.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('prodi.php?id=$data[prodi_id]&proc=viewdetail&asal=prodi.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >View</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('prodi.php?id=$data[prodi_id]&proc=delete&asal=prodi.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$prodi_id,$prodi_fakultas,$prodi_name,$prodi_desc,$prodi_jenjang,$prodi_ketua,$prodi_sekretaris,$prodi_format_surat,$prodi_kop_surat,$prodi_notes,$prodi_tm,$prodi_opr,$prodi_status)  { 
$cmd_sql ="INSERT INTO stru_prodi ( prodi_fakultas,prodi_name,prodi_desc,prodi_jenjang,prodi_ketua,prodi_sekretaris,prodi_format_surat,prodi_kop_surat,prodi_notes,prodi_opr,prodi_status) VALUE ('$prodi_fakultas','$prodi_name','$prodi_desc','$prodi_jenjang','$prodi_ketua','$prodi_sekretaris','$prodi_format_surat','$prodi_kop_surat','$prodi_notes','$prodi_opr','$prodi_status') "; 
   //print "$cmd_sql"; 
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "Save OK.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\"> <br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/delete_error.png\" width=\"100\"> <br>";
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$prodi_id,$prodi_fakultas,$prodi_name,$prodi_desc,$prodi_jenjang,$prodi_ketua,$prodi_sekretaris,$prodi_format_surat,$prodi_kop_surat,$prodi_notes,$prodi_tm,$prodi_opr,$prodi_status) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE stru_prodi set prodi_id='$prodi_id',prodi_fakultas='$prodi_fakultas',prodi_name='$prodi_name',prodi_desc='$prodi_desc',prodi_jenjang='$prodi_jenjang',prodi_ketua='$prodi_ketua',prodi_sekretaris='$prodi_sekretaris',prodi_format_surat='$prodi_format_surat',prodi_kop_surat='$prodi_kop_surat',prodi_notes='$prodi_notes',prodi_opr='$prodi_opr',prodi_status='$prodi_status' where prodi_id= '$id'";
   //print "$cmd_sql";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\"> <br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/delete_error.png\" width=\"100\"> <br>";
   } 
 }    
//-------------------------------------------
//  FUNCTION PDF FORMAT
//-------------------------------------------
function download_pdf($conn,$filter,$kyw,$AWAL,$JUM) {
    $cmd_count = "";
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
  $cmd_sql = "SELECT * from stru_prodi  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE prodi_fakultas ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE prodi_name LIKE '%$kyw%'  OR prodi_notes LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (prodi_name LIKE '%$kyw%'  OR prodi_notes LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[prodi_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_fakultas]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_desc]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_notes]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[prodi_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_prodi.pdf","D");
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
  $pdf->Cell(0,1,"List of prodi",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_fakultas",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_desc",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_notes",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"prodi_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   

?>
