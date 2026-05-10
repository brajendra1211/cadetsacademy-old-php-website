<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter City - Cadets Academy</title>
    <meta content="cadets academy, best defence academy in delhi ncr, best coaching in delhi, top 10 coaching in mukherjee nagar" name="keywords">
    <meta content="we are providing best course curriculum and top ranking faculty." name="description">

    <!-- Favicon -->
    <link href="img/logo.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="nav.css" rel="stylesheet">

    <!-- Custom CSS for the form -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }
        h1 {
            color: #333;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            color: #555;
        }
        select {
            width: calc(100% - 20px);
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Enter City</h3>
        <form action="" method="post">
            <select id="city" name="city" required>
                <option value="" disabled selected>Select City</option>
                <option value="GTB Nagar">GTB Nagar</option>
                <option value="Hudson Lines">Hudson Lines</option>
                <option value="Kamla Nagar">Kamla Nagar</option>
                <option value="Kingsway Camp">Kingsway Camp</option>
                <option value="Vijay Nagar">Vijay Nagar</option>
                <option value="Outram Lines">Outram Lines</option>
                <!-- Add more cities as needed -->
            </select>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
</body>
</html>







<?php
// MySQLi connection parameters
$servername = "localhost";
$username = "mango7h1_cadet-website-user";
$password = "Cadet@#121";
$database = "mango7h1_website-cadet";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password, $database);
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    // Check if the form was submitted via POST method and if the submit button was pressed
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
        // Collect data from POST and sanitize it
        $city = htmlspecialchars($_POST['city']);

        // SQL query with prepared statement
        $sql = "INSERT INTO `course_page_detai` (`city`) VALUES (?)";

        // Prepare the statement
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bind_param("s", $city);

        // Execute the statement
        if ($stmt->execute()) {
            echo "<script>alert('New city record created successfully');</script>";
        } else {
            throw new Exception("Error: " . $sql . "<br>" . $conn->error);
        }

        // Close the statement
        $stmt->close();
    }
} catch (Exception $e) {
    echo "<script>alert('Caught exception: " . $e->getMessage() . "');</script>";
} finally {
    // Close connection
    if (isset($conn)) {
        $conn->close();
    }
}
?>

