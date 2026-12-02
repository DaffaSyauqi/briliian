<?php 
//--------------------------------------------------------
//  Program File Name:ppm.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  Version :1.27
//  With Session:  YES
//  With Search capabilities on:  ppm_ketua,ppm_judul 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//          change link add from  GET to POST method
//          change access db to complience with PHP 7.0
//  Download data with pDF format capabilities  
//  Date :2023-Feb-09 
//  Email :rgunawan@yahoo.com,rgunawan28@gmail.com 
//--------------------------------------------------------
//  Module Name
$module_name= "ppm_report.php";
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
$opr=$_SESSION['str_user_id'];
$type_user=$_SESSION['type_user'];
$ppmid = $_REQUEST['ppmid'] ?? '';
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
//List Table ppm 
/*
   if($add == 1 ) { 
      print "<td>"; 
      print "<form action=\"ppm_report.php\" method=\"POST\" >"; 
      print "<input type=\"hidden\" name=\"proc\" value=\"add\">"; 
      print "<input type=\"hidden\" name=\"asal\" value=\"ppm.php\">";
      print "<input type=\"submit\" name=\"sbm\" value=\"Add\">";
      print "</form>"; 
      print "</td>"; 
   }
   */   
      print "<td>"; 
      print "<form action=\"index.php\" method=\"POST\" target=\"_parent\" >"; 
      print "<input type=\"submit\" name=\"sbm\" value=\"<< Back\">";
      print "</form>"; 
      print "</td>"; 
      if($type_user == "admin") {
         print "<td>"; 
         print "<form action=\"ppm_report.php\" method=\"POST\" >"; 
         print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
         print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"excel\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"ppm.php\">";
         print "<input type=\"submit\" name=\"sbm\" value=\"Excel\">";
         print "</form>"; 
         print "</td>"; 
         print "<td>"; 
         print "<form action=\"ppm_report.php\" method=\"POST\" >"; 
         print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">"; 
         print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"pdf\">"; 
         print "<input type=\"hidden\" name=\"asal\" value=\"ppm.php\">";
         print "<input type=\"submit\" name=\"sbm\" value=\"Pdf\">";
         print "</form>"; 
         print "</td>"; 
      }
     print "</tr></table>\n";
     $hsl_list=list_data($conn,$_REQUEST['filter'],$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 }  
