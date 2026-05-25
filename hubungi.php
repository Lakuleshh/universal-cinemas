<html>
<head>
<style>
/* Gambar */
#img {
    max-width: 100%;
	height: auto;
}

/* Content main */
#main {
  background-color:white;
  padding: 40px;
}
</style>
</head>
<body>
<?php
if($_GET['a']==1) {
	$topmenu = "topnav2.php";
} else {
	$topmenu = "topnav.php";
}
include ("header.php");
include ($topmenu)

?>
<div id="main">
    <h2><center>Selamat Datang Universal Cinemas</center></h2>
	<center><img src="images/universal.cinemas.png" id="img" width="600px"
	             height="400px"></center>
	<p>Alamat : <u>No. 4 1St Floor Jln Iks Bk 1 Kawasan Perindustrian Ringan 75450 Bukit Katil Melaka 754</u></p>
	<p>No Tel : 202-555-0173</p>
	<p>Email : ucinemas@gmail.com</p>
	<p>Terima Kasih Kerana Menghubungi Kami</p>
</div>
<?php
include ("footer.php");
?>
</body>
</html>