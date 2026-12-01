<?php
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
  $type_user=$_SESSION['type_user'];
?>
<body><center><img src="images/admin-panel-icon.png" width="100">
<font face="arial" size="6">
Administration Menu<br><br>
<table><tr><td valign="TOP">
<ul>
<?php
if($type_user=="admin")
{
?>
  <li> <a href="admin_application.php">Admin Aplication</a>
  <li> <a href="admin_company.php">Admin Company</a>
<?php
}
?>
<li> <a href="jenjang_studi.php">Jenjang Studi</a>
<li> <a href="prodi.php">Program Studi</a>
<li> <a href="fakultas.php">Fakultas</a>
<li> <a href="uni_admin.php">Universitas</a>
<li> <a href="admin_pangkat.php">Pangkat Akademis</a>
</ul>
</td><td valign="TOP">
<ul>
<li> <a href="admin_user.php">Admin User</a>
<li> <a href="admin_user_group.php">Admin User Group</a>
<li> <a href="user_role.php">User Role</a>
<?php
if($type_user=="admin")
{
?>
<li> <a href="admin_module.php">Admin Module</a>
<li> <a href="admin_module_access.php">Admin Access Module</a>
</td><td valign="TOP">
<li> <a href="ppm.php">Ppm</a>
<li> <a href="ppm_member.php">Ppm Anggota</a> 
<li> <a href="ppm_mitra.php">Ppm Mitra</a> 
<li> <a href="ppm_assign_reviewer.php">Assign Reviewer</a> 
<li> <a href="ppm_review.php">Ppm Review</a> 
<li> <a href="luaran.php">Luaran Ppm</a> 
<li> <a href="ppm_doc.php?asal=admin_menu.php">Document Ppm</a> 
<?php
}
?>

</ul>
</td>
</td><td valign="TOP">
<ul>
<li> <a href="admin_category.php">Category</a>
<li> <a href="admin_project.php">Project</a>
<li> <a href="prasyarat.php">Pra-syarat</a>
<?php
if($type_user=="admin")
{
?>
<li> <a href="admin_client.php">Client Project</a>
</td><td valign="TOP">
<li> <a href="admin_religion.php">Religion</a>
<li> <a href="admin_sex.php">Sex</a>
<li> <a href="file_upload_mahasiswa.php">Upload Mahasiswa</a>
<li> <a href="file_upload_kalender.php">Upload Kalender Akademik</a>
<?php
}
?>
</ul>
</td></tr>
</table><hr>
</font>
</center>
</body>
</html>
