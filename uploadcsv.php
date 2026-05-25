<!DOCTYPE html>
<html>
<head>
<style>
div.container {
    width: 95vw;
	float: center;
    
	
}

header {

    color: blue;
    background-color: white;
    clear: left;
    text-align: center;
	border-bottom: 1px solid black;
	
}

body {
    padding: 1em;
    color: black;
    background-color: white;
    clear: left;
    text-align: center;
	border-top:1px solid black;
}


nav {
    float: left;
    max-width: 180px;
    margin: 0;
    padding: 1em;
	
	
}

article {
    margin-left: 100px;
    padding: 1em;
    overflow: hidden;
}

#tajuk
{
	font-size: 30px;
	font-family: Tw Cen MT Condensed;
    color: aliceblue;
	font-weight: bold;
	text-align: center;
}
table{
	border: 2px solid black;
	border-collapse: collapse;
	margin: auto;
	background-color:yellowgreen;
}
#label
{
	text-align: right;
}
</style>



<div class="container" >


</head>
<body>
<?php
include("header.php");
include("topnav2.php");
?>
<table width="600">
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" enctype="multipart/form-data">

<tr>
<td width="80%">Sila pilih fail yang ingin di muat naik</td>
<td width="80%"><input type="file" name="file" id="file" /></td>
</tr>

<tr>
<td></td>
<td><input type="submit" name="submit" /></td>
</tr>

</form>
</table>


<?php
if ( isset($_POST["submit"]) ) {

   if ( isset($_FILES["file"])) {

            //if there was an error uploading the file
        if ($_FILES["file"]["error"] > 0) {
            //echo "Return Code: " . $_FILES["file"]["error"] . "<br />";
			echo "Error uploading file <br />";
			echo "<script type='text/javascript'>alert('Error uploading file!')</script>";
        }
        else {
                 //Print file details
             echo "Upload: " . $_FILES["file"]["name"] . "<br />";
             //echo "Type: " . $_FILES["file"]["type"] . "<br />";
             echo "Size: " . ($_FILES["file"]["size"] / 1024) . " Kb<br />";
             //echo "Temp file: " . $_FILES["file"]["tmp_name"] . "<br />";

                 //if file already exists
             if (file_exists("upload/" . $_FILES["file"]["name"])) {
            echo $_FILES["file"]["name"] . " already exists. ";
			echo "<script type='text/javascript'>alert('Files already exist!')</script>";
             }
             else {
                    //Store file in directory "upload" with the name of "uploaded_file.txt"
            //$storagename = "uploaded_file.txt";
            //move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $storagename);
			move_uploaded_file($_FILES["file"]["tmp_name"], "upload/" . $_FILES["file"]["name"]);
            echo "Stored in: " . "upload/" . $_FILES["file"]["name"] . "<br />";
			
			echo "<script type='text/javascript'>alert('Files submitted successfully!')</script>";
			
            }
			
			echo "<br><br>";
			echo "DATA: <br>";
			echo "<table style = 'border: 1px solid black;'>\n\n";
			$f = fopen("upload/" . $_FILES["file"]["name"], "r");
			while (($line = fgetcsv($f)) !== false) {
			echo "<tr>";
			foreach ($line as $cell) {
                echo "<td style = 'border: 1px solid black;'>" . htmlspecialchars($cell) . "</td>";
			}
			echo "</tr>\n";
			}
			fclose($f);
			echo "\n</table>";
			echo "<br><br>";
			echo "<br><br>";
        }
     } else {
             echo "No file selected <br />";
     }
}

?>
</body>




</html>