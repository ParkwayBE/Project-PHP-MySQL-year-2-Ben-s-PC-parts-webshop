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

        $host	= 'localhost';
        $user 	= 'root';
        $passw	= '';
        $database 	= 'webshop';
        $mysqli =new mysqli($host, $user, $passw, $database);

        $query = "SELECT * from orders where isBetaald = 0";
        $stmt = $mysqli->prepare($query);
        $stmt->execute();
        $stmt->store_result();
                                        
        if($stmt->num_rows() != 0)
        {
            $_SESSION["isBetaald"] = 0;
            header("Location: shop.php");
        }                          

        $now = date("Y-m-d");

        $query = "INSERT INTO orders VALUES(NULL, ?, '0000', ?, 0);";
        $stmt = $mysqli->prepare($query);

                                        /* bind parameters for markers */
        
        $stmt->bind_param("sd", $now, $_SESSION["customerID"]);

                                        /* execute query */
        $stmt->execute();

        $query = "SELECT * FROM orders WHERE isBetaald = 0";
        $stmt = $mysqli->prepare($query);
        $stmt->execute();
        $stmt->bind_result($orderID, $date, $saleCode, $customerID, $isPayed);
        $stmt->store_result();
        $stmt->fetch();
        // echo("$orderID");

        $keys = array_keys($_SESSION["cart"]);
        for($i = 0; $i < count($_SESSION["cart"]); $i++)
        {
            foreach($_SESSION["cart"][$keys[$i]] as $key => $value)
            {
                
                $query = "INSERT INTO linking_table_item VALUES(NULL, ? , ? , ? );";
                $stmt = $mysqli->prepare($query);
                $orderid = htmlspecialchars($orderID);
                $key = htmlspecialchars($keys[$i]);
                $value1 = htmlspecialchars($value);
                $stmt->bind_param("ddd", $orderid, $key, $value1);
                $stmt->execute();
                // echo("$orderid $key $value1 <br>");
                
            }
        }
        $_SESSION["checkout"] = 1;
        header("Location: checkout.php");
    }

?>
