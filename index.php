<?php
  session_start();
  $masuk1 = $_POST['masuk1'] ?? '';
  $userpass = $_POST['userpass'] ?? '';
  $userid = $_POST['userid'] ?? '';
  $eventid = $_POST['eventid'] ?? '';
  $place2 = $_REQUEST['place2'] ?? '';
  $mnatas = $_REQUEST['mnid'] ?? '';
 
  $desc = "Main menu";

  require_once "config/db_function.php";
  require_once "include_function.php";
  //session_start();
  $conn=db_function();
  $version=get_application_version($conn);
  $judulprg=get_application_name($conn); 
  $logo=get_application_logo($conn);
  print "<html>";
  print "<head><title>$judulprg</title>\n";
  //print "<meta http-equiv=\"refresh\" content=\"200;url=$_SERVER[PHP_SELF]\">";
  ?>
 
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
      width:88%;
      height:73%;
    }
  </style>
</head>
<body topmargin="0" leftmargin="0" rightmargin="0">



  <?php 
  //------   Baca kalender akademik    --------
     /*$file_kalender = "temp_upload/kalender.txt";
     $handle = fopen($file_kalender, "r");
         $kalender = fread($handle, filesize($file_kalender));    
     fclose($handle);
     */
     //---------------------------------------------------
  print "  <iframe class=\"header\" src=\"menu_atas.php?mnatas=$mnatas\" style='border: none;'></iframe>\n";
  if ($masuk1 == "Pilih")
    {
      $_SESSION['place2'] = $place2;
      //print "<h1>$place2</H1>";
    }
  if(empty($_SESSION['str_user_id']))
  {
     
    if ($masuk1 == "Login")
    {
       $encrypt_pass=md5($userpass);
  
     
      if ($userid == "admin")
	{
         //$cmd_sql = "select * from user where userid='$userid' AND user_password='$userpass' AND user_status='active'";
         $cmd_sql = sprintf("select * from user where userid='%s' AND user_password='%s' AND user_status='active'",
            mysqli_real_escape_string($conn,$userid),
            mysqli_real_escape_string($conn,$userpass));
        }
        else {
        //$cmd_sql = "select * from user where userid='$userid' AND user_password='$encrypt_pass' AND user_status='active'";
        $cmd_sql = sprintf("select * from user where userid='%s' AND user_password='%s' AND user_status='active'",
            mysqli_real_escape_string($conn,$userid),
            mysqli_real_escape_string($conn,$encrypt_pass));
        }
        //print "\n $cmd_sql -- Test <br>\n";
       if($hasil = $conn->query($cmd_sql)) 
       { 
        //print "Query-OK <br>\n";
        if($data=$hasil->fetch_assoc())  
	 {
           $nama = $data['user_name'];
           //make session
           $type_user = $data['user_type'];
           $str_user_id=$userid;
           $encrypt_pass=md5($userpass);
           //print "User:$name  $type_user<br>\n"; 
           // Set Session
           $_SESSION['str_user_id'] = $userid;
           $_SESSION['encrypt_pass'] = $encrypt_pass;
           $_SESSION['type_user'] = $data['user_type'];
           $_SESSION['user_source_id'] = $data['user_source_id'];
           $_SESSION['nama_agent'] = $data['user_name'];
           //$_SESSION['eventid'] = $eventid;
           
           $jam = date('H');           
     
           //---------------------------
           //print "  <iframe class=\"header\" src=\"menu_atas.php\" style='border: none;'></iframe>\n";
           //$prog_kiri="menu_dropdown.html";
           $prog_kiri="";
           switch ($mnatas) {
              case "home" : $prog_page="home_menu.php";
                              break;
              case "project" : $prog_page="admin_project.php";
                              break;
              case "usulan" : $prog_page="ppm.php";             
                              break;  
              case "proposal" : $prog_page="ppm_assign_reviewer.php";
                              break;              
              case "tugasakhir" : $prog_page="tugas_akhir.php";
                                  $prog_kiri="menu_ta.php";
                              break;
              case "report" : $prog_page="ppm_report.php";
                              break; 
              case "request" : $prog_page="request_ta.php";
                              break;
              case "jadwal" : $prog_page="sidang_sta.php";
                              break;
              case "monitor" : $prog_page="monitoring.php";
                              break;
              case "review" : $prog_page="ppm_review.php";
                              break;                
              case "history" : $prog_page="history_tugas_akhir.php";
                              //$prog_kiri="doctor_appointment.php";
                              break;
              case "bimbingan" : $prog_page="bimbingan.php";
                              break;
              case "surat-surat" : $prog_page="create_surat.php?filter=$_REQUEST[filter]&proc=$_REQUEST[proc]&asal=$_REQUEST[asal]";
                              break;
              case "dosen" : $prog_page="dosen.php";
                              break;
              case "kalender" : $prog_page=$kalender;
                              break;
              case "mahasiswa" : $prog_page="mhs_nim.php";
                              break;
              case "help" : $prog_page="document/help.pdf";
                              break;
              case "news" : $prog_page="pengumuman.php?proc=publish";
                              break;
              case "admin" : $prog_page="admin_menu.php";
                              break;
              case "about" : $prog_page="about_program.php";
                              break;
              case "kurikulum" : $prog_page="mata_kuliah.php";
                              break;
              default	: $prog_page ="home_menu.php";

           }
           print " <iframe class=\"menu\" src=\"$prog_kiri\" style='border: none;'></iframe>\n";
           print " <iframe class=\"mainContent\" name=\"mainContent\" src=\"$prog_page\" style='border: none;'></iframe>\n";
           //print " <iframe class=\"footer\" src=\"menu_footer.php\" style='border: none;'></iframe>\n";
           //----------------------------
           $site = $_SERVER['PHP_SELF'] ?? '';
           $reqdata ="Login";
           $note = "ready";
           $name = "Menu Utama";
           //simpan_log($site,$desc,$name,$reqdata,$note,$userid,$jenis,$cat,$sub); 
                          
	}
       else {
         print "<center><img src=\"images/stop48.png\" width='48'>&nbsp;&nbsp;\n";
	 print "<font size=5 face=\"arial\" color=\"#ff0000\">";
         print "<blink>Login Fail!</blink></font>";
         print "&nbsp;&nbsp;<img src=\"images/stop48.png\" width='48'><br></center>\n";
         login_form($version);
       }
      }
    }
  else {
    login_form($version);
  }
  //exit;
}  
else {
  // Ambil Session
  $userid2= $_SESSION['str_user_id'];        
  $type_user=$_SESSION['type_user'];
  $nama=$_SESSION['nama_agent'];
  //$eventid = $_SESSION['eventid'];
  $user_source_id=$_SESSION['user_source_id'] ; 
  $place2 = $_SESSION['place2'];
  $jam = date('H');

  //----SHOW MENU -----------------
           //print "  <iframe class=\"header\" src=\"menu_atas.php\" style='border: none;'></iframe>\n";
           //$prog_kiri="menu_dropdown.html";
           $prog_kiri="";
           switch ($mnatas) {
              case "home" : $prog_page="home_menu.php";
                              break;
              case "project" : $prog_page="admin_project.php";
                              break;
              case "usulan" : $prog_page="ppm.php";
                              break;
              case "proposal" : $prog_page="ppm_assign_reviewer.php";
                              break; 
              case "report" : $prog_page="ppm_report.php";
                              break;                                  
              case "tugasakhir" : $prog_page="tugas_akhir.php";
                                  $prog_kiri="menu_ta.php";
                              break;

              case "request" : $prog_page="request_ta.php";
                              break;
              case "jadwal" : $prog_page="sidang_sta.php";
                              break;
              case "monitor" : $prog_page="monitoring.php";
                              break;
              case "review" : $prog_page="ppm_review.php";
                              break;                
              case "history" : $prog_page="history_tugas_akhir.php";
                              //$prog_kiri="doctor_appointment.php";
                              break;
              case "bimbingan" : $prog_page="bimbingan.php";
                              break;
              case "surat-surat" : $prog_page="create_surat.php?filter=$_REQUEST[filter]&proc=$_REQUEST[proc]&asal=$_REQUEST[asal]";
                              break;
              case "dosen" : $prog_page="dosen.php";
                              break;
              case "kalender" : $prog_page=$kalender;
                              break;
              case "mahasiswa" : $prog_page="mhs_nim.php";
                              break;
              case "help" : $prog_page="document/pedoman_penelitian.pdf";
                            $prog_kiri="menu_help.php";
                              break;
              case "news" : $prog_page="pengumuman.php?proc=publish";
                              break;
              case "admin" : $prog_page="admin_menu.php";
                              break;
              case "about" : $prog_page="about_program.php";
                              break;
              case "kurikulum" : $prog_page="mata_kuliah.php";
                              break;
              default	: $prog_page ="home_menu.php";

           }
           print " <iframe class=\"menu\" src=\"$prog_kiri\" style='border: none;'></iframe>\n";
           print " <iframe class=\"mainContent\" name=\"mainContent\" src=\"$prog_page\" style='border: none;'></iframe>\n";           
           //print " <iframe class=\"footer\" src=\"menu_footer.php\" style='border: none;'></iframe>\n";
           //----------------------------
 
}
 print " <iframe class=\"footer\" src=\"menu_footer.php\" style='border: none;'></iframe>\n";
 print "</body></html>\n";
