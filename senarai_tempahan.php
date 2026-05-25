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
  border: 1px;
  margin-left: auto;
  margin-right: auto;
  border: 2px solid black;
  border-collapse: collapse;
  margin: auto;
  background-color: yellowgreen;
  width: 70%;
}

td { 
  text-align: center;
  height: 25px;	 
}

th {
  height: 30px;
  width: 150px;
  text-align: center;
  font-weight: bold;
  background-color: green;
}
#notis {
  font-size: 30px;
  font-weight: bold;
  color: red;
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
	<div id="tajuk"><p>Senarai Tempahan</p></div>

<form action="" method="post">
<p><center>
   <select name="kategori">
   	    <option>Pilih Carian</option>
        <option value="wayang">Kod Wayang</option>
        <option value="tarikh">Tarikh</option>
        <option value="tajuk">Tajuk</option>
   </select>
 : <input type="text" name="carian">
<input type="submit" value="Cari" name="cari">
</p><center>
</form>
<p id="notis">**jika ada sebarang perubahan,
               sila hubungi admin. </p>

<?php
//jika click butang cari dan textbox carian tidak empty
if(isset($_POST['cari']) && !empty($_POST['carian']) )
{
	//kenalpasti dropdown list yang dipilih oleh user
	switch ($_POST["kategori"])
    {
    	case "wayang":
    	$query = "SELECT * FROM tempahan
    	          WHERE Kodwayang LIKE '%$_POST[carian]%'
                AND Emel = '$emel'";
    	break;
    	case "tarikh":
    	$query = "SELECT * FROM tempahan
    	          WHERE Tarikh LIKE '%$_POST[carian]%'
                AND Emel = '$emel'";
    	break;
    	default:
    	$query = "SELECT * FROM tempahan
    	          WHERE Tajuk = '$_POST[carian]'
                AND Emel = '$emel'";
    }
} else {
	     //jia x buat carian, papar senarai secara default//
	     $query = "SELECT * FROM tempahan 
                WHERE Emel = '$emel'";
    }
   $mysql = $query;
   $result = mysqli_query($conn , $mysql) or die(mysql_error());

   if (mysqli_num_rows($result) > 0)
   {
   	//table utk paparan data
   	echo "<table border ='1'>";
   	echo "<col width='80'>";
   	echo "<col width='150'>";
   	echo "<col width='200'>";
   	echo "<col width='100'>";
   
    echo "<tr>";
    echo "<th>Kod Wayang</th>";
    echo "<th>Tajuk</th>";
    echo "<th>Harga</th>";
    echo "<th>Tarikh</th>";
    echo "</tr>";

//papar semua data from my database
   while($row = mysqli_fetch_assoc($result))
   {

    //kira jumlah harga
    $harga=$row['Harga'];
    $bil=$row['Bilangan'];
    $jumlah = $harga*$bil;
   
    echo "<tr>";
    echo "<td>".$row['Kodwayang']."</td>";
    echo "<td>".$row['Tajuk'];
    echo"<td>RM ".$jumlah."</td>";
    echo "<td>".$row['Tarikh']."</td>"; 
     }
     echo "</table>";
   }
   else {echo "<center>tiada data</center>"; }
   ?>
</div>
<?php
include ("footer.php");
?>
</body>
</html>

