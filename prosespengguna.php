<?php
//Sambungan ke DB
include ('db_conn.php');

/*Dapatkan data dari semua medan/textfield
  pada borang_penggunabaru.php*/
$nama = $_POST['nama'];
$notel = $_POST['notel'];
$emel = $_POST['emel'];
$katalaluan = md5($_POST['katalaluan']); //md5 untuk encrypt pwd

//semak jika emel telah wujud dalam DB
$semak = "SELECT emel FROM pelanggan
          WHERE emel = '$emel'";
$result = mysqli_query($conn, $semak) or die(mysql_error());

//jika emel sudah wujud, keluarkan js popup mesej
if (mysqli_num_rows($result) > 0)
{
	echo '<script>
	      alert("Emel anda telah didaftarkan! Guna emel lain.");
	      window.location.href="borang_penggunabaru.php";</script>';
} else {
	//jika emel belum wujud, simpan maklumat pengguna dalam DB
	$mysql = "INSERT INTO pelanggan
	          (emel, katalaluan, nama, notel, peranan)
	          VALUES ('$emel', '$katalaluan', '$nama', '$notel', 2)";
    	if (mysqli_query($conn, $mysql)) {
		//papar js popup mesej jika pengguna baru berjaya daftar
		echo '<script>
			  alert("Pendaftaran Pengguna Baru Berjaya!")
			  window.location.href="borang_login.php";</script>';
			  //selepas berjaya daftar, kembali ke login page
	} else {
		echo "Error ; " . mysqli_error($conn);
	}
}
//Close connection
mysqli_close($conn);
?>