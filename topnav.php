<html>
<head>
<style>
ul {
	list-style-type: none;
	margin: 0;
	padding: 0;
	overflow: hidden;
	background-color: black;
}

li {
	float: left;
}

li a {
	display: inline-block;
	color: white;
	text-align: center;
	padding: 14px 16px;
	text-decoration: none;
	font-weight: bold;
}

li a:hover {
	background-color: purple
    color: purple;
}

/* Responsive layout - when the screen is less than 400px wide,
   make the navigation links stack on top of each other
   instead of next to each other */
@media screen and (max-width: 400px) {
  .topnav a {
  	float: none;
  	width: 100%;
  }
 }
</style>
</head>
<body>
	
<ul>
  <li><a href="index.php">Utama</a></li>
  <li><a href="maklumat_wayang.php?a=0">Maklumat Wayang</a/></li>
  <li><a href="galeri.php?a=0">Galeri</a></li>
  <li><a href="hubungi.php?a=0">Hubungi Kami</a>a></li>
  <li style="float:right"><a href="borang_login.php">Log Masuk</a></li>
 </ul>

</body>
</html>