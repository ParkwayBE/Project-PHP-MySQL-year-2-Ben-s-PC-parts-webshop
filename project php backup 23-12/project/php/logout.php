<?php
	
	session_start();
	
	
	if($_SESSION['loggedIn'] == 1)
	{
		
        $_SESSION['loggedIn'] = 0;
        $_SESSION["isAdmin"] = 0;
        $_SESSSION["firstname"]  = "empty";
        $_SESSSION["lastname"]  = "empty";
        $_SESSSION["email"]  = "empty";
        header( "Location: shop.php" );
	}
	else
	{
		header( "Location: shop.php" );
	}
?>