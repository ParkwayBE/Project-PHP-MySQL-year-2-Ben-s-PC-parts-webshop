<?php

                            session_start();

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
                                            $_SESSION["isAdmin"] = $row["isAdmin"];
                                            $_SESSION["customerID"] = $row["customerID"];
                                            $_SESSION["cart"] = array();
                                            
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
                            
                            
                            if(isset($_SESSION['loggedIn']))
                            {
                                if($_SESSION['loggedIn'] == 1)
                                {
                                    $_SESSION["cart"] = array();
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