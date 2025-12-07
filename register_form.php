<?php	
	//connecting database
	require_once("config.php");
	// hide all warnings
	session_start();
	error_reporting(E_ALL & ~E_NOTICE);
	//include("navbar.php");
	
?>
<!DOCTYPE html>
<html lang="en">
<head>


  <div>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</div>
</head>
<body>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</div>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Register Now</h3>
	  <input type="text" name="prn" required placeholder="enter your PRN">  
      <input type="text" name="name" required placeholder="enter your name">
      <input type="email" name="email" required placeholder="enter your email">
      <input type="password" name="password" required placeholder="enter your password">
      <input type="password" name="cpassword" required placeholder="confirm your password">
      <input type="AdharNumber" name="Adharnumber" required placeholder="enter your AdharNumber">
      <input type="Contact" name="Contact" required placeholder="enter your Contact number">
      <input type="text" name="BankName" required placeholder="enter your BankName">
      <input type="BankAccountNumber" name="BankAccountNumber" required placeholder="enter your BankAccountNumber">
      <input type="FarmerCode" name="FarmerCode" required placeholder="enter your FarmerCode">
      <input type="text" name="VillageName" required placeholder="enter your VillageName">
      <select name="user_type">
         <option value="user">user</option>
         
      </select>
      <input type="submit" name="submit" value="register now" class="form-btn">
      <p>already have an account? <a href="login_form.php">login now</a></p>
   </form>

   

</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

   <?php
      if (isset($_POST['submit'])) {
			//values eneterd from users
			$prn = $_POST["prn"];
			$NAME = $_POST["name"];
			$EMAIL = $_POST["email"];
			$PASSWORDS =  stripslashes($_REQUEST["password"]);
			$pass = mysqli_real_escape_string($conn, $PASSWORDS);
			$AdhaarcardNo = $_POST["Adharnumber"];
			$ContactNo = $_POST["Contact"];
			$BankName = $_POST["BankName"];
			$BankAccountNumber = $_POST["BankAccountNumber"];
			$Farmercode =$_POST["FarmerCode"];
			$VillageName = $_POST["VillageName"];
			$UserType =$_POST["user_type"];
			$date = date('y-m-d');
			
			$sql = "SELECT * FROM user_form WHERE email = '$EMAIL'";
				
				//$sql = "SElECT id FROM admin WHERE username = 'amar' and passcode = 'veer'";
				
				$result = mysqli_query($conn,$sql);
				
				
				$count = mysqli_num_rows($result);

				if($count == 0){
				

				//store user info into registration table
				$query="INSERT INTO user_form(prn,name,email, password,user_type,AdharNumber,BankName,BankAccountnumber,Contact,FarmerCode,VillageName,date) VALUES ('$prn','$NAME','$EMAIL','$PASSWORDS','$UserType','$AdhaarcardNo','$BankName','$BankAccountNumber','$ContactNo','$Farmercode', '$VillageName','$date')";
					
					//to check if create table of user is working
					//if(mysqli_query($link,$create))
					//{
						//echo '<script> alert ("Registration successful please login to continue..")</script>';
			
						//to check if data is storring in database
						if(mysqli_query($conn,$query))
						{	
							?><script>
							window.location.href = 'login_form.php';
								</script>
							<?php
								
						}	
						else{

								mysqli_error($query);
						}
					//}

					//else 
					// {
					// 	echo "Error : Could not able to execute";
					// 	mysqli_error($create);
					// 	mysqli_error($link);

					// }

				mysqli_close($conn);
				}
			
			else{
				
			echo '<script> alert ("username not available plz try another username")</script>';

			}
			
		}
		
		//if user is logged in redirect to index page
		if($_SESSION['login'] = null){

			?><script>
			window.location.href = 'index.php';
				</script>
			<?php

		}
   ?>
</body>
</html>