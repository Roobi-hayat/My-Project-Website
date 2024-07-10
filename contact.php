
<?php 

// Database connection settings
$servername = "localhost";
$username = "root";
$password = ""; // Make sure there's no space in the password if it's empty
$dbname = "dbb";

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
    $message = $_POST['message'];

    // Prepare the SQL query using prepared statements to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO mycontact (name, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $message);

    // Execute the query
    if($stmt->execute()){
        echo "<h3>Data stored in the database successfully.</h3>"; 
        echo nl2br("\n$name\n$message");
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