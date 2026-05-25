<?php
//Sambungan ke DB
include ('session.php');

//dapatkan id tempahan
$id = $_GET['id'];

###### jika user klik butang KEMASKINI ########
###### update record dalam jadual      ########

if(isset($_POST['edit']))
{
    $sql = "UPDATE tempahan
            SET Kodwayang = '".$_POST["kodwayang"]."',
                Tajuk = '".$_POST["tajuk"]."',
                Bilangan = '".$_POST["bilangan"]."',
                Harga = '".$_POST["harga"]."',
                Tarikh = '".$_POST["tarikh"]."'
            WHERE Kodtempahan = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo '<script>alert("Kemaskini Maklumat Tempahan Berjaya!");
              window.location.href="senarai_tempahan2.php";</script>';
    } else {
        echo "Error ; " . mysqli_error($conn);
    }
}
########## PROSES UPDATE TAMAT #################################

//dapatkan data tempahan dari jadual untuk display dalam textfield
$query = "SELECT * FROM tempahan WHERE Kodtempahan = '$id'";
$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
$row1 = mysqli_fetch_array($result);
?>
<html>
<head>
<style>
#mainbody { background-color: white; padding: 20px; }
#tajuk {
    font-size: 30px;
    font-family: Tw Cen MT Condensed;
    font-weight: bold;
    text-align: center;
}
table {
    border: 2px solid black;
    border-collapse: collapse;
    margin: auto;
    background-color: lightskyblue;
}
table, td { text-align: right; }
</style>
</head>

<body>
<?php
include ("header.php");
include ("topnav2.php");
?>
<div id="mainbody">
<form action="" method="POST">
    <div id="tajuk"><p>Borang Kemaskini Tempahan</p></div>
<table cellpadding=5px>
<tr>
    <td style="width: 20px"></td>
    <td></td>
    <td></td>
    <td style="width: 20px"></td>
</tr>
<tr>
    <td></td>
    <td>Kod Tempahan :</td>
    <td><input type="text" name="kodtempahan"
               value="<?php echo $row1['Kodtempahan']; ?>" disabled></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td>Kod Wayang :</td>
    <td><input type="text" name="kodwayang"
               value="<?php echo $row1['Kodwayang']; ?>" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td>Tajuk :</td>
    <td><input type="text" name="tajuk"
               value="<?php echo $row1['Tajuk']; ?>" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td>Bilangan :</td>
    <td><input type="number" name="bilangan"
               value="<?php echo $row1['Bilangan']; ?>" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td>Harga :</td>
    <td><input type="number" name="harga" step="any"
               value="<?php echo $row1['Harga']; ?>" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td>Tarikh :</td>
    <td><input type="date" name="tarikh"
               value="<?php echo $row1['Tarikh']; ?>" required></td>
    <td></td>
</tr>
<tr>
    <td></td>
    <td></td>
    <td><input type="submit" name="edit" value="KEMASKINI"></td>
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
