<?php 
require_once "config/db_function.php";
$conn=db_function();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Mmebuat Select Option Dinamis Dengan Ajax</title>
	
</head>
<body>
	<div class="container">
		<center><h2>Select Option Dinamis Dengan Ajax</h2></center>
		<form action="">
			<div >
				<label>FAKULTAS:</label>
				<select  name="syarat_code" id="syarat_code">
					<option value="">--Syarat--</option>
					<?php
					$optcode=opt_prasyarat("");
					print "$optcode";
					?>
				</select>
			</div>
			<div class="form-group">
				<label>JURUSAN</label>
				<select  name="jurusan" id="pilihan">					
					
				</select>
			</div>			
			<button type="submit" class="btn btn-primary">Submit</button>
		</form>
	</div>
	
	
	<script type="text/javascript" src="jquery/jquery.min.js"></script>

	
 
	<script type="text/javascript">
		$('#syarat_code').change(function() { 
			var fakultas = $(this).val(); 
			$.ajax({
				type: 'POST', 
				url: 'ajax_pilihan.php', 
				data: 'code_id=' + fakultas, 
				success: function(response) { 
					$('#pilihan').html(response); 
				}
			});
		});
 
	</script>
 
</body>
</html>
<?php
function opt_prasyarat($sts) {
   $arti="";
   $arti.="<option value=\"JAFUNG\" ";
   if($sts == "JAFUNG") $arti .= " SELECTED ";
   $arti .=">Jabatan Fungsional</option>\n";
   $arti.="<option value=\"STATUS\" ";
   if($sts=="STATUS") $arti .= " SELECTED ";
   $arti .= ">Status Dosen</option>\n";
       
   return $arti;                                                               
}
?>