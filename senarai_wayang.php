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

table{
  border: 1px;
  margin-left: auto;
  margin-right: auto;
  border: 2px solid black;
  border-collapse: collapse;
  margin: auto;
  background-color: lightyellow;
}

td {
	text-align: center;
	height: 25px;
}

th{
	height: 30px;
	text-align: center;
	font-weight: bold;
	background-color: yellowgreen;
}
</style>
</head>

<body>
<?php
include ("header.php");
include ("topnav2.php");
?>
<div id="mainbody">
	<div id="tajuk"><p>Senarai Bilik</p></div>

<form action="" method="post">
<p><center>
   <select name="kategori">
   	<option>Pilih Carian</option>
   	<option value="kodwayang">Kodwayang</option>
   	<option value="tajuk">Tajuk</option>
    <option value="rating">Rating</option>
   </select>
 : <input type="text" name="carian">
<input type="submit" value="Cari" name="cari">
</p></center>
</form>

<?php
//jika user klik butang "cari" dan textbox carian tidak empty
if(isset($_POST['cari']) && !empty($_POST['carian']) )
{ 
    //kenalpasti dropdown list apa yang dipilih oleh user
    switch ($_POST["kategori"])
    {
    	case "kodwayang": //jika user pilih search by jenis bilik
    	$query = "SELECT * FROM wayang
    	          WHERE Kodwayang LIKE '$_POST[carian]%'";
    	break;
        case "tajuk": //jika user pilih search by jenis bilik
      $query = "SELECT * FROM wayang
                WHERE Tajuk LIKE '$_POST[carian]%'";
      break;
    	default: //jika user pilih search by tarikh 
    	$query = "SELECT * FROM wayang
    	          WHERE rating = '$_POST[carian]'";
    }
} else { 
        //jika user tidak buat carian,papar senarai secara default
        $query = "SELECT * FROM wayang";
}
$mysql =  $query;
$result = mysqli_query($conn, $mysql) or die(mysql_error());

if (mysqli_num_rows($result) > 0)
{
    //table untuk paparan data
    echo "<table border='1'>";
    echo "<col width='80'>";   //saiz column 1
    echo "<col width='150'>";  //saiz column 2  
    echo "<col width='200'>";  //saiz column 3
    echo "<col width='100'>";  //saiz column 4
    echo "<col width='80'>";   //saiz column 5
    echo "<col width='150'>";  //saiz column 6
    echo "<col width='80'>";   //saiz column 7
    echo "<tr>";
    echo "<th>Kod Wayang</th>";
    echo "<th>Tajuk</th>";
    echo "<th>Rating</th>";
    echo "<th>Harga</th>";
    echo "<th>Gambar</th>";
    echo "<th>Edit</th>";
    echo "<th>Padam</th>";
    echo "</tr>";

    //papar semua data dari jadual dalam DB
    while($row = mysqli_fetch_assoc($result))
    {
    //dapatkan path gambar
   $img="<img src=".$row['Gambar'].">";

    echo "<tr height='110'>";
    echo "<td>".$row['Kodwayang']."</td>";
    echo "<td>".$row['Tajuk']."</td>";
    echo "<td>".$row['Rating']."</td>";
    echo "<td>RM ".$row['Harga']."</td>";
    echo "<td><img src=".$row['Gambar']."
                   width='150' height='100'></td>";
    echo "<td><a href='edit_wayang.php?id=".$row['Kodwayang']."'>
              <img src='images/edit.jpg' width='30' height='30'>
              </a></td>";
    echo "<td><a href='delete_wayang.php?id=".$row['Kodwayang']."'>
              <img src='images/delete.jpg' width='30' height='30'>
              </a></td>";
    echo "</tr>";
    }
    echo "</table>";
}
else { echo "<center>Tiada data</center>"; }
?>
</div>
<?php
include ("footer.php");
?>
</body>
</html>