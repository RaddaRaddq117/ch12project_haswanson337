<!DOCTYPE html>
<html>
<head>
    <title>Results</title> 
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<h1>Search Results</h1>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    $conn = mysqli_connect("localhost", "root","mysql","daus_data");

    if (!$conn) {
        echo "<div class='message'>Connection failed.</div>";
    } else {
        $sql = "SELECT firstName, lastName, email
                FROM tbl_student
                WHERE email = '$email'";
        
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            echo "<div class='message'>";
            echo "Student found: " . $row["firstName"] . " " . $row["lastName"] . " - " . $row["email"];
            echo "</div>";
        } else {
            echo "div class= 'message'>That email was not found.</div>";
        }

        mysqli_close($conn);

    }

} else {
    echo "<div class='message>Form was not submitted correctly.</div>";
}
?>

<P><a href="index.php">Go Back</a></p>

</body>
</html>

        
        
        
    