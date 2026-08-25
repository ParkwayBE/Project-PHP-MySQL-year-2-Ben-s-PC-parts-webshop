<?php
    session_start();
    if(isset($_SESSION['loggedIn']))
    {
        if($_SESSION['loggedIn'] != 1)
        {
            
            header("Location: shop.php");
        }
    }
    else{
        header("Location: shop.php");
    }
    if(!isset($_SESSION["cart"]))
    {
        header("Location: shop.php");
    }
    if(count($_SESSION["cart"]) > 0)
    {
        if($_SESSION["checkout"] != 1)
        {
            header("Location: shop.php"); 
        }
    }
    else
    {
        header("Location: shop.php");
    }


?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/checkout.css">
    <script src="../jquery/jquery_development.js"></script>
    <title>Home</title>
    
       
</head>
<body>
    <div id="container">
        <div id="navGroup">
            <div id="logoDiv">
                <img src="../images/logo1.png" alt="logo">
            </div>
            <div id="navDiv">
                <!-- <ul>
                    <a href="../html/index.html"><li>Home</li></a>
                    <a href="shop.php"><li>Shop</li></a>
                    <a href="../html/about.html"><li>About</li></a>
                    <a href="../html/contact.html"><li>Contact</li></a>
                </ul> -->
            </div>
        </div>
        <div id="content">
        <div id="panel1">
                <div id="intro">
                    <h1>Checkout</h1>
                </div>
        </div>
            <div id="panel2">
                <div id="paybuttons">
                    <?php
                        $totalprice = 0;
                        $keys = array_keys($_SESSION["cart"]);
                        for($i = 0; $i < count($_SESSION["cart"]); $i++)
                        {
                            
                            foreach($_SESSION["cart"][$keys[$i]] as $key => $value)
                            {
                                $host	= 'localhost';
                                $user 	= 'root';
                                $passw	= '';
                                $database 	= 'webshop';
                                $mysqli = new mysqli($host, $user, $passw, $database);
                                $query = "SELECT price from product WHERE productID = ?";
                                $stmt = $mysqli->prepare($query);

                                        /* bind parameters for markers */
                                $stmt->bind_param("i",  $keys[$i]);

                                        /* execute query */
                                $stmt->execute();

                                        /* bind result variables */
                                $stmt->bind_result($price);
                                $stmt->store_result();
                                $stmt->fetch(); 
                                
                                $totalprice += ($price*$value);
                               

                            }

                        }
                        
                        echo("Price: €$totalprice")
                    ?>
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <input type="hidden" name='cancelPay' id='cancelPay' value='CanceledPay'>
                    <input type="submit" value="Cancel Payment">
                    </form>
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <input type="hidden" name='Pay' id='Pay' value='Payed'>
                    <input type="submit" value="Pay">
                    </form>
                    <?php

                        if(isset($_POST["Pay"]))
                        {
                            if($_POST["Pay"] == "Payed")
                            {
                                $host	= 'localhost';
                                $user 	= 'root';
                                $passw	= '';
                                $database 	= 'webshop';
                                $mysqli = new mysqli($host, $user, $passw, $database);
                                $query = "UPDATE orders SET isBetaald = 1";
                                $stmt = $mysqli->prepare($query);
                                $stmt->execute();
                            }
                            $_SESSION["isBetaald"] = 1; 
                            $_SESSION["checkout"] = 0;
                            header("Location: shop.php");
                        }
                        if(isset($_POST["cancelPay"]))
                        {
                            if($_POST["cancelPay"] == "CanceledPay");
                            {
                                $_SESSION["checkout"] = 0;
                                $_SESSION["isBetaald"] = 0;
                                header("Location: shop.php"); 
                            }

                        }
                    ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
