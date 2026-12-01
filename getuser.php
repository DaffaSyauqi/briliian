<!DOCTYPE html>
<html>
<head>
<style>
table {
  width: 100%;
  border-collapse: collapse;
}

table, td, th {
  border: 1px solid black;
  padding: 5px;
}

th {text-align: left;}
</style>
</head>
<body>

<?php
//$q = intval($_GET['q']);
$q = $_GET['q'];
$con = mysqli_connect(getenv('DB_HOST') ?: 'CHANGE_ME_DB_HOST', getenv('DB_USER') ?: 'CHANGE_ME_DB_USER', getenv('DB_PASS') ?: 'CHANGE_ME_DB_PASS');
if (!$con) {
  die('Could not connect: ' . mysqli_error($con));
}

mysqli_select_db($con, getenv('DB_NAME') ?: 'CHANGE_ME_DB_NAME');
$sql="SELECT * FROM user WHERE userid = '".$q."'";
$result = mysqli_query($con,$sql);
print "$sql";
echo "<table>
<tr>
<th>UserID</th>
<th>Name</th>
<th>Type</th>
<th>Group</th>
<th>Status</th>
</tr>";
while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['userid'] . "</td>";
  echo "<td>" . $row['user_name'] . "</td>";
  echo "<td>" . $row['user_type'] . "</td>";
  echo "<td>" . $row['user_group'] . "</td>";
  echo "<td>" . $row['user_status'] . "</td>";
  echo "</tr>";
}
echo "</table>";
mysqli_close($con);
?>
</body>
</html> 
