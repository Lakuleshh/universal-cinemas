<?php
//session 
include('session.php');

//dapatkan id jadual tempahan
$id = $_GET["id"];

//delete data bilik dalam jadual
$mysql = "DELETE FROM tempahan
          WHERE Kodtempahan = '$id'";

if (mysqli_query($conn, $mysql)) {
//papar js popup msesj jika maklumat bilik berjaya delete
echo '<script>alert("Tempahan berjaya dipadam!");
       window.location.href="senarai_tempahan2.php";</script>';
} else {
	    echo "Error ; "  .  mysqli_error($conn);
}
?> 