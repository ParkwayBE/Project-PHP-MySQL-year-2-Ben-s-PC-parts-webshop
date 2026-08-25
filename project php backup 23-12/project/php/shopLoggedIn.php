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
    <link rel="stylesheet" href="../css/shopLoggedIn.css">
    <script src="../jquery/jquery_development.js"></script>
    <title>Home</title>
    <script>
       var page = 1;

        function start() {
        xhr = new XMLHttpRequest();
        if (xhr != null) {
            var searchString = document.getElementById("inputSearch").value;
            var categoryString = document.getElementById("categoryChoice").value
            var minPrice = document.getElementById("minPriceRange").value 
            var maxPrice = document.getElementById("maxPriceRange").value         
            var url="searchAjax.php?search="+searchString+"&"+"categoryChoice="+categoryString+"&"+"minPrice="+minPrice+"&"+"maxPrice="+maxPrice;  

            xhr.onreadystatechange=showResult;
            xhr.open("GET",url,true);
            
            xhr.send(null);
            
        }
        }

        function showResult() {
        var output = document.getElementById("wrapContainer");
        if (xhr.readyState == 4 && xhr.status == 200) {
            if(xhr.responseText) {
            output.innerHTML = xhr.responseText;
            // removeButtons();
            // setPages();
            
            
            } else {
            output.innerHTML = " NO responseText ";
            
            }
        } else {
            //output.innerHTML = " readyState != 4";
        }
        
        } 
        // function removeButtons()
        // {
        //     var arr2  = document.getElementsByClassName("pagebuttons");
        //     for(var i = 0; i < arr2.length; i++)
        //     {
        //         arr2[i].remove();
        //     }
        // }
        // function setPages(){
            
            
        //     var arr = document.getElementsByClassName("product");
            
        //     var classname = "page";
        //     page = 1;
        //     var counter = 0;
        //     for (var b = 0; b < arr.length; b++) {
        //             counter++;
        //             if(counter == 7)
        //             {
        //                 page+=1;
        //                 counter = 0;
        //             }
        //         }
        //     console.log(page)
        //     for(var b = 1; b <= page; b++)
        //     {
        //         page2 = document.createElement("button");
        //         page2.innerHTML = b;
        //         page2.setAttribute("onClick", "showAndHide("+b+");");
        //         page2.classList.add("pagebuttons");
        //         pages = document.getElementById('pages');
        //         pages.appendChild(page2);
        //         console.log("keren")
                
        //     }
        //     for(var b = 1; b <= page; b++)
        //     {
        //         var arr2 = document.getElementsByClassName("page"+page)
                
        //         for(var c = 0; c < arr2.length; c++)
        //         {
        //             arr2[c].style.display = "none";
        //         }
        //     }
        // } 
        
        // function showAndHide(pageN){
        //     // for(var b = 1; b <= page; b++)
        //     // {
        //     //     var arr2 = document.getElementsByClassName("page"+page)
                
        //     //     for(var c = 0; c < arr2.length; c++)
        //     //     {
        //     //         arr2[c].style.display = "none";
        //     //     }
        //     // }
        //     for(var b = 1; b <= page; b++)
        //     {
        //         if(b != pageN)
        //         {
        //             var arrr1 = document.getElementsByClassName("page"+b);
        //             for (var i = 0; i < arrr1.length; i++) 
        //             {
        //                 arrr1[i].style.display = "none";
        //             }
        //         }
                
        //      }
        //     for(var b = 1; b <= page; b++)
        //     {
        //         if(b == pageN)
        //         {
        //             var arrr2 = document.getElementsByClassName("page"+b);
        //             for (var i = 0; i < arrr2.length; i++) 
        //             {
        //                 arrr2[i].style.display = "block";
        //             }
        //         }
                
        //     }
        // }

            // if(page == "1")
            // {
            //     var arr1 = document.getElementsByClassName("page1")
            //     for (let i = 0; i < arr1.length; i++) {
            //         arr1[i].style.display = "block";
            //     }
            //     var arr2 = document.getElementsByClassName("page2")
            //     for (let b = 0; b < arr2.length; b++) {
            //         arr2[b].style.display = "none";
            //     }
            // }
            
            // if(page == "2")
            // {
            //     var arr1 = document.getElementsByClassName("page2")
            //     for (let i = 0; i < arr1.length; i++) {
            //         arr1[i].style.display = "block";
            //     }
            //     var arr2 = document.getElementsByClassName("page1")
            //     for (let b = 0; b < arr2.length; b++) {
            //         arr2[b].style.display = "none";
            //     }
            // }

        

        


    </script>
