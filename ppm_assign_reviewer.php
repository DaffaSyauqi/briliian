<?php 
//--------------------------------------------------------
//  Date :2023-Feb-09 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "ppm_assign_reviewer.php";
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
<style>
   .header {
      float:left;
      width:100%;
      height:135;
    }
   .footer {
      float:left;
      width:100%;
      height:45;
    }
   .menu {
      float:left;
      width:10%;
      height:73%;
    }
    .mainContent {
      float:left;
      width:100%;
      height:73%;
    }
  </style>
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
<script>
function changeStatus(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
      location.reload()
    }
  }
  xmlhttp.open("GET","changestatus.php?q="+str,true);
  xmlhttp.send(true);
}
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

      if($type_user !="admin") {
        print "<center>\n";
        print "<img src=\"images/noaccess.png\" width=\"100\"><br>\n";
        print "Maaf, akses terbatas. hanya untuk administrator saja";
        print "</center\n";
      } else {
        print "<table><tr>"; 
        //List Table ppm  
        print "<td>"; 
        print "<form action=\"index.php\" method=\"POST\" target=\"_parent\" >"; 
        print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
        print "</form>"; 
        print "</td>"; 
        print "<td>"; 
        print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\" >"; 
        print "<input type=\"hidden\" name=\"proc\" value=\"Reviewed\">";
        print "<input type=\"hidden\" name=\"asal\" value=\"ppm_assign_reviewer.php\">";
        print "<input type=\"submit\" name=\"sbm\" style=\"background-color:  #9cfecd;\" value=\"Reviewed\">";
        print "</form>"; 
        print "</td>"; 
        print "<td>"; 
        print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\" >"; 
        print "<input type=\"hidden\" name=\"proc\" value=\"Penetapan\">";
        print "<input type=\"hidden\" name=\"asal\" value=\"ppm_assign_reviewer.php\">";
        print "<input type=\"submit\" name=\"sbm\" style=\"background-color: #fc9d89;\" value=\"Penetapan\">";
        print "</form>"; 
        print "</td>"; 
        print "</tr></table>\n";
        $hsl_list=list_data($conn,'2',$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
      }
 }  