//----------------------------------------------
// Login Form
//----------------------------------------------
function login_form($version)
{
    $message_str = "<br>Please Log in Here<br>";
    print "<center><font size=3 face=\"arial\"> $message_str </font><br>";
    print "<table border=2 bgcolor=\"#00ffff\" bordercolor=\"#cc66ff\" cellpadding=6 bordercolordark=\"#002994\" ";
    print "><tr><td>\n";
    print "<table cellpadding=3 >\n";
    $action = htmlspecialchars($_SERVER['PHP_SELF'] ?? '', ENT_QUOTES, 'UTF-8');
    print "<form action =\"$action\" method=\"post\" name=\"log\">\n";
    print "<tr><td><font size=3  face=\"arial\">User ID</font></td><td><input type=\"text\" name=\"userid\"></td></tr>\n";
    print "<tr><td><font size=3  face=\"arial\">Password</font></td><td><input type=\"password\" name=\"userpass\" ></td></tr>\n";
   
    print "<tr><td></td><td><input type=\"submit\" name=\"masuk1\" value=\"Login\" >&nbsp;&nbsp;\n";
    print "<input type=\"reset\" value=\"Reset\" ><font size=2>&nbsp;&nbsp;Version $version</font></td></tr>\n";
    print "</form>";
    print "</td></tr></table>\n";
    print "</table></center><br><br><br>\n";
}



?> 
