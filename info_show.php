<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Add your custom CSS for styling here */
    /* For example: */
    body {
        background-color: #0E9C9E;
    }

    .container {
        background-color: #B0EFF0;
        border: 2px solid black;
        padding: 10px;
        border-radius: 10px;
        margin-top: 50px;
        font-family: 'Times New Roman', Times, serif;

        width: 2000px;
    }

   

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table th,
    .table td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .table th {
        background-color: #f2f2f2;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .table tbody tr:hover {
        background-color: #ddd;
    }
</style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Manage Farmer</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="prn">PRN:</label>
                <input type="text" name="prn" id="prn" class="form-control">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Display</button>
               <!-- <button onclick="location.href='admin1.html'" type="button"class="btn btn-primary">Dashboard</button>--->
            </div>
        </form>

        <?php
        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Retrieve the PRN number from the form
            $prn = $_POST["prn"];

            // Connect to the database
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "ims2";

            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Prepare and execute the SQL query
            $sql = "SELECT * FROM bill WHERE prn = '$prn'";
            $result = $conn->query($sql);

            // Display the data in a table
            if ($result->num_rows > 0) {
                echo "<table class='table'>
                        <thead>
                            <tr>
                            <th>Prn Number</th>
                            <th>User Name</th>
                                            <th>Address</th>
                                            <th>Farmer code</th>
                                            <th>Survey No.</th>
                                            <th>Invoice date</th>
                                            <th>Invoice No.</th>
                                            <th>Item</th>
                                            <th>Description</th>
                                            <th>Weight</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                            <th>Tax</th>
                                            <th>Total</th>
                               
                            </tr>
                        </thead>
                        <tbody>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["prn"] . "</td>
                            <td>" . $row["username"] . "</td>
                            <td>" . $row["address"] . "</td>
                            <td>" . $row["farmercode"] . "</td>
                            <td>" . $row["surveynumber"] . "</td>
                            <td>" . $row["invoicedate"] . "</td>
                            <td>" . $row["invoicenumber"] . "</td>
                           <td>" . $row["item"] . "</td>
                            <td>" . $row["description"] . "</td>
                            <td>" . $row["weight"] . "</td>
                            <td>" . $row["price"] . "</td>
                            <td>" . $row["quantity"] . "</td>
                            <td>" . $row["subtotal"] . "</td>
                            <td>" . $row["tax"] . "</td>
                            <td>" . $row["total"] . "</td>
                           
                            <!-- Add more table cells as needed -->
                        </tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "No data found.";
            }

            $conn->close();
        }
        ?>
    </div>
</body>
</html>
