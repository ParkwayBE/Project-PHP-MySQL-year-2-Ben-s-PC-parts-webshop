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
    <link rel="stylesheet" href="../css/shop.css">
    <script src="../jquery/jquery_development.js"></script>
    <title>Home</title>
    <script>
       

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
            } 
            else {
            output.innerHTML = " NO responseText ";
            }
        } else {
            //output.innerHTML = " readyState != 4";
        }
        }  
        
        function showAndHide(page){
            if(page == "1")
            {
                var arr1 = document.getElementsByClassName(page1)
                arr1.forEach(visibleF)
                var arr2 = document.getElementsByClassName(page2)
                arr2.forEach(hideF)
            }
            
            if(page == "2")
            {
                var arr1 = document.getElementsByClassName(page2)
                arr1.forEach(visibleF)
                var arr2 = document.getElementsByClassName(page1)
                arr2.forEach(hideF)
            }

        }

        function visibleF(value, i, array) {
            array[i].style.visibility = "visible";

        }
        function hideF(value, i, array) {
            array[i].style.visibility = "hidden";

        }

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
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                            <input type="text" name="username" id="usernameField" placeholder="email">
                            <input type="password" name="password" id="passwordField" placeholder="password">
                            <input type="submit" name="login" value="Login" id="login">
                        <a href="Register.php">  No account? click here to register..</a>
                        </form>
                    <?php

                        function tryUser($user, $pass)
                        {
                            $Dhost = "localhost";
                            $Duser = "root";
                            $Dpass = "";
                            $Ddatabase = "webshop";

                            $link = mysqli_connect($Dhost, $Duser, $Dpass) or die ("Error: no connection can be made to $Dhost");

                            mysqli_select_db($link, $Ddatabase) or die ("Error: the database could not be opened");
                                $query = "select * from customer where email='".$user."'";
                                $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                                $row = mysqli_fetch_assoc($result);
                                $numberRecords = mysqli_num_rows($result);
                                if($numberRecords > 0)
                                {
                                    if(password_verify($pass, $row["wachtwoord"]))
                                    {
                                        echo("<p>Logged in</p>");
                                        $_SESSION["username"] = $row["email"];
                                        $_SESSION["firstname"] = $row["voornaam"];
                                        $_SESSION["lastname"] = $row["achternaam"];
                                        $_SESSION["loggedIn"] = 1;
                                        $_SESSION["customerID"] = $row["customerID"];
                                        $_SESSION["isAdmin"] = $row["isAdmin"];
                                        header("Location: shopLoggedIn.php");
                                    }
                                    else{
                                        echo("<p>Wrong password!</p>");
                                    }
                                    
                                }
                                else{
                                    echo("<p>Wrong password!</p>");
                                }
                        }
                        function login(){
                            if(isset($_POST["login"])){
                                if(empty($_POST["username"])){
                                    echo("<p>Dont forget to fill in username!</p>");
                                }
                                else{
                                    if(empty($_POST["password"])){
                                        echo("<p>dont forget to fill in password!</p>");
                                    }
                                    else{
                                        $user = htmlspecialchars($_POST["username"]);
                                        $pass = htmlspecialchars($_POST["password"]);
                                        // $pass = password_hash($pass, PASSWORD_DEFAULT);
                                        tryUser($user, $pass);

                                    }
                                }
                            }
                        }

                        // session_start();
                        if(isset($_SESSION['loggedIn']))
                        {
                            if($_SESSION['loggedIn'] == 1)
                            {
                                header("Location: shopLoggedIn.php");
                            }
                            else{
                                login();                                
                            }
                        }
                        else{
                            login();
                        }
                    ?>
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
                    <p>Sponsored:</p>
                </div>
                <input type="button" value="2" onclick="showAndHide();">
            </div>
            
        </div>
    </div>
</body>
</html>
