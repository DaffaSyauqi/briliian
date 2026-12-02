<?php 
//--------------------------------------------------------
//  Program File Name:dosen.php 
//  Created by MyCode Generator Author:rgunawan@yahoo.com 
//  With Session:  YES
//  With Search capabilities on:  dosen_name,dosen_NIDN 
//  Download data with excel format capabilities  
//  
//  For Excel format list more than 26 columns, please
//  - Put Class PHPExcel in directory Class
//  - Put picture excel_icon.png in images directory
//  Date :2016-Feb-23 
//  Version :1.20
//  Date :rgunawan@yahoo.com 
//--------------------------------------------------------
session_start();
$module_name= "dosen";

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
$type_user=$_SESSION['type_user'];

require_once "config/db_function.php";
require_once "include_function.php";
$conn=db_function();

// Program Studi
$prodi=get_user_prodi($conn,$userid);
 
if ($type_user == "Superuser") {
  $filter = $prodi;
} else {
  $filter = $_REQUEST['filter'];
}
// ------------------------------------------------------------------------------------------------------ 
//    Access Control List 
//    1 = allow  0 = not allow 
//    add;edit;delete;view;report 
// ------------------------------------------------------------------------------------------------------ 
$ACL="1;1;1;1;1;"; 
if($type_user <> "admin") {
    $ACL = get_access_module($conn,$module_name,$type_user);
} 

list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
// ------------------------------------------------------------------------------------------------------- 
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

            <!-- Pembatasan Ukuran Foto -->
            <script src="jquery/jquery.min.js"></script>
            <script>
$(document).ready(function() {
        $("#dosen_photo").on('change', function() {
          //Get count of selected files
          var countFiles = $(this)[0].files.length;
          var imgPath = $(this)[0].value;
          var extn = imgPath.substring(imgPath.lastIndexOf('.') + 1).toLowerCase();
          var image_holder = $("#image-holder");
          image_holder.empty();
          if(this.files[0].size > 500000) {
              //this.getElementById(fileUpload).value = "Kosong";
               alert("Ukuran File terlalu besar! > 500 KB ");
               //alert("Ukuran File > 500 MB " + this.files[0].size);
               $("#dosen_photo").val('');
              exit;
          }
          if (extn == "gif" || extn == "png" || extn == "jpg" || extn == "jpeg") {
            if (typeof(FileReader) != "undefined") {
              //loop for each file selected for uploaded.
              for (var i = 0; i < countFiles; i++) 
              {
                var reader = new FileReader();
                reader.onload = function(e) {
                  $("<img />", {
                    "src": e.target.result,
                    "width": "100px",
                    "class": "thumb-image"
                  }).appendTo(image_holder);
                }
                image_holder.show();
                reader.readAsDataURL($(this)[0].files[i]);
              }
            } else {
              alert("This browser does not support FileReader.");
            }
          } else {
            alert("Hanya Pilih file gambar Saja. ");
            $("#dosen_photo").val('');
          }
        });
      });
</script>
           

<?php 

} 
//print "Test-004<br>\n"; 
/* Contoh Perintah print "<script>DateInput('mail_date', true, 'YYYY/MM/DD')</script>"; */
//Jumlah list tiap page;
$JUM = 50;
if (($_REQUEST['awal'] ?? '') == "") {
   $AWAL=0; 
} 
else { 
   $AWAL = $_REQUEST['awal'] ?? 0;
} 


if($proc == "") { 
//List Table dosen 
   print "<td>";
   //List Table module_access 
   if($add == 1 ) {
      print "<a href=\"javascript:editWindow('dosen.php?proc=add&asal=dosen.php')\">";  
      print "<font face=\"arial\"><img src=\"images/new_circle_icon_black.png\" width=\"45\"></a>&nbsp;";
   }
   print "<a href=\"index.php\" target=\"_parent\"><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=excel&filter=$filter&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/excel_2007_color.png\" width=\"45\"></a> </font> ";  
   //print "  &nbsp;<a href=\"$_SERVER[PHP_SELF]?proc=pdf&filter=$_REQUEST[filter]&kyw=$_REQUEST[kyw]\"><font face=\"arial\"><img src=\"images/iconpdf.png\" width=\"45\"></a> </font> ";  
   print " </td>";  
   $hsl_list=list_data($conn,$filter,$_REQUEST['kyw'],$AWAL,$JUM,$ACL); 
 } 
