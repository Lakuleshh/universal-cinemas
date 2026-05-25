<html>
<head>
<style>
#mainbody
{
	background-color: white;
	padding: 20px;
}
#tajuk
{
	font-size: 30px;
	font-family: Tw Cen MT Condensed;
	font-weight: bold;
	text-align: center;
}
table {
	width: 60% :;
	margin-left: auto;
	margin-right: auto;
}
th, td {
	text-align: left;
}
</style>
</head>
 
<body>
<?php 
//Sambungan ke DB
include('db_conn.php');

//jika pengguna login, topmenu==topnav2.php
if($_GET['a']==1) {
	$topmenu = "topnav2.php";
} else {
	$topmenu = "topnav.php";
}
include ("header.php");
include ($topmenu);
?>
<div id="mainbody">
	<div id="tajuk"><p>Maklumat Wayang</p></div>

<?php
//Papar data dari jadual DB
$mysql = "SELECT * FROM wayang";
$result = mysqli_query($conn, $mysql) or die(mysql_error());

if (mysqli_num_rows($result) > 0) {
	while($row = mysqli_fetch_assoc($result)) {
?>
<table>
<tr>
	<td width="60%"><img src="<?php echo $row['Gambar']; ?>"
	                     width="200px" height="300px"></td>
	<td width="5%"></td>
	<td><u><?php echo $row['Kodwayang']; ?></u><br><br>
           <?php echo $row['Tajuk']; ?><br>
           RM <?php echo $row['Harga']; ?><br>
           
           
</tr>
<tr>
    <td colspan=3></td>
</tr>

<?php    }   ?>
</table>

<?php
}
else {echo "<center>Tiada data</center>";}
?>
</div>

<?php
include ("footer.php");
?>
</body>
</html>
