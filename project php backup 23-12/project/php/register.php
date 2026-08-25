<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/register.css">
    <title>Document</title>
</head>
<body>
<div id="container">
        <div id="navGroup">
            <div id="logoDiv">
                <img src="../images/logo1.png" alt="logo">
            </div>
            <div id="navDiv">
                <ul>
                    <a href="../html/index.html"><li>Home</li></a>
                    <a href="shop.php"><li>Shop</li></a>
                    <a href="../html/about.html"><li>About</li></a>
                    <a href="../html/contact.html"><li>Contact</li></a>
                </ul>
            </div>
        </div>
        <div id="content">
            <div id="panel1">
                <div id="intro">
                    <h1>Register</h1>
                    <p>
                    </p>
                    
                </div>
            </div>
            <div id="panel2">
                <div id="panel2Wrapper">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                        <label for="voornaam" class="labelR">First name:</label>
                        <input type="text" name="voornaam" id="voornaam">
                        <label for="achternaam">Last name:</label>
                        <input type="text" name="achternaam" id="achternaam">
                        <label for="adres">Address:</label>
                        <input type="text" name="adres" id="adres">
                        <label for="geboortedatum">Date of birth:</label><br/>
                        <input type="date" name="geboortedatum" id="geboortedatum"><br/>
                        <label for="email">eMail address:</label>
                        <input type="text" name="email" id="email">
                        <label for="wachtwoord">Password:</label>
                        <input type="text" name="wachtwoord" id="wachtwoord">
                        <input type="submit" value="Register" name="register" id="register">
                    </form>
                <?php
                    function tryEmail($email){
                        $Dhost = "localhost";
                        $Duser = "root";
                        $Dpass = "";
                        $Ddatabase = "webshop";

                        $link = mysqli_connect($Dhost, $Duser, $Dpass) or die ("Error: no connection can be made to $Dhost");

                        mysqli_select_db($link, $Ddatabase) or die ("Error: the database could not be opened");
                            $query = "select * from customer where email='".$email."'";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            $row = mysqli_fetch_assoc($result);
                            $numberRecords = mysqli_num_rows($result);
                            // if($numberRecords > 0)
                            // {
                            //     if(password_verify($pass, $row["wachtwoord"]))
                            //     {
                            //         echo("<p>Logged in</p>");
                            //         return 1;
                            //     }
                            //     else{
                            //         echo("<p>Wrong password!</p>");
                            //     }
                                
                            // }
                            // else{
                            //     echo("<p>Wrong password!</p>");
                            // }
                            if($numberRecords > 0){
                                
                                echo("<p>Email already in use!</p>");
                                
                                     
                            }
                            else{
                                return 1;
                            }
                        }
                    if(isset($_POST["register"])){
                        if(empty($_POST["voornaam"]) || empty($_POST["achternaam"]) || empty($_POST["adres"]) || empty($_POST["geboortedatum"]) || empty($_POST["email"]) || empty($_POST["wachtwoord"])){
                            echo("<p>Check that all fiels are filled in!</p>");
                        }
                        else{
                            $email = $_POST["email"];
                            $result = tryEmail($email);
                            if($result == 1)
                            {
                                $Dhost = "localhost";
                                $Duser = "root";
                                $Dpass = "";
                                $Ddatabase = "webshop";

                                $pass = password_hash($_POST["wachtwoord"], PASSWORD_DEFAULT);
                                $voornaam = $_POST["voornaam"];
                                $achternaam = $_POST["achternaam"];
                                $adres = $_POST["adres"];
                                $email = $_POST["email"];
                                $date = $_POST["geboortedatum"];

                                $link = mysqli_connect($Dhost, $Duser, $Dpass) or die ("Error: no connection can be made to $Dhost");

                                mysqli_select_db($link, $Ddatabase) or die ("Error: the database could not be opened");
                                $query = "INSERT INTO customer VALUES (NULL,'".$voornaam."','".$achternaam."', '".$adres."','".$date."','".$email."','".$pass."', 0, 1)";
                                $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                                echo("<p>Registration Succesful");
                                
                            }
                        }
                        
                        
                    }
                ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>