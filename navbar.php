<?php

session_start();
error_reporting(E_ALL & ~E_NOTICE);
?>
<html>
<head>
<meta charset="utf-8">
<!-- <title>Untitled Document</title> -->
	
	<style>
		.bg-darkt {}
		
		.navbar {
			height:40px;
			padding: 0px;
		}
		
		.navbar-brand {
			padding-left: 6px;
		}
		
		
	
		#log {
			overflow:hidden;
			color: white;
			text-decoration: none;
			position: absolute;
			display: block;
			float: right;
			right: 0;
		}
		
		#login {
			color: white;
			text-decoration: none;
			right: 0;
			
			float: right;
			display: block;
		}
		
		.userimg {display:none;
			border: 1px solid red;
			margin-top: 10px;
			margin-left: 10px;
			border-radius: 50%;
			height: 40px;
			width: 40px;
		}
		
		#login a {
			color: white;
		}
		
		.user {
			padding-right: 20px;
			float: left;
			display: block;
		}
		.dropdown show{}
		#name {
			
			text-decoration: none;
			color: white;
		}



		#log {
			overflow:hidden;
			color: white;
			text-decoration: none;
			position: relative;
			display: block;
			float: left;
			right: 10;
		}
		
		#logout {
			color: white;
			text-decoration: none;
			right: 10;
			
			float: right;
			display: block;
		}
		
		.userimg {display:none;
			border: 1px solid red;
			margin-top: 10px;
			margin-left: 10px;
			border-radius: 50%;
			height: 40px;
			width: 40px;
		}
		
		#logout a {
			color: white;
		}
		
		.user {
			padding-right: 20px;
			float: left;
			display: block;
		}
		



	</style>
</head>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
<body>
	
	<nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark"> <a class="navbar-brand" href="index.php">SUGARCANE</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent1" aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
	  <div class="collapse navbar-collapse" id="navbarSupportedContent1">
		<ul class="navbar-nav mr-auto">
		  <li class="nav-item active"> <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a> </li>
		  <li class="nav-item active"> <a class="nav-link" href="aboutUs.php">About Us <span class="sr-only">(current)</span></a> </li>
		  <li class="nav-item active"> <a class="nav-link" href="contact.php">Contact Us <span class="sr-only">(current)</span></a> </li>
		 
		  <a href="Userinfo_login.php"><button id="user panel" class="nav-item btn btn-danger">User panel</button></a>
	      

		</ul>
		<!-- <form class="form-inline mx-auto">
				<input class="form-control" type="search" placeholder="Search" aria-label="Search">
				<button id="search" class="btn btn-outline-success" type="submit">Search</button>
		  </form> -->

		 

		 
			
	<!---	<div class="dropdown show log"> 
			<p style="color:white" id="name" class="dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Hi,
			<img class="userimg" src="img/apricot.jpg">  </p>	
		
		 <div class="dropdown-menu">
				<h6 class="dropdown-header">
			  	<div class="dropdown-divider"></div>
				<a class="dropdown-item" href="Userinfo.php">Profile</a> 
				<div class="dropdown-divider"></div>
				  <a class="dropdown-item" href="userorders.php?id=">Orders</a>
				<div class="dropdown-divider"></div>
				<a class="dropdown-item" href="logout.php">Log out</a>--->
				
		  </div>

		</div>

		</form>
			<a href="login_form.php"><button id="login" class="nav-item btn btn-danger"> Login</button></a>	
			
		</div>
		<div class="container">
		<a href="login_form.php"button id=logout class=' btn-success pull-right'>Logout</button></a>
		
	
        
		
	</nav>

	<!-- files for bootstrap -->
	<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
	
<?php
	$user = $_SESSION['iduser'];
	//if user is logged in then hide login button if not the show login button
	if ( $user == NULL ) {
		?>
	<script>
		document.getElementById( "login" ).style.display = "block";
		document.getElementById( "logout" ).style.display = "none";
		
	</script>
	<?php
	} else {

		?>
		
		
		<script>
			document.getElementById( "login" ).style.display = "none";
			document.getElementByClassName( "log" ).style.display = "block";
		</script>
	<?php  
		
	
	}
	
	?>

</body>
</html>