<?php 
//--------------------------------------------------------
//  Program File Name:admin_company.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  With Session:  
//  With Search capabilities on:  company_address,company_city 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//  Date :2015-Nov-17 
//  Version :1.20
//  Date :rgunawan@yahoo.com 
//--------------------------------------------------------
include "config/db_function.php";
$proc = $_REQUEST['proc'] ?? '';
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
$conn=db_function();

if($proc == "") { 
//List Table info_company 
   print "<td><a href=\"javascript:editWindow('admin_company.php?proc=add&asal=admin_company.php')\">"; 
   print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>";  
   print "&nbsp;<a href=\"admin_menu.php\"><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";    
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=excel&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/excel_2007_color.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=pdf&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/iconpdf.png\" width=\"45\"></a> </font> ";  
   print " </td>";  
  $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
  print "$hsl_list"; 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         print "<tr><td><font face=\"arial\" size=2 ><b>company_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_logo</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_logo\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_address</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_address\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_city</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_city\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_zip</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_zip\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_phone</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_phone\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_fax</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_fax\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_taxnum</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_taxnum\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_email\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_website</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_website\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_status\" value=\"$isi\" ></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
      print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
      $asal = $_REQUEST['asal'] ?? '';
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "Saving ....<br>\n"; 
   add_data ($conn,$_POST['company_id'],$_POST['company_name'],$_POST['company_logo'],$_POST['company_address'],$_POST['company_city'],$_POST['company_zip'],$_POST['company_phone'],$_POST['company_fax'],$_POST['company_taxnum'],$_POST['company_email'],$_POST['company_website'],$_POST['company_opr'],$_POST['company_tm'],$_POST['company_status'])   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['company_id'],$_POST['company_name'],$_POST['company_logo'],$_POST['company_address'],$_POST['company_city'],$_POST['company_zip'],$_POST['company_phone'],$_POST['company_fax'],$_POST['company_taxnum'],$_POST['company_email'],$_POST['company_website'],$_POST['company_opr'],$_POST['company_tm'],$_POST['company_status']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from info_company  where company_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['company_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_logo']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_logo</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_logo\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_address</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_address\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_city</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_city\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_zip</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_zip\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_phone</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_phone\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_fax</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_fax\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_taxnum']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_taxnum</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_taxnum\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_email\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_website']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_website</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_website\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from info_company  where company_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['company_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_logo']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_logo</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_logo\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_address</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_address\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_city</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_city\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_zip</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_zip\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_phone</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_phone\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_fax</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_fax\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_taxnum']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_taxnum</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_taxnum\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_email\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_website']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_website</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_website\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['company_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_status\" value=\"$isi\" ></td></tr>\n"; 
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
   print "DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM info_company   where company_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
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
   $cmd_sql ="SELECT * FROM info_company   WHERE company_id= '$id'";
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
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['company_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_logo']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_logo</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_logo\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_address']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_address</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_address\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_city']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_city</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_city\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_zip']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_zip</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_zip\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_phone']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_phone</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_phone\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_fax']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_fax</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_fax\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_taxnum']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_taxnum</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_taxnum\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_email\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_website']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_website</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_website\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['company_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>company_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"company_status\" value=\"$isi\" readonly></td></tr>\n"; 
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
->setCellValue($B,"info_company")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("info_company"); 
 $nm_file="table_info_company.xlsx"; 
  $cmd_sql = "SELECT * from info_company  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE company_name ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE company_address LIKE '%$_REQUEST[kyw]%'  OR company_city LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (company_address LIKE '%$_REQUEST[kyw]%'  OR company_city LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_logo");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_address");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_city");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_zip");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_phone");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_fax");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_taxnum");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_email");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_website");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
    $CELL = "N"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("N")->setAutoSize(true); 
    $CELL = "O"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","company_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("O")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc())  
   {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_name]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_logo]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_address]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_city]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_zip]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_phone]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_fax]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_taxnum]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_email]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_website]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_opr]");
       $CELL = "N"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_tm]");
       $CELL = "O"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[company_status]");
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


  $cmd_sql = "SELECT DISTINCT(company_name) FROM info_company  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[company_name]\" ";  
        if ($clientid == "$data[company_name]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[company_name]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $cmd_sql = "SELECT * from info_company  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE company_name ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE company_address LIKE '%$kyw%'  OR company_city LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (company_address LIKE '%$kyw%'  OR company_city LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from info_company ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><br><font size=4><b>Informasi About Universitas</b></font><br> \n"; 
  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">company_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama Universitas</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Logo</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Alamat</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">company_city</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">company_zip</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Telephone/Fax</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Fax</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">NPWP</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Email</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Website</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tm</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" ><img src=\"images/$data[company_logo]\" width=\"50\"></font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_address]<br>$data[company_city]<br>$data[company_zip]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_city]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_zip]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >Phone : $data[company_phone]<br>Fax: $data[company_fax]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_fax]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_taxnum]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_email]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_website]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_opr]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_tm]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[company_status]</font></td> \n";  
     print "<td>&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_company.php?id=$data[company_id]&proc=edit&asal=admin_company.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_company.php?id=$data[company_id]&proc=viewdetail&asal=admin_company.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >View</font></a> ";  
     //print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_company.php?id=$data[company_id]&proc=delete&asal=admin_company.php&awal=$AWAL')\">";  
     //print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$company_id,$company_name,$company_logo,$company_address,$company_city,$company_zip,$company_phone,$company_fax,$company_taxnum,$company_email,$company_website,$company_opr,$company_tm,$company_status)  { 
$cmd_sql ="INSERT INTO info_company ( company_id,company_name,company_logo,company_address,company_city,company_zip,company_phone,company_fax,company_taxnum,company_email,company_website,company_opr,company_tm,company_status) VALUE ('$company_id','$company_name','$company_logo','$company_address','$company_city','$company_zip','$company_phone','$company_fax','$company_taxnum','$company_email','$company_website','$company_opr','$company_tm','$company_status') "; 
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
function   edit_data ($conn,$company_id,$company_name,$company_logo,$company_address,$company_city,$company_zip,$company_phone,$company_fax,$company_taxnum,$company_email,$company_website,$company_opr,$company_tm,$company_status) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE info_company set company_id='$company_id',company_name='$company_name',company_logo='$company_logo',company_address='$company_address',company_city='$company_city',company_zip='$company_zip',company_phone='$company_phone',company_fax='$company_fax',company_taxnum='$company_taxnum',company_email='$company_email',company_website='$company_website',company_opr='$company_opr',company_tm='$company_tm',company_status='$company_status' where company_id= '$id'";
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
  $cmd_sql = "SELECT * from info_company  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE company_name ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE company_address LIKE '%$kyw%'  OR company_city LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (company_address LIKE '%$kyw%'  OR company_city LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[company_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_logo]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_address]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_city]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_zip]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_phone]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_fax]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_taxnum]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_email]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_website]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[company_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_info_company.pdf","D");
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
  $pdf->Cell(0,1,"List of info_company",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_logo",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_address",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_city",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_zip",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_phone",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_fax",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_taxnum",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_email",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_website",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"company_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   

?>
