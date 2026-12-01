<?php 
require_once "config/db_function.php";
$conn=db_function();
$code_id = $_REQUEST['code_id'];
if ($code_id == "JAFUNG")  {
  $tampil=mysqli_query($conn,"SELECT * from pangkat ");
  $jml=mysqli_num_rows($tampil);
 
  if($jml > 0){    
    while($r=mysqli_fetch_array($tampil)){
        ?>
        <option value="<?php echo $r['pangkat_id'] ?>"><?php echo $r['pangkat_name'] ?></option>
        <?php        
    }
  }else{
    echo "<option selected>- Data Wilayah Tidak Ada, Pilih Yang Lain -</option>";
  }
} else {
  print "<option value=\"TETAP\">TETAP</option>\n";
  print "<option value=\"\">TANPA SYARAT</option>\n";  
}	
?>