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
		font-size:30px;
		font-family: Tw Cen MT Condensed;
		font-weight: bold;
		text-align: center;
	}
	table{
		border: 2px solid black;
		border-collapse: collapse;
		margin: auto;
		background-color: yellowgreen;
	}
	table, td {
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
	<form action="prosespengguna.php" method="POST">
		<div id="tajuk">Daftar Pengguna Baru</div><p>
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
		<td>Nama :</td>
		<td><input type="text" name="nama" required></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td>No Telefon :</td>
		<td><input type="text" name="notel" placeholder="0121234567" required></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td>Emel :</td>
		<td><input type="email" name="emel" placeholder="emel@email.com" required></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td>Kata Laluan :</td>
		<td><input type="password" name="katalaluan" placeholder="4-8 aksara sahaja"
					pattern=".{4,8}" title="4-8 aksara sahaja" required></td>
					<!--pattern ini untuk setkan had atas dan had bawah -->
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><input type="submit" name="daftarBtn" value="Daftar"></td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td></td>
		<td><a href="index.php">Kembali</a></td>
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