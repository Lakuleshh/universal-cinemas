<?php
//session
include('session.php');

//dapatkan idbilk
$id = $_GET["id"];

//delete data bilik dalam jadual
$mysql = "DELETE FROM wayang
          WHERE Kodwayang = '$id'";

if (mysqli_query($conn, $mysql))
{ 
    //papar js popup mesej jika maklumat bilik berjaya delete
    echo '<script>alert("Wayang berjaya dipadam!");
            window.location.href="senarai_wayang.php";</script>';
}
else
{
	echo "error ; " . mysqli_error($conn);
}
?>