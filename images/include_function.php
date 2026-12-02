<?php
//--------------------------------------------
// Get user prodi
//--------------------------------------------
function get_user_prodi($conn,$user) {
  $result="";
  $cmd_sql = "SELECT user_prodi from user WHERE  userid='$user'";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $result .= "$data[user_prodi]";    
  }
  //print "$result";
  return $result;
}

//--------------------------------------------
// Get opt list userid
//--------------------------------------------
function opt_userid($conn,$grp) {
  $result="";
  $cmd_sql = "SELECT userid from user WHERE  user_source='$grp'";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $result .= "<option value=\"$data[userid]\">$data[userid]</option>\n";    
  }
  return $result;
}
//--------------------------------------------
// module ascess
//--------------------------------------------
function get_access_module($conn,$module,$user) {
  $result="";
  $cmd_sql = "SELECT * from module_access WHERE  access_module='$module' AND access_user='$user'";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $result .= "$data[access_add];$data[access_edit];$data[access_delete];$data[access_view];$data[access_report] ";    
  }
  return $result;
}
//--------------------------------------------
// module option
//--------------------------------------------
function get_module_option($conn,$gname) {
  $result="";
  $cmd_sql = "SELECT * from module  ORDER BY module_name";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $result .= "<option value=\"$data[module_code]\" ";
     if($gname == $data['module_code'] ) $result = " SELECTED ";
     $result .= ">$data[module_name] </option> \n";  
      
  }
  return $result;
}
//--------------------------------------------
// user group option
//--------------------------------------------
function get_usergroup_option($conn,$gname) {
  $result="";
  $cmd_sql = "SELECT * from groupid  ORDER BY group_name";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $result .= "<option value=\"$data[group_name]\" ";
     if($gname == $data['group_name'] ) $result = " SELECTED ";
     $result .= ">$data[group_name] </option> \n";  
      
  }
  return $result;
}
//------------ Not Dosen ------
function get_usergroup_option_not_dosen($conn,$gname) {
  $result="";
  $cmd_sql = "SELECT * from groupid  ORDER BY group_name";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())   
  { 
     if ($data['group_name'] <> "Dosen") {
        $result .= "<option value=\"$data[group_name]\" ";
        if($gname == $data['group_name'] ) $result = " SELECTED ";
        $result .= ">$data[group_name] </option> \n";  
     } 
  }
  return $result;
}
//--------------------------------------------
// get project option
//--------------------------------------------
function get_projectid_option($conn) {
  
  $cmd_sql = "SELECT * from project WHERE project_status='1' ORDER BY project_title";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())   
  { 
     print "<option value=\"$data[project_id]\">$data[project_title] </option> \n";  
      
  }
}
function get_projectid_option2($conn,$nilai) {
  $result ="";
  $cmd_sql = "SELECT * from project WHERE project_status='1' ORDER BY project_title";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())   
  { 
     $result .= "<option value=\"$data[project_code]\" ";
     if($nilai == "$data[project_code]") {
          $result .= " SELECTED ";
     }  
     $result .= ">$data[project_title] </option> \n"; 
  }
  return $result;
}

