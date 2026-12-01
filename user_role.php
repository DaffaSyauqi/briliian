<?php 
//--------------------------------------------------------
//  Program File Name:user_role.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  user_role_id,user_role_status 
//  Date :2023-Mar-19 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "user_role.php";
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
//List Table user_role 
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"user_role.php\" method=\"POST\" target=\"_new\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"user_role.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }   
      print "<td>"; 
      print "<form action=\"admin_menu.php\" method=\"POST\"  >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }   
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Add User Role</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>user_role_seqn</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_seqn\" value=\"$isi\" ></td></tr>\n"; 
         $opt_userid= opt_userid($conn,"dosen");
         print "<tr><td><font face=\"arial\" size=2 ><b>User_id</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"user_role_id\" >$opt_userid</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Role_type</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_type\" value=\"$isi\" ></td></tr>\n"; 
       
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_status\" value=\"1\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal']; 
         print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   add_data ($conn,$_POST['user_role_seqn'],$_POST['user_role_type'],$_POST['user_role_id'],$_POST['user_role_status'])   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   edit_data ($conn,$_POST['user_role_seqn'],$_POST['user_role_type'],$_POST['user_role_id'],$_POST['user_role_status']);
   $asal = $_REQUEST['asal']; 
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from user_role  where user_role_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['user_role_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_seqn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_seqn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_type</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_type\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_status\" value=\"$isi\" ></td></tr>\n"; 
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
     $cmd_sql = "SELECT * from user_role  where user_role_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['user_role_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_seqn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_seqn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_type</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_type\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['user_role_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_status\" value=\"$isi\" ></td></tr>\n"; 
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
   $cmd_sql ="DELETE FROM user_role   where user_role_seqn= '$id'";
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
   $cmd_sql ="SELECT * FROM user_role   WHERE user_role_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> View Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['user_role_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_seqn</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_seqn\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_role_type']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_type</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_type\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_role_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['user_role_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>user_role_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"user_role_status\" value=\"$isi\" readonly></td></tr>\n"; 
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
  $cmd_sql = "SELECT DISTINCT(user_role_type) FROM user_role  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[user_role_type]\" ";  
        if ($clientid == "$data[user_role_type]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[user_role_type]</option>\n";  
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
  $cmd_sql = "SELECT * from user_role  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE user_role_type ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE user_role_id LIKE '%$kyw%'  OR user_role_status LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (user_role_id LIKE '%$kyw%'  OR user_role_status LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from user_role ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>List of user_role</b></font><br> \n"; 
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
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">user_role_seqn</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Role Type</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">User id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_role_seqn]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_role_type]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_role_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[user_role_status]</font></td> \n";  
        print "<td>&nbsp;&nbsp;";  
     if($edit == 1) { 
        print "<a href=\"javascript:editWindow('user_role.php?id=$data[user_role_seqn]&proc=edit&asal=user_role.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Edit</font></a> ";  
     }    
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('user_role.php?id=$data[user_role_seqn]&proc=viewdetail&asal=user_role.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }    
     if($delete == 1) { 
         print "&nbsp;&nbsp;<a href=\"javascript:editWindow('user_role.php?id=$data[user_role_seqn]&proc=delete&asal=user_role.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Delete</font></a> ";  
     }    
     if($report == 1) { 
        //print "&nbsp;&nbsp;<a href=\"user_role.php?id=$data[user_role_seqn]&proc=pdf_view&asal=user_role.php&awal=$AWAL\">"; 
        //print "<font face=\"arial\" size=2 >Pdf</font></a> ";  
     }    
     print "</td>\n";  
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"5\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$user_role_seqn,$user_role_type,$user_role_id,$user_role_status)  { 
$cmd_sql ="INSERT INTO user_role ( user_role_type,user_role_id,user_role_status) VALUE ('$user_role_type','$user_role_id','$user_role_status') "; 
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
function   edit_data ($conn,$user_role_seqn,$user_role_type,$user_role_id,$user_role_status) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE user_role set user_role_type='$user_role_type',user_role_id='$user_role_id',user_role_status='$user_role_status' where user_role_seqn= '$id'";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
 }    

?>
