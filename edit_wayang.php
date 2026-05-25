<?php
//sambungan ke db
include ('db_conn.php');

//dapatkan kodwayang //id to kod
$id = $_GET["id"];

##### jika user klik butang kemaskini
#####      update rekod dalam jadual     #######
if(isset($_POST['edit']))
{
	//jika user ubah gambar, update data2 termasuk gambar
	if (!empty($_FILES['gambar']['name']))
    {
    	$gambar = ('images/'.$_FILES['gambar']['name']); //path gambar

    	//pastikan jenis file gambar yang di upload
    	if (preg_match("!image!",$_FILES['gambar']['type']))
     {
     	//masukkan gambar dalam flder images
     	copy($_FILES['gambar']['tmp_name'], $gambar);

     	$sql = "UPDATE wayang
     	        SET Tajuk = '".$_POST["Tajuk"]."',
     	            Rating = '".$_POST["Rating"]."',
     	            Harga = '".$_POST["Harga"]."',
     	            Gambar = '$gambar'
     	            WHERE Kodwayang = '$id'";

     	if (mysqli_query($conn, $sql))
        {
          echo '<script>alert("Kemaskini Wayang Berjaya.");
                window.location.href="senarai_wayang.php";</script>';


        } else {
        	echo "Error ; "  . mysqli_error($conn); }
        } else {
            echo '<sript>alert("Sila pilih gambar GIF/JPG/PNG sahaja.");
                window.location.href="edit_wayang.php?id='.$id.'";</script>';
        }
      } else {
      //jika user tak ubah gambar, update data2 lain 
      	$sql = "UPDATE wayang
     	        SET Tajuk = '".$_POST["Tajuk"]."',
     	            Rating = '".$_POST["Rating"]."',
     	            Harga = '".$_POST["Harga"]."'
     	            WHERE Kodwayang = '$id'";

     	 if (mysqli_query($conn, $sql)) {
     	 	     echo '<script>alert("Kemaskini Wayang Berjaya.");
                       window.location.href="senarai_wayang.php";</script>';
     	 } else {
     	 	echo "Error ; " .mysqli_error($conn); }

     	 }
    }

######### PROSES UPDATE TAMAT ##############################

//dapatkan data bilik dari jadual untuk display dalam textfield
$query = "SELECT * FROM wayang
          WHERE Kodwayang = '$id'";

$result = mysqli_query($conn, $query) or die(mysql_error());
$row1 = mysqli_fetch_array($result);

?>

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
<form action="" method ="POST" enctype="multipart/form-data">
   <div id="tajuk"><p>Borang Kemaskini Maklumat Bilik</p><div>
<table cellpadding=5px>
<tr>
   <td style="width: 20px"></td>
   <td></td>
   <td></td>
   <td style="width  20px"></td>
</tr>
<tr>
   <td></td>
   <td></td>
   <td></td>
   <td></td>
</tr>
<tr>
   <td></td>
   <td id="label">Kod wayang :</td>
   <td><input type="text" name="Kodwayang" size="35"
              value="<?php echo $row1['Kodwayang']; ?>" disabled></td>
   <td></td>
</tr>
<tr>
   <td></td>
   <td id="label">Jenis Bilik :</td>
   <td><input type="text" name="Tajuk" size="35"
              value="<?php echo $row1['Tajuk']; ?>" required></td>
   <td></td>
</tr>
<tr>
   <td></td>
   <td id="label">Harga :</td>
   <td><input type="number" name="Harga" step="any"
              value="<?php echo $row1['Harga']; ?>" required></td>
   <td></td>
</tr>
 <tr>
	<td></td>
	<td id="label">Rating :</td>
	<td><input type="text" name="Rating" size="35"
		       value="<?php echo $row1['Rating']; ?>" required></td>
    <td></td>
</tr> 
 <tr>
   <td></td>
   <td id="label">Gambar :</td>
   <td align="right"><input type="file" name="Gambar"
                            accept="images/*"></td>
   <td></td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td id="label"><input type="submit" name="edit" value="KEMASKINI"></td>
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

   

