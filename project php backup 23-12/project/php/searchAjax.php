<?php
                        // initialisation
                        $host		= 'localhost';
                        $user 	= 'root';
                        $passw	= '';
                        $database 	= 'webshop';
                        
                        if(isset($_GET['categoryChoice']))
                        {
                        
                            if(isset($_GET['search']))
                            {
                                if(!empty($_GET['search']))
                                {	  
                                    //establisch database connection
                                    if($_GET['categoryChoice'] == "All")
                                    {
                                        $mysqli =new mysqli($host, $user, $passw, $database);
                                        
                                        /* create a prepared statement */
                                        $query = "SELECT  productID, productnaam, imagelink, price from product WHERE productnaam LIKE ? and price >= ? and price <= ? and isActief = 1";
                                        $stmt = $mysqli->prepare($query);

                                        /* bind parameters for markers */
                                        $search = "%".htmlspecialchars($_GET['search'])."%";
                                        $minPrice = htmlspecialchars($_GET['minPrice']);
                                        $maxPrice = htmlspecialchars($_GET['maxPrice']);
                                        $stmt->bind_param("sdd", $search, $minPrice, $maxPrice);

                                        /* execute query */
                                        $stmt->execute();

                                        /* bind result variables */
                                        $stmt->bind_result($productID, $productName, $imagelink, $price);
                                        $stmt->store_result();
                                        
                                        if($stmt->num_rows() == 0)
                                        {
                                            echo "No results found.";
                                        }
                                        else
                                        
                                        {
                                            
                                            if($stmt->num_rows() <= 6)
                                            {
                                                while($stmt->fetch()){
                                                echo("<div class='product page1'>");
                                                echo("<img src='../images/products/".$imagelink."'/>");
                                                echo("<div class='nameblock'>");
                                                echo("<p>".htmlspecialchars($productName)."</p>");
                                                echo("<p class='pricep'>€".htmlspecialchars($price)."</p>");
                                       
                                                echo("<p><a href='shopLoggedIn.php?productid=".$productID."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                            else{
                                                $arr = array(array()); 
                                                $counter = 0;
                                                while($stmt->fetch())
                                                {
                                                    $arr[$counter][0] = $imagelink;
                                                    $arr[$counter][1] = htmlspecialchars($productName);
                                                    $arr[$counter][2] = htmlspecialchars($price);
                                                    $arr[$counter][3] = htmlspecialchars($productID);
                                                    $counter+=1;
                                        
                                                }
                                                $bcounter = 0;
                                                $pagecounter = 1;
                                                for($i = 0; $i < count($arr); $i++)
                                                {
                                                    $bcounter+=1;
                                                    if($bcounter == 7)
                                                    {
                                                        $pagecounter+=1;
                                                        $bcounter = 0;
                                                    }
                                                    
                                                    echo("<div class='product page".$pagecounter."'>");
                                                    echo("<img src='../images/products/".$arr[$i][0]."'/>");
                                                    echo("<div class='nameblock'>");
                                                    echo("<p>".$arr[$i][1]."</p>");
                                                    echo("<p class='pricep'>€". $arr[$i][2]."</p>");
                                                    echo("<p><a href='shopLoggedIn.php?productid=".$arr[$i][3]."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                        }
                                    }
                                    elseif($_GET['categoryChoice'] != "All")
                                    {
                                        $mysqli =new mysqli($host, $user, $passw, $database);

                                        $query = "SELECT  productID, productnaam, imagelink, price from product WHERE productnaam LIKE ? and categorie Like ? and price >= ? and price <= ? and isActief = 1";
                                        $stmt = $mysqli->prepare($query);
                                        $search = "%".htmlspecialchars($_GET['search'])."%";
                                        $category = htmlspecialchars($_GET['categoryChoice']);
                                        $minPrice = htmlspecialchars($_GET['minPrice']);
                                        $maxPrice = htmlspecialchars($_GET['maxPrice']);
                                        $stmt->bind_param("ssdd", $search, $category, $minPrice, $maxPrice);
                                        $stmt->execute();
                                        $stmt->bind_result($productID, $productName , $imagelink, $price);
                                        $stmt->store_result();
                                        if($stmt->num_rows() == 0)
                                        {
                                            echo "No results found.";
                                        }
                                        else
                                        {
                                            if($stmt->num_rows() <= 6)
                                            {
                                                while($stmt->fetch()){
                                                echo("<div class='product page1'>");
                                                echo("<img src='../images/products/".$imagelink."'/>");
                                                echo("<div class='nameblock'>");
                                                echo("<p>".htmlspecialchars($productName)."</p>");
                                                echo("<p class='pricep'>€".htmlspecialchars($price)."</p>");
                                                echo("<p><a href='shopLoggedIn.php?productid=".$productID."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                            else{
                                                $arr = array(array()); 
                                                $counter = 0;
                                                while($stmt->fetch())
                                                {
                                                    $arr[$counter][0] = $imagelink;
                                                    $arr[$counter][1] = htmlspecialchars($productName);
                                                    $arr[$counter][2] = htmlspecialchars($price);
                                                    $arr[$counter][3] = htmlspecialchars($productID);
                                                    $counter+=1;
                                        
                                                }
                                                $bcounter = 0;
                                                $pagecounter = 1;
                                                for($i = 0; $i < count($arr); $i++)
                                                {
                                                    $bcounter+=1;
                                                    if($bcounter == 7)
                                                    {
                                                        $pagecounter+=1;
                                                        $bcounter = 0;
                                                    }
                                                   
                                                    echo("<div class='product page".$pagecounter."'>");
                                                    echo("<img src='../images/products/".$arr[$i][0]."'/>");
                                                    echo("<div class='nameblock'>");
                                                    echo("<p>".$arr[$i][1]."</p>");
                                                    echo("<p class='pricep'>€". $arr[$i][2]."</p>");
                                                    echo("<p><a href='shopLoggedIn.php?productid=".$arr[$i][3]."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                           
                                                
                                            
                                           
                                        }
                                    }
                                }
                                else
                                {
                                    if($_GET['categoryChoice'] == "All")
                                    {
                                        $mysqli =new mysqli($host, $user, $passw, $database);
                                        
                                        /* create a prepared statement */
                                        $query = "SELECT productID, productnaam, imagelink, price from product where price >= ? and price <= ? and isActief = 1";
                                        $stmt2 = $mysqli->prepare($query);                
                                        $minPrice = htmlspecialchars($_GET['minPrice']);
                                        $maxPrice = htmlspecialchars($_GET['maxPrice']);
                                        $stmt2->bind_param("ii", $minPrice, $maxPrice);
                                        
                                        /* execute query */
                                        $stmt2->execute();
                                        
                                        /* bind result variables */
                                        $stmt2->bind_result($productID, $productName, $imagelink, $price);
                                        $stmt2->store_result();
                                        
                                        if($stmt2->num_rows() == 0)
                                        {
                                            echo "No results found.";
                                        }
                                        else
                                        {
                                            
                                            if($stmt2->num_rows() <= 6)
                                            {
                                                while($stmt->fetch()){
                                                echo("<div class='product page1'>");
                                                echo("<img src='../images/products/".$imagelink."'/>");
                                                echo("<div class='nameblock'>");
                                                echo("<p>".htmlspecialchars($productName)."</p>");
                                                echo("<p class='pricep'>€".htmlspecialchars($price)."</p>");
                                                echo("<p><a href='shopLoggedIn.php?productid=".$productID."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                            else{
                                                $arr = array(array()); 
                                                $counter = 0;
                                                while($stmt2->fetch())
                                                {
                                                    $arr[$counter][0] = $imagelink;
                                                    $arr[$counter][1] = htmlspecialchars($productName);
                                                    $arr[$counter][2] = htmlspecialchars($price);
                                                    $arr[$counter][3] = htmlspecialchars($productID);
                                                    $counter+=1;
                                        
                                                }
                                                $bcounter = 0;
                                                $pagecounter = 1;
                                                for($i = 0; $i < count($arr); $i++)
                                                {
                                                    $bcounter+=1;
                                                    if($bcounter == 7)
                                                    {
                                                        $pagecounter+=1;
                                                        $bcounter = 0;
                                                    }
                                                    
                                                    echo("<div class='product page".$pagecounter."'>");
                                                    echo("<img src='../images/products/".$arr[$i][0]."'/>");
                                                    echo("<div class='nameblock'>");
                                                    echo("<p>".$arr[$i][1]."</p>");
                                                    echo("<p class='pricep'>€". $arr[$i][2]."</p>");
                                                    echo("<p><a href='shopLoggedIn.php?productid=".$arr[$i][3]."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                        }
                                    }
                                    elseif($_GET['categoryChoice'] != "All")
                                    {
                                        $mysqli =new mysqli($host, $user, $passw, $database);

                                        $query = "SELECT productID, productnaam, imagelink, price  from product WHERE categorie Like ? and price >= ? and price <= ? and isActief = 1";
                                        $stmt = $mysqli->prepare($query);
                                        $minPrice = htmlspecialchars($_GET['minPrice']);
                                        $maxPrice = htmlspecialchars($_GET['maxPrice']);
                                        $category = htmlspecialchars($_GET['categoryChoice']);
                                        $stmt->bind_param("sdd", $category, $minPrice, $maxPrice);
                                        $stmt->execute();
                                        $stmt->bind_result($productID, $productName, $imagelink, $price);
                                        $stmt->store_result();
                                        if($stmt->num_rows() == 0)
                                        {
                                            echo "No results found.";
                                        }
                                        else
                                        {
                                            
                                            if($stmt->num_rows() <= 6)
                                            {
                                                while($stmt->fetch()){

                                                echo("<div class='product page1'>");
                                                echo("<img src='../images/products/".$imagelink."'/>");
                                                echo("<div class='nameblock'>");
                                                echo("<p>".htmlspecialchars($productName)."</p>");
                                                echo("<p class='pricep'>€".htmlspecialchars($price)."</p>");
                                                echo("<p><a href='shopLoggedIn.php?productid=".$productID."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                            else{
                                                $arr = array(array()); 
                                                $counter = 0;
                                                while($stmt->fetch())
                                                {
                                                    $arr[$counter][0] = $imagelink;
                                                    $arr[$counter][1] = htmlspecialchars($productName);
                                                    $arr[$counter][2] = htmlspecialchars($price);
                                                    $arr[$counter][3] = htmlspecialchars($productID);
                                                    $counter+=1;
                                        
                                                }
                                                $bcounter = 0;
                                                $pagecounter = 1;
                                                for($i = 0; $i < count($arr); $i++)
                                                {
                                                    $bcounter+=1;
                                                    if($bcounter == 7)
                                                    {
                                                        $pagecounter+=1;
                                                        $bcounter = 0;
                                                    }
                                                    
                                                    echo("<div class='product page".$pagecounter."'>");
                                                    echo("<img src='../images/products/".$arr[$i][0]."'/>");
                                                   
                                                    echo("<p>".$arr[$i][1]."</p>");
                                                    echo("<p class='pricep'>€". $arr[$i][2]."</p>");
                                                    echo("<p><a href='shopLoggedIn.php?productid=".$arr[$i][3]."'>Add to cart</a></p>");
                                                    echo("</div>");
                                                    echo("</div>");
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    ?>