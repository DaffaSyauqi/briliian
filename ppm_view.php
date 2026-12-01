<?php
//  Module Name
$module_name= "ppm.php";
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
$id=$_REQUEST['id'];
$ppmid=$_REQUEST['ppmid'];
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
/* print "<table><tr>"; 
//List Table ppm 
      
      print "<td>"; 
      print "<form action=\"ppm.php\" method=\"POST\"  >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"Back\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
      print "</form>"; 
      print "</td>"; 
      print "<td>"; 
      print "<form action=\"ppm.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
      print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
      print "</form>"; 
      print "</td>"; 
      print "</tr></table>\n";
      */
      print "<center><font size=4 face=\"arial\"><b> Usulan  Penelitian/Pengabdian</b></font><br><br>\n"; 
      print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n"; 
      view_ppm($conn,$id,$_REQUEST['kyw'],$AWAL,$JUM,$ACL,$ppmid); 
      list_mitra($conn,$filter,$kyw,$id,$AWAL,$JUM,$ACL,$ppmid);
      list_member($conn,$id,$kyw,$AWAL,$JUM,$ACL,$ppmid);
      print "</table></form></center>\n";  
 }
 
 //-------- View Form -------------------------- 
function view_ppm($conn,$id,$kw,$AWAL,$JUM,$ACL,$ppmid) 
{    
     if($id != "") $cmd_sql = "SELECT * from ppm  where ppm_seqn ='$id' ";    
     if($ppmid != "") $cmd_sql = "SELECT * from ppm  where ppm_id ='$ppmid' ";                   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['ppm_seqn']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_seqn</b></font></td>"; 
         print "<input type=\"hidden\" name=\"ppm_seqn\" value=\"$isi\" >\n"; 
         $isi = $data['ppm_project']; 
         print "<tr bgcolor=\"#2E8BC0\"><td valign=\"top\" colspan=\"2\" align=\"left\"><font><i><b>Identitas Pengusul</b></i></font></td></tr>";
         print "<tr><td><font face=\"arial\" size=2 ><b>Sumber</b></font></td>"; 
         $opt_project=get_projectid_option2($conn,$data['ppm_project']);
         print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_project\" >$opt_project</select></td></tr>\n"; 
         $isi = $data['ppm_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ID</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_id\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['ppm_ketua']; 
         $optdosen=opt_dosen($conn,$data['ppm_ketua_code']);
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_ketua_code\" >$optdosen</select></td></tr>\n"; 
         $isi = $data['ppm_ketua_code']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua_code</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_ketua_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['ppm_prodi']; 
         $optprodi = opt_prodi($conn,$data['ppm_prodi']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_prodi\">$optprodi</select></td></tr>\n"; 
         $isi = $data['ppm_fakultas']; 
         $optfakultas=opt_fakultas($conn,$data['ppm_fakultas']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_fakultas\"  >$optfakultas</select></td></tr>\n"; 
         $isi = $data['ppm_keahlian']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keahlian</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_keahlian\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         print "<tr bgcolor=\"#2E8BC0\"><td valign=\"top\" colspan=\"2\" align=\"left\"><font><i><b>Data Proposal</b></i></font></td></tr>"; 
         $isi = $data['ppm_judul']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Judul</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_judul\" cols=\"100\" rows=\"3\" READONLY >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_ringkasan']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Ringkasan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_ringkasan\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_katakunci']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Kata Kunci</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_katakunci\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_pendahuluan']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Pendahuluan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_pendahuluan\" cols=\"100\" rows=\"10\" maxlength=\"1000\">$isi</textarea></td></tr>\n";  
         $isi = $data['ppm_permasalahan']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Permasalahan (Khusus PKM)</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_permasalahan\" cols=\"100\" rows=\"10\" maxlength=\"500\">$isi</textarea></td></tr>\n";  
         $isi = $data['ppm_solusi']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Solusi (Khusus PKM)</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_solusi\" cols=\"100\" rows=\"10\" maxlength=\"1500\">$isi</textarea></td></tr>\n";  
         $isi = $data['ppm_metode']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Metode</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_metode\" cols=\"100\" rows=\"10\" maxlength=\"1500\">$isi</textarea></td></tr>\n";  
         $isi = $data['ppm_gmbripteks']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Gambaran Ipteks (khusus PKM)</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_gmbripteks\" cols=\"100\" rows=\"10\" maxlength=\"500\">$isi</textarea></td></tr>\n";  
         $isi = $data['ppm_dafpus']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Daftar Pustaka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_dafpus\" cols=\"100\" rows=\"10\">$isi</textarea></td></tr>\n";
         // $isi = $data['ppm_masalah']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Permasalahan</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_masalah\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_tujuan']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Tujuan</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_tujuan\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_manfaat']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Manfaat</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_manfaat\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_kerangka']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Kerangka</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_kerangka\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_strategis']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Strategis</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_strategis\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_keterkatan']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keterkaitan</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_keterkaitan\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_metoda']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Metoda</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_metoda\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_luaran']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Luaran</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_luaran\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_evaluasi']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Evaluasi</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_evaluasi\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_jadwal']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Jadwal</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_jadwal\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         // $isi = $data['ppm_daftarpustaka']; 
         // print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Daftar Pustaka</b></font></td>"; 
         // print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_daftarpustaka\" cols=\"100\" rows=\"3\" READONLY>$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_uploadfile']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>File</b></font></td>"; 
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
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_uploadfile\" value=\"$isi\" READONLY></td></tr>\n"; 
         $isi = $data['ppm_status']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Status</b></font></td>"; 
         $sts = status_proposal($data['ppm_status']);
         print "<td bgcolor=\"#ffffc6\"><font face=\"arial\" color=\"green\" size=\"2\"><b> $isi-$sts</b></font></td></tr>\n"; 
         $isi = $data['ppm_timestamp']; 
          
      }   
    }   
      $asal = $_REQUEST['asal']; 
      $asal .= "?awal=".$_REQUEST['awal']; 
      //print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
          
 }   
 //----------------------------------------------------
 // List Of Member
 //----------------------------------------------------
 function list_member($conn,$id,$kyw,$AWAL,$JUM,$ACL,$ppmid) { 
   if($id != "") $ppmid=get_ppmid_from_seqn($conn,$id);
   $cmd_sql = "SELECT * from ppm_member WHERE member_ppmid ='$ppmid' ";
   
   print "<tr bgcolor=\"#2E8BC0\"><td valign=\"top\" colspan=\"2\" align=\"left\"><font><i><b>Data Anggota Pengusul</b></i></font></td></tr>\n";
   
   print "<tr><td colspan=\"2\"> \n"; 
  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n";    
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Keahlian</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">NIDN</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Type</font></td>";    
   print "</tr>"; 
   
   $no = $AWAL;   
   $baris = 0;  
   //print "$cmd_sql";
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_ahli]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_nidn]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[member_type]</font></td> \n";            
     print "</tr>\n";  
   }  
   if($no == 0) { 
       print "<tr><td colspan=\"13\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table>\n";  
   print "<td></tr>\n";
} 
//--------------
function list_mitra($conn,$filter,$kyw,$id,$AWAL,$JUM,$ACL,$ppmid) { 
  // Access Control List 
  if($id != "") $ppmid=get_ppmid_from_seqn($conn,$id);
  $cmd_sql = "SELECT * from ppm_mitra  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 if ($filter != "") { 
    $cmd_count = " WHERE mitra_project ='$filter'\n"; 
    $flag_first++; 
 }  
  if ($ppmid != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_ppmid = '$ppmid' "; 
    }
    else {
     $cmd_count .= " AND mitra_ppmid = '$ppmid'";
   }
   $flag_first++; 
 }
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (mitra_name LIKE '%$kyw%'  OR mitra_ketua LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   //print "$cmd_sql";
   $cmd_sql_count = "SELECT count(*) as tot from ppm_mitra ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data = $hasil->fetch_assoc()) {  
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 
   
   print "<tr bgcolor=\"#2E8BC0\"><td valign=\"top\" colspan=\"2\" align=\"left\"><font><i><b>Mitra</b></i></font></td></tr>";
   print "<tr><tr><td colspan=\"2\"> \n"; 
  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">ID</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Project</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ppmid</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Nama Mitra</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Ketua</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Alamat</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kecamatan</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Kota/Kabupaten</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Provinsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Status</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">opr</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tm</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Action</font></td>"; 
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_id]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_project]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_ppmid]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_name]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_ketua]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_alamat]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_kecamatan]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_kotakab]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_provinsi]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_status]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_opr]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[mitra_tm]</font></td> \n";  
          
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"13\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}  print "<td></tr>";

?>
