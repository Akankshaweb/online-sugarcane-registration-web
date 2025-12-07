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

  
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
</div>
</head>
<body>
   
<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
      <h3>login now</h3>
    
      <input type="email" name="email" placeholder="enter email" class="box" required>
      <input type="password" name="password" placeholder="enter password" class="box" required>
	  <select name="user_type">
         <option value="user">user</option>
         <option value="admin">admin</option>
      </select>
      <input type="submit" name="submit" value="login now" class="btn">
      <p>don't have an account? <a href="register_form.php">register now</a></p>
   </form>

</div>


<?php

			

			//connection to database
		
			
			

			// call the function on clicking to submit button
			if( isset($_POST['submit']))
			{	
				$username = stripslashes($_REQUEST['email']);
				$password = stripslashes($_REQUEST['password']);
				$utype = stripslashes($_REQUEST['user_type']);
				//username and password sent from user
				
				$user = mysqli_real_escape_string($conn, $username);
				$pass = mysqli_real_escape_string($conn, $password);
				

				$sql = "SELECT * FROM user_form WHERE email = '$user' and password='$pass'";
				
				//$sql = "SElECT id FROM admin WHERE username = 'amar' and passcode = 'veer'";
				
				$result = mysqli_query($conn,$sql);
				
				
				$count = mysqli_num_rows($result);
				
				//if result matched $myusername and $mypassword, table row must be 1 row
				
				if( $count == 1 )
				{	
					/*
					$sql2 = "SELECT * FROM user_form WHERE email = '$user' and password = '$pass'";
					
					$result2 = mysqli_query($conn,$sql2);
				
				
					$count2 = mysqli_num_rows($result2);
				   */
					//if result matched $myusername and $mypassword, table row must be 1 row
					
							if( $utype =='user'  )
							{	
								header("location:index.php");	
							//getting information from database to get if user is admin or not			
							
							$row = mysqli_fetch_array( $result );
							
							//store information if user is admin
							
							$_SESSION['admin'] = $row[4]; 
							$_SESSION['login'] = $username;
							$_SESSION['iduser'] = $row[0];
							
							}
							else if($utype =='admin')
							{
								header("location:../Admin panel/home.php");	
							}
							
				}
				else
				{		

					mysqli_error($sql);
					echo	 '<script> alert ("Your Username / password is invalid")</script>';
				}
				
			}

			if($_SESSION['login'] != null){

				?><script>
				window.location.href = 'login_form.php';
					</script>
				<?php
	
			}
		?>
</body>
</html>