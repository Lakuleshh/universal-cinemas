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
 	border: 2px solid black;
 	border-collapse: collapse;
 	margin: auto;
 	background-color: yellowgreen;
 }
 #label {
 	text-align: right;
}
</style>
</head>

<body>
<?php
include ("header.php");
include ("topnav2.php");
?>
<div id="mainbody">
<form name="daf" action="proses_wayang.php" method="POST"
    enctype="multipart/form-data">
    <div id="tajuk"><p>Borang Daftar Bilik</p></div>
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
    <td id="label">Kod Wayang :</td>
    <td><input type="text" name="Kodwayang" size="35"
    	       placeholder="b00" required></td>
    <td></td>
   </tr>
   <tr>
   	   <td></td>
   	   <td id="label">Tajuk :</td>
   	   <td><input type="text" name="Tajuk" size="35" required></td>
   	   <td></td>
</tr>
<tr>
     <td></td>
     <td id="label">Harga :</td>
     <td><input type="number" name="Harga" step="any" placeholder="100"
     	        required></td>
     <td></td>
</tr>
<tr>
    <td></td>
    <td id="label">Rating :</td>
    <td><input type="text" name="Rating" size="10" placeholder="X Bintang" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td id="label">Gambar Bilik :</td>
    <td align="right"><input type="file" name="Gambar" accept="images/*"
                             required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td id="label"><input type="submit" name="DAFTAR" value="DAFTAR" ></td>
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
<!-- borong untuk muatnaik -->
<form name="up" action="uploadcsv.php" method="POST" enctype="multipart/form-data">
<br>


<p><center><input type="submit" name="upload" value="Muat Naik CSV"></center></p>
</form>
</div>
<?php
include ("footer.php");
?>
</body>
</html>