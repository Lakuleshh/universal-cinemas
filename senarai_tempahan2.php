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
  background-color: white;
} 

td { 
  text-align: center;
  height: 25px;	 
}

th {
  height: 30px;
  text-align: center;
  font-weight: bold;
  background-color: yellowgreen;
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
        <option value="emel">Email</option>
        <option value="kodtempahan">Kod tempahan</option>
        <option value="kodwayang">Kod Wayang</option>
   </select>
 : <input type="text" name="carian">
<input type="submit" value="Cari" name="cari">
</p><center>
</form>

<?php
//jika click butang cari dan textbox carian tidak empty
if(isset($_POST['cari']) && !empty($_POST['carian']) )
{
	//kenalpasti dropdown list yang dipilih oleh user
	switch ($_POST["kategori"])
    {
    	case "emel":
    	$query = "SELECT * FROM tempahan
    	          WHERE Emel LIKE '%$_POST[carian]%'";
                
    	break;
    	case "kodtempahan":
    	$query = "SELECT * FROM tempahan
    	          WHERE Kodtempahan LIKE '%$_POST[carian]%'";

    	break;
    	default:
    	$query = "SELECT * FROM tempahan
    	          WHERE Kodwayang = '$_POST[carian]'";
    }
} else {
	     //jia x buat carian, papar senarai secara default//
	     $query = "SELECT * FROM tempahan";
    }
   $mysql = $query;
   $result = mysqli_query($conn , $mysql) or die(mysql_error());

   if (mysqli_num_rows($result) > 0)
   {
   	//table utk paparan data
   	echo "<table border ='1'>";
   	echo "<col width='80'>";
    echo "<col width='150'>";
    echo "<col width='150'>";
   	echo "<col width='150'>";
   	echo "<col width='200'>";
    echo "<col width='100'>";
   	echo "<col width='100'>";
    echo "<col width='100'>";
    echo "<col width='80'>";
    echo "<col width='80'>";
   
    echo "<tr>";
    echo "<th>Kod Wayang</th>";
    echo "<th>Kod Tempahan</th>";
    echo "<th>Emel</th>";
    echo "<th>Tajuk</th>";
    echo "<th>Harga</th>";
    echo "<th>Bilangan</th>";
    echo "<th>Harga</th>";
    echo "<th>Tarikh</th>";
    echo "<th>Edit</th>";
    echo "<th>Delete</th>";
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
    echo "<td>".$row['Kodtempahan']."</td>";
    echo "<td>".$row['Emel']."</td>";
    echo "<td>".$row['Tajuk'];
    echo"<td>RM ".$jumlah."</td>";
    echo"<td>".$row['Bilangan']."</td>";
    echo"<td>".$row['Harga']."</td>";
    echo "<td>".$row['Tarikh']."</td>";
    echo "<td><a href='edit_tempahan.php?id=".$row['Kodtempahan']."'>
              <img src='images/edit.jpg' width='30' height='30'>
              </a></td>";
     echo "<td><a href='delete_tempahan.php?id=".$row['Kodtempahan']."'>
              <img src='images/delete.jpg' width='30' height='30'>
              </a></td>"; 
     echo"</tr>"; 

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

