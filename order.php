
<?php 

// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Make sure there's no space in the password if it's empty
$dbname = "db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if($conn === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data using POST method
    $name = $_POST['name'];
    $number = $_POST['number'];
    $uorder = $_POST['uorder'];
    $food = $_POST['food'];
    $quant = $_POST['quant'];
    $date = $_POST['date'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    // Prepare the SQL query using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO mytable (name, number, uorder, food, quant, date, address, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $number, $uorder, $food, $quant, $date, $address, $message);

    // Execute the query
    if($stmt->execute()){
        echo "<h3>Data stored in the database successfully.</h3>"; 
        echo nl2br("\n$name\n$number\n$uorder\n$food\n$quant\n$date\n$address\n$message");
    } 
    else{
        echo "ERROR: Could not execute query. " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close connection
mysqli_close($conn);

?>

