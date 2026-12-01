<?php 
function db_function() {
  $ip_host = "CHANGE_ME_DB_HOST";
  $dbuser = "CHANGE_ME_DB_USER";
  $dbpass = "CHANGE_ME_DB_PASS";
  $dbname = "CHANGE_ME_DB_NAME";
  /*
  $con = mysql_connect($ip_host,$dbuser,$dbpass);
  if($con) {
    mysql_select_db($dbname);
  }
  else {
    print "Data base gagal connect";
  }
  */
  $conn = new mysqli($ip_host, $dbuser, $dbpass, $dbname); 
  if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
  }
  //print "Test Connection DB OK!";
  return $conn; 
}
//---------------------------
 
?>
