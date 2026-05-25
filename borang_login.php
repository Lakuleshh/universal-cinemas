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
	font-family: TW Cen MT Condensed;
	font-weight: bold;
	text-align: center;
}
table {
	border: 2px solid black;
	border-collapse: collapse;
	margin: auto;
	background-color: greenyellow;
}
table, td{
	text-align: right;
}
</style>
</head>
<body>
<?php
include ("header.php");
include ("topnav.php");
?>
<div id="mainbody">
<!-- form action akan bawa pengguna untuk proses seterusnya
	selepas pengguna klik butang Log Masuk -->
<form action="proses_login.php" method="POST">
	<div id="tajuk"><p>Log Masuk</p></div>
<table cellpadding=5px>
<tr>
	<td style="width: 20px"></td>
	<td></td>
	<td></td>
	<td style="width: 20px"></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td>Emel :</td>
	<td><input type="text" name="emel" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td>Kata Laluan :</td>
	<td><input type="password" name="password" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td><input type="submit" name="loginBtn" value="Log Masuk"></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td><a href="borang_penggunabaru.php">Daftar Pengguna Baru</a></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td></td>
	<td></td>
</tr>	
</table>

</form>
</div>
<?php
include ("footer.php");
?>
</body>
</html>