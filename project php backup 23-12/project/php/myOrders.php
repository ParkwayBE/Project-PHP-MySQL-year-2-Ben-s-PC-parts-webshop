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


?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/myOrders.css">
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
                    <h1>Unpaid Order</h1>
                </div>
        </div>
            <div id="panel2">
                <p>Please pay for this unpaid order first before ordering something else!</p>
                <div id="unpaid">
                <?php
                 $host		= 'localhost';
                 $user 	= 'root';
                 $passw	= '';
                 $database 	= 'webshop';
                    $mysqli =new mysqli($host, $user, $passw, $database);
                                        
                    /* create a prepared statement */
                    $query = "SELECT  * from orders WHERE isBetaald = 0 AND customerID = ?";
                    $stmt = $mysqli->prepare($query);
                    $customerID = $_SESSION["customerID"];
                    /* bind parameters for markers */
                    $stmt->bind_param("i", $customerID);

                    /* execute query */
                    $stmt->execute();

                    /* bind result variables */
                    $stmt->bind_result($orderID, $date, $salesCode, $customerID, $isPayed);
                    $stmt->store_result();
                    if($stmt->num_rows() == 0)
                    {
                        header( "Location: shop.php" );
                        $_SESSION["isBetaald"] = 1;
                    }
                    while($stmt->fetch())
                    {
                        echo("<div class='item'>");
                        echo("orderID: ".$orderID);
                        echo(" Date: ".$date);
                        echo(" salesCode: ".$salesCode);
                        if($isPayed == 1)
                        {
                            echo(" Payed: Yes");
                        }
                        else
                        {
                            echo(" Payed: No");
                        }
                        echo("</div>");
                        echo("<form action='".$_SERVER['PHP_SELF']."' method='post'>
                        <input type='hidden' name='cancel' id='cancel' value='cancelPay'>
                        <input type='submit' value='Cancel'>
                        </form>");
                        echo("<form action='".$_SERVER['PHP_SELF']."' method='post'>
                        <input type='hidden' name='Pay' id='Pay' value='Payed'>
                        <input type='submit' value='Pay'>
                        </form>");
                        echo("<form action='".$_SERVER['PHP_SELF']."' method='post'>
                        <input type='hidden' name='delete' id='delete' value='Deleted'>
                        <input type='submit' value='Delete'>
                        </form>");

                        
                    }
                    if(isset($_POST["Pay"]))
                    {
                        if($_POST["Pay"] == "Payed")
                        {
                            $query = "UPDATE orders SET isBetaald = 1";
                            $stmt = $mysqli->prepare($query);
                            $stmt->execute();
                            $_SESSION["isBetaald"] = 1;
                            header( "Location: shop.php" );
                        }

                    }
                    if(isset($_POST["cancel"]))
                    {
                        if($_POST["cancel"] == "cancelPay")
                        {
                            
                            $_SESSION["isBetaald"] = 0;
                            header( "Location: shop.php" );
                        }

                    }
                    if(isset($_POST["delete"]))
                    {
                        if($_POST["delete"] == "Deleted")
                        {
                            $query = "SELECT  * from orders WHERE isBetaald = 0 AND customerID = ?";
                            $stmt = $mysqli->prepare($query);
                            $customerID = $_SESSION["customerID"];
                            /* bind parameters for markers */
                            $stmt->bind_param("i", $customerID);

                            /* execute query */
                            $stmt->execute();
                            
                            /* bind result variables */
                            $stmt->bind_result($orderID, $date, $salesCode, $customerID, $isPayed);
                            $stmt->store_result();
                            $stmt->fetch();
                            echo("orderID = : $orderID");
                            $query = "DELETE from linking_table_item WHERE orderID = ?";
                            $stmt = $mysqli->prepare($query);
                            /* bind parameters for markers */
                            $stmt->bind_param("i", $orderID);

                            /* execute query */
                            $stmt->execute();
                            $query = "DELETE from orders WHERE orderID = ?";
                            $stmt = $mysqli->prepare($query);
                            /* bind parameters for markers */
                            $stmt->bind_param("i", $orderID);

                            /* execute query */
                            $stmt->execute();
                            header( "Location: shop.php" );
                        }

                    }

                ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>