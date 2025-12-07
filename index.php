<?php


include("navbar.php");	
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Home</title>
<body>

	<!-- Bootstrap -->
	
	<style type="text/css">
		
		
		.card {
			/*			border: 5px solid white;*/
			padding: 10px;
			margin-top: 10px;
			display: inline-block;
		
		}
		
		.carousel {
			margin-top: -30px;
			margin-bottom: 5px;
		}
		
		.carousel-item {
			width: 100%;
			height: 400px;
		}
		
		.container-fluid {
			display: inline-block;
/*			margin: 10px;*/
			background: rgba(0, 0, 0, .6);
		}
		
		.card-img-top {
			padding: 0px;
			height: 200px;
		}
		
		.card-text {
			padding: 10px;
			margin-bottom: 200px;
			
			display: inline-block;
		}
		
		.btn {
			bottom: 0;
			margin: 10px;
			position: static;
		}
		
		#btn {
			float: center;
			left: 100;
		}


		
		
		
		.row {
			position: relative;
			margin: auto;
			right: 0;
			left: 0;
		}
		
		.container {
			float: left;
			color: aliceblue;
		}

			
		
		
		.center{
			display:flex;
			justify-content:center;
			align-items:center;
			height:200px;
			border:none;
			margin-top:10px;
		}
		
	</style>
</head>

<body style="padding-top: 70px">

	

	<div id="carouselExampleIndicators1" class="carousel slide" data-ride="carousel" style="background:#fcdd6f">
		<ol class="carousel-indicators">
			<li data-target="#carouselExampleIndicators1" style="background:#fcdd6f" data-slide-to="0" class="active"></li>
			<li data-target="#carouselExampleIndicators1" data-slide-to="1"></li>
			<li data-target="#carouselExampleIndicators1" data-slide-to="2"></li>
		</ol>
		<div class="carousel-inner" role="listbox">
			<div class="carousel-item active"> <img class="d-block mx-auto" src="pic3.jpg" alt="First slide">
				<div class="carousel-caption">
					<h5>Wel-come</h5>
					<p>Online Sugarcane Registration</p>
				</div>
			</div>
			<div class="carousel-item"> <img class="d-block mx-auto" src="pic1.jpg" alt="Second slide">
				<div class="carousel-caption">
					
				</div>
			</div>
			<div class="carousel-item"> <img class="d-block mx-auto" src="pic2.png" alt="Third slide">
				<div class="carousel-caption">
					
				</div>
			</div>
		</div>
		<a class="carousel-control-prev" href="#carouselExampleIndicators1" role="button" data-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Previous</span> </a> <a class="carousel-control-next" href="#carouselExampleIndicators1" role="button" data-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Next</span> </a> </div>

	<hr>
	<div class="row col-md-11">
		
		
		<div class="card col-md-3"> <img class="card-img-top" src="farmer.jpg" alt="Card image cap">
			<div class="card-body">
				<h5 class="card-title">
					
				</h5>
				<h6 class="card-titles">Online Sugarcane Registration
					 <p>Now register sugarcane online at home</p>

					 <p1>Save time and register sugarcane easily and simply
					 </p1>
                     </h6>
		  </div>
	                   <div class="container">
		
		                   
<a href="sugar.php"><button id="login" class="nav-item btn btn-danger"> Register Now</button></a>
						  
	                   </div>
				
				
					  
				<lable id="uid">
				<?php 
				print_r($_SESSION['iduser']);
				?>
				</lable>
	
	
				
				
			</div>
		</div>



	
		
		
	
	
	
	
	</body>
</html>