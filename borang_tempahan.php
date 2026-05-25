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
 font-family: Verdana;
 font-weight: bold;
 text-align: center;
}

 table

{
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
include ("session.php");
include ("header.php");
include ("topnav2.php");
?>
<div id="mainbody">
<form action="proses_tempahan.php" method="POST">
	<div id="tajuk"><p>Borang Tempahan Wayang</p></div>
<table cellpadding="5px">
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
	<td id="label">Kod Wayang :</td>
	<td><input type="text" name="kodwayang" required></td>
    <td></td>
</tr>
<tr>
	<td></td>
	<td>Tajuk Wayang :</td>
	<td><input type="text" name="tajuk" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td>Bilangan :</td>
	<td><input type="number" name="bilangan" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td>Harga :</td>
	<td><input type="number" name="harga" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td>Tarikh Tempahan :</td>
	<td><input type="date" name="tarikh" required></td>
	<td></td>
</tr>
<tr>
	<td></td>
	<td></td>
	<td><input type="submit" name="tempahbtn" value="TEMPAH"></td>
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