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
   <title>Online Sugarcane Registration Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="newstyle.css">
</div>
</head>
<body>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Online Sugarcane Registration Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="newstyle.css">
</div>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Online Sugarcane Registration Form</h3>
      
      
      <input type="text" name="Current_Year" required placeholder="enter current_year">
      <input type="date" name="lagandate" required placeholder="enter lagandate">
      <input type="text" name="placeofproduction" required placeholder="enter placeofproduction">
      <input type="text" name="Typeofwater" required placeholder="enter type of water">
      <input type="text" name="seedtype" required placeholder="enter seed type">
      <input type="SurvayNumber" name="SurvayNumber" required placeholder="enter your SurvayNumber">
      <input type="text" name="SugarcaneArea" required placeholder="enter your SugarcaneArea">
      <br>
    Typeofsugarcane:
    <select name="Typeofsugarcane">
         <option value="lagan">lagan</option>
         <option value="khodva">khodva</option>
         <option value="nedva">nedva</option>
      </select>
    
         lagantype:
         <select name="Lagantype">
         <option value="Sari">Sari</option>
         <option value="Patta">Patta</option>
         
         
      
 
   
   </form>
   </select>
      <input type="submit" name="submit" value="Submit" class="form-btn">
       

       <a href="index.php"><input type="button"  name="Close"  value="close" class="form-btn" ></a>
        
    
      

    </div>
   
</div>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <script>
        myButton.addEventListener("click", function () {
            myPopup.classList.add("submit");
        });
        closePopup.addEventListener("click", function () {
            myPopup.classList.remove("submit");
        });
        window.addEventListener("click", function (event) {
            if (event.target == myPopup) {
                myPopup.classList.remove("show");
            }
        });
    </script>
    <?php

if (isset($_POST['submit'])){
$Current_Year=$_POST['Current_Year'];
$lagandate=$_POST['lagandate']; 
$placeofproduction=$_POST['placeofproduction'];
$Typeofsugarcane=$_POST['Typeofsugarcane']; 
$Typeofwater=$_POST['Typeofwater']; 
$Lagantype=$_POST['Lagantype']; 
$seedtype=$_POST['seedtype']; 
$SurvayNumber=$_POST['SurvayNumber']; 
$SugarcaneArea=$_POST['SugarcaneArea']; 
$UserId=$_SESSION['iduser'];

    $query="INSERT INTO  product(UserId,Current_Year,lagandate,placeofproduction,Typeofsugarcane,Typeofwater,Lagantype,seedtype,SurvayNumber,SugarcaneArea)
   values( '$UserId','$Current_Year','$lagandate','$placeofproduction','$Typeofsugarcane','$Typeofwater','$Lagantype','$seedtype','$SurvayNumber','$SugarcaneArea')";
    mysqli_query($conn,$query);
   echo "Registration Sucessfully!";
}
?>



   


</html>