//-- accepted ---- 
if($proc == "accepted") {
    print "<center>";
    print "<b>Penentapan penerimaan</b> hasil penelitian <br>";
    $judul = judul_ppmid_ketua($conn,$ppmid);
    print "$judul <br>";
    $rtn = change_status_ppm($conn,$ppmid,"10");
    if($rtn == "1") {
          print "Status diubah menjadi 10-complete/acceptance";
    }  
    print "<br><a href=\"ppm_report.php?asal=$asal\">";
    print "<input type=\"button\" value=\"kembali\">";
    print "</a>";    
}
//------ Rejected --- 
if($proc == "rejected") {
    print "<center>";
    print "<font color=\"RED\"><b>Penolakan</b> </font>hasil penelitian untuk di revisi <br>";
    $judul = judul_ppmid_ketua($conn,$ppmid);
    print "$judul <br>";
    $rtn = change_status_ppm($conn,$ppmid,"8");
    if($rtn == "1") {
          print "Status diubah menjadi 8-Draft report";
    }  
    print "<br><a href=\"ppm_report.php?asal=$asal\">";
    print "<input type=\"button\" value=\"kembali\">";
    print "</a>";    
} 
if($proc == "verify") {
    print "<b>Verifikasi Laporan dan Luaran Penelitian</b><br><br>";
    $judul = judul_ppmid_ketua($conn,$ppmid);
    print "$judul <br>"; 
    list_luaran($conn,$ppmid);
    list_doc_laporan($conn,$ppmid); 
    
    print "<a href=\"ppm_report.php?proc=accepted&asal=$asal&ppmid=$ppmid\">";
    print "<input type=\"button\" value=\"accepted and Close\" style=\"background-color: #9cfecd;\">";
    print "</a>";
    
    print "&nbsp;&nbsp;";
    
    print "<a href=\"ppm_report.php?proc=rejected&asal=$asal&ppmid=$ppmid\">";
    print "<input type=\"button\" value=\"Rejected Send Back\" style=\"background-color: #fc9d89;\">";
    print "</a>\n";
    
}  
//-------- Add Form -------------------------- 
if($proc == "add") { 
         print "<center><font size=4 face=\"arial\"><b> Tambah Usulan </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_seqn</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_seqn\" value=\"$isi\" ></td></tr>\n"; 
         if($proj != "") {
             $opt_project=get_projectid_option2($conn,$proj);
         } else {
             $opt_project=get_projectid_option2($conn,"");
         }
         print "<tr><td><font face=\"arial\" size=2 ><b>Skema PPm</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_project\" READONLY>$opt_project</select></td></tr>\n"; 
         //$kode = generate_unik_ppm_code($conn);
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_id\" value=\"$kode\" ></td></tr>\n"; 
          print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Judul PPM</b></font></td>";
          print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_judul\" cols=\"50\" rows=\"2\"></textarea></td></tr>\n";
          print "<tr bgcolor=\"#99bbc6\"><td colspan=\"2\" align=\"right\"><font face=\"arial\" size=2 ><i><b>Data Ketua</i></b></font></td></tr>\n"; 
          print "<tr><td><font face=\"arial\" size=2 ><b>Ketua</b></font></td>";
          if($type_user == "Dosen")
          {
             $id_dosen=dosen_name_from_userid($conn,$opr);
             $prodi_id=get_user_prodi($conn,$opr);
             print "<td bgcolor=\"#ffffc6\"><input type=\"hidden\" name=\"ppm_ketua_code\" value=\"$id_dosen\" >\n"; 
             $nama_dosen=dosen_name($conn,$id_dosen); 
             print "$nama_dosen</td></tr>";
             print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" ></td></tr>\n"; 
             $nama_prodi=prodi_name($conn,$prodi_id);        
             print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td>";
             print "<td bgcolor=\"#ffffc6\"><input type=\"hidden\" name=\"ppm_prodi\" value=$prodi_id>$nama_prodi</td></tr>\n"; 
          }
          if($type_user == "admin") {
             $optdosen=opt_dosen($conn,"");            
             print "<td bgcolor=\"#ffffc6\"><select name=\"ppm_ketua_code\"  >$optdosen</select></td></tr>\n"; 
             print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" ></td></tr>\n"; 
         $optprodi = opt_prodi($conn,"");
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"ppm_prodi\" >$optprodi</select></td></tr>\n"; 
         }
         //print "<tr><td><font face=\"arial\" size=2 ><b>Ketua ID</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_code\" value=\"$isi\" ></td></tr>\n"; 
         
         $optfakultas=opt_fakultas($conn,"");
         print "<tr><td><font face=\"arial\" size=2 ><b>Fakultas</b></font></td><td bgcolor=\"#ffffc6\"><select name=\"ppm_fakultas\"  >$optfakultas</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Keahlian</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_keahlian\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr bgcolor=\"#99bbc6\"><td colspan=\"2\" align=\"right\"><font face=\"arial\" size=2 ><i><b>Data Usulan</i></b></font></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Analisa Situasi</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_analisituasi\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Tinjauan Pustaka</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_tinjauanpustaka\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Masalah</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_masalah\" cols=\"100\" rows=\"3\" ></textarea></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Tujuan</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_tujuan\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Manfaat</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_manfaat\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Kerangka</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_kerangka\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Strategis</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_strategis\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keterkaitan</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_keterkaitan\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Metoda</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_metoda\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Luaran</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_luaran\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Evaluasi</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_evaluasi\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Jadwal</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_jadwal\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Daftarpustaka</b></font></td><td bgcolor=\"#ffffc6\"><textarea name=\"ppm_daftarpustaka\" cols=\"100\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>upload file</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"FILE\" name=\"ppm_uploadfile\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_status\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_timestamp</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
         $asal = $_REQUEST['asal'] ?? '';
         print "<a href=\"ppm.php\"><input type=\"button\" name=proc1 value=\"Cancel\"></a>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n";
   //--------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["ppm_uploadfile"]["name"];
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
      move_uploaded_file($_FILES["ppm_uploadfile"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
   } 
   //-----------------
   $nama_dosen=dosen_name($conn,$_POST['ppm_ketua_code']);
   $kode = generate_unik_ppm_code($conn);
   add_data ($conn,$_POST['ppm_seqn'],$_POST['ppm_project'],$kode,$nama_dosen,$_POST['ppm_ketua_code'],$_POST['ppm_ketua_nidn'],$_POST['ppm_prodi'],$_POST['ppm_fakultas'],$_POST['ppm_keahlian'],$_POST['ppm_judul'],$_POST['ppm_analisituasi'],$_POST['ppm_tinjauanpustaka'],$_POST['ppm_masalah'],$_POST['ppm_tujuan'],$_POST['ppm_manfaat'],$_POST['ppm_kerangka'],$_POST['ppm_strategis'],$_POST['ppm_keterkaitan'],$_POST['ppm_metoda'],$_POST['ppm_luaran'],$_POST['ppm_evaluasi'],$_POST['ppm_jadwal'],$_POST['ppm_daftarpustaka'],$pathfile1,$_POST['ppm_status'],$_POST['ppm_timestamp'],$opr)   ;
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><a href=\"ppm.php\"><input type=\"button\" name=proc1 value=\"Close\"></a>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   //-------------------------
   $pathfile1 ="";
   $ufile_name = $_FILES["ppm_uploadfile"]["name"];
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
      move_uploaded_file($_FILES["ppm_uploadfile"]["tmp_name"],$pathfile1);
      print "Upload $ufile_name successfully<br>\n";
      if($_REQUEST["doc_attach"] == "add") {
          $pathfile1=$_REQUEST["ppm_uploadfile_orig"].";".$pathfile1;
      }
   }
   else {
     $pathfile1 = $_REQUEST["ppm_uploadfile_orig"];
   }
   //-------------------------
   $nama_dosen=dosen_name($conn,$_POST['ppm_ketua_code']);
   edit_data ($conn,$_POST['ppm_seqn'],$_POST['ppm_project'],$_POST['ppm_id'],$nama_dosen,$_POST['ppm_ketua_code'],$_POST['ppm_ketua_nidn'],$_POST['ppm_prodi'],$_POST['ppm_fakultas'],$_POST['ppm_keahlian'],$_POST['ppm_judul'],$_POST['ppm_analisituasi'],$_POST['ppm_tinjauanpustaka'],$_POST['ppm_masalah'],$_POST['ppm_tujuan'],$_POST['ppm_manfaat'],$_POST['ppm_kerangka'],$_POST['ppm_strategis'],$_POST['ppm_keterkaitan'],$_POST['ppm_metoda'],$_POST['ppm_luaran'],$_POST['ppm_evaluasi'],$_POST['ppm_jadwal'],$_POST['ppm_daftarpustaka'],$pathfile1,$_POST['ppm_status'],$_POST['ppm_timestamp'],$opr);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal".$_REQUEST['awal'];  
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm  where ppm_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Edit Usulan  Penelitian/Pengabdian</b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['ppm_seqn']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_seqn</b></font></td>"; 
         print "<input type=\"hidden\" name=\"ppm_seqn\" value=\"$isi\" >\n"; 
         $isi = $data['ppm_project']; 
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
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" ></td></tr>\n"; 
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
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_keahlian\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_judul']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Judul</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_judul\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_analisituasi']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Analisa Situasi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_analisituasi\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_tinjauanpustaka']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Tinjauan Pustaka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_tinjauanpustaka\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_masalah']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Permasalahan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_masalah\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_tujuan']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Tujuan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_tujuan\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_manfaat']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Manfaat</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_manfaat\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_kerangka']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Kerangka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_kerangka\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_strategis']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Strategis</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_strategis\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_keterkatan']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Keterkaitan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_keterkaitan\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_metoda']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Metoda</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_metoda\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_luaran']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Luaran</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_luaran\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_evaluasi']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Evaluasi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_evaluasi\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_jadwal']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Jadwal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_jadwal\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_daftarpustaka']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Daftar Pustaka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><textarea name=\"ppm_daftarpustaka\" cols=\"100\" rows=\"3\" >$isi</textarea></td></tr>\n"; 
         $isi = $data['ppm_uploadfile']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>File</b></font></td><td bgcolor=\"#ffffc6\">"; 
         if($isi == "") {
             print "-- No file Document --<br>";
         }
         else {
             print "<input type=\"hidden\" name=\"ppm_uploadfile_orig\" value=\"$isi\" size=\"30\"> \n";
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
 
         print "<input type=\"FILE\" name=\"ppm_uploadfile\" value=\"$isi\" ><font face=\"arial\" size=2>not more than 20MB</font></td></tr>\n"; 
         $isi = $data['ppm_status']; 
         print "<tr><td valign=\"top\"><font face=\"arial\" size=2 ><b>Status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_status\" value=\"$isi\" size= 2></td></tr>\n"; 
         $isi = $data['ppm_timestamp']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_timestamp</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_opr</b></font></td>"; 
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_opr\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\">\n"; 
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<input type=\"button\" name=proc1 value=\"Cancel\" onClick='tutupWindow(\"$asal\")'>\n"; 
         print "</td></tr>\n"; 
         print "</table></form></center>\n";  
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from ppm  where ppm_seqn ='$id' ";    
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
     if ($hasil = $conn->query($cmd_sql)) { 
     while($data = $hasil->fetch_assoc()) {  
         $isi = $data['ppm_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_seqn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_seqn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_project</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_project\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_id</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_id\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_ketua_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua_code</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_code\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_ketua_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua_nidn</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_prodi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_prodi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_prodi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_fakultas']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_fakultas</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_fakultas\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_keahlian']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_keahlian</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_keahlian\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_judul']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_judul</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_judul\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_analisituasi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_analisituasi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_analisituasi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_tinjauanpustaka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_tinjauanpustaka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_tinjauanpustaka\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_masalah']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_masalah</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_masalah\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_tujuan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_tujuan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_tujuan\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_manfaat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_manfaat</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_manfaat\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_kerangka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_kerangka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_kerangka\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_strategis']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_strategis</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_strategis\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_keterkaitan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_keterkaitan</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_keterkaitan\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_metoda']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_metoda</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_metoda\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_luaran']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_luaran</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_luaran\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_evaluasi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_evaluasi</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_evaluasi\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_jadwal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_jadwal</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_jadwal\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_daftarpustaka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_daftarpustaka</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_daftarpustaka\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_uploadfile']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_uploadfile</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_uploadfile\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_status</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_status\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_timestamp</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_timestamp\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['ppm_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_opr</b></font></td>"; 
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_opr\" value=\"$isi\" ></td></tr>\n"; 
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
   $cmd_sql ="DELETE FROM ppm   where ppm_seqn= '$id'";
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
//-------- Kirim -------------------------- 
if($proc == "kirim") { 
   //print "  <iframe  class=\"header\" src=\"ppm_member.php?mnatas=$mnatas\" style='border: none;'></iframe>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM ppm   WHERE ppm_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> KIRIM Proposal </b></font><br>\n";   
         print "<font size=4 face=\"arial\"><b> Peringatan: Data yang sudah dikirim tidak dapat diubah lagi </b></font><br><br>\n";  
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['ppm_seqn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_seqn</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_seqn\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_project</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_project\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_id</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_ketua_code']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua_code</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_code\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_ketua_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_ketua_nidn</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_ketua_nidn\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_prodi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_prodi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_prodi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_fakultas']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_fakultas</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_fakultas\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_keahlian']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_keahlian</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_keahlian\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_judul']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_judul</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_judul\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_analisituasi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_analisituasi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_analisituasi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_tinjauanpustaka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_tinjauanpustaka</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_tinjauanpustaka\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_masalah']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_masalah</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_masalah\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_tujuan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_tujuan</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_tujuan\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_manfaat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_manfaat</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_manfaat\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_kerangka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_kerangka</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_kerangka\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_strategis']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_strategis</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_strategis\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_keterkaitan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_keterkaitan</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_keterkaitan\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_metoda']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_metoda</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_metoda\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_luaran']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_luaran</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_luaran\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_evaluasi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_evaluasi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_evaluasi\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_jadwal']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_jadwal</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_jadwal\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_daftarpustaka']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_daftarpustaka</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_daftarpustaka\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_uploadfile']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_uploadfile</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_uploadfile\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_status\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_timestamp']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_timestamp</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_timestamp\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>ppm_opr</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"kirim_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Kirim\">\n";
          
      }  
     //print "  <iframe class=\"mainContent\" src=\"ppm_member.php?mnatas=$mnatas\" style='border: none;'></iframe>\n"; 
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "&nbsp;&nbsp;<input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
       print "</td></tr>\n"; 
         print "</table></form></center>\n";
 }   
