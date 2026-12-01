<?php 
//--------------------------------------------------------
//  Program File Name:fakultas.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  With Session:  YES
//  With Search capabilities on:  fakultas_desc,fakultas_tm 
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
$proc = $_REQUEST['proc']; 
$userid= $_SESSION['str_user_id'];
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
if ($_REQUEST['awal'] == "") { 
   $AWAL=0; 
} 
else { 
   $AWAL = $_REQUEST['awal']; 
} 
 

if($proc == "") { 
//List Table fakultas 
   print "<td><a href=\"javascript:editWindow('fakultas.php?proc=add&asal=fakultas.php')\">";  
   print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>"; 
   print "&nbsp;<a href=\"admin_menu.php\" ><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";  
   print " </td>";  
  $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
  print "$hsl_list"; 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Tambah Fakultas Baru</b></font><br>\n"; 
         print "<img src=\"images/icon-circle-campus.png\" width=\"50\"><br>";          
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         print "<tr><td><font face=\"arial\" size=2 ><b>Universitas Code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_uni_id\" value=\"USBYPKP\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_desc\" value=\"$isi\" ></td></tr>\n"; 
         $opt_dekan = opt_dosen($conn,$data['fakultas_dekan']);
         $opt_wadekan = opt_dosen($conn,$data['fakultas_wadekan']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Dekan</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"fakultas_dekan\" >$opt_dekan</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Wakil Dekan</b></font></td><td bgcolor=\"#ffffc6\"><Select name=\"fakultas_wadekan\"  >$opt_wadekan</select></td></tr>\n";
         print "<tr><td><font face=\"arial\" size=2 ><b>Kop Surat</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"FILE\" name=\"fakultas_kop_surat\"  ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_opr\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_status\" value=\"$isi\" ></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
      print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
$asal = $_REQUEST['asal']; 
print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $ufile_name = $_FILES["fakultas_kop_surat"]["name"];  
   if ($ufile_name != "") {
       $aa=explode(".",$ufile_name);
       $timetag= date("Ymdhis");
       $ufile_name = $aa[0].$timetag.".".$aa[1];
       $pathfile = "logo/$ufile_name";
       move_uploaded_file($_FILES["fakultas_kop_surat"]["tmp_name"],$pathfile);
       print "<center><br>Upload Nama File:  $pathfile</font><br>\n";
   }
   add_data ($conn,$_POST['fakultas_uni_id'],$_POST['fakultas_name'],$_POST['fakultas_desc'],$_POST['fakultas_dekan'],$_POST['fakultas_wadekan'],$pathfile,$_POST['fakultas_tm'],$userid,"Active")   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $ufile_name = $_FILES["fakultas_kop_surat2"]["name"];  
   if ($ufile_name != "") {
           $aa=explode(".",$ufile_name);
           $timetag= date("Ymdhis");
           $ufile_name = $aa[0].$timetag.".".$aa[1];
           $pathfile = "logo/$ufile_name";
           move_uploaded_file($_FILES["fakultas_kop_surat2"]["tmp_name"],$pathfile);
           print "<center><br>Nama File:  $pathfile</font><br>\n";
   }
   else {
      $pathfile = $_POST['fakultas_kop_surat'];
   } 
   edit_data ($conn,$_POST['fakultas_id'],$_POST['fakultas_name'],$_POST['fakultas_desc'],$_POST['fakultas_dekan'],$_POST['fakultas_wadekan'],$pathfile,$_POST['fakultas_tm'],$_POST['fakultas_opr'],$_POST['fakultas_status']);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from stru_fakultas  where fakultas_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit Profil Fakultas</b></font><br><br>\n"; 
         print "<img src=\"images/icon-circle-campus.png\" width=\"50\"><br>";     
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['fakultas_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ID</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_id\" value=\"$isi\" READONLY ></td></tr>\n"; 
 $isi = $data['fakultas_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_desc\" value=\"$isi\" ></td></tr>\n"; 
         
         $opt_dekan = opt_dosen($conn,$data['fakultas_dekan']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Dekan</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"fakultas_dekan\" >$opt_dekan</select></td></tr>\n";
         $opt_wadekan = opt_dosen($conn,$data['fakultas_wadekan']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Wakil Dekan</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"fakultas_wadekan\" >$opt_wadekan</select></td></tr>\n";
         $isi = $data['fakultas_kop_surat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kop Surat</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_kop_surat\" value=\"$isi\" ><input type=\"FILE\" name=\"fakultas_kop_surat2\"   ></td></tr>\n";
 $isi = $data['fakultas_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from stru_fakultas  where fakultas_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['fakultas_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_desc\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['fakultas_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>fakultas_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM stru_fakultas   where fakultas_id= '$id'";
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
   $cmd_sql ="SELECT * FROM stru_fakultas   WHERE fakultas_id= '$id'";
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
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br>\n"; 
         print "<img src=\"images/icon-circle-campus.png\" width=\"50\"><br><br>";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['fakultas_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ID</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['fakultas_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['fakultas_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Deskripsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_desc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['fakultas_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['fakultas_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['fakultas_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"fakultas_status\" value=\"$isi\" readonly></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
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


  $cmd_sql = "SELECT DISTINCT(fakultas_name) FROM stru_fakultas  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[fakultas_name]\" ";  
        if ($clientid == "$data[fakultas_name]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[fakultas_name]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $cmd_sql = "SELECT * from stru_fakultas  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE fakultas_name ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE fakultas_desc LIKE '%$kyw%'  OR fakultas_tm LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (fakultas_desc LIKE '%$kyw%'  OR fakultas_tm LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from stru_fakultas ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Fakultas Profile</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
   $opt = opt_clientid($conn,""); 
   print "<select name=\"filter\">$opt</select>\n ";  
   print "<input type=\"submit\" name=\"qry\" value=\"Search\"> $_REQUEST[filter]\n"; 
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
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">fakultas_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Fakultas</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Dekan</font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Wakil Dekan</font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kop Surat</font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">TM</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_desc]</font></td> \n"; 
     $dekan=dosen_name($conn,$data['fakultas_dekan']); 
     $wadekan=dosen_name($conn,$data['fakultas_wadekan']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$dekan</font></td> \n"; 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$wadekan</font></td> \n";
     print "<td valign=\"top\"><font size=2 face=\"arial\" >";
     if($data['fakultas_kop_surat'] != "") {
       print "<img src=\"$data[fakultas_kop_surat]\" width=\"100\">  \n";
     } 
     else {
        
     }
     print "</font></td> \n";
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_tm]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_opr]</font></td> \n";  
      
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[fakultas_status]</font></td> \n";  
     print "<td>&nbsp;&nbsp;<a href=\"javascript:editWindow('fakultas.php?id=$data[fakultas_id]&proc=edit&asal=fakultas.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('fakultas.php?id=$data[fakultas_id]&proc=viewdetail&asal=fakultas.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >View</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('fakultas.php?id=$data[fakultas_id]&proc=delete&asal=fakultas.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$fakultas_uni_id,$fakultas_name,$fakultas_desc,$fakultas_dekan,$fakultas_wadekan,$fakultas_kop_surat,$fakultas_tm,$fakultas_opr,$fakultas_status)  { 
$cmd_sql ="INSERT INTO stru_fakultas ( fakultas_uni_id,fakultas_name,fakultas_desc,fakultas_dekan,fakultas_wadekan,fakultas_kop_surat,fakultas_opr,fakultas_status) VALUE ('$fakultas_uni_id','$fakultas_name','$fakultas_desc','$fakultas_dekan','$fakultas_wadekan','$fakultas_kop_surat','$fakultas_opr','$fakultas_status') "; 
   //print "$cmd_sql";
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
function   edit_data ($conn,$fakultas_id,$fakultas_name,$fakultas_desc,$fakultas_dekan,$fakultas_wadekan,$fakultas_kop_surat,$fakultas_tm,$fakultas_opr,$fakultas_status) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE stru_fakultas set fakultas_id='$fakultas_id',fakultas_name='$fakultas_name',fakultas_desc='$fakultas_desc',fakultas_dekan='$fakultas_dekan',fakultas_kop_surat='$fakultas_kop_surat',fakultas_wadekan='$fakultas_wadekan',fakultas_tm='$fakultas_tm',fakultas_opr='$fakultas_opr',fakultas_status='$fakultas_status' where fakultas_id= '$id'";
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
  $cmd_sql = "SELECT * from stru_fakultas  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE fakultas_name ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE fakultas_desc LIKE '%$kyw%'  OR fakultas_tm LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (fakultas_desc LIKE '%$kyw%'  OR fakultas_tm LIKE '%$kyw%')";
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
       $pdf->Cell(0,1,"$data[fakultas_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[fakultas_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[fakultas_desc]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[fakultas_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[fakultas_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[fakultas_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_fakultas.pdf","D");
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
  $pdf->Cell(0,1,"List of fakultas",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_desc",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"fakultas_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   

?>
