<?php
require_once("connection.php");
//include('navbar.php');
    error_reporting(0)

   // session_start();
?>
<!DOCTYPE html>
<html>
<head>
     <link rel="stylesheet" type="text/css" href="bill .css">




     <script>
          function GetSend()
          {
            window.Send();
          }
      </script>
</head>

<body>
<div class="invoice">
  <h1> Rayat Sugarcane Factory,Karad </h1> 
   <h2>Invoice Bill</h2>
   <form action="" method="post">

   <p>PRN Number: <input type="text" name="prn" required placeholder=""></p>
 <p>User Name: <input type="text" name="username" required placeholder=""></p>
 <p>Address :<input type="text" name="address" required placeholder=""></p>
 <p>Farmercode: <input type="farmercode" name="farmercode"required placeholder=""></p>
 <p>Survey Number: <input type="text" name="surveynumber" required placeholder=""></p>

  <p>Invoice Date: <input type="date" name="invoicedate" required placeholder=""></p>
 <p>Invoice Number: <input type="invoicenumber" name="invoicenumber" required placeholder=""></p>
  
      
 <p>Item: <input type="text" name="item"></p> 
 <p>Description: <input type="text" name="description"></p>
 <p>Weight: <input type="text" name="weight"></p>
 <p>Price: <input type="text" name="price"></p>
 <p>Quantity: <input type="text" name="quantity"></p>

 <p>Subtotal: <input type="subtotal" name="subtotal"></p>
  <p>Tax: <input type="tax" name="tax"></p>
  <p>Total: <input type="total" name="total"></p>
 
 
      
      
    </tbody>
  </table>
 

  <input type="submit" name="submit" value="submit" class="form-btn">
  <p><a href="mailto:akankshatambe1596@gmail.com">Save & Send email</a></p>
  
  </form>
</div>


<?php

	if(isset($_POST['submit'])){
	
    $prn  =$_POST['prn'];
	$username=$_POST['username'];
	$address=$_POST['address'];
	$farmercode=$_POST['farmercode'];
  $surveynumber=$_POST['surveynumber'];
  $invoicedate=$_POST['invoicedate'];
  $invoicenumber=$_POST['invoicenumber'];
  $item=$_POST['item'];
  $description=$_POST['description'];
  $weight=$_POST['weight'];
  $price=$_POST['price'];
  $quantity=$_POST['quantity'];
  $subtotal=$_POST['subtotal'];
  $tax=$_POST['tax'];
  $total=$_POST['total'];
   
  

	
	$query="INSERT INTO bill(prn,username,address,farmercode,surveynumber,invoicedate,invoicenumber,item,description,weight,price,quantity,subtotal,tax,total) VALUES ('$prn','$username','$address','$farmercode','$surveynumber','$invoicedate','$invoicenumber','$item','$description','$weight','$price','$quantity','$subtotal','$tax','$total')";

 $query_run=mysqli_query($conn,$query);

 


   
  }
  
    ?>
	</html>	
					
				