//--------------------------------------------
if($proc == "statistik") {
  print "<a href=\"monitoring.php\" ><font face=\"arial\"><img src=\"images/news-back-icon.png\" width=\"45\"></a> </font> ";
  print "<center>";  
  statistik_dosen($conn,$filter,$_REQUEST['kyw'],$AWAL,$JUM);
  print "</center>\n"; 
}  
//-------- Add Form -------------------------- 
if($proc == "add") { 
     if($type_user == "admin" OR $type_user == "Superuser") {
 
         print "<center><font size=4 face=\"arial\"><b> Add Dosen Program Studi </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         //print "<tr><td><font face=\"arial\" size=2 ><b>dosen_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_id\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"arial\" size=3 >";
         $prodi = opt_prodi($conn,$id);
         if($type_user == "Superuser") {
            // Program Studi
            $prodi=get_user_prodi($conn,$userid);
            $prodi_name=prodi_name($conn,$prodi);
            print "<input type=\"hidden\" name=\"dosen_prodi\" value=\"$prodi\"><b>$prodi_name</b> \n"; 
         } else {
           print "<select name=\"dosen_prodi\" >$prodi</select> \n"; 
         }
         print "</td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Dosen</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_name\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Gelar Akademik [depan]</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title_depan\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Gelar Akademik [belakang]</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Foto</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<div  id=\"image-holder\"></div><br>";
         print "<input type=\"FILE\" id=\"dosen_photo\" name=\"dosen_photo\" value=\"$isi\" ><br>";         
         print "</td></tr>\n"; 
         $pangkat=opt_pangkat($conn,$id);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jabatan</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"dosen_jabatan\" >$pangkat</select></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"dosen_NIDN\" value=\"$isi\" ></td></tr>\n"; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIK</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"dosen_NIK\" value=\"$isi\" ></td></tr>\n"; 
         
         print "<tr><td><font face=\"arial\" size=2 ><b>Telepon </b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"dosen_celular\" value=\"$isi\" ></td></tr>\n";
         print "<tr><td><font face=\"arial\" size=2 ><b>Email </b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"dosen_email\" value=\"$isi\" ></td></tr>\n";  
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Alamat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea name=\"dosen_alamat\" cols=\"40\" rows=\"3\" ></textarea></td></tr>\n"; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Expertise</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea name=\"dosen_expertise\" cols=40 rows=4 >Tuliskan disini..</textarea></td></tr>\n"; 
          
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"text\" name=\"dosen_status\" value=\"TETAP\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"add_handler\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";
       } 
       else {
         print "<font face=\"arial\" size=3> ";
         print "<center><br> Warning: Anda tidak dapat melakukan proses lebih lanjut !<br>";
         print "<img src=\"images/Warning.png\" width=\"100\">";
         print "<br> Tidak cukup otoritas untuk melakukan proses<br>"; 

       }  
       $asal = $_REQUEST['asal'] ?? '';
       print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Add Handler -------------------------- 
if($proc == "add_handler") { 
   print "<center>Saving ....<br>\n"; 
   $ufile_name = $_FILES["dosen_photo"]["name"];  
   if ($ufile_name != "") {
       $aa=explode(".",$ufile_name);
       $timetag= date("Ymdhis");
       $ufile_name = $aa[0].$timetag.".".$aa[1];
       $pathfile = "photo_dosen/$ufile_name";
       move_uploaded_file($_FILES["dosen_photo"]["tmp_name"],$pathfile);
       print "<br>Upload Nama File:  $pathfile</font><br>\n";
    }
       add_data ($conn,$_POST['dosen_id'],$_POST['dosen_prodi'],$_POST['dosen_name'],$_POST['dosen_title_depan'],$_POST['dosen_title'],$pathfile,$_POST['dosen_jabatan'],$_POST['dosen_NIDN'],$_POST['dosen_NIK'],$_POST['dosen_expertise'],$_POST['dosen_celular'],$_POST['dosen_alamat'],$_POST['dosen_email'],$_POST['dosen_tm'],$userid,$_POST['dosen_status'])   ;
  
   $asal = $_REQUEST['asal'] ?? '';
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") { 
   print "<center>Updating ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $asal = $_REQUEST['asal'] ?? '';
   $filter = $_REQUEST['filter'];
   $ufile_name = $_FILES["dosen_photo"]["name"];  
   if ($ufile_name != "") {
           $aa=explode(".",$ufile_name);
           $timetag= date("Ymdhis");
           $ufile_name = $aa[0].$timetag.".".$aa[1];
           $pathfile = "photo_dosen/$ufile_name";
           move_uploaded_file($_FILES["dosen_photo"]["tmp_name"],$pathfile);
           print "<center><br>Nama File:  $pathfile</font><br>\n";
   }
   else {
      $pathfile = $_POST['dosen_photo2'];
   } 
   edit_data ($conn,$_POST['dosen_id'],$_POST['dosen_prodi'],$_POST['dosen_name'],$_POST['dosen_title_depan'],$_POST['dosen_title'],$pathfile,$_POST['dosen_jabatan'],$_POST['dosen_NIDN'],$_POST['dosen_NIK'],$_POST['dosen_expertise'],$_POST['dosen_celular'],$_POST['dosen_alamat'],$_POST['dosen_email'],$_POST['dosen_tm'],$userid,$_POST['dosen_status']);
   $asal = $_REQUEST['asal'] ?? '';
   $asal .= "?awal=".$_REQUEST['awal']."&filter=$filter"; 
   print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Edit Form -------------------------- 
if($proc == "edit") { 
     $id = $_REQUEST['id']; 
     $asal = $_REQUEST['asal'] ?? '';
     $filter = $_REQUEST['filter'];
     $cmd_sql = "SELECT * from dosen  where dosen_id ='$id' ";      
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data=$hasil->fetch_assoc())    
       {     
         print "<center><font size=4 face=\"arial\"><b> Edit Profile Dosen </b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\" ENCTYPE=\"multipart/form-data\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['dosen_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>ID</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<input type=\"hidden\" name=\"dosen_id\" value=\"$data[dosen_id]\" READONLY></td></tr>\n"; 
         $prodi = opt_prodi($conn,$data['dosen_prodi']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"dosen_prodi\" >$prodi</select></td></tr>\n"; 
 $isi = $data['dosen_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Dosen</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_name\" value=\"$isi\" ></td></tr>\n"; 
          $isi = $data['dosen_title_depan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Gelar Akademik [depan]</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title_depan\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Gelar Akademik [belakang]</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_photo']; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Foto</b></font><br>";
         print "<input type=\"hidden\" name=\"dosen_photo2\" value=\"$isi\" ><font face=\"arial\" size=2 > <img src=\"$isi\" width=\"70\">\n"; 
         print "</td><td bgcolor=\"#ffffc6\" valign=\"TOP\">";
         print "<font face=\"arial\" size=2 >Ganti Foto </font>";
         print "<div  id=\"image-holder\"></div>";
         print "<input type=\"FILE\" name=\"dosen_photo\" id=\"dosen_photo\"></font></td></tr>\n"; 
 $isi = $data['dosen_jabatan']; 
         $pangkat=opt_pangkat($conn,$data['dosen_jabatan']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jabatan</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<select name=\"dosen_jabatan\"  >$pangkat</select></td></tr>\n"; 
 $isi = $data['dosen_NIDN']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_NIDN\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_NIK']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIK</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_NIK\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_expertise']; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Expertise/Kompetensi</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea name=\"dosen_expertise\" rows=5 cols=40>$isi</textarea></td></tr>\n"; 
         $isi = $data['dosen_celular']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Telepon</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_celular\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Email</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_email\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_alamat']; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Alamat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<textarea name=\"dosen_alamat\" cols=\"40\" rows=\"3\" >$isi</textarea> </td></tr>\n"; 
         $isi = $data['dosen_tm']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>dosen_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_tm\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_opr']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>dosen_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_opr\" value=\"$isi\" ></td></tr>\n"; 
         $isi = $data['dosen_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">\n"; 
         print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">\n"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']."&filter=$filter"; 
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
 }    
//-------- Delete Form -------------------------- 
if($proc == "delete") { 
     $id = $_REQUEST['id']; 
     $cmd_sql = "SELECT * from dosen  where dosen_id ='$id' ";    
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data=$hasil->fetch_assoc())     
       {     
         print "<center><font size=4 face=\"arial\"><b> Delete This Item !</blink>, Are you sure? </b></b></font><br><br>\n";   
         print "<form action=\"$_SERVER[PHP_SELF]\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
 $isi = $data['dosen_id']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_id\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_prodi']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_prodi</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_prodi\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_name</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_name\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_title']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_title</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_photo']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_photo</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_photo\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_jabatan']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_jabatan</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_jabatan\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_NIDN']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_NIDN</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_NIDN\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_NIK']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_NIK</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_NIK\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_expertise']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_expertise</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_expertise\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_celular']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_celular</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_celular\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_alamat']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_alamat</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_alamat\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_tm</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_tm\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_opr</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_opr\" value=\"$isi\" ></td></tr>\n"; 
 $isi = $data['dosen_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>dosen_status</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_status\" value=\"$isi\" ></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"delete_handler\">"; 
         print "<input type=\"hidden\" name=\"id\" value=\"$id\">"; 
         print "<input type=\"hidden\" name=\"awal\" value=\"$_REQUEST[awal]\">"; 
         print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"DELETE\"></td></tr>\n"; 
         print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']; 
      print "<center>"; 
      print "<br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'>\n"; 
 }    
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") { 
   print "<center>"; 
   print "DELETING ....<br>\n"; 
   $id = $_REQUEST['id']; 
   $cmd_sql ="DELETE FROM dosen   where dosen_id= '$id'";
   $hasil = $conn->query($cmd_sql);   
   if($hasil) { 
       print "OK. This item permanently DELETED.<br>";
       print "<br><img src=\"images/ok2.png\" width=\"100\"><br>"; 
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
   $asal = $_REQUEST['asal'] ?? '';
   $filter = $_REQUEST['filter'];
   $cmd_sql ="SELECT * FROM dosen   WHERE dosen_id= '$id'";
   $hasil = $conn->query($cmd_sql) ; 
   if($hasil) { 
       //print "OK.<br>"; 
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
   } 
     if ($hasil = $conn->query($cmd_sql)) {   
       while($data=$hasil->fetch_assoc())   
       {     
         print "<center><font size=4 face=\"arial\"><b> View Dosen Detail </b></font><br><br>\n";   
         print "<form action=\"\" method=\"post\">\n";   
         print "<table border=1 style=\"border-collapse:collapse\" cellpadding=3>\n";   
         $isi = $data['dosen_id']; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>dosen_id</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_id\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['dosen_prodi']; 
         $nama_prodi=prodi_name($conn,$data['dosen_prodi']); 
         print "<tr><td><font face=\"arial\" size=2 ><b>Program Studi</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 > $nama_prodi</font></td></tr>\n"; 
         $isi = $data['dosen_name']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Nama Dosen</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<font face=\"courier\" size=3 >$data[dosen_title_depan] $isi $data[dosen_title]</font></font></td></tr>\n"; 
         //$isi = $data[dosen_title]; 
         //print "<tr><td><font face=\"arial\" size=2 ><b>Gelar</b></font></td><td bgcolor=\"#ffffc6\"><input type=\"text\" name=\"dosen_title\" value=\"$isi\" readonly></td></tr>\n"; 
         $isi = $data['dosen_photo']; 
         if($data['dosen_photo'] == "") {
            $photo = "photo_dosen/photo_not_available.png";
         } else {
            $photo = $data['dosen_photo'];
         }
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Photo</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<img src=\"$photo\" width=\"200\"></td></tr>\n"; 
         $isi = $data['dosen_jabatan']; 
         $nama_pangkat=pangkat_name($conn,$data['dosen_jabatan']);
         print "<tr><td><font face=\"arial\" size=2 ><b>Jabatan</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<font face=\"courier\" size=3 >$nama_pangkat</font></td></tr>\n"; 
         $isi = $data['dosen_NIDN']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIDN</b></font></td>";
         print "<td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_NIK']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>NIK</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_expertise']; 
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Expertise</b></font></td><td bgcolor=\"#ffffc6\">";
         $exp1=nl2br($isi);
         print "<font face=\"courier\" size=2 ><font face=\"courier\" size=3 >$exp1</font></font></td></tr>\n"; 
         $isi = $data['dosen_celular']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Telephone</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_alamat']; 
         $al = nl2br($isi);
         print "<tr><td valign=\"TOP\"><font face=\"arial\" size=2 ><b>Alamat</b></font></td><td bgcolor=\"#ffffc6\">";
         print "<font face=\"courier\" size=3 >$al</font></td></tr>\n"; 
          $isi = $data['dosen_email']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Email</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_tm']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Last Update</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_opr']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Opr</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         $isi = $data['dosen_status']; 
         print "<tr><td><font face=\"arial\" size=2 ><b>Status</b></font></td><td bgcolor=\"#ffffc6\"><font face=\"courier\" size=3 >$isi</font></td></tr>\n"; 
         print "<input type=\"hidden\" name=\"proc\" value=\"edit_handler\">"; 
     // print "<tr><td>&nbsp;</td><td bgcolor=\"#ffffc6\"> <input type=\"submit\" name=\"submit\" value=\"Save\"></td></tr>\n"; 
        print "</table></form></center>\n";  
      }   
    }   
      $asal = $_REQUEST['asal'] ?? '';
      $asal .= "?awal=".$_REQUEST['awal']."&filter=$filter";
      print "<center><br><input type=\"button\" name=proc1 value=\"Close\" onClick='tutupWindow(\"$asal\")'></center>\n"; 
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
->setCellValue($B,"dosen")
->setCellValue($C, PHPExcel_Shared_Date::PHPToExcel( gmmktime(0,0,0,date('m'),date('d'),date('Y')) ))
->getStyle($C)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_DATE_XLSX15);
 $objPHPExcel->getActiveSheet()->setTitle("dosen"); 
 $nm_file="table_dosen.xlsx"; 
  $cmd_sql = "SELECT * from dosen  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if (($_REQUEST['filter'] ?? '') != "") {
    $cmd_count = " WHERE dosen_prodi ='$_REQUEST[filter]'\n"; 
    $flag_first++; 
 }  
 if (($_REQUEST['kyw'] ?? '') != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_name LIKE '%$_REQUEST[kyw]%'  OR dosen_NIDN LIKE '%$_REQUEST[kyw]%'";
    }
    else {
     $cmd_count .= " AND (dosen_name LIKE '%$_REQUEST[kyw]%'  OR dosen_NIDN LIKE '%$_REQUEST[kyw]%' )";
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_id");
    $objPHPExcel->getActiveSheet()->getColumnDimension("B")->setAutoSize(true); 
    $CELL = "C"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_prodi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("C")->setAutoSize(true); 
    $CELL = "D"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_name");
    $objPHPExcel->getActiveSheet()->getColumnDimension("D")->setAutoSize(true); 
    $CELL = "E"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_title");
    $objPHPExcel->getActiveSheet()->getColumnDimension("E")->setAutoSize(true); 
    $CELL = "F"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_photo");
    $objPHPExcel->getActiveSheet()->getColumnDimension("F")->setAutoSize(true); 
    $CELL = "G"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_jabatan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("G")->setAutoSize(true); 
    $CELL = "H"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_NIDN");
    $objPHPExcel->getActiveSheet()->getColumnDimension("H")->setAutoSize(true); 
    $CELL = "I"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_NIK");
    $objPHPExcel->getActiveSheet()->getColumnDimension("I")->setAutoSize(true); 
    $CELL = "J"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_expertise");
    $objPHPExcel->getActiveSheet()->getColumnDimension("J")->setAutoSize(true); 
    $CELL = "K"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_celular");
    $objPHPExcel->getActiveSheet()->getColumnDimension("K")->setAutoSize(true); 
    $CELL = "L"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_alamat");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_tm");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
    $CELL = "N"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("N")->setAutoSize(true); 
    $CELL = "O"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","dosen_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("O")->setAutoSize(true); 
   $firstrow_akhir=$CELL  ; 
  $no=0;
  while($data=$hasil->fetch_assoc())  
   {  
       $no++;  
       $i++; 
       $CELL = "A"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$no");
       $CELL = "B"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_id]");
       $CELL = "C"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_prodi]");
       $CELL = "D"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_name]");
       $CELL = "E"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_title]");
       $CELL = "F"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_photo]");
       $nama_pangkat = pangkat_name($conn,$data['dosen_jabatan']);
       $CELL = "G"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$nama_pangkat");
       $CELL = "H"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_NIDN]");
       $CELL = "I"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_NIK]");
       $CELL = "J"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_expertise]");
       $CELL = "K"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_celular]");
       $CELL = "L"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_alamat]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_tm]");
       $CELL = "N"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_opr]");
       $CELL = "O"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[dosen_status]");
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
  $cmd_sql = "SELECT DISTINCT(dosen_prodi) FROM dosen  ";  
  $opt ="<option value=\"\">Semua Prodi</option>";  
  if ($hasil = $conn->query($cmd_sql)) {   
     while($data=$hasil->fetch_assoc())   { 
        $ds = $data['dosen_prodi'];
        $nama_prodi=prodi_name($conn,$ds);
        $opt .= "<option value=\"$ds\" ";  
        if ($clientid == "$ds") {   
            $opt .= "SELECTED " ;  
        } 
        $opt .= " >$nama_prodi</option>\n";  
      } 
   } 
   return $opt;  
}  
//-------------------------------------------
//  FUNCTION LIST DATA
//-------------------------------------------
function list_data($conn,$filter,$kyw,$AWAL,$JUM,$ACL) { 
  $cmd_count = "";
  $userid= $_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
  // Program Studi
  $prodi=get_user_prodi($conn,$userid);
  // Access Control List 
  list($add,$edit,$delete,$view,$report)=explode(";",$ACL); 
  $type_user=$_SESSION['type_user'];
  $cmd_sql = "SELECT * from dosen  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE dosen_prodi ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 if ($type_user == "Superuser") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_prodi='$prodi'";
    }
    else {
     $cmd_count .= " AND dosen_prodi='$prodi'";
   }
   $flag_first++; 
 }
 if($type_user == 'Dosen') {
    $id_dosen=dosen_name_from_userid($conn,$userid);
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_id='$id_dosen'";
    }
    else {
     $cmd_count .= " AND dosen_id='$id_dosen'";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from dosen ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);  
   while($data=$hasil->fetch_assoc()) 
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " LIMIT $AWAL,$JUM"; 

  $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Dosen Profile</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<font size=3 face=\"arial\">Keyword &nbsp;<input type=\"text\" name=\"kyw\" size=10>&nbsp;&nbsp;&nbsp;"; 
   if ($type_user == "Superuser") {
      print "<input type=\"hidden\" name=\"filter\" value=\"$prodi\">\n ";
      $prodi_name=prodi_name($conn,$prodi);
      print "Prodi: <b>$prodi_name</b> ";
   } else {
      $opt = opt_clientid($conn,$_REQUEST['filter']); 
      print "<select name=\"filter\">$opt</select>\n ";
   }  
   print "<input type=\"submit\" name=\"qry\" value=\"Search\">  \n"; 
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
   print "<table border=0 style=\"border-collapse:collapse\" cellpadding=\"5\" width=\"100%\"> \n"; 
   
   $jml = 0;
   $no = $AWAL;   
   $baris = 0;   
   while($data=$hasil->fetch_assoc()) 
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
     print "<td><table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\" width=\"100%\">";
     if($data['dosen_photo'] == "") {
       $photo = "photo_dosen/photo_not_available.png";
     } else {
       $photo = $data['dosen_photo'];
     }
     if($type_user == "admin" OR $type_user == "Dosen" )  {
          print "<tr ><td valign=\"top\" align=\"center\" rowspan=12 width=\"100\">";
     } else {
          print "<tr><td valign=\"top\" align=\"center\" rowspan=5 width=\"100\">";
     }
     print "<font size=2 face=\"arial\" ><img src=\"$photo\" width=\"80\"></font></td> \n"; 
     print "<td valign=\"top\" width=\"120\" bgcolor=\"#85FCF0\"><font size=2 face=\"arial\" >No</td>";   
     print "<td valign=\"top\" width=\"200\" bgcolor=\"#85FCF0\"><font size=2 face=\"arial\" >$no</font></td>";
     print "<td valign=\"top\" bgcolor=\"#85FCF0\"><font size=2 face=\"arial\" ><b>Dosen Expertise</b></td>";
     print "</tr>"; 
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_id]</font></td> \n"; 
     $nama_prodi=prodi_name($conn,$data['dosen_prodi']); 
     
     print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Program Studi</b></td>";
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$nama_prodi</font></td>";
     $expertise = nl2br($data['dosen_expertise']);
     if($type_user == "admin" OR $type_user == "Dosen")  {
       print "<td valign=\"top\" rowspan=9><font size=2 face=\"courier\" >$expertise</font></td>";
     } else {
       print "<td valign=\"top\" rowspan=3><font size=2 face=\"courier\" >$expertise</font></td>";
     }
     print "</tr> \n";  
     print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Nama Dosen</b></td>";
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_title_depan] $data[dosen_name], $data[dosen_title]</font></td></tr> \n";  
    // print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_title]</font></td> \n";  
    // print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_photo]</font></td> \n"; 
     print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Jabatan</b></td>"; 
     $nama_pangkat = pangkat_name($conn,$data['dosen_jabatan']);
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$nama_pangkat</font></td></tr> \n"; 
     if($type_user == "admin" OR $type_user == "Dosen") {
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>NIDN</b></td>"; 
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_NIDN]</font></td></tr> \n"; 
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>NIK</b></td>"; 
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_NIK]</font></td></tr> \n"; 
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Handphone</b></td>";  
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_celular]</font></td></tr> \n"; 
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Alamat</b></td>";  
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_alamat]</font></td></tr> \n";  
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Email</b></td>";  
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_email]</font></td></tr> \n"; 
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Update</b></td>"; 
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_tm]</font></td></tr> \n"; 
       print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Input Oleh</b></td>";  
       print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_opr]</font></td></tr> \n";
     } 
     print "<tr><td valign=\"top\"><font size=2 face=\"arial\" ><b>Status</b></td>"; 
     //$jml = jumlah_bimbingan_dosen($conn,$data['dosen_id']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_status]   </font></td> \n";
     //print "<tr><td valign=\"top\"><font size=2 face=\"arial\" >Dosen Expertise</td>"; 
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_expertise]</font></td></tr> \n"; 
      
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >Action</td>";  
     $dosen_userid=get_dosen_userid($conn,$data['dosen_id']);
     print "<td><font face=\"arial\" size=2 >";
     if($type_user == "admin" OR $type_user == "Superuser") {
        if($edit == 1) { 
          print "&nbsp;&nbsp;<a href=\"javascript:editWindow('dosen.php?id=$data[dosen_id]&proc=edit&asal=dosen.php&awal=$AWAL&filter=$filter')\">";  
          print "Edit</a> "; 
        } 
        if($view == 1) { 
          print "&nbsp;&nbsp;<a href=\"javascript:editWindow('dosen.php?id=$data[dosen_id]&proc=viewdetail&asal=dosen.php&awal=$AWAL&filter=$filter')\">";  
          print "View</a> &nbsp;&nbsp; ";
        }
        print "<b>Jumlah Bimbingan:</b> $jml  &nbsp;&nbsp;";
        print "User ID: ";
        if($dosen_userid <> "") {
          print "<b>$dosen_userid</b>&nbsp;&nbsp;";
          print " <a href=\"javascript:editWindow('admin_user.php?proc=change_pasword&id=$data[dosen_id]&asal=dosen.php&src=dosen&group=Dosen&nama=$data[dosen_name]&filter=$filter&awal=$AWAL')\">";  
          print "<font face=\"arial\"><img src=\"images/lock_key_icon.png\" width=\"28\">Change Password</a>&nbsp;";
        }
        else {
          //print " - <a href=\"create_user_dosen_login.php\">Create UserID</a>";
          print "- <a href=\"javascript:editWindow('create_user_dosen_login.php?id=$data[dosen_id]&asal=dosen.php&src=dosen&group=Dosen&nama=$data[dosen_name]&prodi=$data[dosen_prodi]&filter=$filter&awal=$AWAL')\">";  
          print "<font face=\"arial\"><img src=\"images/user3.png\" width=\"28\">Create UserID</a>&nbsp;";
        }
        print "</font>";
     } 
     else {
         // Jika user adalah dosennya sendiri
         if ($_SESSION['type_user'] == "Dosen") {
              
              $dosen_id=dosen_name_from_userid($conn,$_SESSION['str_user_id']);
              if($data['dosen_id'] == $dosen_id) {
                  print "&nbsp;&nbsp;<a href=\"javascript:editWindow('dosen.php?id=$data[dosen_id]&proc=edit&asal=dosen.php&filter=$filter&awal=$AWAL')\">";  
                  print "<font face=\"arial\" size=2 >Edit</font></a> ";  
                  print "&nbsp;&nbsp;<a href=\"javascript:editWindow('dosen.php?id=$data[dosen_id]&proc=viewdetail&asal=dosen.php&filter=$filter&awal=$AWAL')\">";  
                  print "<font face=\"arial\" size=2 >View</a> &nbsp;&nbsp;<b>Jumlah Bimbingan:</b> $jml  &nbsp;&nbsp;";
                  print "User ID: ";
                  print "<b>$dosen_userid</b>&nbsp;&nbsp;";
                  print " <a href=\"javascript:editWindow('admin_user.php\?proc=change_pasword&id=$data[dosen_id]&asal=dosen.php&src=dosen&group=Dosen&nama=$data[dosen_name]&filter=$filter&awal=$AWAL')\">";  
                  print "<font face=\"arial\"><img src=\"images/lock_key_icon.png\" width=\"28\">Change Password</a>&nbsp;";
              }
         }

     } 
     if ($type_user=="admin") {
        print "&nbsp;&nbsp;<a href=\"javascript:editWindow('dosen.php?id=$data[dosen_id]&proc=delete&asal=dosen.php&awal=$AWAL')\">";  
        print "<font face=\"arial\" size=2 >Delete</font></a> ";
     }  
     print "</td>\n";  
     print "</tr>\n";
     print "</table>\n";   
     print "</td></tr>\n"; 
   }  
   print "</table><br></center>\n";  
}   

