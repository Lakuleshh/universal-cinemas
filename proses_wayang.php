<?php
//session
include('session.php');

//jika user klik button daftar
if (isset($_POST['DAFTAR']))
{
  //dapatkan data dari semua textfield pada borang_bilik.php
  $kodwayang = $_POST['Kodwayang']; //according to the textfield
  $tajuk = $_POST['Tajuk'];
  $rating = $_POST['Rating'];
  $harga = $_POST['Harga'];
  $gambar = ('images/'.$_FILES['Gambar']['name']); //path gambar
    
  //pastikan jenis file gambar yg diupload
  if (preg_match("!image!", $_FILES['Gambar']['type']))
  {
    //masukkan gambar dalam folder images
    copy($_FILES['Gambar']['tmp_name'], $gambar);

    //insert data wayang dlm jadual
    $mysql = "INSERT INTO wayang
             (Kodwayang, Tajuk, Rating, Harga, Gambar)
              VALUES
              ('$kodwayang', '$tajuk', '$rating', '$harga', '$gambar')";

    if (mysqli_query($conn, $mysql)) {
    //papar js popup message jika maklumat bilik berjaya didaftar
    echo '<script>
          alert("Pendaftaran wayang berjaya.");
          window.location.href="senarai_wayang.php";</script>';
    } else {
        echo "Error ;" .mysqli_error($conn);  }
  } else {
    echo '<script>
          alert("Sila Pilih gambar GIF/JPG/PNG sahaja!");
          window.location.href="borang_wayang.php";</script>';
  }
}

 //close conn
 mysqli_close($conn);
 ?>    
  