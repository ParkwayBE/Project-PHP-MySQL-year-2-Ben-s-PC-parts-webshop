<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/reset.css">
    <link rel="stylesheet" href="../css/adminPanel.css">
    <script src="../jquery/jquery_development.js"></script>
    <title>Home</title>
    <script>
       
    </script>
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
                    <h1>Admin Panel</h1>
                    <p>
                    </p>
                    <div id="loginArea">
                    <form action="logout.php" method="post" id="formLogin">   
                    <?php
                        session_start();
                        if($_SESSION['loggedIn'] == 1)
                        {
                            $firstname = $_SESSION["firstname"];
                            echo("<p>Hi admin $firstname!");
                            echo("<a href='shop.php'><input type='button' value='Exit Panel' id='adminpanel'></a>");
                        }
                        else
                        {
                            header( "Location: shop.php" );
                        }
                    ?>
                    
                        
                        <input type="submit" value="Logout">    
                    </form>
                    
                
                
                    </div>
                    
                </div>
            </div>
            <div id="panel2">
                <div id="intro2">
                    <div id="functionLeft">
                        <h1>Function Picker</h1><br/>
                        <p>Select what you want to do in the dropdown menu</p>
                    </div>
                    <div id="functionRight">
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="get">
                            <select name="choice" id="choice">
                                <option value="EditUsers">Edit users</option>
                                <option value="AddProducts">add Products</option>
                            </select>
                            <input type="submit" value="Confirm">
                        </form>
                    </div>

                </div>
            <?php

                        function connectToDatabase(){
                            $Dhost = "localhost";
                            $Duser = "root";
                            $Dpass = "";
                            $Ddatabase = "webshop";

                            $link = mysqli_connect($Dhost, $Duser, $Dpass) or die ("Error: no connection can be made to $Dhost");

                            mysqli_select_db($link, $Ddatabase) or die ("Error: the database could not be opened");
                            return $link;
                        }
                        function displayUsers()
                        {
                            $link = connectToDatabase();
                            $query = "select * from customer";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            $row = mysqli_fetch_assoc($result);
                            $numberRecords = mysqli_num_rows($result);
                            echo("<p>Add a user: </p><br/>");
                            echo("<form action='".$_SERVER['PHP_SELF']."' method='get'>
                            <input type='hidden' name='choice' id='choice' value='EditUsers'>
                            <input type='text' name='firstname' id='firstname' placeholder='firstname'>
                            <input type='text' name='lastname' id='lastname' placeholder='lastname'>
                            <input type='text' name='address' id='address' placeholder='address'>
                            <input type='date' name='dateofbirth' id='dateofbirth'>
                            <input type='text' name='email' id='email' placeholder='email'>
                            <input type='text' name='password' id='password' placeholder='password'>
                            <input type='text' name='isAdmin' id='isAdmin' placeholder='isAdmin 1 or 0'>
                            <input type='text' name='isActive' id='isActive' placeholder='isActive 1 or 0'>
                            <input type='submit' value='Add user'><br/><br/></form>");
                            echo("<p>Delete or promote/demote a user: </p><br/>");

                            if($numberRecords > 0){
                                foreach ($result as $record)
                                {
                                    $email = $record["email"];
                                    if($record["isAdmin"] == 0)
                                    {
                                        echo("<p>$email <a href='adminPanel.php?data=".$email."&choice=EditUsers'>delete</a> <a href='adminPanel.php?promote=".$email."&choice=EditUsers'>promote</a></p>");
                                    }
                                    if($record["isAdmin"] == 1)
                                    {
                                        echo("<p>$email <a href='adminPanel.php?data=".$email."&choice=EditUsers'>delete</a> <a href='adminPanel.php?demote=".$email."&choice=EditUsers'>demote</a></p>");
                                    }

                                }
                            }
                            
                            mysqli_close($link);
                        }
                        function removeUser($email){
                            $link = connectToDatabase();
                            $query = "delete from customer where email='".$email."'";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            mysqli_close($link);
                        }
                        function addUser(){
                            $link = connectToDatabase();
                            $firstname = $_GET["firstname"];
                            $lastname = $_GET["lastname"];
                            $address = $_GET["address"];
                            $dateofbirth = $_GET["dateofbirth"];
                            $email = $_GET["email"];
                            $password = $_GET["password"];
                            $isAdmin = $_GET["isAdmin"];
                            $isActive = $_GET["isActive"];
                            $pass = password_hash($password, PASSWORD_DEFAULT);
                            $query = "INSERT INTO customer VALUES (NULL,'".$firstname."','".$lastname."', '".$address."','".$dateofbirth."','".$email."','".$pass."', ".$isAdmin.", ".$isActive.")";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            
                            mysqli_close($link);
                            if($result){
                                return 1;
                            }
                            else{
                                return 2;
                            }
                        }
                        function promoteUser($email){
                            $link = connectToDatabase();
                            $query = "UPDATE customer SET isAdmin = 1 where email='".$email."'";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            mysqli_close($link);
                        }
                        function demoteUser($email){
                            $link = connectToDatabase();
                            $query = "UPDATE customer SET isAdmin = 0 where email='".$email."'";
                            $result =  mysqli_query($link, $query) or die("Error: an error has occured while executing the query");
                            mysqli_close($link);
                        }
                        
                        
                    ?>
            </div>
            <div id="panel3">
                <div id="intro3">
                        <h1>Workspace</h1><br/>
                </div>
                <div id="results">
                <?php
                    if(isset($_GET["choice"]))
                    {
                        if($_GET["choice"] == "EditUsers")
                        {
                           
                            if(isset($_GET["data"]))
                            {
                                $email = $_GET["data"];
                                removeUser($email);
                            
                            }
                            
                            if(isset($_GET["promote"]))
                            {
                                $email = $_GET["promote"];
                                promoteUser($email);
                                
                                
                            }
                            if(isset($_GET["demote"]))
                            {
                                $email = $_GET["demote"];
                                demoteUser($email);
                                
                                
                            }
                        

                        }
                        if(isset($_GET["firstname"]) && isset($_GET["lastname"]) && isset($_GET["address"]) && isset($_GET["dateofbirth"]) && isset($_GET["email"]) && isset($_GET["email"]) && isset($_GET["password"]) && isset($_GET["isAdmin"]) && isset($_GET["isActive"]))
                            {
                                $result = addUser();
                                if($result == 1)
                                {
                                    echo("<p>Succesfuly added the user!</p>");
                                }
                                else{
                                    echo("<p>failed!</p>");
                                }
                                 

                            }
                        if($_GET["choice"] == "AddProducts")
                        {
                            echo("<p>Add products</p>");
                        }
                        if($_GET["choice"] != "AddProducts")
                        {
                            displayUsers();
                        }
                    }   
                    
                ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
</body>
</html>