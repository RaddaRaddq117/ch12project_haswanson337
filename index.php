<!DOCTYPE html>
<html>
<head>
    <title>Student Search</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

<h1>Student Search Project</h1>
<p>Haley Swanson</p>
<p><?php echo date("Y-m-d"); ?></p>

<form method ="POST" action="results.php">
    <label>Email:</label>
    <input type="email" name="email" required>
    <input type="submit" value="Search">
</form>

</body>
</html>
    