</head>
<body onload="start()">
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
                    <h1>Shop</h1>
                    <p>
                    </p>
                    <div id="loginArea">
                        <form action="logout.php" method="post" id="formLogin">
                            

                        
                        
                    <?php
                        if(isset($_SESSION["loggedIn"]))
                        {
                            if($_SESSION["loggedIn"] == 1)
                            {
                                $firstname = $_SESSION['firstname'];
                                $lastname = $_SESSION['lastname'];
                
                                echo("<p id='welcome'>Hi $firstname $lastname!</p>");
                                if($_SESSION["isAdmin"] == 1)
                                {
                                    echo("<a href='adminPanel.php'><input type='button' value='Admin Panel' id='adminpanel'></a>");
                                }
                            }
                            else{
                                header("Location: shop.php");
                            }
                        }
                    ?>
                    <input type="submit" value="Logout">
                    </form>
                    </div>
                </div>
        </div>
            <div id="panel2">
                <div id="filterSide">
                    <h1>Filter</h1>
                    <div>
                        <label for="inputSearch">Search:</label>
                        <br/>

                        <input type="text" name="inputSearch" id="inputSearch" onkeyup="start();" />
                    </div>
                    <div>
                        <label for="categoryChoice">Category</label>
                        </br>
                            <select name="categoryChoice" id="categoryChoice" onchange="start();">
                                <option value="All">All</option>
                                <?php
                                    $host		= 'localhost';
                                    $user 	= 'root';
                                    $passw	= '';
                                    $database 	= 'webshop';
                                    
                                     
                                            //establisch database connection
                                    $mysqli =new mysqli($host, $user, $passw, $database);
            
                                            /* create a prepared statement */
                                    $query = "SELECT distinct categorie from product";
                                    $stmt = $mysqli->prepare($query);

            
                                            /* execute query */
                                    $stmt->execute();
            
                                            /* bind result variables */
                                    $stmt->bind_result($category);
                                    $stmt->store_result();
                                              
                                    while($stmt->fetch())
                                    {
                                        echo("<option value='".htmlspecialchars($category)."'>".htmlspecialchars($category)."</option>");
                                    }
                                      

                                ?>
                            </select>

                    </div>
                    <div>
                        <label for="minPriceRange">Minimum Price:</label>
                        <select name="minPriceRange" id="minPriceRange" onchange="start();">
                        <?php
                            $host		= 'localhost';
                            $user 	= 'root';
                            $passw	= '';
                            $database 	= 'webshop';
                            
                             
                                    //establisch database connection
                            $mysqli =new mysqli($host, $user, $passw, $database);
    
                                    /* create a prepared statement */
                            $query = "SELECT MAX(price) from product";
                            $stmt = $mysqli->prepare($query);

    
                                    /* execute query */
                            $stmt->execute();
    
                                    /* bind result variables */
                            $stmt->bind_result($maxprice);
                            $stmt->store_result();
                                      
                            $stmt->fetch();
                            
                            echo(htmlspecialchars($maxprice));
                        
                            for($i = 0; $i < $maxprice; $i+=100)
                            {
                                echo("<option value='".htmlspecialchars($i)."'>".htmlspecialchars($i)."</option>");
                            }
                            
                        ?>
                        </select>
                    </div>
                    <div>
                        <label for="maxPriceRange">Maximum Price</label>
                        <select name="maxPriceRange" id="maxPriceRange" onchange="start()">
                            <?php
                                $host		= 'localhost';
                                $user 	= 'root';
                                $passw	= '';
                                $database 	= 'webshop';
                                
                                 
                                        //establisch database connection
                                $mysqli =new mysqli($host, $user, $passw, $database);
        
                                        /* create a prepared statement */
                                $query = "SELECT MAX(price) from product";
                                $stmt = $mysqli->prepare($query);
    
        
                                        /* execute query */
                                $stmt->execute();
        
                                        /* bind result variables */
                                $stmt->bind_result($maxprice);
                                $stmt->store_result();
                                          
                                $stmt->fetch();
                                
                                echo(htmlspecialchars($maxprice));

                                for($i = $maxprice + 50; $i > 0; $i--)
                                {
                                    if ($i%50==0)
                                    {
                                    echo("<option value='".htmlspecialchars($i)."'>".htmlspecialchars($i)."</option>");
                                    }
                                }
                                

                            ?>
                        </select>
                    </div>
                </div>
                <div id="productSide">
                    <div id="wrapContainer">

                    </div>

                </div>
                <div id="promotion">
                    Cart:
                    <br>
                    <?php
                        
                        if(isset($_GET["productid"]))
                        {
                            $productid = $_GET["productid"];
                           if(!isset($_SESSION["cart"][$productid]))
                           {
                            // if(isset($_SESSION["cart"]))
                            // {
                                $_SESSION['cart'][$productid] = array('quantity' => 1);
                            // }
                           }
                           else{
                            $_SESSION['cart'][$productid]['quantity']++;
                           }
                            
                        }
                        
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
                        if(isset($_SESSION["cart"]))
                        {
                            $keys = array_keys($_SESSION["cart"]);
                            for($i = 0; $i < count($_SESSION["cart"]); $i++)
                            {
                                
                                foreach($_SESSION["cart"][$keys[$i]] as $key => $value){
                                    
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

                                    echo("<div class='cartitem'>");
                                    echo("<img src='../images/products/".$imagelink."'/>");
                                    echo("<br>");
                                    echo($productName);
                                    echo("<br>");
                                    echo("<br>");
                                    echo ($key . " : " . $value . "<br>");
                                    echo("<br>");
                                    echo("€".$price*$value);
                                    echo("<br>");
                                    echo("<br>");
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
                                echo("<form action='".$_SERVER['PHP_SELF']."' method='post'>
                                <input type='hidden' name='DeleteCart' id='DeleteCart' value='DeleteCart'>
                                <input type='submit' value='Delete cart'>
                                </form>");
                                echo ("<br>");
                                echo("<a href='order.php'><input type='button' value='Finish'></a>");
                            }
                        }
                    ?>
                </div>
                
                <div id="pages">
                    <!-- <input type="button" value="2" onclick="showAndHide(2);">
                    <input type="button" value="1" onclick="showAndHide(1);"> -->

                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
