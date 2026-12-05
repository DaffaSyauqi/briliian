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
$proc = $_REQUEST['proc'] ?? '';
$proj = $_REQUEST['proj'] ?? '';
$asal = $_REQUEST['asal'] ?? '';
$opr=$_SESSION['str_user_id'];
$type_user=$_SESSION['type_user'];
$page_title = "Usulan Penelitian/Pengabdian";

if ($proc == "add") {
   $page_title = "Tambah Usulan";
} elseif ($proc == "edit") {
   $page_title = "Edit Usulan";
} elseif ($proc == "delete") {
   $page_title = "Hapus Usulan";
} elseif ($proc == "kirim") {
   $page_title = "Kirim Proposal";
}

if ($proc != "excel" AND $proc != "pdf" AND $proc != "pdf_view") { 
?> 
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/app.css?v=20261205-14">
</head>
<body class="module-page">
<div class="module-wrap">
<SCRIPT LANGUANGE="JAVASCRIPT" TYPE="TEXT/JAVASCRIPT">
function editWindow(nam) {
   var title = "Form Usulan";
   if (nam.indexOf("proc=add") !== -1) {
      title = "Tambah Usulan";
   } else if (nam.indexOf("proc=edit") !== -1) {
      title = "Edit Usulan";
   } else if (nam.indexOf("proc=delete") !== -1) {
      title = "Hapus Usulan";
   } else if (nam.indexOf("proc=kirim") !== -1) {
      title = "Kirim Proposal";
   }

   if (window.parent && window.parent !== window && typeof window.parent.openFormModal === "function") {
      window.parent.openFormModal(nam, title);
      return;
   }

   var edWindow = window.open(nam, "edwin", "width=900,height=720,top=100,left=200,scrollbars=1");
   if (edWindow) {
      edWindow.focus();
   }
}
function refreshParent(newUrl) {
   if (window.parent && window.parent !== window && typeof window.parent.reloadMainContent === "function") {
      window.parent.reloadMainContent();
      return;
   }
   if (window.opener && !window.opener.closed) {
      window.opener.document.location = newUrl;
   }
}
function tutupWindow(newUrl) {
   if (window.parent && window.parent !== window && typeof window.parent.closeFormModal === "function") {
      window.parent.closeFormModal();
      return;
   }
   refreshParent(newUrl);
   window.close();
}
</SCRIPT>
<script type="text/javascript" src="calendarDateInput.js"></script>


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
   $filter_val = $_REQUEST['filter'] ?? '';
   $kyw_val = $_REQUEST['kyw'] ?? '';
   $back_target = $asal == "" ? "index.php?mnid=home" : $asal;
   $add_url = "ppm.php?proc=add&asal=ppm.php&awal=$AWAL";
?>
<div class="page-heading">
   <div class="page-heading__copy">
      <div class="eyebrow"><i class="bi bi-file-earmark-text"></i> Usulan</div>
      <h1 class="page-title">Usulan Penelitian/Pengabdian</h1>
      <p class="page-subtitle">Kelola data usulan, dokumen, status pengiriman, dan kelengkapan proposal.</p>
   </div>
   <div class="page-actions">
      <a class="btn btn-light btn-icon" href="<?= htmlspecialchars($back_target, ENT_QUOTES, 'UTF-8') ?>" target="_parent">
         <i class="bi bi-arrow-left"></i> Kembali
      </a>
      <?php if ($add == 1): ?>
         <button class="btn btn-primary btn-icon" type="button" onclick="editWindow('<?= htmlspecialchars($add_url, ENT_QUOTES, 'UTF-8') ?>')">
            <i class="bi bi-plus-lg"></i> Tambah Usulan
         </button>
      <?php endif; ?>
   </div>
</div>
<?php
   $hsl_list = list_data($conn, $filter_val, $kyw_val, $AWAL, $JUM, $ACL);
}
//-------- Add Form -------------------------- 
if($proc == "add") {
   $ahli_value = $ahli ?? '';
   $asal_value = $_REQUEST['asal'] ?? '';

   if($proj != "") {
      $nameproj = get_project_name2($conn, $proj);
   } else {
      $opt_project = get_projectid_option2($conn, "");
   }

   $optfakultas = opt_fakultas($conn, "");
?>
<div class="form-card surface-card">
   <div class="form-card__header">
      <div>
         <div class="eyebrow"><i class="bi bi-file-earmark-plus"></i> Usulan Baru</div>
         <h1>Tambah Usulan</h1>
         <p>Lengkapi data ketua dan dokumen proposal penelitian atau pengabdian.</p>
      </div>
      <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">
         <i class="bi bi-x-lg"></i>
      </button>
   </div>
   <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post" enctype="multipart/form-data">
      <div class="form-card__body">
         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-diagram-3"></i> Data Utama</div>
            <div class="form-grid">
               <div class="field field--full">
                  <label>Skema</label>
                  <?php if($proj != ""): ?>
                     <input name="ppm_project" type="hidden" value="<?= htmlspecialchars($proj, ENT_QUOTES, 'UTF-8') ?>">
                     <div class="field-static"><?= htmlspecialchars($nameproj, ENT_QUOTES, 'UTF-8') ?></div>
                  <?php else: ?>
                     <select class="form-select" name="ppm_project"><?= $opt_project ?></select>
                  <?php endif; ?>
               </div>
               <div class="field field--full">
                  <label for="ppm_judul">Judul</label>
                  <textarea class="form-control" id="ppm_judul" name="ppm_judul" rows="2"></textarea>
               </div>
            </div>
         </section>

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-person-badge"></i> Data Ketua</div>
            <div class="form-grid">
               <div class="field">
                  <label>Ketua</label>
                  <?php if($type_user == "Dosen"): ?>
                     <?php
                     $id_dosen = dosen_name_from_userid($conn, $opr);
                     $prodi_id = get_user_prodi($conn, $opr);
                     $d_nidn = dosen_nidn_from_userid($conn, $opr);
                     $nama_dosen = dosen_name($conn, $id_dosen);
                     list($jabat, $sts, $ahli) = explode(";", dosen_atribut($conn, $id_dosen));
                     $ahli_value = $ahli;
                     $nama_prodi = prodi_name($conn, $prodi_id);
                     ?>
                     <input type="hidden" name="ppm_ketua_code" value="<?= htmlspecialchars($id_dosen, ENT_QUOTES, 'UTF-8') ?>">
                     <div class="field-static"><?= htmlspecialchars($nama_dosen, ENT_QUOTES, 'UTF-8') ?></div>
                  <?php elseif($type_user == "admin"): ?>
                     <?php $optdosen = opt_dosen($conn, ""); ?>
                     <select class="form-select" name="ppm_ketua_code"><?= $optdosen ?></select>
                  <?php endif; ?>
               </div>
               <div class="field">
                  <label for="ppm_ketua_nidn">NIDN</label>
                  <input class="form-control" id="ppm_ketua_nidn" type="text" name="ppm_ketua_nidn" value="<?= htmlspecialchars($type_user == "Dosen" ? $d_nidn : '', ENT_QUOTES, 'UTF-8') ?>">
               </div>
               <div class="field">
                  <label>Program Studi</label>
                  <?php if($type_user == "Dosen"): ?>
                     <input type="hidden" name="ppm_prodi" value="<?= htmlspecialchars($prodi_id, ENT_QUOTES, 'UTF-8') ?>">
                     <div class="field-static"><?= htmlspecialchars($nama_prodi, ENT_QUOTES, 'UTF-8') ?></div>
                  <?php elseif($type_user == "admin"): ?>
                     <?php $optprodi = opt_prodi($conn, ""); ?>
                     <select class="form-select" name="ppm_prodi"><?= $optprodi ?></select>
                  <?php endif; ?>
               </div>
               <div class="field">
                  <label for="ppm_fakultas">Fakultas</label>
                  <select class="form-select" id="ppm_fakultas" name="ppm_fakultas"><?= $optfakultas ?></select>
               </div>
               <div class="field field--full">
                  <label for="ppm_keahlian">Keahlian</label>
                  <textarea class="form-control" id="ppm_keahlian" name="ppm_keahlian" rows="3"><?= htmlspecialchars($ahli_value, ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
            </div>
         </section>

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-journal-text"></i> Data Proposal</div>
            <div class="form-grid">
               <div class="field field--full">
                  <label for="ppm_ringkasan">Ringkasan <span class="required">*</span></label>
                  <textarea class="form-control" id="ppm_ringkasan" name="ppm_ringkasan" rows="3" required></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_katakunci">Kata Kunci <span class="required">*</span></label>
                  <textarea class="form-control" id="ppm_katakunci" name="ppm_katakunci" rows="2" required></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_pendahuluan">Pendahuluan <span class="required">*</span></label>
                  <textarea class="form-control" id="ppm_pendahuluan" name="ppm_pendahuluan" rows="6" maxlength="1000" required></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_permasalahan">Permasalahan (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_permasalahan" name="ppm_permasalahan" rows="4" maxlength="500"></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_solusi">Solusi (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_solusi" name="ppm_solusi" rows="4" maxlength="1500"></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_metode">Metode <span class="required">*</span></label>
                  <textarea class="form-control" id="ppm_metode" name="ppm_metode" rows="5" maxlength="1500" required></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_gmbripteks">Gambaran IPTEKS (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_gmbripteks" name="ppm_gmbripteks" rows="4" maxlength="500"></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_dafpus">Daftar Pustaka <span class="required">*</span></label>
                  <textarea class="form-control" id="ppm_dafpus" name="ppm_dafpus" rows="5" required></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_uploadfile">Upload File <span class="required">*</span></label>
                  <div class="file-box">
                     <input class="form-control" id="ppm_uploadfile" type="file" name="ppm_uploadfile" required>
                     <div class="form-text">Ukuran file maksimal 20MB.</div>
                  </div>
               </div>
            </div>
         </section>
      </div>
      <input type="hidden" name="proc" value="add_handler">
      <input type="hidden" name="asal" value="<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>">
      <div class="form-actions form-actions--split">
         <span class="form-actions__note"><i class="bi bi-info-circle"></i> Field bertanda * wajib diisi.</span>
         <div class="d-flex gap-2">
            <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Batal</button>
            <button class="btn btn-primary btn-icon" type="submit" name="submit" value="Save">
               <i class="bi bi-check-lg"></i> Simpan
            </button>
         </div>
      </div>
   </form>
</div>
<?php
}
//-------- Add Handler -------------------------- 
if($proc == "add_handler") {
   ob_start();
   $pathfile1 = "";
   $ufile_name = $_FILES["ppm_uploadfile"]["name"];
   if ($ufile_name != "") {
      $time_tag = date(".dmY.His");
      $file_result = "";
      $nf = explode(".", $ufile_name);
      $akhir = count($nf);
      for($i=0; $i<$akhir; $i++) {
         if($i == $akhir-1) {
           $file_result .= $time_tag;
         }
         if($i == 0) {
            $file_result .= "$nf[$i]";
         } else {
            $file_result .= ".$nf[$i]";
         }
      }
      $pathfile1 = "doc_archives/$file_result";
      move_uploaded_file($_FILES["ppm_uploadfile"]["tmp_name"], $pathfile1);
   }
   $nama_dosen = dosen_name($conn, $_POST['ppm_ketua_code']);
   $kode = generate_unik_ppm_code($conn);
   add_data($conn, $_POST['ppm_seqn'], $_POST['ppm_project'], $kode, $nama_dosen, $_POST['ppm_ketua_code'], $_POST['ppm_ketua_nidn'], $_POST['ppm_prodi'], $_POST['ppm_fakultas'], $_POST['ppm_keahlian'], $_POST['ppm_judul'], $_POST['ppm_ringkasan'], $_POST['ppm_katakunci'], $_POST['ppm_pendahuluan'], $_POST['ppm_permasalahan'], $_POST['ppm_solusi'], $_POST['ppm_metode'], $_POST['ppm_gmbripteks'], $_POST['ppm_dafpus'], $pathfile1, $_POST['ppm_status'], $_POST['ppm_timestamp'], $opr);
   $feedback = ob_get_clean();
   $ok = strpos($feedback, "Save OK") !== false;
   $asal_value = $_REQUEST['asal'] ?? '';
?>
<div class="result-card surface-card">
   <div class="result-card__icon <?= $ok ? '' : 'result-card__icon--danger' ?>">
      <i class="bi <?= $ok ? 'bi-check2-circle' : 'bi-x-circle' ?>"></i>
   </div>
   <h1><?= $ok ? 'Usulan berhasil disimpan' : 'Usulan gagal disimpan' ?></h1>
   <p><?= $ok ? 'Data usulan baru telah ditambahkan ke sistem.' : 'Silakan periksa kembali data yang diisi atau hubungi administrator.' ?></p>
   <div class="result-card__actions">
      <button class="btn btn-primary" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Tutup</button>
   </div>
</div>
<?php
}
//-------- Edit Handler -------------------------- 
if($proc == "edit_handler") {
   ob_start();
   $id = $_REQUEST['id'];
   $pathfile1 = "";
   $ufile_name = $_FILES["ppm_uploadfile"]["name"];
   if ($ufile_name != "") {
      $time_tag = date(".dmY.His");
      $file_result = "";
      $nf = explode(".", $ufile_name);
      $akhir = count($nf);
      for($i=0; $i<$akhir; $i++) {
         if($i == $akhir-1) {
           $file_result .= $time_tag;
         }
         if($i == 0) {
            $file_result .= "$nf[$i]";
         } else {
            $file_result .= ".$nf[$i]";
         }
      }
      $pathfile1 = "doc_archives/$file_result";
      move_uploaded_file($_FILES["ppm_uploadfile"]["tmp_name"], $pathfile1);
      if($_REQUEST["doc_attach"] == "add") {
          $pathfile1 = $_REQUEST["ppm_uploadfile_orig"] . ";" . $pathfile1;
      }
   } else {
      $pathfile1 = $_REQUEST["ppm_uploadfile_orig"];
   }
   $nama_dosen = dosen_name($conn, $_POST['ppm_ketua_code']);
   edit_data($conn, $_POST['ppm_seqn'], $_POST['ppm_project'], $kode, $nama_dosen, $_POST['ppm_ketua_code'], $_POST['ppm_ketua_nidn'], $_POST['ppm_prodi'], $_POST['ppm_fakultas'], $_POST['ppm_keahlian'], $_POST['ppm_judul'], $_POST['ppm_ringkasan'], $_POST['ppm_katakunci'], $_POST['ppm_pendahuluan'], $_POST['ppm_permasalahan'], $_POST['ppm_solusi'], $_POST['ppm_metode'], $_POST['ppm_gmbripteks'], $_POST['ppm_dafpus'], $pathfile1, $_POST['ppm_status'], $_POST['ppm_timestamp'], $opr);
   $feedback = ob_get_clean();
   $ok = strpos($feedback, "OK.") !== false && strpos($feedback, "Fail !") === false;
   $asal_value = $_REQUEST['asal'] ?? '';
?>
<div class="result-card surface-card">
   <div class="result-card__icon <?= $ok ? '' : 'result-card__icon--danger' ?>">
      <i class="bi <?= $ok ? 'bi-check2-circle' : 'bi-x-circle' ?>"></i>
   </div>
   <h1><?= $ok ? 'Usulan berhasil diperbarui' : 'Usulan gagal diperbarui' ?></h1>
   <p><?= $ok ? 'Perubahan data usulan telah disimpan.' : 'Silakan periksa kembali data yang diisi atau hubungi administrator.' ?></p>
   <div class="result-card__actions">
      <button class="btn btn-primary" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Tutup</button>
   </div>
</div>
<?php
}
//-------- Edit Form -------------------------- 
if($proc == "edit") {
   $id = $_REQUEST['id'];
   $cmd_sql = "SELECT * from ppm  where ppm_seqn ='$id' ";
   $asal_value = $_REQUEST['asal'] ?? '';
   $awal_value = $_REQUEST['awal'] ?? '';

   if ($hasil = $conn->query($cmd_sql)) {
      while($data = $hasil->fetch_assoc()) {
         $opt_project = get_projectid_option2($conn, $data['ppm_project']);
         $optdosen = opt_dosen($conn, $data['ppm_ketua_code']);
         $optprodi = opt_prodi($conn, $data['ppm_prodi']);
         $optfakultas = opt_fakultas($conn, $data['ppm_fakultas']);
         $file_value = $data['ppm_uploadfile'];
?>
<div class="form-card surface-card">
   <div class="form-card__header">
      <div>
         <div class="eyebrow"><i class="bi bi-pencil-square"></i> Edit Usulan</div>
         <h1>Edit Usulan Penelitian/Pengabdian</h1>
         <p>Perbarui data usulan dan dokumen yang diperlukan.</p>
      </div>
      <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">
         <i class="bi bi-x-lg"></i>
      </button>
   </div>
   <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post" enctype="multipart/form-data">
      <div class="form-card__body">
         <input type="hidden" name="ppm_seqn" value="<?= htmlspecialchars($data['ppm_seqn'], ENT_QUOTES, 'UTF-8') ?>">

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-diagram-3"></i> Data Utama</div>
            <div class="form-grid">
               <div class="field">
                  <label for="ppm_project">Sumber / Skema</label>
                  <select class="form-select" id="ppm_project" name="ppm_project"><?= $opt_project ?></select>
               </div>
               <div class="field">
                  <label for="ppm_id">ID</label>
                  <input class="form-control" id="ppm_id" type="text" name="ppm_id" value="<?= htmlspecialchars($data['ppm_id'], ENT_QUOTES, 'UTF-8') ?>" readonly>
               </div>
               <div class="field field--full">
                  <label for="ppm_judul">Judul</label>
                  <textarea class="form-control" id="ppm_judul" name="ppm_judul" rows="3"><?= htmlspecialchars($data['ppm_judul'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
            </div>
         </section>

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-person-badge"></i> Data Ketua</div>
            <div class="form-grid">
               <div class="field">
                  <label for="ppm_ketua_code">Ketua</label>
                  <select class="form-select" id="ppm_ketua_code" name="ppm_ketua_code"><?= $optdosen ?></select>
               </div>
               <div class="field">
                  <label for="ppm_ketua_nidn">NIDN</label>
                  <input class="form-control" id="ppm_ketua_nidn" type="text" name="ppm_ketua_nidn" value="<?= htmlspecialchars($data['ppm_ketua_nidn'], ENT_QUOTES, 'UTF-8') ?>">
               </div>
               <div class="field">
                  <label for="ppm_prodi">Program Studi</label>
                  <select class="form-select" id="ppm_prodi" name="ppm_prodi"><?= $optprodi ?></select>
               </div>
               <div class="field">
                  <label for="ppm_fakultas">Fakultas</label>
                  <select class="form-select" id="ppm_fakultas" name="ppm_fakultas"><?= $optfakultas ?></select>
               </div>
               <div class="field field--full">
                  <label for="ppm_keahlian">Keahlian</label>
                  <textarea class="form-control" id="ppm_keahlian" name="ppm_keahlian" rows="3"><?= htmlspecialchars($data['ppm_keahlian'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
            </div>
         </section>

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-journal-text"></i> Data Proposal</div>
            <div class="form-grid">
               <div class="field field--full">
                  <label for="ppm_ringkasan">Ringkasan</label>
                  <textarea class="form-control" id="ppm_ringkasan" name="ppm_ringkasan" rows="3"><?= htmlspecialchars($data['ppm_ringkasan'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_katakunci">Kata Kunci</label>
                  <textarea class="form-control" id="ppm_katakunci" name="ppm_katakunci" rows="2"><?= htmlspecialchars($data['ppm_katakunci'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_pendahuluan">Pendahuluan</label>
                  <textarea class="form-control" id="ppm_pendahuluan" name="ppm_pendahuluan" rows="6" maxlength="1000"><?= htmlspecialchars($data['ppm_pendahuluan'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_permasalahan">Permasalahan (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_permasalahan" name="ppm_permasalahan" rows="4" maxlength="500"><?= htmlspecialchars($data['ppm_permasalahan'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_solusi">Solusi (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_solusi" name="ppm_solusi" rows="4" maxlength="1500"><?= htmlspecialchars($data['ppm_solusi'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_metode">Metode</label>
                  <textarea class="form-control" id="ppm_metode" name="ppm_metode" rows="5" maxlength="1500"><?= htmlspecialchars($data['ppm_metode'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_gmbripteks">Gambaran IPTEKS (Khusus PKM)</label>
                  <textarea class="form-control" id="ppm_gmbripteks" name="ppm_gmbripteks" rows="4" maxlength="500"><?= htmlspecialchars($data['ppm_gmbripteks'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
               <div class="field field--full">
                  <label for="ppm_dafpus">Daftar Pustaka</label>
                  <textarea class="form-control" id="ppm_dafpus" name="ppm_dafpus" rows="5"><?= htmlspecialchars($data['ppm_dafpus'], ENT_QUOTES, 'UTF-8') ?></textarea>
               </div>
            </div>
         </section>

         <section class="form-section">
            <div class="form-section__title"><i class="bi bi-paperclip"></i> Berkas dan Status</div>
            <div class="form-grid">
               <div class="field field--full">
                  <label for="ppm_uploadfile">File</label>
                  <div class="file-box">
                     <?php if($file_value == ""): ?>
                        <div class="doc-empty mb-2">Belum ada dokumen terlampir.</div>
                     <?php else: ?>
                        <input type="hidden" name="ppm_uploadfile_orig" value="<?= htmlspecialchars($file_value, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="file-box__list">
                           <?php foreach (explode(";", $file_value) as $file_item): ?>
                              <div class="file-box__item">
                                 <i class="bi bi-file-earmark-arrow-down"></i>
                                 <a href="<?= htmlspecialchars($file_item, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                                    <?= htmlspecialchars(basename($file_item), ENT_QUOTES, 'UTF-8') ?>
                                 </a>
                              </div>
                           <?php endforeach; ?>
                        </div>
                        <div class="file-options">
                           <label><input class="form-check-input" type="radio" name="doc_attach" value="add" checked> Tambah</label>
                           <label><input class="form-check-input" type="radio" name="doc_attach" value="change"> Ganti</label>
                        </div>
                     <?php endif; ?>
                     <input class="form-control" id="ppm_uploadfile" type="file" name="ppm_uploadfile">
                     <div class="form-text">Ukuran file maksimal 20MB.</div>
                  </div>
               </div>
               <div class="field">
                  <label for="ppm_status">Status</label>
                  <input class="form-control" id="ppm_status" type="text" name="ppm_status" value="<?= htmlspecialchars($data['ppm_status'], ENT_QUOTES, 'UTF-8') ?>">
               </div>
            </div>
         </section>
      </div>
      <input type="hidden" name="proc" value="edit_handler">
      <input type="hidden" name="id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="awal" value="<?= htmlspecialchars($awal_value, ENT_QUOTES, 'UTF-8') ?>">
      <div class="form-actions form-actions--split">
         <span class="form-actions__note"><i class="bi bi-clock-history"></i> Perubahan akan disimpan setelah tombol simpan ditekan.</span>
         <div class="d-flex gap-2">
            <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Batal</button>
            <button class="btn btn-primary btn-icon" type="submit" name="submit" value="Save">
               <i class="bi bi-check-lg"></i> Simpan
            </button>
         </div>
      </div>
   </form>
</div>
<?php
      }
   }
}
//-------- Delete Form -------------------------- 
if($proc == "delete") {
   $id = $_REQUEST['id'];
   $cmd_sql = "SELECT * from ppm  where ppm_seqn ='$id' ";
   $asal_value = $_REQUEST['asal'] ?? '';
   $awal_value = $_REQUEST['awal'] ?? '';

   if ($hasil = $conn->query($cmd_sql)) {
      while($data = $hasil->fetch_assoc()) {
?>
<div class="form-card surface-card">
   <div class="form-card__header">
      <div>
         <div class="eyebrow"><i class="bi bi-trash"></i> Hapus Usulan</div>
         <h1>Hapus Usulan</h1>
         <p>Data yang dihapus tidak dapat dikembalikan.</p>
      </div>
      <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">
         <i class="bi bi-x-lg"></i>
      </button>
   </div>
   <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
      <input type="hidden" name="id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="ppm_seqn" value="<?= htmlspecialchars($data['ppm_seqn'], ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="awal" value="<?= htmlspecialchars($awal_value, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="asal" value="<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="proc" value="delete_handler">
      <div class="form-card__body">
         <div class="result-card" style="margin: 0; max-width: none; text-align: left;">
            <div class="result-card__icon result-card__icon--danger"><i class="bi bi-exclamation-triangle"></i></div>
            <h1>Hapus usulan ini?</h1>
            <p>Tindakan ini akan menghapus data usulan secara permanen.</p>
            <div class="form-grid">
               <div class="field">
                  <label>ID Usulan</label>
                  <div class="field-static"><?= htmlspecialchars($data['ppm_id'], ENT_QUOTES, 'UTF-8') ?></div>
               </div>
               <div class="field">
                  <label>Ketua</label>
                  <div class="field-static"><?= htmlspecialchars($data['ppm_ketua'], ENT_QUOTES, 'UTF-8') ?></div>
               </div>
               <div class="field field--full">
                  <label>Judul</label>
                  <div class="field-static"><?= htmlspecialchars($data['ppm_judul'], ENT_QUOTES, 'UTF-8') ?></div>
               </div>
            </div>
         </div>
      </div>
      <div class="form-actions">
         <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Batal</button>
         <button class="btn btn-danger btn-icon" type="submit" name="submit" value="DELETE">
            <i class="bi bi-trash"></i> Hapus Permanen
         </button>
      </div>
   </form>
</div>
<?php
      }
   }
}
//-------- Delete Handler -------------------------- 
if($proc == "delete_handler") {
   $id = $_REQUEST['id'];
   $cmd_sql = "DELETE FROM ppm   where ppm_seqn= '$id'";
   $ok = $conn->query($cmd_sql);
   $asal_value = $_REQUEST['asal'] ?? '';
?>
<div class="result-card surface-card">
   <div class="result-card__icon <?= $ok ? '' : 'result-card__icon--danger' ?>">
      <i class="bi <?= $ok ? 'bi-check2-circle' : 'bi-x-circle' ?>"></i>
   </div>
   <h1><?= $ok ? 'Usulan berhasil dihapus' : 'Usulan gagal dihapus' ?></h1>
   <p><?= $ok ? 'Data usulan telah dihapus secara permanen.' : 'Silakan coba kembali atau hubungi administrator.' ?></p>
   <div class="result-card__actions">
      <button class="btn btn-primary" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Tutup</button>
   </div>
</div>
<?php
}
//-------- Kirim -------------------------- 
if($proc == "kirim") {
   $id = $_REQUEST['id'];
   $cmd_sql = "SELECT * FROM ppm   WHERE ppm_seqn= '$id'";
   $asal_value = $_REQUEST['asal'] ?? '';
   $awal_value = $_REQUEST['awal'] ?? '';

   if ($hasil = $conn->query($cmd_sql)) {
      while($data = $hasil->fetch_assoc()) {
         $sts = status_proposal($data['ppm_status']);
?>
<div class="form-card surface-card">
   <div class="form-card__header">
      <div>
         <div class="eyebrow"><i class="bi bi-send"></i> Kirim Proposal</div>
         <h1>Kirim Proposal</h1>
         <p>Pastikan seluruh data dan dokumen sudah benar sebelum dikirim.</p>
      </div>
      <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">
         <i class="bi bi-x-lg"></i>
      </button>
   </div>
   <form action="" method="post">
      <input type="hidden" name="id" value="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="ppm_seqn" value="<?= htmlspecialchars($data['ppm_seqn'], ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="awal" value="<?= htmlspecialchars($awal_value, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="asal" value="<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="proc" value="kirim_handler">
      <div class="form-card__body">
         <div class="alert alert-warning small mb-4" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Data yang sudah dikirim tidak dapat diubah lagi.
         </div>
         <div class="form-grid">
            <div class="field">
               <label>ID Usulan</label>
               <div class="field-static"><?= htmlspecialchars($data['ppm_id'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="field">
               <label>Status Saat Ini</label>
               <div class="field-static"><?= htmlspecialchars($sts, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="field">
               <label>Ketua</label>
               <div class="field-static"><?= htmlspecialchars($data['ppm_ketua'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="field">
               <label>NIDN</label>
               <div class="field-static"><?= htmlspecialchars($data['ppm_ketua_nidn'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="field field--full">
               <label>Judul</label>
               <div class="field-static"><?= htmlspecialchars($data['ppm_judul'], ENT_QUOTES, 'UTF-8') ?></div>
            </div>
         </div>
      </div>
      <div class="form-actions">
         <button class="btn btn-light" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Batal</button>
         <button class="btn btn-primary btn-icon" type="submit" name="submit" value="Kirim">
            <i class="bi bi-send"></i> Kirim Proposal
         </button>
      </div>
   </form>
</div>
<?php
      }
   } else {
      print "Fail ! $cmd_sql<br>";
   }
}
//-------- Kirim Handler -------------------------- 
if($proc == "kirim_handler") {
   $id = $_REQUEST['id'];
   $cmd_sql = "UPDATE ppm SET ppm_status='2' where ppm_seqn= '$id'";
   $ok = $conn->query($cmd_sql);
   $asal_value = $_REQUEST['asal'] ?? '';
?>
<div class="result-card surface-card">
   <div class="result-card__icon <?= $ok ? '' : 'result-card__icon--danger' ?>">
      <i class="bi <?= $ok ? 'bi-send-check' : 'bi-x-circle' ?>"></i>
   </div>
   <h1><?= $ok ? 'Proposal berhasil dikirim' : 'Proposal gagal dikirim' ?></h1>
   <p><?= $ok ? 'Proposal sudah dikirim dan tidak dapat diubah lagi.' : 'Silakan coba kembali atau hubungi administrator.' ?></p>
   <div class="result-card__actions">
      <button class="btn btn-primary" type="button" onclick="tutupWindow('<?= htmlspecialchars($asal_value, ENT_QUOTES, 'UTF-8') ?>')">Tutup</button>
   </div>
</div>
<?php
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
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_ringkasan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("L")->setAutoSize(true); 
    $CELL = "M"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_katakunci");
    $objPHPExcel->getActiveSheet()->getColumnDimension("M")->setAutoSize(true); 
    $CELL = "N"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_pendahuluan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("N")->setAutoSize(true); 
    $CELL = "O"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_permasalahan");
    $objPHPExcel->getActiveSheet()->getColumnDimension("O")->setAutoSize(true); 
    $CELL = "P"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_solusi");
    $objPHPExcel->getActiveSheet()->getColumnDimension("P")->setAutoSize(true); 
    $CELL = "Q"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_metode");
    $objPHPExcel->getActiveSheet()->getColumnDimension("Q")->setAutoSize(true); 
    $CELL = "R"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_gmbripteks");
    $objPHPExcel->getActiveSheet()->getColumnDimension("R")->setAutoSize(true); 
    $CELL = "S"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_dafpus");
    $objPHPExcel->getActiveSheet()->getColumnDimension("S")->setAutoSize(true); 
    $CELL = "T"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_uploadfile");
    $objPHPExcel->getActiveSheet()->getColumnDimension("T")->setAutoSize(true); 
    $CELL = "U"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_status");
    $objPHPExcel->getActiveSheet()->getColumnDimension("U")->setAutoSize(true); 
    $CELL = "V"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_timestamp");
    $objPHPExcel->getActiveSheet()->getColumnDimension("V")->setAutoSize(true); 
    $CELL = "W"."$i"; 
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","ppm_opr");
    $objPHPExcel->getActiveSheet()->getColumnDimension("W")->setAutoSize(true); 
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
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_ringkasan]");
       $CELL = "M"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_katakunci]");
       $CELL = "N"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_pendahuluan]");
       $CELL = "O"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_permasalahan]");
       $CELL = "P"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_solusi]");
       $CELL = "Q"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_metode]");
       $CELL = "R"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_gmbripteks]");
       $CELL = "S"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_dafpus]");
       $CELL = "T"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_uploadfile]");
       $CELL = "U"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_status]");
       $CELL = "V"."$i"; 
       $objPHPExcel->setActiveSheetIndex(0)->setCellValue("$CELL","$data[ppm_timestamp]");
       $CELL = "W"."$i"; 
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
  //$cmd_sql = "SELECT DISTINCT(ppm_project) FROM ppm  ";  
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
  $opr=$_SESSION['str_user_id'];
  $type_user=$_SESSION['type_user'];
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
   $cmd_sql .= " ORDER BY ppm_project LIMIT $AWAL,$JUM"; 
   $filter_value = $filter ?? '';
   $kyw_value = $kyw ?? '';
   $next = $AWAL + $JUM;
   $prev = $AWAL - $JUM;
   if($prev < 0) {
      $prev = 0;
   }
   if($next >= $max) {
      $next = $AWAL;
      $sampai = $max;
   } else {
      $sampai = $next;
   }
   $start = $AWAL + 1;
   $display_start = $max > 0 ? $start : 0;
   $opt = opt_clientid($conn, $filter_value);
   $hasil = $conn->query($cmd_sql);
?>
<div class="toolbar-card surface-card">
   <form class="toolbar-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
      <input class="form-control" type="search" name="kyw" value="<?= htmlspecialchars($kyw_value, ENT_QUOTES, 'UTF-8') ?>" placeholder="Cari ketua atau judul">
      <select class="form-select" name="filter"><?= $opt ?></select>
      <button class="btn btn-primary btn-icon" type="submit" name="qry" value="Search">
         <i class="bi bi-search"></i> Cari
      </button>
      <?php if($filter_value != "" || $kyw_value != ""): ?>
         <a class="btn btn-light" href="ppm.php">Reset</a>
      <?php endif; ?>
   </form>
   <div class="toolbar-meta">
      <i class="bi bi-list-ul"></i>
      <?= $display_start ?>–<?= $sampai ?> dari <?= $max ?> usulan
   </div>
</div>

<div class="surface-card table-card">
   <div class="table-responsive">
      <table class="table-modern">
         <thead>
            <tr>
               <th class="cell-index">No</th>
               <th>Skema</th>
               <th>Ketua</th>
               <th>NIDN</th>
               <th>Program Studi</th>
               <th>Judul</th>
               <th>Usulan Dokumen</th>
               <th>Status</th>
               <th>Action</th>
               <th>Kelengkapan</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $no = $AWAL;
            while($data = $hasil->fetch_assoc()) {
               $no++;
               $nama_project = get_project_name2($conn, $data['ppm_project']);
               $prodi = prodi_name($conn, $data['ppm_prodi']);
               $fakultas = fakultas_name($conn, $data['ppm_fakultas']);
               $sts = status_proposal($data['ppm_status']);
               $status_key = 'neutral';
               switch((string)$data['ppm_status']) {
                  case '0': $status_key = 'rejected'; break;
                  case '1': $status_key = 'draft'; break;
                  case '2': $status_key = 'terkirim'; break;
                  case '3': $status_key = 'review'; break;
                  case '4': $status_key = 'end-review'; break;
                  case '5': $status_key = 'not-pass'; break;
                  case '6': $status_key = 'accepted'; break;
                  case '7': $status_key = 'kickoff'; break;
                  case '8': $status_key = 'draft-report'; break;
                  case '9': $status_key = 'report'; break;
                  case '10': $status_key = 'completed'; break;
               }
               $edit_url = "ppm.php?id=" . $data['ppm_seqn'] . "&proc=edit&asal=ppm.php&awal=$AWAL";
               $delete_url = "ppm.php?id=" . $data['ppm_seqn'] . "&proc=delete&asal=ppm.php&awal=$AWAL";
               $kirim_url = "ppm.php?id=" . $data['ppm_seqn'] . "&proc=kirim&asal=ppm.php&awal=$AWAL";
               $view_url = "ppm_view.php?id=" . $data['ppm_seqn'] . "&proc=&asal=ppm.php&awal=$AWAL";
               $member_url = "ppm_member.php?ppmid=" . $data['ppm_id'] . "&proc=&asal=ppm.php&awal=$AWAL";
               $mitra_url = "ppm_mitra.php?ppmid=" . $data['ppm_id'] . "&proc=&asal=ppm.php&awal=$AWAL";
            ?>
            <tr>
               <td class="cell-index"><?= $no ?></td>
               <td><span class="cell-muted"><?= htmlspecialchars($nama_project, ENT_QUOTES, 'UTF-8') ?></span></td>
               <td>
                  <div class="cell-title"><?= htmlspecialchars($data['ppm_ketua'], ENT_QUOTES, 'UTF-8') ?></div>
               </td>
               <td><span class="cell-muted"><?= htmlspecialchars($data['ppm_ketua_nidn'], ENT_QUOTES, 'UTF-8') ?></span></td>
               <td>
                  <div><?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="cell-subtitle"><?= htmlspecialchars($fakultas, ENT_QUOTES, 'UTF-8') ?></div>
               </td>
               <td><div class="cell-title"><?= htmlspecialchars($data['ppm_judul'], ENT_QUOTES, 'UTF-8') ?></div></td>
               <td>
                  <?php if($data['ppm_uploadfile'] != ""): ?>
                     <div class="doc-links">
                        <?php foreach(explode(";", $data['ppm_uploadfile']) as $nilai): ?>
                           <?php
                           $extfile = strtolower(pathinfo($nilai, PATHINFO_EXTENSION));
                           $doc_icon = 'bi-file-earmark';
                           if($extfile == 'pdf') { $doc_icon = 'bi-file-earmark-pdf'; }
                           elseif($extfile == 'doc' || $extfile == 'docx') { $doc_icon = 'bi-file-earmark-word'; }
                           elseif($extfile == 'xls' || $extfile == 'xlsx') { $doc_icon = 'bi-file-earmark-excel'; }
                           elseif($extfile == 'jpg' || $extfile == 'jpeg' || $extfile == 'png' || $extfile == 'gif') { $doc_icon = 'bi-file-earmark-image'; }
                           ?>
                           <a class="doc-link" href="<?= htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8') ?>" target="_blank">
                              <i class="bi <?= $doc_icon ?>"></i> <?= htmlspecialchars($extfile ?: 'file', ENT_QUOTES, 'UTF-8') ?>
                           </a>
                        <?php endforeach; ?>
                     </div>
                  <?php else: ?>
                     <span class="doc-empty">Tidak ada file</span>
                  <?php endif; ?>
               </td>
               <td><span class="status-badge status-<?= $status_key ?>"><?= htmlspecialchars($sts, ENT_QUOTES, 'UTF-8') ?></span></td>
               <td>
                  <div class="action-stack">
                     <?php if($edit == 1 AND $data['ppm_status'] == 1): ?>
                        <a class="action-link" href="javascript:editWindow('<?= htmlspecialchars($edit_url, ENT_QUOTES, 'UTF-8') ?>')"><i class="bi bi-pencil"></i> Edit</a>
                     <?php endif; ?>
                     <?php if($view == 1): ?>
                        <a class="action-link" href="<?= htmlspecialchars($view_url, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-eye"></i> View</a>
                     <?php endif; ?>
                     <?php if($delete == 1 AND $data['ppm_status'] == 1): ?>
                        <a class="action-link action-link--danger" href="javascript:editWindow('<?= htmlspecialchars($delete_url, ENT_QUOTES, 'UTF-8') ?>')"><i class="bi bi-trash"></i> Delete</a>
                     <?php endif; ?>
                     <?php if($data['ppm_status'] == 1): ?>
                        <a class="action-link action-link--success" href="javascript:editWindow('<?= htmlspecialchars($kirim_url, ENT_QUOTES, 'UTF-8') ?>')"><i class="bi bi-send"></i> Kirim</a>
                     <?php endif; ?>
                  </div>
               </td>
               <td>
                  <?php if($data['ppm_status'] == 1): ?>
                     <div class="completeness-links">
                        <a href="<?= htmlspecialchars($member_url, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-people"></i> Anggota</a>
                        <a href="<?= htmlspecialchars($mitra_url, ENT_QUOTES, 'UTF-8') ?>"><i class="bi bi-building"></i> Mitra</a>
                     </div>
                  <?php else: ?>
                     <span class="doc-empty">—</span>
                  <?php endif; ?>
               </td>
            </tr>
            <?php } ?>
            <?php if($no == $AWAL): ?>
               <tr>
                  <td colspan="10">
                     <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        Tidak ada usulan yang sesuai dengan pencarian.
                     </div>
                  </td>
               </tr>
            <?php endif; ?>
         </tbody>
      </table>
   </div>
   <div class="pagination-bar">
      <div class="pagination-bar__info">Menampilkan <?= $display_start ?>–<?= $sampai ?> dari <?= $max ?> data</div>
      <div class="pagination-bar__actions">
         <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
            <input type="hidden" name="awal" value="<?= $prev ?>">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter_value, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="kyw" value="<?= htmlspecialchars($kyw_value, ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-light btn-icon" type="submit" name="qry" value="<" <?= $AWAL <= 0 ? 'disabled' : '' ?>>
               <i class="bi bi-chevron-left"></i> Sebelumnya
            </button>
         </form>
         <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
            <input type="hidden" name="awal" value="<?= $next ?>">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter_value, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="kyw" value="<?= htmlspecialchars($kyw_value, ENT_QUOTES, 'UTF-8') ?>">
            <button class="btn btn-light btn-icon" type="submit" name="qry" value=">" <?= $sampai >= $max ? 'disabled' : '' ?>>
               Berikutnya <i class="bi bi-chevron-right"></i>
            </button>
         </form>
      </div>
   </div>
</div>
<?php

}   
//-------------------------------------------
//  FUNCTION ADD DATA HANDLER
//-------------------------------------------
function add_data ($conn,$ppm_seqn,$ppm_project,$ppm_id,$ppm_ketua,$ppm_ketua_code,$ppm_ketua_nidn,$ppm_prodi,$ppm_fakultas,$ppm_keahlian,$ppm_judul,$ppm_ringkasan,$ppm_katakunci,$ppm_pendahuluan,$ppm_permasalahan,$ppm_solusi,$ppm_metode,$ppm_gmbripteks,$ppm_dafpus,$ppm_uploadfile,$ppm_status,$ppm_timestamp,$ppm_opr)  { 
$jenis = get_jenisproject($conn,$ppm_project);
$cmd_sql ="INSERT INTO ppm (ppm_project,ppm_jenis,ppm_id,ppm_ketua,ppm_ketua_code,ppm_ketua_nidn,ppm_prodi,ppm_fakultas,ppm_keahlian,ppm_judul,ppm_ringkasan,ppm_katakunci,ppm_pendahuluan,ppm_permasalahan,ppm_solusi,ppm_metode,ppm_gmbripteks,ppm_dafpus,ppm_uploadfile,ppm_opr) VALUE ('$ppm_project','$jenis','$ppm_id','$ppm_ketua','$ppm_ketua_code','$ppm_ketua_nidn','$ppm_prodi','$ppm_fakultas','$ppm_keahlian','$ppm_judul','$ppm_ringkasan','$ppm_katakunci','$ppm_pendahuluan','$ppm_permasalahan','$ppm_solusi','$ppm_metode','$ppm_gmbripteks','$ppm_dafpus','$ppm_uploadfile','$ppm_opr') "; 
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
// echo "<pre>";
// print_r($_REQUEST);  // Menampilkan semua request yang masuk
// echo "</pre>";
function edit_data ($conn,$ppm_seqn,$ppm_project,$ppm_id,$ppm_ketua,$ppm_ketua_code,$ppm_ketua_nidn,$ppm_prodi,$ppm_fakultas,$ppm_keahlian,$ppm_judul,$ppm_ringkasan,$ppm_katakunci,$ppm_pendahuluan,$ppm_permasalahan,$ppm_solusi,$ppm_metode,$ppm_gmbripteks,$ppm_dafpus,$ppm_uploadfile,$ppm_status,$ppm_timestamp,$ppm_opr) { 
   $id = $_REQUEST['id']; 
   $jenis = get_jenisproject($conn,$ppm_project);
//    echo "<pre>";
// print_r($_REQUEST); // Cek semua data yang dikirim dari form
// echo "</pre>";

$ppm_id = isset($_REQUEST['id']) ? $_REQUEST['id'] : ''; 
// echo "Debug: ppm_id setelah diisi dari id = '$ppm_id'<br>"; // Menampilkan ppm_id

if (empty($ppm_id)) {
    die("Error: ppm_id tetap kosong! Periksa apakah dikirim dari form.");
}
// $cmd_sql ="UPDATE ppm set ppm_project='$ppm_project',ppm_id='$ppm_id',ppm_ketua='$ppm_ketua',ppm_ketua_code='$ppm_ketua_code',ppm_ketua_nidn='$ppm_ketua_nidn',ppm_prodi='$ppm_prodi',ppm_fakultas='$ppm_fakultas',ppm_keahlian='$ppm_keahlian',ppm_judul='$ppm_judul',ppm_ringkasan='$ppm_ringkasan',ppm_katakunci='$ppm_katakunci',ppm_pendahuluan='$ppm_pendahuluan',ppm_permasalahan='$ppm_permasalahan',ppm_solusi='$ppm_solusi',ppm_metode='$ppm_metode',ppm_gmbripteks='$ppm_gmbripteks',ppm_dafpus='$ppm_dafpus',ppm_uploadfile='$ppm_uploadfile',ppm_status='$ppm_status',ppm_opr='$ppm_opr' where ppm_seqn= '$id'";
$cmd_sql ="UPDATE ppm SET 
    ppm_project='$ppm_project',
    ppm_id='$ppm_id',
    ppm_ketua='$ppm_ketua',
    ppm_ketua_code='$ppm_ketua_code',
    ppm_ketua_nidn='$ppm_ketua_nidn',
    ppm_prodi='$ppm_prodi',
    ppm_fakultas='$ppm_fakultas',
    ppm_keahlian='$ppm_keahlian',
    ppm_judul='$ppm_judul',
    ppm_ringkasan='$ppm_ringkasan',
    ppm_katakunci='$ppm_katakunci',
    ppm_pendahuluan='$ppm_pendahuluan',
    ppm_permasalahan='$ppm_permasalahan',
    ppm_solusi='$ppm_solusi',
    ppm_metode='$ppm_metode',
    ppm_gmbripteks='$ppm_gmbripteks',
    ppm_dafpus='$ppm_dafpus',
    ppm_uploadfile='$ppm_uploadfile',
    ppm_status='$ppm_status',
    ppm_opr='$ppm_opr' 
WHERE ppm_seqn='$ppm_seqn'";
   //print "$cmd_sql";
  //  echo "QUERY: $cmd_sql<br>";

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
       $pdf->Cell(0,1,"$data[ppm_ringkasan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_katakunci]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_pendahuluan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_permasalahan]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_solusi]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_metode]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_gmbripteks]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=450;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_dafpus]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=475;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_uploadfile]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=775;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_status]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=800;  
       $pdf->SetXY($xawal+$xr,$yr);
       $pdf->Cell(0,1,"$data[ppm_timestamp]",0,1,"L"); 
       $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=825;  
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
   $pdf->Cell(0,1,"ppm_ringkasan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=300;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_katakunci",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=325;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_pendahuluan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=350;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_permasalahan",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=375;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_solusi",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=400;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_metode",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=425;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_gmbripteks",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=450;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_dafpus",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=475;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_uploadfile",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=775;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_status",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=800;  
   $pdf->SetXY($xawal+$xr,$yr);
   $pdf->Cell(0,1,"ppm_timestamp",0,1,"L"); 
   $pdf->Line($xawal+$xr,$yr-$wi,$xawal+$xr,$yr+$wi); 
       $xr=825;  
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
       $pdf->Cell(0,1,"ppm_ringkasan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_ringkasan]",0,1,"L"); 
       $yh=60;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_katakunci",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_katakunci]",0,1,"L"); 
       $yh=65;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_pendahuluan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_pendahuluan]",0,1,"L"); 
       $yh=70;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_permasalahan",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_permasalahan]",0,1,"L"); 
       $yh=75;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_solusi",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_solusi]",0,1,"L"); 
       $yh=80;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_metode",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_metode]",0,1,"L"); 
       $yh=85;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_gmbripteks",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_gmbripteks]",0,1,"L"); 
       $yh=90;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_dafpus",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_dafpus]",0,1,"L"); 
       $yh=95;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_uploadfile",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_uploadfile]",0,1,"L"); 
       $yh=155;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_status",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_status]",0,1,"L"); 
       $yh=160;  
       $pdf->SetXY($xawal,$yh+$yr);
       $pdf->Cell(0,1,"ppm_timestamp",0,1,"L"); 
       $pdf->SetXY($xawal+45,$yh+$yr);
       $pdf->Cell(0,1,"$data[ppm_timestamp]",0,1,"L"); 
       $yh=165;  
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
if ($proc != "excel" AND $proc != "pdf" AND $proc != "pdf_view") {
?>
</div>
</body>
</html>
<?php
}
?>