function get_projectid_option3($conn,$nilai) {
  
  $opt = "";
  $cmd_sql = "SELECT * from project WHERE project_status='1' ORDER BY project_title";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())   
  { 
     $opt .= "<option value=\"$data[project_id]\" ";
     if($nilai == "$data[project_id]") {
          $opt .= " SELECTED ";
     }  
     $opt .= ">$data[project_title] </option> \n"; 
  }
  return $opt;
}
//--------------------------------------------
// get client name
//--------------------------------------------
function get_client_name($conn,$id) {

  $cmd_sql = "SELECT client_name from client where client_id='$id' ";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())   
  { 
     $hasil = $data['client_name'];  
      
  }
  return $hasil;
}
//--------------------------------------------
// Client option
//--------------------------------------------
function get_clientid_option($conn,$id) {
   
  $cmd_sql = "SELECT * from client  order by client_name";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())    
  { 
     print "<option value=\"$data[client_id]\" ";
     if ($id == $data['client_id']) print " SELECTED ";
     print ">$data[client_name] </option> \n";  
      
  }
}
function get_clientid_option2($conn,$nilai) {
   
  $cmd_sql = "SELECT * from client  order by client_name";
  $opt ="";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc()) 
  { 
     $opt .= "<option value=\"$data[client_id]\" ";
     if ($nilai == "$data[client_id]") {
         $opt .= " SELECTED ";
     }
     $opt .= ">$data[client_name] </option> \n";        
  }
  return $opt; 
}
//--------------------------------------------
// get client contact name
//--------------------------------------------
function get_contact_name($conn,$id) {

  $cmd_sql = "SELECT contact_name from client_contact where contact_id='$id' ";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $hasil = $data['contact_name'];  
      
  }
  return $hasil;
}
//--------------------------------------------
// get project name
//--------------------------------------------
function get_project_name($conn,$id) {

  $cmd_sql = "SELECT project_title from project where project_id='$id' ";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $rtn = $data['project_title'];  
      
  }
  return $rtn;
}
function get_project_name2($conn,$code) {

  $cmd_sql = "SELECT project_title from project where project_code='$code' ";
  $hasil = $conn->query($cmd_sql); 
  while($data=$hasil->fetch_assoc())  
  { 
     $rtn = $data['project_title'];  
      
  }
  return $rtn;
}
//--------------------------------------------
// Category Option
//--------------------------------------------
function opt_category($conn,$nilai) { 
 
  $cmd_sql = "SELECT DISTINCT(cat_name) FROM category  ";  
  $opt ="<option value=\"\">ALL</option>\n";  
   if ($hasil = $conn->query($cmd_sql)) {   
        while($data=$hasil->fetch_assoc())  { 
        $opt .= "<option value=\"$data[cat_name]\" ";
          if($nilai == "$data[cat_name]") {
          $opt .=" SELECTED ";
         }  
        $opt .= ">$data[cat_name]</option>\n";  
      } 
   } 
   return $opt;  
}
//--------------------------------------------
// Get User ID 
//--------------------------------------------
function get_dosen_userid($conn,$id) {
  $cmd_sql = "SELECT * from user  WHERE user_source='dosen' AND user_source_id='$id' ";
  $hasil="";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
     $hasil = $data['userid'];        
  }
  //print "$hasil ";
  return $hasil;
}
//-----------------------------
// Application Information
//-----------------------------
//--------------------------------------------
function get_application_name($conn) {
  $hasil = "";
  $cmd_sql = "SELECT * from info_app   ";
  //$hsl = mysql_query($cmd_sql);
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())  
  { 
     $hasil = $data['app_name'];        
  }
  return $hasil;
}
//--------------------------------------------
function get_application_logo($conn) {
  $hasil = "";
  $cmd_sql = "SELECT app_logo from info_app   ";
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())  
  { 
     $hasil = $data['app_logo'];        
  }
  return $hasil;
}
//--------------------------------------------
function get_application_version($conn) {
  $hasil = "";
  $cmd_sql = "SELECT app_version from info_app   ";
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())  
  { 
     $hasil = $data['app_version'];        
  }
  return $hasil;
}
function get_application_description($conn) {
  $hasil = "";
  $cmd_sql = "SELECT app_description from info_app   ";
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())    
  { 
     $hasil = $data['app_description'];        
  }
  return $hasil;
}
//--------------------------------------------
// Company Name
//--------------------------------------------
function get_company_name($conn) {
 
  $hasil = "";
  $cmd_sql = "SELECT company_name from info_company   ";
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())   
  { 
     $hasil = $data['company_name'];        
  }
  return $hasil;
}
//--------------------------------------------
function get_company_logo($conn) {

  $hasil = "";
  $cmd_sql = "SELECT company_logo from info_company ";
  $hsl = $conn->query($cmd_sql); 
  while($data=$hsl->fetch_assoc())  
  { 
     $hasil = $data['company_logo'];        
  }
  return $hasil;
}
//--------------------------------------------
function get_company_address($conn) {

  $hasil = "";
  $cmd_sql = "SELECT * from info_company ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
     $hasil = "$data[company_address] $data[company_city]-$data[company_zip]\n"; 
     $hasil .= " phone: $data[company_phone] fax: $data[company_fax] \n email:$data[company_email]";       
  }
  return $hasil;
}
//--------------------------------------------
// Show user roles
//--------------------------------------------
function opt_user_roles($conn,$usr,$user_type) {
  $cmd_sql = "SELECT * from user_role WHERE user_role_id='$usr' AND user_role_status='1'";
  //print "$cmd_sql";
  $hasil = "";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
     $hasil .= "<option value=\"$data[user_role_type]\" ";
     if ($data['user_role_type'] == $user_type) {
         $hasil .= " SELECTED ";
     }
       $hasil .= " >$data[user_role_type]</option>\n";       
  }
  //print $hasil;
  return $hasil;
}
//--------------------------------------------
// Fakultas Option
//--------------------------------------------
function opt_fakultas($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from stru_fakultas ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[fakultas_id]\" ";
       if ($data['fakultas_id'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " >$data[fakultas_name]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
//  Fakultas Logo
//--------------------------------------------
function get_fakultas_kop_logo($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT fakultas_kop_surat from fakultas WHERE fakultas_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
     $hasil = $data['fakultas_kop_surat'];        
  }
  return $hasil;
}
//--------------------------------------------
// Prodi Type Option
//--------------------------------------------
function opt_prodi($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from stru_prodi ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
       $hasil .= "<option value=\"$data[prodi_id]\" ";
       if ($data['prodi_id'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[prodi_name]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// prodi name
//--------------------------------------------
function prodi_name($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT prodi_name from stru_prodi WHERE prodi_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
     $hasil .= $data['prodi_name'];     
  }
  return $hasil;
}
//--------------------------------------------
// prodi format surat
//--------------------------------------------
function get_prodi_format_surat($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT prodi_format_surat from stru_prodi WHERE prodi_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  {  
         $hasil .= $data['prodi_format_surat'];     
  }
  return $hasil;
}
//--------------------------------------------
//  prodi Kop Surat Logo
//--------------------------------------------
function get_prodi_kop_logo($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT prodi_kop_surat from stru_prodi WHERE prodi_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
     $hasil = $data['prodi_kop_surat'];        
  }
  return $hasil;
}
//--------------------------------------------
// fakultas from prodi
//--------------------------------------------
function fakultas_form_prodi($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT prodi_fakultas from stru_prodi WHERE prodi_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['prodi_fakultas'];     
  }
  return $hasil;
}
//---------------------------------------------
// Nama fakultas
//---------------------------------------------
function fakultas_name_dari_prodi($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT fakultas_name from stru_fakultas WHERE fakultas_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['fakultas_name'];     
  }
  return $hasil;
}
function fakultas_name($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT fakultas_name from stru_fakultas WHERE fakultas_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['fakultas_name'];     
  }
  return $hasil;
}
//--------------------------------------------
// Jenjang Studi Option
//--------------------------------------------
function opt_jenjang($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from jenjang_studi ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
       $hasil .= "<option value=\"$data[jenjang_code]\" ";
       if ($data['jenjang_code'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[jenjang_desc]</option>\n";  
  }
  return $hasil;
}
//---------------------------------------------
// Nama jenjang studi
//---------------------------------------------
function desc_jenjang_studi($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT jenjang_desc from jenjang_studi WHERE jenjang_code='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['jenjang_desc'];     
  }
  return $hasil;
}
//--------------------------------------------
// Nama ka prodi dan sekretaris 
//--------------------------------------------
function prodi_name_ketua_sekretaris($conn,$id) {
  // cara pakai
  //list($ketua,$sekretaris)=explode(";", prodi_name_ketua_sekretaris($id));
  $hasil = "";
  $cmd_sql = "SELECT prodi_ketua,prodi_sekretaris from stru_prodi WHERE prodi_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= dosen_name($data['prodi_ketua']); 
         $hasil .= ";";
         $hasil .= dosen_name($data['prodi_sekretaris']);    
  } 
  return $hasil;
}
//--------------------------------------------
// Nama dekan dan wakil dekan fakultas
//--------------------------------------------
function fakultas_name_dekan_wadekan($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT fakultas_dekan,fakultas_wadekan from stru_fakultas WHERE fakultas_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())  
  {  
         $hasil .= dosen_name($data['fakultas_dekan']); 
         $hasil .= ";";
         $hasil .= dosen_name($data['fakultas_wadekan']);    
  } 
  return $hasil;
}
//--------------------------------------------
// Dosen Option Name
//--------------------------------------------
function opt_dosen($conn,$id) {
  $hasil = "";
  $hasil .= "<option value=\"0\"></option> ";
  $cmd_sql = "SELECT * from dosen ORDER BY dosen_name";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())  
  { 
       $hasil .= "<option value=\"$data[dosen_id]\"";
       if ($data['dosen_id'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[dosen_name], $data[dosen_title]</option>\n";  
  }
  return $hasil;
}
function opt_dosen_prodi($conn,$id,$prodi) {
  $hasil = "";
  $hasil .= "<option value=\"\"></option> ";
  $cmd_sql = "SELECT * from dosen ";
  if($prodi <> "") {
     $cmd_sql .= " WHERE dosen_prodi='$prodi' ";
  }
  $cmd_sql .= " ORDER BY dosen_name";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[dosen_id]\" ";
       if ($data['dosen_id'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[dosen_name], $data[dosen_title]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// dosen name 
//--------------------------------------------
function dosen_name($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT dosen_name,dosen_title,dosen_title_depan from dosen WHERE dosen_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())  
  {  
         $hasil .= "$data[dosen_title_depan] $data[dosen_name],$data[dosen_title] ";     
  }
  return $hasil;
}
function jumlah_bimbingan_dosen($conn,$dosen_id) {
  return 0;
}
function therapist_name($conn,$id) {
  return dosen_name($conn,$id);
}
function therapist_type($conn,$id) {
  return "";
}
//--------------------------------------------
// dosen atrribute (pangkat, status, expertise)
//--------------------------------------------
function dosen_atribut($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT dosen_jabatan,dosen_status,dosen_expertise from dosen WHERE dosen_id='$id'";
  //print "$cmd_sql";  
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())  
  {  
         $hasil .= "$data[dosen_jabatan];$data[dosen_status];$data[dosen_expertise]";     
  }
  return $hasil;
}
//--------------------------------------------
// dosen_name_from_userid
//--------------------------------------------
function dosen_name_from_userid($conn,$userid) {
  $hasil = "";
  $cmd_sql = "SELECT user_source_id from user WHERE userid='$userid' AND user_type='Dosen'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil = $data['user_source_id'];     
  }
  return $hasil;
}
//--------------------------------------------
// dosen_nidn_from_userid
//--------------------------------------------
function dosen_nidn_from_userid($conn,$userid) {
  $hasil = "";
  $no=0;
  $cmd_sql = "SELECT  dosen_nidn,dosen_status,user_source_id from user,dosen WHERE userid='$userid' AND user_type='Dosen' AND  dosen_id=user_source_id";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {   
      $no++;
      $id = $data['user_source_id'];    
      $hasil .= "$data[dosen_nidn]";     
  }
  if($no == 0) $hasil ="tidakada NIDN";
  return $hasil;
}
//--------------------------------------------
// Blood Type Option
//--------------------------------------------
function opt_blood_type($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from bloodtype ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[blood_code]\" ";
       if ($data['blood_code'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[blood_desc]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// Sex Type Option
//--------------------------------------------
function opt_sex_type($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from sex_type ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  { 
       $hasil .= "<option value=\"$data[sex_code]\" ";
       if ($data['sex_code'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[sex_desc]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// Sex Description
//--------------------------------------------
function sex_description($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT * from sex_type WHERE sex_code='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       
       $hasil .= " $data[sex_desc]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// Pasien Type Option
//--------------------------------------------
function opt_pangkat($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from pangkat ORDER by pangkat_level ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[pangkat_id]\" ";
       if ($data['pangkat_id'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " > $data[pangkat_name]</option>\n";  
  }
  return $hasil;
}
//--------------------------------------------
// Pasien Name 
//--------------------------------------------
function pangkat_name($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT pangkat_name from pangkat  WHERE pangkat_id='$id'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['pangkat_name'];     
  }
  return $hasil;
}
//--------------------------------------------
// Get Code Client
//--------------------------------------------
function get_code_client($conn,$id) {
  $hasil = "";
  $cmd_sql = "SELECT * from client  WHERE client_id='$id'";
  //print "$cmd_sql";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc()) 
  {  
         $hasil .= $data['client_code'];     
  }
  return $hasil;
}
//--------------------------------------------
// Jenis Project
//--------------------------------------------
function opt_jenisproject($conn,$id) {

  $hasil = "";
  $cmd_sql = "SELECT * from ppm_jenis ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[jenis_ppm]\" ";
       if ($data['jenis_ppm'] == $id) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " >$data[jenis_ppm]</option>\n";  
  }
  return $hasil;
}
function get_jenisproject($conn,$projectid) {
  $hasil = 0;
  $cmd_sql = "SELECT project_jenis from project WHERE project_code='$projectid' ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
        
       $hasil = $data['project_jenis'];  
  }
  return $hasil;
}
//------------------
function get_ppm_project($conn,$ppmid) {
  $hasil = 0;
  $cmd_sql = "SELECT ppm_project from ppm WHERE ppm_id='$ppmid' ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
        
       $hasil = $data['ppm_project'];  
  }
  return $hasil;
}

//------------------
function get_ppmid_from_seqn($conn,$seqnid) {
  $hasil = 0;
  $cmd_sql = "SELECT ppm_id from ppm WHERE ppm_seqn='$seqnid' ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
        
       $hasil = $data['ppm_id'];  
  }
  return $hasil;
}
//---------------
function opt_ppmid($conn,$ppmid) {
  $hasil = 0;
  $cmd_sql = "SELECT * from ppm ";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  { 
       $hasil .= "<option value=\"$data[ppm_id]\" ";
       if ($data['ppm_id'] == $ppmid) {
         $hasil .= " SELECTED ";
       }
       $hasil .= " >$data[ppm_ketua] | $data[ppm_judul]</option>\n";     
  }
  return $hasil;
}
//------------------
function judul_ppmid($conn,$ppmid) {
  $hasil = "";
  $cmd_sql = "SELECT * from ppm WHERE ppm_id = '$ppmid'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  {        
       $hasil = "$data[ppm_ketua] | $data[ppm_judul]</option>\n";     
  }
  return $hasil;
}
//------------------
function judul_ppmid_ketua($conn,$ppmid) {
  $hasil = "";
  $cmd_sql = "SELECT * from ppm WHERE ppm_id = '$ppmid'";
  $hsl = $conn->query($cmd_sql);
  while($data=$hsl->fetch_assoc())
  {        
       $hasil = "$data[ppm_ketua],<i> $data[ppm_judul]</i\n";     
  }
  return $hasil;
}
//----------Ubah status ppmid ----
function change_status_ppm($conn,$ppmid,$sts) {
   print "<center>Ubah Status Proposal ....<br>\n"; 
   $rtn = 0;
   $cmd_sql ="UPDATE ppm SET ppm_status='$sts' where ppm_id= '$ppmid'";
   if ($hasil = $conn->query($cmd_sql)) { 
       //print "OK. Proposal Sudah Selesai di Review.<br>"; 
       //print "<img src=\"images/transfer_file2.png\" width=\"100\" height=\"100\">&nbsp;&nbsp;";
       print "<img src=\"images/jempol.png\" width=\"100\" height=\"100\"><br>";
       $rtn =1;
   } 
   else {    
      print "Fail ! $cmd_sql<br>";  
      print "<img src=\"images/stop48.png\" width=\"100\" height=\"100\"><br>";
   }
   return $rtn;
}
//------------
function change_status_ppm2($conn,$ppmid,$sts) {
   $rtn = 0;
   $cmd_sql ="UPDATE ppm SET ppm_status='$sts' where ppm_id= '$ppmid'";
   if ($hasil = $conn->query($cmd_sql)) { 
      
       $rtn =1;
   } 
   else {    

   }
   return $rtn;
}
//------------------
function status_proposal($sts) {
   $arti="";
   switch($sts) {
   case '0': $arti ='rejected';
             break;
   case '1': $arti ='draft';
             break; 
   case '2': $arti ='terkirim';
             break;     
   case '3': $arti ='review';
             break;          
   case '4': $arti ='end review';
             break;  
   case '5': $arti ='not pass';
             break;           
   case '6': $arti ='accepted';
             break; 
   case '7': $arti ='kickoff';
             break;         
   case '8': $arti ='draft report';
             break;                      
   case '9': $arti ='report';
             break; 
   case '10': $arti ='completed';
             break;           
   }
   return $arti;                                                               
}
//------------------
function status_review($sts) {
   $arti="";
   switch($sts) {
   case '0': $arti ='selected';
             break;
   case '1': $arti ='assign';
             break; 
   case '2': $arti ='process';
             break;     
   case '3': $arti ='end';
             break;                  
   }
   return $arti;                                                               
}
//------------------
function opt_result($sts) {
   $arti="";
   $arti.="<option value=\"0\" ";
   if($sts == "0") $arti .= " SELECTED ";
   $arti .=">Rejected</option>\n";
   $arti.="<option value=\"1\" ";
   if($sts=="1") $arti .= " SELECTED ";
   $arti .= ">Weak rejected</option>\n";
   $arti.="<option value=\"2\" ";
   if($sts=="2") $arti .= " SELECTED ";
   $arti .= ">weak accepted</option>\n";
   $arti.="<option value=\"3\" ";
   if($sts=="3") $arti .= " SELECTED ";
   $arti .= ">accepted</option>\n";    
   $arti.="<option value=\"4\" ";
   if($sts=="4") $arti .= " SELECTED ";
   $arti .=">strong accepted</option>\n";     
   return $arti;                                                               
}
//------------------
function opt_projsts($sts) {
   $arti="";
   $arti.="<option value=\"0\" ";
   if($sts == "0") $arti .= " SELECTED ";
   $arti .=">Close</option>\n";
   $arti.="<option value=\"1\" ";
   if($sts=="1") $arti .= " SELECTED ";
   $arti .= ">Aktif</option>\n";
         
   return $arti;                                                               
}
//-------------------- option -------------------
function status_result($sts) {
   
  $arti="";
   switch($sts) {
   case '0': $arti ='rejected';
             break;
   case '1': $arti ='weak rejected';
             break; 
   case '2': $arti ='weak accepted';
             break;     
   case '3': $arti ='accepted';
             break;   
   case '4': $arti ='strong accepted';
             break;                
   }
   return $arti; 
  return $hasil;
}
//--------------------list reviewer  -------------
function list_reviewer($conn,$ppmid) {
  $nilai="";
  $cmd_sql = "SELECT * from ppm_review  WHERE review_ppmcode='$ppmid'";
  //print "$cmd_sql";
  $hasil = $conn->query($cmd_sql);  
  while($data = $hasil->fetch_assoc()) {
     $nilai .= "$data[review_dosenname]";
     $nilai .= ";";
     
  }
  return $nilai;
}
//--------------------list nilai reviewer  -------------
function resume_reviewer_point($conn,$ppmid) {
  $nilai="";
  $no = 0;
  $avg_score=0;
  $tot=0;
  $cmd_sql = "SELECT * from ppm_review  WHERE review_ppmcode='$ppmid'";
  //print "$cmd_sql";
  $hasil = $conn->query($cmd_sql);
  while($data = $hasil->fetch_assoc()) {
     $no++;
     $sts = status_result($data['review_result']);
     $nilai .= "$no. <b>$sts</b> $data[review_nilai] <br>$data[review_dosenname] ";
     $tot += $data['review_nilai'];
     $nilai .= "<br>";    
  }
  $avg_score=$tot/$no;
  $nilai .= "<b>score=$avg_score </b><br>\n";
  $nilai .= "</font>\n";
  return $nilai;
}
//-------------------------
// Generate ppm unik number
//-------------------------

function generate_unik_ppm_code($conn) {
  $nilai = "LP";
  $dd = date('Ys');
  $nilai .=$dd;
  $cmd_sql = "SELECT ppm_seqn FROM `ppm` ORDER BY ppm_seqn DESC LIMIT 1"; 
  $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        $seqn = $data['ppm_seqn']+1;     
      }
      $nilai .= $seqn;
  return $nilai;    
}
//----------------------------------------------------
function get_document_file($conn,$ppmid,$cat) {
  $nilai="";
  $cmd_sql = "SELECT * from ppm_doc WHERE doc_pmid='$ppmid' ";
  if($cat !="") {
     $cmd_sql .= " AND doc_category ='$cat'";
  }
  $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        $nilai = "$data[doc_id];$data[doc_doc]";     
      }
  return $nilai;
}
//----------------------------------------------------
//Ambil Luaran dokumen
//----------------------------------------------------
function get_luaran_file($conn,$ppmid,$cat) {
  $nilai="";
  $cmd_sql = "SELECT * from ppm_luaran WHERE luaran_pmid='$ppmid' ";
  if($cat !="") {
     $cmd_sql .= " AND luaran_category ='$cat'";
  }
  $no=0;
  $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        if($no > 0) $nilai .= "::";
        $nilai .= "$data[luaran_id];$data[luaran_doc];$data[luaran_category]";
        $no++;     
      }
  return $nilai;
}
//------------------------------------------------------
//--------------
function opt_luaran($sts) {
   $arti="";
   $arti.="<option value=\"Jurnal\" ";
   if($sts == "Jurnal") $arti .= " SELECTED ";
   $arti .=">Jurnal</option>\n";
   $arti.="<option value=\"Conference\" ";
   if($sts=="Conference") $arti .= " SELECTED ";
   $arti .= ">Conference</option>\n";
   $arti.="<option value=\"HKI\" ";
   if($sts=="HKI") $arti .= " SELECTED ";
   $arti .= ">HKI</option>\n";
   $arti.="<option value=\"KARYA\" ";
   if($sts=="KARYA") $arti .= " SELECTED ";
   $arti .= ">KARYA</option>\n";    
   $arti.="<option value=\"PATEN\" ";
   if($sts=="PATEN") $arti .= " SELECTED ";
   $arti .=">PATEN</option>\n";     
   return $arti;                                                               
}
//----------------------------------------------------
// get Prasyarat Project
//----------------------------------------------------
function get_prasyarat($conn,$project) {
  $nilai="";
  $cmd_sql = "SELECT * from project_syarat WHERE syarat_projid='$project' ORDER BY syarat_code ";
  $no=0;
  $kode = "";
  //print "$cmd_sql";
  $hasil = $conn->query($cmd_sql);
  while($data = $hasil->fetch_assoc()) {
        if($kode != $data['syarat_code']) { 
            $kode = $data['syarat_code'];
            $nilai .= "<b>$data[syarat_code]</b> <br>";
        }    
        if($data['syarat_code'] == "JAFUNG") {
            $pangkatname=pangkat_name($conn,$data['syarat_data']);
            $nilai .= "$pangkatname<br>";
        } else {
            $nilai .= "$data[syarat_data]<br>";
        }
        $no++;     
      }
  return $nilai;
}
//-- option prosayarat code --
function opt_prasyarat($sts) {
   $arti="";
   $arti.="<option value=\"JAFUNG\" ";
   if($sts == "JAFUNG") $arti .= " SELECTED ";
   $arti .=">JAFUNG</option>\n";
   $arti.="<option value=\"STATUS\" ";
   if($sts=="STATUS") $arti .= " SELECTED ";
   $arti .= ">STATUS</option>\n";
       
   return $arti;                                                               
}
//------------------------------------------------------
// Cek eligible dosen pada suatu project
//------------------------------------------------------
function cek_elgible_dosen($conn,$dosenid,$projid) {
  $rslt =0; // Pada dasarnya elegible
  $rslt_pangkat =-1;
  $rslt_sts=1;
  $attrib=dosen_atribut($conn,$dosenid);
  list($pangkatid,$stsdosen) = explode(";",$attrib);
  $pangkatname=pangkat_name($conn,$pangkatid);
  //print "$pangkatname dan status= $stsdosen <br>";
  // cek pangkat
  $cmd_sql = "SELECT * from project_syarat WHERE syarat_projid='$projid' ORDER BY syarat_code ";
  //print "$cmd_sql";
  $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        if($data['syarat_code'] == "JAFUNG") {    
          if($pangkatid == $data['syarat_data']) {
              $rslt_pangkat = 1 ;
           } else {
              if($rslt_pangkat != 1 ) {
                  $rslt_pangkat = 0 ;
              }
           }
        }
        if($data['syarat_code'] == "STATUS") {    
          if($stsdosen == $data['syarat_data']) {
              $rslt_sts = 1 ;
          } else {
              $rslt_sts = 0 ;
          } 
        }
        $no++;     
      }
      //$rslt="$rslt_pangkat and $rslt_sts";
      if($rslt_pangkat == -1) $rslt_pangkat=1;
  // cek Status
      if($rslt_pangkat AND $rslt_sts) {
           $rslt = 1;
      } else {
           $rslt = 0;
      }
 
  return $rslt;
}
//----------------------------------
// Cek Usulan/proposal
//----------------------------------
function cek_usulan_project($conn,$proj,$ketua) {
   $rtnval = 0;
   $cmd_sql ="SELECT * FROM `ppm` WHERE ppm_project='$proj' AND ppm_ketua_code='$ketua'; ";
   $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        $rtnval++;
      }
   return $rtnval;   
}
//----------------------------------
// Cek Jumlah Usulan/proposal Masuk
//----------------------------------
function cek_jumlah_usulan($conn,$proj) {
   $rtnval = 0;
   $cmd_sql ="SELECT count(*) as jum FROM ppm WHERE ppm_project='$proj'; ";
   $hasil = $conn->query($cmd_sql);
      while($data = $hasil->fetch_assoc()) {
        $rtnval=$data['jum'];
      }
   return $rtnval;   
}
//------------------------------------------------------
// Jenis Dokumen
//------------------------------------------------------
function opt_laporan($sts) {
   $arti="";
   $arti.="<option value=\"SK\" ";
   if($sts == "SK") $arti .= " SELECTED ";
   $arti .=">SK Penetapan</option>\n";
   $arti.="<option value=\"RPT\" ";
   if($sts=="RPT") $arti .= " SELECTED ";
   $arti .= ">Laporan Penelitian</option>\n";
   $arti.="<option value=\"SPJ\" ";
   if($sts=="SPJ") $arti .= " SELECTED ";
   $arti .= ">Laporan Keuangan</option>\n";
    
   return $arti;                                                               
}

