<?php
//session
include('session.php');

/*Dapatkan data dari semua medan/textfield
 pada borang_tempahan.php*/
 $kodtempahan = rand(0,10000);
 $kodwayang = $_POST['kodwayang'];
 $tajuk = $_POST['tajuk'];
 $bilangan = $_POST['bilangan'];
 $harga = $_POST['harga'];
 $tarikh = $_POST['tarikh'];
  //semak bilangan yang dimasukkan
 //jika bilangan kurang dari 1
 if ($bilangan <= 0)
 {
 	echo '<script>
 	      alert("Please enter a valid number.");
 	      window.location.href="borang_tempahan.php";</script>';
}
else
{
	//simpan data dalam DB
	$mysql = "INSERT INTO tempahan
	          (Emel, Kodtempahan, Kodwayang, Tajuk, Bilangan, Harga, Tarikh)
	          VALUES ('$emel', '$kodtempahan' , '$kodwayang' , '$tajuk' , '$bilangan' , '$harga' , '$tarikh')";

	if (mysqli_query($conn, $mysql)) {
		//papar javascript alert jika tempahan berjaya dimasukkan 
		echo '<script>
		      alert("Tempahan berjaya!");
		      window.location.href="senarai_tempahan.php";</script>';
		      //selepas berjaya, redirect ke senarai tempahan 
    } else {
    	echo "Error ; " . mysqli_error($conn);
    }
}
//close connection
mysqli_close($conn);
?>