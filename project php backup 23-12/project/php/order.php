<?php
  session_start();
?>
<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/order.css">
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
                    <h1>Order</h1>
                    <p>
                    </p>
                    <div id="loginArea">
                        <form action="logout.php" method="post" id="formLogin">
                            

                        
                        
                    <?php
                        if(isset($_SESSION["loggedIn"]))
                        {
                            if($_SESSION["loggedIn"] == 1)
                            {
                                
                            }
                            else{
                                header("Location: shop.php");
                            }
                        }
                    ?>
                    
                    </form>
                    </div>
                </div>
        </div>
            <div id="panel2">
                <?php
                    if(isset($_SESSION["isBetaald"]))
                    {
                        if($_SESSION["isBetaald"] == 0)
                        {
                            header( "Location: myOrders.php" );
                        }
                    }
                    $host		= 'localhost';
                    $user 	= 'root';
                    $passw	= '';
                    $database 	= 'webshop';

                    ##cart verwijderen
                    if(isset($_POST["DeleteCart"]))
                        {
                            if($_POST["DeleteCart"] == "DeleteCart")
                            {
                                if(isset($_SESSION["cart"]))
                                {
                                    unset($_SESSION["cart"]);
                                }
                            }
                        }
                        ##item verwijderen
                        if(isset($_POST["productID"]))
                        {
                            $productid = $_POST["productID"];
                            if($_SESSION['cart'][$productid]['quantity'] > 1)
                            {
                            $_SESSION['cart'][$productid]['quantity']--;
                            }
                            else{
                                unset($_SESSION['cart'][$productid]);
                            }
                        }  
                        ##cart displayen
                        if(isset($_SESSION["cart"]))
                        {
                            $keys = array_keys($_SESSION["cart"]);
                            for($i = 0; $i < count($_SESSION["cart"]); $i++)
                            {
                                //echo ($keys[$i] . "<br>");
                                foreach($_SESSION["cart"][$keys[$i]] as $key => $value){
    
                                    $mysqli =new mysqli($host, $user, $passw, $database);
                                            
                                    /* create a prepared statement */
                                    $query = "SELECT  productID, productnaam, imagelink, price, productdescriptie  from product WHERE productID = ?";
                                    $stmt = $mysqli->prepare($query);
    
                                            /* bind parameters for markers */
                                    $stmt->bind_param("i",  $keys[$i]);
    
                                            /* execute query */
                                    $stmt->execute();
    
                                            /* bind result variables */
                                    $stmt->bind_result($productID, $productName, $imagelink, $price, $description);
                                    $stmt->store_result();
                                    $stmt->fetch();
                                    //echo ($key . " : " . $value . "<br>");
    
                                    echo("<div class='product'>");
                                    echo("<img src='../images/products/".$imagelink."'/>");
                                    echo("<div class='productname'>");
                                    echo("<p>");
                                    echo($productName);
                                    echo("<br>product ID: ".$keys[$i]);
                                    echo("</p>");
                                    echo("</div>");
                                    echo("<div class='productdescription'>");
                                    echo("<p>");
                                    echo($description);
                                    echo("</p>");
                                    echo("</div>");
                                    echo("<div class='productprice'>");
                                    echo("<p>");
                                    echo($key . " : " . $value . "<br>");
                                    echo("€".$price*$value);
                                    echo("</p>");
                                    echo("</div>");
                                    echo ("<form action='".$_SERVER['PHP_SELF']."' method='post'>
                                    <input type='hidden' name='DeleteItem' id='DeleteItem' value='DeleteItem'>
                                    <input type='hidden' name='productID' id='productID' value='".$keys[$i]."'>
                                    <input type='submit' value='Delete item'>
                                    </form>");
                                    echo("</div>");
                                }
                                echo ("<br>");
                            }
                            if(count($_SESSION["cart"]) > 0)
                            {
                                echo("<form action='".$_SERVER['PHP_SELF']."' method='post' id='deletecartform'>
                                <input type='hidden' name='DeleteCart' id='DeleteCart' value='DeleteCart'>
                                <input type='submit' value='Delete cart'>
                                </form>");
                                echo("<a href='shop.php'><input type='button' value='Continue shopping'></a>");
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
                        
                        echo("Total Price: €$totalprice");
                                echo("<form action='confirmOrder.php' method='post' id='confirmcartform'>
                                <input type='hidden' name='ConfirmCart' id='ConfirmCart' value='ConfirmCart'>
                                <input type='submit' value='Confirm cart'>
                                </form>");

                            }
                        }  
                    if(count($_SESSION["cart"]) == 0)
                    {
                        header("Location: shop.php");
                    }
                ?>
            </div>
            
        </div>
    </div>
</body>
</html>
