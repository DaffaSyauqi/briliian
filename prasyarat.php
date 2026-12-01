<?php 
//--------------------------------------------------------
//  Program File Name:prasyarat.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  syarat_code,syarat_data 
//  Date :2023-Mar-07 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "prasyarat.php";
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
$asal = $_REQUEST['asal']; 
$proj = $_REQUEST['proj']; 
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
//List Table project_syarat 
   if($proj != "") {
          $filter = $proj;
   } else {
          $filter = $_REQUEST['filter'];
   }	
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"prasyarat.php\" method=\"POST\" target=\"_new\">\n"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">\n"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">\n";
      print "<input type=\"hidden\" name=\"proj\" value=\"$filter\">\n";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">\n";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"$asal\" method=\"POST\"  >\n"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">\n";
      print "</form>"; 
      print "</td>"; 
      print "</tr></table>\n";
	  
     $hsl_list=list_data($conn,$filter,$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add Prasyarat</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
        // print "<tr><td><font face=\"arial\" size=2 ><b>syarat_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_id\" value=\"$isi\" ></td></tr>\n"; 
         $optprj=get_projectid_option2($conn,$proj);
         print "<tr><td><font face=\"arial\" size=2 ><b>Project ID</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"syarat_projid\">";
         print "$optprj</select></td></tr>\n"; 
		 $optcode=opt_prasyarat("");
         print "<tr><td><font face=\"arial\" size=2 ><b>Prasyarat Kode</b></font></td>\n";
         print "<td bgcolor=\"#ffffc6\"><select name=\"syarat_code\" id=\"syarat_code\">\n";
         print "<option value=\"\">--- Pilih Kode Prasyarat--</font>\n";
         print "$optcode</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prasyarat Data</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"syarat_data\" id=\"pilihan\"></select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Module fungsi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_testfungsi\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>syarat_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>syarat_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         $asal = $_REQUEST['asal']; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
        
         print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$_SERVER[PHP_SELF]?proj=$proj&asal=$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
         ?>
        <script type="text/javascript" src="jquery/jquery.min.js"></script>
	<script type="text/javascript">
		$('#syarat_code').change(function() { 
			var syarat_code = $(this).val(); 
			$.ajax({
				type: 'POST', 
				url: 'ajax_pilihan.php', 
				data: 'code_id=' + syarat_code, 
				success: function(response) { 
					$('#pilihan').html(response); 
				}
			});
		});
 
	</script>
         <?php
         
         
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $proj=$_POST['syarat_projid'];
   add_data ($conn,$_POST['syarat_id'],$_POST['syarat_projid'],$_POST['syarat_code'],$_POST['syarat_data'],$_POST['syarat_testfungsi'],$_POST['syarat_status'],$_POST['syarat_tm'])   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$_SERVER[PHP_SELF]?proj=$proj&asal=$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['syarat_id'],$_POST['syarat_projid'],$_POST['syarat_code'],$_POST['syarat_data'],$_POST['syarat_testfungsi'],$_POST['syarat_status'],$_POST['syarat_tm']);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from project_syarat  where syarat_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['syarat_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_projid']; 
         $optprj=get_projectid_option2($conn,$isi);
         print "<tr><td><font face=\"arial\" size=2 ><b>Project ID</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><select name=\"syarat_projid\" >$optprj</select></td></tr>\n"; 
         $isi = $data['syarat_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prasyarat Kode</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_data']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prasyarat Data</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_data\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_testfungsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Modul Test</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_testfungsi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>syarat_tm</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
      print "</td></tr>\n"; 
      print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $asal = $_REQUEST['asal']; 
     $cmd_sql = "SELECT * from project_syarat  where syarat_id ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Hapus permanen Item Ini!</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['syarat_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>syarat_id</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['syarat_projid']; 
         $proj = $data['syarat_projid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Skema Project</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         $isi = $data['syarat_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Kode Syarat</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         $isi = $data['syarat_data']; 
         if($data['syarat_code'] == "JAFUNG") {
	    $pangkatname=pangkat_name($conn,$data['syarat_data']);
            print "<tr><td><font face=\"arial\" size=2 ><b>Syarat</b></font></td>"; 
            print "<td bgcolor=\"#ffffc6\">$pangkatname</td></tr>\n"; 
         } 
         if($data['syarat_code'] == "STATUS") {
            print "<tr><td><font face=\"arial\" size=2 ><b>Syarat</b></font></td>"; 
            print "<td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         }
         $isi = $data['syarat_testfungsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Fungsi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         $isi = $data['syarat_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\">$isi</td></tr>\n"; 
         $isi = $data['syarat_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>syarat_tm</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_tm\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"proj\" value=\"$proj\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Hapus\"> \n"; 
      }   
    }   
      $asal = $_REQUEST['asal']; 
      //print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
      print "&nbsp;&nbsp;<input type=\"button\" name=proc1 value=\"Batal\" onClick='tutupWindow(\"$_SERVER[PHP_SELF]?proj=$proj&asal=$asal\")'>\n"; 
      print "</td></tr>\n"; 
      print "</table></form></center>\n";  
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM project_syarat   where syarat_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. This item permanently DELETED.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal']; 
   $proj = $_REQUEST['proj']; 
   $asal .= "?awal=".$_REQUEST['awal']; 
   //print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$_SERVER[PHP_SELF]?proj=$proj&asal=$asal\")'>\n"; 
 }    
//-------- View Detail -------------------------- 
if($proc == "viewdetail") { 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM project_syarat   WHERE syarat_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['syarat_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_projid']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_projid</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_projid\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_code</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_code\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_data']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_data</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_data\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_testfungsi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_testfungsi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_testfungsi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['syarat_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>syarat_tm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"syarat_tm\" value=\"$isi\" readonly></td></tr>\n"; 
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
//-------------------------------------------
//  FUNCTION
//-------------------------------------------
function opt_clientid($conn,$clientid) { 
  //$cmd_sql = "SELECT DISTINCT(syarat_projid) FROM project_syarat  ";  
  $cmd_sql = "SELECT project_code,project_title FROM project WHERE project_status= '1'";
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[project_code]\" ";  
        if ($clientid == "$data[project_code]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[project_title]</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM,$ACL) {
   $asal = $_REQUEST['asal'];	
    
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from project_syarat  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE syarat_projid ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE syarat_code LIKE '%$kyw%'  OR syarat_data LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (syarat_code LIKE '%$kyw%'  OR syarat_data LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from project_syarat ". $cmd_count; 
   
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   $namaProject="";
   if($filter != "") {
      $namaProject=get_project_name2($conn,$filter);
   }
   print "<br><font size=4><b>Project $namaProject Pra-syarat</b></font><br> \n"; 
  
   print "<table><tr><td>\n"; 
   
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
   $opt = opt_clientid($conn,$filter); 
   print "<select name=\"filter\">$opt</select>\n ";  
   print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">\n"; 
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
   print "<input type=\"hidden\" name=\"filter\" value=\"$filter\">  \n"; 
   print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">\n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$kyw\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\"<\">\n"; 
   print "</form>\n";  
   print "</td><td valign=\"top\">\n";  
   $start = $AWAL+1;   
   print "<font face=\"arial\">$start - $sampai from $max </arial>";  
   print "</td><td>"; 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">";  
   print "<input type=\"hidden\" name=\"awal\" value=\"$next\">  \n";   
   print "<input type=\"hidden\" name=\"filter\" value=\"$filter\">  \n";
   print "<input type=\"hidden\" name=\"asal\" value=\"$asal\">\n";    
   print "<input type=\"hidden\" name=\"kyw\" value=\"$kyw\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">syarat_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Project ID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Prasyarat Kode</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Prasyarat Data</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Module Test</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">syarat_tm</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_projid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_code]</font></td> \n";  
     if($data['syarat_code'] == "JAFUNG") {
	 $pangkatname=pangkat_name($conn,$data['syarat_data']);
         print "<td valign=\"top\"><font size=2 face=\"arial\" >$pangkatname</font></td> \n"; 
     } else {
         print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_data]</font></td> \n"; 
     }
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_testfungsi]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_status]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[syarat_tm]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        //print "<a href=\"javascript:editWindow('prasyarat.php?id=$data[syarat_id]&proc=edit&asal=$asal&awal=$AWAL')\">";  
        //print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
     //    print "&nbsp;&nbsp;<a href=\"javascript:editWindow('prasyarat.php?id=$data[syarat_id]&proc=viewdetail&asal=$asal&awal=$AWAL')\">";  
     //    print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('prasyarat.php?id=$data[syarat_id]&proc=delete&asal=$asal&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        //print "&nbsp;&nbsp;<a href=\"prasyarat.php?id=$data[syarat_id]&proc=pdf_view&asal=prasyarat.php&awal=$AWAL\">"; 
        //print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"8\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$syarat_id,$syarat_projid,$syarat_code,$syarat_data,$syarat_testfungsi,$syarat_status,$syarat_tm)  { 
$cmd_sql ="INSERT INTO project_syarat (syarat_projid,syarat_code,syarat_data,syarat_testfungsi) VALUE ('$syarat_projid','$syarat_code','$syarat_data','$syarat_testfungsi') "; 
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "Save OK.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$syarat_id,$syarat_projid,$syarat_code,$syarat_data,$syarat_testfungsi,$syarat_status,$syarat_tm) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE project_syarat set syarat_projid='$syarat_projid',syarat_code='$syarat_code',syarat_data='$syarat_data',syarat_testfungsi='$syarat_testfungsi',syarat_status='$syarat_status' where syarat_id= '$id'";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "OK.<br>";
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }    

?>