//-------------------------------------------
//  FUNCTION Statistik Dosen bimbingan
//-------------------------------------------
function statistik_dosen($conn,$filter,$kyw,$AWAL,$JUM) { 
  $cmd_count = "";
  $prodi = "";
  $cmd_sql = "SELECT * from dosen  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE dosen_prodi ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  // Jumlah record 
   $cmd_sql_count = "SELECT count(*) as tot from dosen ". $cmd_count; 
   $hasil = $conn->query($cmd_sql_count);   
   while($data=$hasil->fetch_assoc()) 
   { 
     $max= $data['tot'];
   } 
   $cmd_sql .= " ORDER BY dosen_prodi,dosen_name LIMIT $AWAL,$JUM"; 
   $hasil = $conn->query($cmd_sql);

   print "<br><font size=4><b>Jumlah Bimbingan Dosen</b></font><br> \n"; 
   print "<table><tr><td>\n"; 
// List filtered 
   print "<form action=\"$_SERVER[PHP_SELF]\" method=\"POST\">\n"; 
   print "<input type=\"hidden\" name=\"proc\" value=\"$_REQUEST[proc]\">  \n"; 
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
   print "<input type=\"hidden\" name=\"proc\" value=\"$_REQUEST[proc]\">  \n"; 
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
    print "<input type=\"hidden\" name=\"proc\" value=\"$_REQUEST[proc]\">  \n";  
   print "<input type=\"hidden\" name=\"filter\" value=\"$_REQUEST[filter]\">  \n"; 
   print "<input type=\"hidden\" name=\"kyw\" value=\"$_REQUEST[kyw]\">\n"; 
   print "<input type=\"submit\" name=\"qry\" value=\">\">\n"; 
   print "</form>\n"; 
   print "</td></tr></table>\n";  
   print "<table border=1 style=\"border-collapse:collapse\" cellpadding=\"5\"> \n"; 
   print "<tr bgcolor=\"#ffffc6\"> "; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>No</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_id</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">Program Studi</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Nama Dosen</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Gelar</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_photo</font></td>"; 

   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Jabatan</b></font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">NIDN</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">NIK</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_expertise</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_celular</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_alamat</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_tm</font></td>"; 
   //print "<td align=\"center\"><font size=\"2\" face=\"arial\">dosen_opr</font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Status</b></font></td>"; 
   print "<td align=\"center\"><font size=\"2\" face=\"arial\"><b>Jumlah Bimbingan</b></font></td>"; 
   print "</tr>"; 
   $no = $AWAL;   
   $baris = 0;  
     
   while($data=$hasil->fetch_assoc()) 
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
        $nama_prodi=prodi_name($conn,$data['dosen_prodi']);     
        if($prodi != $data['dosen_prodi'] ) {
           print "<tr><td colspan=5><b>$nama_prodi</b></td></tr>";
           $prodi = $data['dosen_prodi'];
        }
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$no</font></td>"; 
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_id]</font></td> \n";  
      
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$nama_prodi</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" ><a href=\"tugas_akhir.php?dos=$data[dosen_id]\">$data[dosen_name]</a></font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_title_depan]. $data[dosen_title]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_photo]</font></td> \n"; 
     $nama_pangkat = pangkat_name($conn,$data['dosen_jabatan']); 
     $jml = jumlah_bimbingan_dosen($conn,$data['dosen_id']); 
     print "<td valign=\"top\"><font size=2 face=\"arial\" > $nama_pangkat</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_NIDN]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_NIK]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_expertise]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_celular]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_alamat]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_tm]</font></td> \n";  
     //print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_opr]</font></td> \n";  
     print "<td valign=\"top\"><font size=2 face=\"arial\" >$data[dosen_status]</font></td> \n";  
     print "<td valign=\"top\" align=\"center\">";  
     print "<font face=\"arial\" size=2 ><b>$jml</b></font>";
     print "</td>\n";  
     print "</tr>\n";  
   }  
   print "</table><br></center>\n";  
}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$dosen_id,$dosen_prodi,$dosen_name,$dosen_title_depan,$dosen_title,$dosen_photo,$dosen_jabatan,$dosen_NIDN,$dosen_NIK,$dosen_expertise,$dosen_celular,$dosen_alamat,$dosen_email,$dosen_tm,$dosen_opr,$dosen_status)  { 
$cmd_sql ="INSERT INTO dosen ( dosen_email,dosen_prodi,dosen_name,dosen_title_depan,dosen_title,dosen_photo,dosen_jabatan,dosen_NIDN,dosen_NIK,dosen_expertise,dosen_celular,dosen_alamat,dosen_opr,dosen_status) VALUE ('$dosen_email','$dosen_prodi','$dosen_name','$dosen_title_depan','$dosen_title','$dosen_photo','$dosen_jabatan','$dosen_NIDN','$dosen_NIK','$dosen_expertise','$dosen_celular','$dosen_alamat','$dosen_opr','$dosen_status') "; 
   //print "$cmd_sql ";
   if ($hasil = $conn->query($cmd_sql)) {   
       print "Save Dosen Baru $dosen_title_depan $dosen_name,$dosen_title Berhasil!.<br>"; 
       print "<br><img src=\"images/ok2.png\" width=\"100\"><br>";
   } 
   else {  
       print "<br><img src=\"images/stop48.png\"><br>";   
       print "Fail ! $cmd_sql<br>";  
   } 
 }    
