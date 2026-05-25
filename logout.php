<?php
   session_start();
   //destoying all the session
   if(session_destroy()) {
   	 header("Location: index.php");
   	 //redirect ke main page
   	}
 ?>