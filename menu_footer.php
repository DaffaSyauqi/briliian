<!doctype html>
<html lang=''>
<head>
<title>CSS MenuMaker</title>
</head>
<body>
<?php 
include "config/db_function.php";
include "include_function.php";
$conn=db_function();
$nama_app=get_application_name($conn);
$version=get_application_version($conn);
$desc_app=get_application_description($conn);
$logo_app=get_application_logo($conn);
?>
<table width="100%" bgcolor="#0a4595"><tr><td>
<!-- <table width="100%" background="images/abstractorange.jpg"> <tr><td> -->
<?php 
//echo "<img src='images/$logo_app' height='30'></TD>";
echo "<TD><font face='arial' size=1 color='white'><b>Powered by</b> $nama_app Version $version</font>"; 
?>
</td></tr>
</table>
 
</body>
<html>