//-------------------------------------------
//  FUNCTION EDIT DATA HANDLER
//-------------------------------------------
function   edit_data ($conn,$dosen_id,$dosen_prodi,$dosen_name,$dosen_title_depan,$dosen_title,$dosen_photo,$dosen_jabatan,$dosen_NIDN,$dosen_NIK,$dosen_expertise,$dosen_celular,$dosen_alamat,$dosen_email,$dosen_tm,$dosen_opr,$dosen_status) { 
   $id = $_REQUEST['id']; 
$cmd_sql ="UPDATE dosen set dosen_email='$dosen_email', dosen_id='$dosen_id',dosen_prodi='$dosen_prodi',dosen_name='$dosen_name',dosen_title_depan='$dosen_title_depan',dosen_title='$dosen_title',dosen_photo='$dosen_photo',dosen_jabatan='$dosen_jabatan',dosen_NIDN='$dosen_NIDN',dosen_NIK='$dosen_NIK',dosen_expertise='$dosen_expertise',dosen_celular='$dosen_celular',dosen_alamat='$dosen_alamat',dosen_opr='$dosen_opr',dosen_status='$dosen_status' where dosen_id= '$id'";
   if ($hasil = $conn->query($cmd_sql)) {   
       print "Updating Data $dosen_name Berhasil.<br>"; 
       print "<br><img src=\"images/ok2.png\" width=\"100\"><br>";
   } 
   else {  
       print "<br><img src=\"images/stop48.png\"><br>";  
       print "Fail ! $cmd_sql<br>";  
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
  $cmd_sql = "SELECT * from dosen  ";
// Filter 
 $flag_first = 0; //tag for cascade filter
 $cmd_count = "";
 if ($filter != "") { 
    $cmd_count = " WHERE dosen_prodi ='$filter'\n"; 
    $flag_first++; 
 }  
 if ($kyw != "") {
    if($flag_first == 0) { 
     $cmd_count = " WHERE dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%'";
    }
    else {
     $cmd_count .= " AND (dosen_name LIKE '%$kyw%'  OR dosen_NIDN LIKE '%$kyw%')";
   }
   $flag_first++; 
 }
 $cmd_sql .= " $cmd_count";  
  //$hasil = mysql_query($cmd_sql);

   header_pdf($pdf,$xawal,$yawal); 
   $no = $AWAL;   
   $baris = 0;  
   $hasil = $conn->query($cmd_sql);  
   while($data=$hasil->fetch_assoc())  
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
       $pdf->Cell(0,1,"$data[dosen_id]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_prodi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_name]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_title]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_photo]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
       $pdf->SetXY($xawal+$xr,$yr);
       $nama_pangkat = pangkat_name($conn,$data['dosen_jabatan']);
       $pdf->Cell(0,1,"$nama_pangkat",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_NIDN]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_NIK]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_expertise]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_celular]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_alamat]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_tm]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_opr]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[dosen_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       //-------------------------------------------
       // Buat garis
       //-------------------------------------------
       $pdf->SetDrawColor(0,0,255); 
       $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris); 
       $pdf->SetDrawColor(0,0,0);   
   }  
//-------------------------------------------
$pdf->Output("Out_dosen.pdf","D");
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
  $pdf->Cell(0,1,"List of dosen",0,1,"L"); 
   //-------------------------------------
   $yr =$yawal+20; 
   $pdf->SetXY($xawal,$yr);
   $pdf->Cell(0,1,"No",0,1,"L"); 
       $yr=$yawal+20;  
       $xr=25;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_id",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=50;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_prodi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=75;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_name",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=100;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_title",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=125;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_photo",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=150;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_jabatan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=175;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_NIDN",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=200;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_NIK",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=225;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_expertise",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=250;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_celular",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=275;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_alamat",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_tm",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_opr",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"dosen_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
   //-------------------------------------------
   // Buat garis header
   //-------------------------------------------
   $pdf->SetDrawColor(0,0,255); 
   $pdf->SetFillColor(0,25,255);
   $pdf->Rect($xawal,$yr-$wi,$xr+$jarak_kolom,$jarak_baris,"D"); 
}   

?>
