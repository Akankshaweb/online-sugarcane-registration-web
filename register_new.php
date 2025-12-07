<?php	
	//connecting database
	require_once("config.php");
	// hide all warnings
	error_reporting(E_ALL & ~E_NOTICE);
    session_start();
	//include("navbar.php");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="plugins/images/favicon.png">
    <title>Sugar Registration - The Ultimate Multipurpose admin template</title>
    <!-- Bootstrap Core CSS -->
    <link href="bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Menu CSS -->
    <link href="plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css" rel="stylesheet">
    <!-- animation CSS -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
    <!-- color CSS -->
    <link href="css/colors/default.css" id="theme" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body class="fix-header">
    <!-- ============================================================== -->
    <!-- Preloader -->
    <!-- ============================================================== -->
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>
    <!-- ============================================================== -->
    <!-- Wrapper -->
    <!-- ============================================================== -->
    <div id="wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <?php
                require('Navbar.php');
        ?>
        <!-- ============================================================== -->
        <!-- Page Content -->
        <!-- ============================================================== -->
        <div id="page-wrapper">
            <div class="container-fluid">
                <div class="row bg-title">
                    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                        <h4 class="page-title">Registrations Info</h4> </div>
                    <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                        <a href="https://wrappixel.com/templates/ampleadmin/" target="_blank" class="btn btn-danger pull-right m-l-20 hidden-xs hidden-sm waves-effect waves-light">Upgrade to Pro

                        </a>
                        <ol class="breadcrumb">
                            <li><a href="#">Dashboard</a></li>
                            <li class="active">Registrations Info</li>
                        </ol>
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <!-- /row -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="white-box">
                            <h3 class="box-title">Registrations Info</h3>
                            <p class="text-muted">Add class <code>.table</code></p>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                        <th>id</th>
                                            <th>name</th>
                                            
                                            <th>Current_Year</th>
                                            <th>lagandate</th>
                                            <th>placeofproduction</th>
                                            <th>Typeofsugarcane</th>
                                            <th>Lagantype</th>
                                            <th>seedtype</th>
                                            <th>SurvayNumber</th>
                                            <th>SugarcaneArea</th>
                                          
                                            <th>Email</th>
                                            <th>Accept/Reject</th>


                                    <?php
								

								//$username = $_SESSION['login'];
								$id = 0;

								// query to select all data from fruits data
                                $display = "SELECT user_form.id, user_form.name, product.Current_Year, product.lagandate, product.placeofproduction, product.Typeofsugarcane,product.Lagantype,product.seedtype,product.SurvayNumber,product.SugarcaneArea,user_form.email from user_form inner join product where user_form.id = product.UserId order by id asc"; 
                               


                                $sql = mysqli_query( $conn, $display);

							

                                
                                
								
								// loop until all data is written
								while ( $row = mysqli_fetch_array( $sql ) ) {
									$id = $row[0];
										
									echo ' <tr >
									<th class="record" id="record-">',$id,'</th>
									<td>',$row[1],'</td>
									<td>',$row[2],'</td>
									<td>',$row[3],'</td>
									<td>',$row[4],'</td>
                                    <td>',$row[5],'</td>
                                    <td>',$row[6],'</td>
                                    <td>',$row[7],'</td>
                                    <td>',$row[8],'</td>
                                    <td>',$row[9],'</td>
                                    <td>',$row[10],'</td>
                                    <td>
                                    <form action="send_mail.php" method="post">
                                        <button type="submit" name="ansar" id="ansar" class="btn btn-primary">Approve</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="" method="post">
                                        <button type="submit" name="Reject" id="Reject" class="btn btn-primary">Reject</button>
                                    </form>
                                </td>
                                    </tr>';
                                 }   
                                 ?>
                                 
                               




                                    
                                    

                                   

							



                                        
                            
                                 </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
            <footer class="footer text-center"> 2017 &copy; Online Sugarcane Registration</footer>
        </div>
        <!-- /#page-wrapper -->
    </div>  


   

    <!-- /#wrapper -->
    <!-- jQuery -->
    <script src="plugins/bower_components/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- Menu Plugin JavaScript -->
    <script src="plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js"></script>
    <!--slimscroll JavaScript -->
    <script src="js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="js/waves.js"></script>
    <!-- Custom Theme JavaScript -->
    <script src="js/custom.min.js"></script>
</body>

</html>