//-------- list reviewed proposal -------------------
if($proc == "Reviewed") {
      print "<table><tr>"; 
     //List Table ppm  
    
      print "<td>"; 
      print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"\" value=\"Reviewed\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      
      print "</tr></table>\n";
      $hsl = list_proposal_reviewed($conn,'4',$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
}  
//-------- list penetapan accepted proposal -------------------
if($proc == "Penetapan") {
      print "<table><tr>"; 
     //List Table ppm  
    
      print "<td>"; 
      print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"\" value=\"Reviewed\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      
      print "</tr></table>\n";
      $hsl = list_proposal_penetapan($conn,'6',$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
} 
//-------- Assign reviewer -------------------------- 
if($proc == "assign_reviewer") { 
         print "<center><font size=4 face=\"arial\"><b> Tambahkan Proposal Reviewer </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";              
         $optppm = opt_ppmid($conn,$ppmid);
         print "<tr><td><font face=\"arial\" size=2 ><b>Proposal ID</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_ppmcode\" >$optppm</select></td></tr>\n"; 
        $optdosen =opt_dosen($conn,"");
         print "<tr><td><font face=\"arial\" size=2 ><b>Dosen Reviewer</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"review_dosenid\" >$optdosen </select></td></tr>\n"; 
       
         print "<input type=\"hidden\" name=\"proc\" value=\"assign_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal']; 
         print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Assign Handler -------------------------- 
if($proc == "assign_handler") {   
   $nama_dosen=dosen_name($conn,$_POST['review_dosenid']);
   print "<center>Penambahan Reviewer $nama_dosen ....<br>\n"; 
   add_reviewer ($conn,$_POST['review_id'],$_POST['review_ppmcode'],$_POST['review_dosenid'],$nama_dosen,$_POST['review_notes'],$_POST['review_result'],$_POST['review_tm'],$_POST['review_nilai'],$_POST['review_status'],$opr)   ;
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Change status review -------------------------- 
if($proc == 'review_status') {
   print "<center>Change Status to under review....<br>\n"; 
   change_status_proposal($conn,$ppmid,"3");
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
}  
//-------- Change status back to draft -------------------------- 
if($proc == 'draft_status') {
   print "<center>Change Status to draft....<br>\n"; 
   change_status_proposal($conn,$ppmid,"1");
   $asal = $_REQUEST['asal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
}     
 
 
//-------------------------------------------
//  FUNCTION
//-------------------------------------------
function opt_clientid($conn,$clientid) { 
  $cmd_sql = "SELECT DISTINCT(ppm_project) FROM ppm  ";  
  $opt ="<option value=\"\"></option>";  
   if($hasil = $conn->query($cmd_sql)) {  
      while($data = $hasil->fetch_assoc()) {  
        $opt .= "<option value=\"$data[ppm_project]\" ";  
        if ($clientid == "$data[ppm_project]") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$data[ppm_project]</option>\n";  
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
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE ppm_status >= '$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Proposal Terkirim Untuk Di Review</b></font><br> \n"; 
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
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>No</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Seqn</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Project</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>PPM ID</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Ketua</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ketua_code</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>NIDN</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Program Studi</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Fakultas</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Keahlian</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Judul</b></font></td>"; 

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Dokumen File</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Status</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Timestamp</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Opr</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Action</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Reviewer</b></font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_seqn]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_project]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_code]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_nidn]</font></td> \n"; 
     $prodi = prodi_name($conn,$data['ppm_prodi']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$prodi</font></td> \n";  
     $fakultas = fakultas_name($conn,$data['ppm_fakultas']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$fakultas</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_keahlian]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_judul]</font></td> \n";  
    
     //-----------------
     print "<td valign=\"top\"><font size=2 face=\"arial\" >";
     if($data['ppm_uploadfile'] != "") 
     { 
       $a=explode (";", $data['ppm_uploadfile']);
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
     print "</font></td> \n"; 
     //-----------------
     $sts = status_proposal($data['ppm_status']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" ";
     if($data['ppm_status']== "1") print "color=\"RED\" ";
     if($data['ppm_status']== "2") print "color=\"GREEN\" ";
     if($data['ppm_status']== "3") print "color=\"BLUE\" ";
     if($data['ppm_status']== "4") print "color=\"MAGENTA\" ";
     print ">$data[ppm_status]-$sts </font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_timestamp]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_opr]</font></td> \n";  
     print "<td>&nbsp;&nbsp;";  
       
     if($view == 1) { 
         print "&nbsp;&nbsp;<a href=\"ppm_view.php?id=$data[ppm_seqn]&proc=&asal=ppm_assign_reviewer.php&awal=$AWAL\">";  
         print "<font face=\"arial\" size=2 >View</font></a> ";  
     }        
     print "</td>\n"; 
     print "<td>&nbsp;&nbsp;"; 
         $hsl=list_reviewer($conn,$data['ppm_id']);
         print "<font size=\"2\">$hsl</font><br>";
         print "<a href=\"javascript:editWindow('ppm_assign_reviewer.php?ppmid=$data[ppm_id]&proc=assign_reviewer&asal=ppm_assign_reviewer.php&awal=$AWAL')\">";  
         print "<font face=\"arial\" size=2 >Add Reviewer</font></a> ";
         if($hsl != "" AND $data['ppm_status'] < 3) {
                print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_assign_reviewer.php?ppmid=$data[ppm_id]&proc=review_status&asal=ppm_assign_reviewer.php&awal=$AWAL')\">";
                print "<font face=\"arial\" size=2 >Start Review</a></font>";
         }  
         //Kembalikan ke draft
         if($data['ppm_status'] > 1) {
                print "&nbsp;&nbsp;<a href=\"javascript:editWindow('ppm_assign_reviewer.php?ppmid=$data[ppm_id]&proc=draft_status&asal=ppm_assign_reviewer.php&awal=$AWAL')\">";
                print "<font face=\"arial\" size=2 >Send to Draft</a></font>";
         }     
     print "</td>\n";   
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"28\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
} 
//--------------
function list_proposal_reviewed($conn,$filter,$kyw,$AWAL,$JUM,$ACL) { 
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE ppm_status >= '$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Proposal Sudah di Reviewed</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<input type=\"hidden\" name=\"proc\" value=\"Reviewed\">\n"; 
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
   print "<input type=\"hidden\" name=\"proc\" value=\"Reviewed\">\n"; 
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
   print "<input type=\"hidden\" name=\"proc\" value=\"Reviewed\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>No</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Seqn</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Project</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>PPM ID</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Ketua</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ketua_code</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>NIDN</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Program Studi</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Fakultas</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Keahlian</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Judul</b></font></td>"; 

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Dokumen File</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Status</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Timestamp</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Opr</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Action</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Reviewer</b></font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_seqn]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_project]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_code]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_nidn]</font></td> \n"; 
     $prodi = prodi_name($conn,$data['ppm_prodi']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$prodi</font></td> \n";  
     $fakultas = fakultas_name($conn,$data['ppm_fakultas']);
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$fakultas</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_keahlian]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_judul]</font></td> \n";  
    
     //-----------------
     print "<td valign=\"top\"><font size=2 face=\"arial\" >";
     if($data['ppm_uploadfile'] != "") 
     { 
       $a=explode (";", $data['ppm_uploadfile']);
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
     print "</font></td> \n"; 
     //-----------------
     $sts = status_proposal($data['ppm_status']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" ";
     if($data['ppm_status']== "1") print "color=\"RED\" ";
     if($data['ppm_status']== "2") print "color=\"GREEN\" ";
     if($data['ppm_status']== "3") print "color=\"BLUE\" ";
     if($data['ppm_status']== "4") print "color=\"MAGENTA\" ";
     if($data['ppm_status']== "6") print "color=\"GREEN\" ";
     print ">$data[ppm_status]-$sts </font><br>\n";   
     print "<br>";  
       
     if($view == 1) {  
         print "<div id=\"txtHint\"><font size=\"2\" face=\"arial\"><b>Ganti Status</b></font></div>";
         print "<form>";
         print "<select name=\"sts_final\" onchange=\"changeStatus(this.value)\">\n";
         print "<option value=\"$data[ppm_id];4\" ";
         if($data['ppm_status'] == "4") print " SELECTED ";
         print ">Not decided</option>\n";
         print "<option value=\"$data[ppm_id];5\" ";
         if($data['ppm_status'] == "5") print " SELECTED ";
         print ">Not Passed</option>\n";
         print "<option value=\"$data[ppm_id];6\" ";
         if($data['ppm_status'] == "6") print " SELECTED ";
         print ">Accepted</option>\n";
         print "</select>\n"; 
         print "</form>";
     }        
     print "</td>\n"; 
     print "<td>"; 
         $hsl=resume_reviewer_point($conn,$data['ppm_id']);
         print "<font size=\"2\" face=\"arial\">$hsl</font><br>";
            
     print "</td>\n";   
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"28\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}  
//-------------------------------------------------------
// Penetapan proposal yan sudah di accepted
// Dengan melampirkna SK penetapan, bersamaan dengan ini
// Status penenlitian/pegabdian menjadi kick off(running)
//--------------------------------------------------------
function list_proposal_penetapan($conn,$filter,$kyw,$AWAL,$JUM,$ACL) { 
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE ppm_status >= '$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (ppm_ketua LIKE '%$kyw%'  OR ppm_judul LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from ppm ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   print "<br><font size=4><b>Penetapan Proposal Sudah di Accepted</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<input type=\"hidden\" name=\"proc\" value=\"Reviewed\">\n"; 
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
   print "<input type=\"hidden\" name=\"proc\" value=\"Penetapan\">\n"; 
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
   print "<input type=\"hidden\" name=\"proc\" value=\"Penetapan\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>No</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>PPM ID</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Ketua</b></font></td>"; 
 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Program Studi</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Judul</b></font></td>"; 

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Dokumen File</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Status</b></font></td>"; 
 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Surat Tugas</b></font></td>"; 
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

     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_id]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua]</font></td> \n";  

     $prodi = prodi_name($conn,$data['ppm_prodi']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$prodi</font></td> \n";  
     $fakultas = fakultas_name($conn,$data['ppm_fakultas']);
 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_judul]</font></td> \n";  
    
     //-----------------
     print "<td valign=\"top\"><font size=2 face=\"arial\" >";
     if($data['ppm_uploadfile'] != "") 
     { 
       $a=explode (";", $data['ppm_uploadfile']);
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
     print "</font></td> \n"; 
     //-----------------
     $sts = status_proposal($data['ppm_status']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" ";
     if($data['ppm_status']== "1") print "color=\"RED\" ";
     if($data['ppm_status']== "2") print "color=\"GREEN\" ";
     if($data['ppm_status']== "3") print "color=\"BLUE\" ";
     if($data['ppm_status']== "4") print "color=\"MAGENTA\" ";
     if($data['ppm_status']== "6") print "color=\"GREEN\" ";
     print ">$data[ppm_status]-$sts </font><br>\n";   
     print "<br>";  
                  
     print "</td>\n"; 
     print "<td align=\"center\">"; 
         $file_name=get_document_file($conn,$data['ppm_id'],"SK");
         if($file_name != "") {
            list($docid,$namaf) = explode(";",$file_name);
            print "<a href=\"$namaf\"><img src=\"images/skicon.png\" width=\"35\"></a> <br>";
            print "<font size=\"2\" face=\"arial\"><a href=\"ppm_doc.php?proc=edit&ppmid=$data[ppm_id]&id=$docid&asal=ppm_assign_reviewer.php\">";
            print "<input type=\"button\" value=\"Edit SK\" style=\"background-color: #fc9d89;\"></a></font><br>";
            //Ubah status ppm menjadi kickoff
            if($data['ppm_status']== "6") {
               //ubah_status();
               change_status_ppm2($conn,$data['ppm_id'],"7");
            }
         } else {  
            print "<font size=\"2\" face=\"arial\"><a href=\"ppm_doc.php?proc=add&ppmid=$data[ppm_id]&asal=ppm_assign_reviewer.php\">";
            print "<input type=\"button\" value=\"Add SK\" style=\"background-color: #fc9d89;\"></a></font><br>";
         }
            
     print "</td>\n";   
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"28\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}  
//--------------
function add_reviewer ($conn,$review_id,$review_ppmcode,$review_dosenid,$review_dosenname,$review_notes,$review_result,$review_tm,$review_nilai,$review_status,$review_opr)  { 
$cmd_sql ="INSERT INTO ppm_review ( review_ppmcode,review_dosenid,review_dosenname,review_notes,review_opr) VALUE ('$review_ppmcode','$review_dosenid','$review_dosenname','$review_notes','$review_opr') "; 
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
//----------------
function change_status_proposal($conn,$ppmid,$sts) {
    $cmd_sql ="UPDATE ppm set ppm_status='$sts' where ppm_id= '$ppmid'";
   $hasil = $conn->query($cmd_sql);
   if($hasil) { 
       print "Pergantian Berhasil.<br>"; 
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
       print "Fail ! $cmd_sql<br>"; 
       print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>"; 
   } 
}
?>