//-------- Kirim Handler -------------------------- 
if($proc == "kirim_handler") { 
   print "<center>KIRIM PROPOSAL ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm SET ppm_status='2' where ppm_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Proposal sudah TERKIRIM.<br>"; 
       print "<img src=\"images/transfer_file2.png\" width=\"100\" height=\"100\">&nbsp;&nbsp;";
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>";
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }  
 //-------- Kirim Lapor -------------------------- 
if($proc == "lapor") { 
  
   $id = $_REQUEST['id']; 
   $cmd_sql ="SELECT * FROM ppm   WHERE ppm_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
         print "<center><font size=4 face=\"arial\"><b> KIRIM Laporan </b></font><br>\n";  
         print "<img src=\"images/lapor-icon.png\" width=\"100\"><br>";
         print "<font size=4 face=\"arial\"><b> Peringatan: Laporan yang sudah dikirim tidak dapat diubah lagi </b></font><br><br>\n";  
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
      while($data = $hasil->fetch_assoc()) {  
         $isi = $data['ppm_seqn']; 
 
         $isi = $data['ppm_project']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ppm Skema</b></font></td>";
         print "<td bgcolor=\"#ffffc6\">$data[ppm_project] - $data[ppm_id]</td></tr>\n"; 
         
         $isi = $data['ppm_ketua']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Ketua</b></font></td>";
         print "<td bgcolor=\"#ffffc6\">$data[ppm_ketua]</td></tr>\n";     
         $isi = $data['ppm_ketua_nidn']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td>";
         $prodi = prodi_name($conn,$data['ppm_prodi']); 
         $fakultas = fakultas_name($conn,$data['ppm_fakultas']);
         print "<td bgcolor=\"#ffffc6\">$data[ppm_ketua_nidn]</td></tr>\n"; 
 
         print "<tr><td><font face=\"arial\" size=2 ><b>Prodi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\">$prodi - $fakultas</td></tr>\n"; 
 
         $isi = $data['ppm_judul']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Judul Penelitian/Pengabdian</b></font></td>";
         print "<td bgcolor=\"#ffffc6\">$data[ppm_judul]</td></tr>\n"; 
      
          
         $isi = $data['ppm_status']; 
         $sts = status_proposal($data['ppm_status']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"> $isi-$sts</td></tr>\n"; 
         $isi = $data['ppm_timestamp']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_timestamp</b></font></td>";
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_timestamp\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['ppm_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ppm_opr</b></font></td>";
         //print "<td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"ppm_opr\" value=\"$isi\" readonly></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"lapor_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Kirim\">\n";
          
      }  
     //print "  <iframe class=\"mainContent\" src=\"ppm_member.php?mnatas=$mnatas\" style='border: none;'></iframe>\n"; 
    }   
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<a href=\"$asal\">";
      print "<input type=\"button\" name=proc1 value=\"Close\" >\n"; 
      print "</a></td></tr>\n"; 
      print "</table></form></center>\n";
 }  
 //-------- lapor Handler -------------------------- 
if($proc == "lapor_handler") { 
   print "<center>KIRIM Laporan Penelitian ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm SET ppm_status='9' where ppm_seqn= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Laporan sudah TERKIRIM.<br>"; 
       print "<img src=\"images/transfer_file2.png\" width=\"100\" height=\"100\">&nbsp;&nbsp;";
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>";
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<a href=\"$asal\">";
   print "<input type=\"button\" name=proc1 value=\"Close\">\n"; 
   print "</a>";
 } 
 //-------- Verifikasi Luaran -------------------------- 
if($proc == "luaranok") { 
   print "<center>Verifikasi ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm_luaran SET luaran_verify='1' where luaran_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Luaran Terverifikasi.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<a href=\"ppm_report.php?proc=verify&ppmid=$ppmid&asal=$asal\">";
   print "<br><input type=\"button\" name=proc1 value=\"Close\" >\n"; 
   print "</a>";
 }  
  //-------- Batalkan Verifikasi Luaran -------------------------- 
if($proc == "luaranbtl") { 
   print "<center>Batalkan ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm_luaran SET luaran_verify='0' where luaran_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Luaran Revoked.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   
   print "<a href=\"ppm_report.php?proc=verify&ppmid=$ppmid&asal=$asal\">";
   print "<br><input type=\"button\" name=proc1 value=\"Close\" >\n"; 
   print "</a>";
 }  
  //-------- Verifikasi Laporan -------------------------- 
if($proc == "laporanok") { 
   print "<center>Verifikasi ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm_doc SET doc_verify='1' where doc_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Laporan Terverifikasi.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']; 
   print "<a href=\"ppm_report.php?proc=verify&ppmid=$ppmid&asal=$asal\">";
   print "<br><input type=\"button\" name=proc1 value=\"Close\" >\n"; 
   print "</a>";
 }  
  //-------- Batalkan Verifikasi Laporan -------------------------- 
if($proc == "laporanbtl") { 
   print "<center>Batalkan ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="UPDATE ppm_doc SET doc_verify='0' where doc_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) { 
       print "OK. Laporan Revoked.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
   $asal = $_REQUEST['asal'] ?? '';
   
   print "<a href=\"ppm_report.php?proc=verify&ppmid=$ppmid&asal=$asal\">";
   print "<br><input type=\"button\" name=proc1 value=\"Close\" >\n"; 
   print "</a>";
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
->setCellValue($B,"ppm")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("ppm"); 
 $nm_file="table_ppm.xlsx"; 
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE ppm_project ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_ketua LIKE '%$_REQUEST[kyw]%'  OR ppm_judul LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (ppm_ketua LIKE '%$_REQUEST[kyw]%'  OR ppm_judul LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_seqn");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_project");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_ketua");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_ketua_code");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_ketua_nidn");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_prodi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_fakultas");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_keahlian");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_judul");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_analisituasi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_tinjauanpustaka");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
    $CELL = "N"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_masalah");
    $objPHPExcel->getActiveSheet()->getColumnDimension("N")->setAutoSize(true); 
    $CELL = "O"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_tujuan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("O")->setAutoSize(true); 
    $CELL = "P"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_manfaat");
    $objPHPExcel->getActiveSheet()->getColumnDimension("P")->setAutoSize(true); 
    $CELL = "Q"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_kerangka");
    $objPHPExcel->getActiveSheet()->getColumnDimension("Q")->setAutoSize(true); 
    $CELL = "R"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_strategis");
    $objPHPExcel->getActiveSheet()->getColumnDimension("R")->setAutoSize(true); 
    $CELL = "S"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_keterkaitan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("S")->setAutoSize(true); 
    $CELL = "T"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_metoda");
    $objPHPExcel->getActiveSheet()->getColumnDimension("T")->setAutoSize(true); 
    $CELL = "U"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_luaran");
    $objPHPExcel->getActiveSheet()->getColumnDimension("U")->setAutoSize(true); 
    $CELL = "V"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_evaluasi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("V")->setAutoSize(true); 
    $CELL = "W"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_jadwal");
    $objPHPExcel->getActiveSheet()->getColumnDimension("W")->setAutoSize(true); 
    $CELL = "X"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_daftarpustaka");
    $objPHPExcel->getActiveSheet()->getColumnDimension("X")->setAutoSize(true); 
    $CELL = "Y"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_uploadfile");
    $objPHPExcel->getActiveSheet()->getColumnDimension("Y")->setAutoSize(true); 
    $CELL = "Z"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("Z")->setAutoSize(true); 
    $CELL = "AA"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_timestamp");
    $objPHPExcel->getActiveSheet()->getColumnDimension("AA")->setAutoSize(true); 
    $CELL = "AB"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("AB")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
   while($data = $hasil->fetch_assoc()) {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_seqn]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_project]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_id]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_ketua]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_ketua_code]");
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_ketua_nidn]");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_prodi]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_fakultas]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_keahlian]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_judul]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_analisituasi]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_tinjauanpustaka]");
       $CELL = "N"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_masalah]");
       $CELL = "O"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_tujuan]");
       $CELL = "P"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_manfaat]");
       $CELL = "Q"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_kerangka]");
       $CELL = "R"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_strategis]");
       $CELL = "S"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_keterkaitan]");
       $CELL = "T"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_metoda]");
       $CELL = "U"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_luaran]");
       $CELL = "V"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_evaluasi]");
       $CELL = "W"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_jadwal]");
       $CELL = "X"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_daftarpustaka]");
       $CELL = "Y"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_uploadfile]");
       $CELL = "Z"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_status]");
       $CELL = "AA"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_timestamp]");
       $CELL = "AB"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_opr]");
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
  $opr=$_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
  $sts=6;
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE ppm_project ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($sts != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_status > '$sts' ";
    }
    else {
     $cmd_count .= " AND (ppm_status > '$sts' ')";
   }
   $flag_first++; 
 }
 if($type_user != "admin") {
    $id_dosen=dosen_name_from_userid($conn,$opr); 
    if($flag_first == 0) { 
     $cmd_count = " WHERE ppm_ketua_code = '$id_dosen'  ";
    }
    else {
     $cmd_count .= " AND (ppm_ketua_code = '$id_dosen') ";
   }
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
   //print "$cmd_sql";
   print "<br><font size=4><b>Laporan Penelitian/Pengabdian</b></font><br> \n"; 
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

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>PPM ID</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Ketua</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Judul</b></font></td>"; 

  
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Dokumen File</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Surat Tugas</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Luaran</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Report</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Status</b></font></td>"; 
 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Action</b></font></td>"; 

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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_code]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua_nidn]</font></td> \n"; 
     $prodi = prodi_name($conn,$data['ppm_prodi']); 
     $fakultas = fakultas_name($conn,$data['ppm_fakultas']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_ketua] \n"; 
     print "<br>$prodi<br>$fakultas</font></td> \n";  
    
   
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
           case "jpg": print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/icon-image-128.png\" width=32><br>$extfile</a>< TEST/font></td>";
                       break;
           case "mp3": print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/icon_mp3-128.png\" width=32><br>$extfile</a></font></td>";
                       break;
                       
           case "pdf":
                       print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/icon_pdf2.png\" width=32><br>$extfile</a></font></td>";
                       break;
           case "xlsx":
           case "xls":
                       print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/excel_2007_color.png\" width=32><br>$extfile</a></font></td>";
                       break;
           case "docx":
           case "doc":
                       print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/icon_word_2.png\" width=32><br>$extfile</a></font></td>";
                       break;
           default :
                       print "<td  align=\"center\"><font size=2 face=\"arial\" ><a href=\"$nilai\" target=\"_new\">";
                       print "<img src=\"images/attachment-icon.png\" width=32><br>$extfile</a></font></td>";
        }        
     }
     print "</tr></table>\n";
     } else {
        print "--no file--";
     }
     print "</font></td> \n"; 
     //-----------------
     $sts = status_proposal($data['ppm_status']);
     print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >\n"; 
     $file_name=get_document_file($conn,$data['ppm_id'],"SK");
         if($file_name != "") {
            list($docid,$namaf) = explode(";",$file_name);
            print "<a href=\"$namaf\"><img src=\"images/skicon.png\" width=\"35\"><br>SK</a> <br>";
                  
         } else {  
           
         }
     print "</font></td> \n";  
     print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >";   
     $luaran=get_luaran_file($conn,$data['ppm_id'],$cat);
     if($luaran != "") {
         $no=0; 
         //print "$luaran";
         $lrn = explode("::",$luaran);
         foreach ($lrn as $value) {
            $no++;
            list($id,$doc,$cate) = explode(";",$value);
            //print "$no $id $doc $cate <br>";
            print "<a href=\"$doc\"><img src=\"images/$cate.png\"  width=\"35\"></a>\n";
         }
         
     } else {
         print "<font color=\"RED\">belum ada</font><br>";
         
     }
     if($type_user != "admin" AND $id_dosen== $data['ppm_ketua_code']) {     
          if($data['ppm_status'] >= 7 AND $data['ppm_status'] < 9) {     
                  print "<br><a href=\"luaran.php?proc=add&ppmid=$data[ppm_id]&asal=ppm_report.php\">";
                  print "<input type=\"button\" value=\"+ Upload\" style=\"background-color:cyan;color:black;width:80px;
height:36px;\"></a>";
                  print "<a href=\"luaran.php?ppmid=$data[ppm_id]&asal=ppm_report.php\">";
                  print "<input type=\"button\" value=\"Edit\" style=\"background-color:cyan;color:black;width:80px;
height:36px;\"></a>";
          }
     }
     print "</font></td> \n"; 
     print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >";
   
         if($data['ppm_status'] >= 7 ) {
            $file_name=get_document_file($conn,$data['ppm_id'],"RPT");
            if($file_name != "") {
               list($docid,$namaf) = explode(";",$file_name);
               print "<a href=\"$namaf\"><img src=\"images/report.png\" width=\"35\"><br>RPT</a> <br>";
               
               if($data['ppm_status'] <= 8 AND $type_user != "admin"  AND $id_dosen== $data['ppm_ketua_code']) {
                  print "<a href=\"ppm_doc.php?proc=add&ppmid=$data[ppm_id]&cat=RPT&asal=ppm_report.php\">";
                  print "<input type=\"button\" value=\"Ganti\" style=\"background-color:blue;color:white;width:60px;height:30px;\"></a>";
               }   
            } else {  
                print "<font color=\"RED\">belum ada</font><br>";
                if($type_user != "admin" AND $id_dosen== $data['ppm_ketua_code']) {
              
                  print "<a href=\"ppm_doc.php?proc=add&ppmid=$data[ppm_id]&cat=RPT&asal=ppm_report.php\">";
                  print "<input type=\"button\" value=\"Upload Laporan\" style=\"background-color:blue;color:white;width:128px;
height:30px;\"></a>";
               }
            }
         }
     
     print "</font></td> \n"; 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[ppm_status]-$sts </font></td> \n";   
     print "<td align=\"center\">";  
     if($type_user != "admin" AND $id_dosen== $data['ppm_ketua_code']) { 
        if($data['ppm_status'] >= 7 AND $data['ppm_status'] < 9) {
          print "<img src=\"images/lapor-icon.png\" width=\"35\">";        
          print "<br><a href=\"ppm_report.php?proc=lapor&id=$data[ppm_seqn]&asal=ppm_report.php\">";
          print "<input type=\"button\" value=\"Kirim\" style=\"background-color:cyan;color:black;width:80px;
height:36px;\"></a>";
        } 
      } 
      if($type_user == "admin") {  
        if( $data['ppm_status'] == 9) { 
          print "<img src=\"images/verification.png\" width=\"35\">";        
          print "<br><a href=\"ppm_report.php?proc=verify&ppmid=$data[ppm_id]&asal=ppm_report.php\">";
          print "<input type=\"button\" value=\"Verify\" style=\"background-color:cyan;color:black;width:80px;
height:36px;\"></a>";
        } 
      }          
      
     print "</td>\n"; 
     
     print "</tr>\n";  
   }  
   if($no == 0) { 
   print "<tr><td colspan=\"28\" align=\"center\"><font face=\"arial\" size=2 >No Data </font></td></tr>\n"; 
      } 
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$ppm_seqn,$ppm_project,$ppm_id,$ppm_ketua,$ppm_ketua_code,$ppm_ketua_nidn,$ppm_prodi,$ppm_fakultas,$ppm_keahlian,$ppm_judul,$ppm_analisituasi,$ppm_tinjauanpustaka,$ppm_masalah,$ppm_tujuan,$ppm_manfaat,$ppm_kerangka,$ppm_strategis,$ppm_keterkaitan,$ppm_metoda,$ppm_luaran,$ppm_evaluasi,$ppm_jadwal,$ppm_daftarpustaka,$ppm_uploadfile,$ppm_status,$ppm_timestamp,$ppm_opr)  { 
$jenis = get_jenisproject($conn,$ppm_project);
$cmd_sql ="INSERT INTO ppm ( ppm_project,ppm_jenis,ppm_id,ppm_ketua,ppm_ketua_code,ppm_ketua_nidn,ppm_prodi,ppm_fakultas,ppm_keahlian,ppm_judul,ppm_analisituasi,ppm_tinjauanpustaka,ppm_masalah,ppm_tujuan,ppm_manfaat,ppm_kerangka,ppm_strategis,ppm_keterkaitan,ppm_metoda,ppm_luaran,ppm_evaluasi,ppm_jadwal,ppm_daftarpustaka,ppm_uploadfile,ppm_opr) VALUE ('$ppm_project','$jenis','$ppm_id','$ppm_ketua','$ppm_ketua_code','$ppm_ketua_nidn','$ppm_prodi','$ppm_fakultas','$ppm_keahlian','$ppm_judul','$ppm_analisituasi','$ppm_tinjauanpustaka','$ppm_masalah','$ppm_tujuan','$ppm_manfaat','$ppm_kerangka','$ppm_strategis','$ppm_keterkaitan','$ppm_metoda','$ppm_luaran','$ppm_evaluasi','$ppm_jadwal','$ppm_daftarpustaka','$ppm_uploadfile','$ppm_opr') "; 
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
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$ppm_seqn,$ppm_project,$ppm_id,$ppm_ketua,$ppm_ketua_code,$ppm_ketua_nidn,$ppm_prodi,$ppm_fakultas,$ppm_keahlian,$ppm_judul,$ppm_analisituasi,$ppm_tinjauanpustaka,$ppm_masalah,$ppm_tujuan,$ppm_manfaat,$ppm_kerangka,$ppm_strategis,$ppm_keterkaitan,$ppm_metoda,$ppm_luaran,$ppm_evaluasi,$ppm_jadwal,$ppm_daftarpustaka,$ppm_uploadfile,$ppm_status,$ppm_timestamp,$ppm_opr) { 
   $id = $_REQUEST['id']; 
   $jenis = get_jenisproject($conn,$ppm_project);
$cmd_sql ="UPDATE ppm set ppm_project='$ppm_project',ppm_id='$ppm_id',ppm_ketua='$ppm_ketua',ppm_ketua_code='$ppm_ketua_code',ppm_ketua_nidn='$ppm_ketua_nidn',ppm_prodi='$ppm_prodi',ppm_fakultas='$ppm_fakultas',ppm_keahlian='$ppm_keahlian',ppm_judul='$ppm_judul',ppm_analisituasi='$ppm_analisituasi',ppm_tinjauanpustaka='$ppm_tinjauanpustaka',ppm_masalah='$ppm_masalah',ppm_tujuan='$ppm_tujuan',ppm_manfaat='$ppm_manfaat',ppm_kerangka='$ppm_kerangka',ppm_strategis='$ppm_strategis',ppm_keterkaitan='$ppm_keterkaitan',ppm_metoda='$ppm_metoda',ppm_luaran='$ppm_luaran',ppm_evaluasi='$ppm_evaluasi',ppm_jadwal='$ppm_jadwal',ppm_daftarpustaka='$ppm_daftarpustaka',ppm_uploadfile='$ppm_uploadfile',ppm_status='$ppm_status',ppm_opr='$ppm_opr' where ppm_seqn= '$id'";
   //print "$cmd_sql";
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
//  FUNCTION LIST Luaran Doc
//-------------------------------------------
function list_luaran($conn,$ppmid) { 
  $opr=$_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
  $asal = $_REQUEST['asal'] ?? '';
  // Access Control List 
  $cmd_sql = "SELECT * from ppm_luaran WHERE luaran_pmid='$ppmid' ";

   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>No</b></font></td>"; 

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>PPM ID</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Jenis Luaran</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Deskripsi Publisher</b></font></td>"; 

  
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Tanggal</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Link Luaran</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Doc Luaran</b></font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Verified</b></font></td>";
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Action</b></font></td>";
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" ><a href=\"$data[luaran_link]\">Link Luaran</font></td> \n";  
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
     if($data['luaran_verify']== "0") {
       $sts="tidak";
       print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >$sts</font></td> \n";
       print "<td>&nbsp;&nbsp;"; 
       print "<a href=\"ppm_report.php?id=$data[luaran_id]&proc=luaranok&asal=$asal&ppmid=$data[luaran_pmid]\">";
       print "<input type=\"button\" value=\"Verifikasi\">";
       print "</a>"; 
     } 
     if($data['luaran_verify']== "1") {
       print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" ><";
       print "img src=\"images/checked.png\" width=\"25\"></font></td> \n";
       print "<td>&nbsp;&nbsp;"; 
       print "<a href=\"ppm_report.php?id=$data[luaran_id]&proc=luaranbtl&asal=$asal&ppmid=$data[luaran_pmid]\">";
       print "<input type=\"button\" value=\"Batal\">";
       print "</a>"; 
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
//  FUNCTION LIST DATA
//-------------------------------------------
function list_doc_laporan($conn,$ppmid) { 
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $cmd_sql = "SELECT * from ppm_doc WHERE doc_pmid='$ppmid' AND doc_category <> 'SK' ";
// Filter 
  
   print "<br><font size=4><b>Document PPM</b></font><br> \n"; 
   
  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">No</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">doc_id</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">PPMID</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Katagori</font></td>"; 
   
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Deskripsi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Tanggal</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Link</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Dokumen</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\">Verikasi</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Opr</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">TM</font></td>"; 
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
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_pmid]</font></td> \n"; 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_category]</font></td> \n";  
      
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
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_verify]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_opr]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[doc_tm]</font></td> \n";  
 
     if($data['doc_verify']== "0") {
       $sts="tidak";
       print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" >$sts</font></td> \n";
       print "<td>&nbsp;&nbsp;"; 
       print "<a href=\"ppm_report.php?id=$data[doc_id]&proc=laporanok&asal=$asal&ppmid=$data[doc_pmid]\">";
       print "<input type=\"button\" value=\"Verifikasi\">";
       print "</a>"; 
     } 
     if($data['doc_verify']== "1") {
       print "<td valign=\"top\" align=\"center\"><font size=2 face=\"arial\" ><";
       print "img src=\"images/checked.png\" width=\"25\"></font></td> \n";
       print "<td>&nbsp;&nbsp;"; 
       print "<a href=\"ppm_report.php?id=$data[doc_id]&proc=laporanbtl&asal=$asal&ppmid=$data[doc_pmid]\">";
       print "<input type=\"button\" value=\"Batal\">";
       print "</a>"; 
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
  $cmd_sql = "SELECT * from ppm  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE ppm_project ='$filter'\n"; 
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
       $pdf->Cell(0,1,"$data[ppm_seqn]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_project]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua_code]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua_nidn]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_prodi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_fakultas]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_keahlian]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_judul]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_analisituasi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_tinjauanpustaka]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_masalah]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_tujuan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_manfaat]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_kerangka]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_strategis]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=450;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_keterkaitan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=475;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_metoda]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=500;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_luaran]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=525;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_evaluasi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=550;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_jadwal]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=575;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_daftarpustaka]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=600;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_uploadfile]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=625;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=650;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_timestamp]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=675;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm.pdf","D");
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
  $pdf->Cell(0,1,"List of ppm",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_seqn",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_project",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_ketua",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_ketua_code",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_ketua_nidn",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_prodi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_fakultas",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_keahlian",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_judul",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_analisituasi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_tinjauanpustaka",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_masalah",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_tujuan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_manfaat",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_kerangka",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_strategis",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=450;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_keterkaitan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=475;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_metoda",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=500;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_luaran",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=525;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_evaluasi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=550;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_jadwal",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=575;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_daftarpustaka",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=600;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_uploadfile",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=625;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=650;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_timestamp",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=675;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_opr",0,1,"L"); 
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
  $cmd_sql = "SELECT * from ppm  WHERE ppm_seqn ='$id' ";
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
       $pdf->Cell(0,1,"ppm_seqn",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_seqn]",0,1,"L"); 
       $yh=10;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_project",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_project]",0,1,"L"); 
       $yh=15;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_id",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_id]",0,1,"L"); 
       $yh=20;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_ketua",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua]",0,1,"L"); 
       $yh=25;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_ketua_code",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua_code]",0,1,"L"); 
       $yh=30;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_ketua_nidn",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_ketua_nidn]",0,1,"L"); 
       $yh=35;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_prodi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_prodi]",0,1,"L"); 
       $yh=40;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_fakultas",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_fakultas]",0,1,"L"); 
       $yh=45;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_keahlian",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_keahlian]",0,1,"L"); 
       $yh=50;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_judul",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_judul]",0,1,"L"); 
       $yh=55;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_analisituasi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_analisituasi]",0,1,"L"); 
       $yh=60;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_tinjauanpustaka",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_tinjauanpustaka]",0,1,"L"); 
       $yh=65;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_masalah",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_masalah]",0,1,"L"); 
       $yh=70;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_tujuan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_tujuan]",0,1,"L"); 
       $yh=75;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_manfaat",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_manfaat]",0,1,"L"); 
       $yh=80;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_kerangka",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_kerangka]",0,1,"L"); 
       $yh=85;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_strategis",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_strategis]",0,1,"L"); 
       $yh=90;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_keterkaitan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_keterkaitan]",0,1,"L"); 
       $yh=95;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_metoda",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_metoda]",0,1,"L"); 
       $yh=100;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_luaran",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_luaran]",0,1,"L"); 
       $yh=105;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_evaluasi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_evaluasi]",0,1,"L"); 
       $yh=110;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_jadwal",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_jadwal]",0,1,"L"); 
       $yh=115;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_daftarpustaka",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_daftarpustaka]",0,1,"L"); 
       $yh=120;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_uploadfile",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_uploadfile]",0,1,"L"); 
       $yh=125;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_status]",0,1,"L"); 
       $yh=130;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_timestamp",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_timestamp]",0,1,"L"); 
       $yh=135;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_opr",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_opr]",0,1,"L"); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_ppm.pdf","D");
//-------------------------------------------
}   

?>
