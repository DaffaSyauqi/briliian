<?php 
//--------------------------------------------------------
//  Program File Name:admin_module.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.21
//  With Session:  YES
//  With Search capabilities on:  module_name,module_desc 
//  Date :2016-Sep-08 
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
$proc = $_REQUEST['proc']; 
$id = $_REQUEST['id'];
$isi = "";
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
  require_once "config/db_function.php";
  require_once "include_function.php";

  $conn=db_function();

if($proc == "") { 
//List Table module 
   print "<td><a href=\"javascript:editWindow('admin_module.php?proc=add&asal=admin_module.php')\">";  
   print "<font face=\"arial\">Add</a>&nbsp;<a href=\"admin_menu.php\"><font face=\"arial\">Back</a> </font> ";  
   print " </td>";  
  $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM); 
  print "$hsl_list"; 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         print "<tr><td><font face=\"arial\" size=2 ><b>module_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_code\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_desc\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_program</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_program\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_opr\" value=\"$isi\" ></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
      print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
$asal = $_REQUEST['asal']; 
print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "Saving ....<br>\n"; 
   add_data ($conn,$_POST['module_id'],$_POST['module_code'],$_POST['module_name'],$_POST['module_desc'],$_POST['module_program'],$_POST['module_tm'],$_POST['module_status'],$_POST['module_opr'])   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['module_id'],$_POST['module_code'],$_POST['module_name'],$_POST['module_desc'],$_POST['module_program'],$_POST['module_tm'],$_POST['module_status'],$_POST['module_opr']);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from module  where module_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['module_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_code\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_desc\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_program']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_program</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_program\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_status\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from module  where module_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data = $hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['module_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_code\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_desc\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_program']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_program</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_program\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_status\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['module_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_opr\" value=\"$isi\" ></td></tr>\n"; 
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
   $cmd_sql ="DELETE FROM module   where module_id= '$id'";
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
   $cmd_sql ="SELECT * FROM module   WHERE module_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK.<br>"; 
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
         $isi = $data['module_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_code</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_code\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_name\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_desc']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_desc</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_desc\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_program']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_program</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_program\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_tm\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['module_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>module_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"module_opr\" value=\"$isi\" readonly></td></tr>\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
      print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }   
//-------------------------------------------
//  FUNCTION
//-------------------------------------------
function opt_clientid($conn,$clientid) { 
  $cmd_sql = "SELECT DISTINCT(module_code) FROM module  ";  
  $opt ="<option value=\"\"></option>";  
   if ($hasil = $conn->query($cmd_sql)) {   
      while($data = $hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[module_code]\" ";  
        if ($clientid == "$data[module_code]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[module_code]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM) { 
  $cmd_count = "";
  $cmd_sql = "SELECT * from module  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE module_code ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE module_name LIKE '%$kyw%'  OR module_desc LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (module_name LIKE '%$kyw%'  OR module_desc LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from module ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count); 
   while($data = $hasil->fetch_assoc())  
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>List of module</b></font><br> \n"; 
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
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_code</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_name</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_desc</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_program</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_tm</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_status</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">module_opr</font></td>"; 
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_code]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_desc]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_program]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_tm]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_status]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[module_opr]</font></td> \n";  
     print "<td>&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_module.php?id=$data[module_id]&proc=edit&asal=admin_module.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_module.php?id=$data[module_id]&proc=viewdetail&asal=admin_module.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >View</font></a> ";  
     print "&nbsp;&nbsp;<a href=\"javascript:editWindow('admin_module.php?id=$data[module_id]&proc=delete&asal=admin_module.php&awal=$AWAL')\">";  
     print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$module_id,$module_code,$module_name,$module_desc,$module_program,$module_tm,$module_status,$module_opr)  { 
$cmd_sql ="INSERT INTO module ( module_id,module_code,module_name,module_desc,module_program,module_tm,module_status,module_opr) VALUE ('$module_id','$module_code','$module_name','$module_desc','$module_program','$module_tm','$module_status','$module_opr') "; 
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
function   edit_data ($conn,$module_id,$module_code,$module_name,$module_desc,$module_program,$module_tm,$module_status,$module_opr) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE module set module_id='$module_id',module_code='$module_code',module_name='$module_name',module_desc='$module_desc',module_program='$module_program',module_tm='$module_tm',module_status='$module_status',module_opr='$module_opr' where module_id= '$id'";
   $hasil = $conn->query($cmd_sql); 
   if($hasil) { 
       print "OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }    

?>
