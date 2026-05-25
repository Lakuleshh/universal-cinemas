<?php
//start session
session_start();

//Sambungan ke DB
include ('db_conn.php');

//Dapatkan data dari borang Login
$emel = $_POST['emel'];
$pwd = md5($_POST['password']); //encrypt pwd yg user masukkan

//jika user klik button Log masuk,
if (isset($_POST['loginBtn']))
{
	//semak emel dan kata laluan dalam jadual
	$mysql = "SELECT * FROM pelanggan
			  WHERE emel = '$emel' AND katalaluan='$pwd'";
	$result = mysqli_query($conn, $mysql);
	$row = mysqli_fetch_array($result);

	//jika ADA data emel dan kata laluan yang sama
	if(mysqli_num_rows($result) > 0)
    {
	//dapatkan nama dan kunci primer(emel) pelanggan
	$_SESSION['emel'] = $row['emel']; //simpan data session
	$nama = $row['nama'];

	//papar popup mesej jika berjaya
	echo '<script>alert("Selamat datang '.$nama.' ");
		window.location.href="lamanutama.php";</script>';
	}
	else //jika TIDAK ADA data emel dan kata laluan yang sama
	{
		echo '<script>alert("emel atau Kata Laluan SALAH!!");
		window.location.href="borang_login.php";</script>';
		//kembali semula ke borang Login
	}
}
//Close connection db
mysqli_close($conn);
?>



