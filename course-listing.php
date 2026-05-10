<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Page</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Courses</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <!-- Replace these links with your actual course links -->
        <li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 1</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 2</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 3</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?url_id=2">Course 4</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 5</a>
        </li><li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 6</a>
        </li><li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 7</a>
        </li><li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 8</a>
        </li><li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 9</a>
        </li><li class="nav-item">
          <a class="nav-link" href="?url_id=1">Course 10</a>
        </li>
        <!-- Add more course links as needed -->
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <?php
    $conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");
    
// Establish a database connection (assuming $conn is your database connection object)
// Replace 'your_hostname', 'your_username', 'your_password', and 'your_database' with your actual credentials


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT url_name FROM course_page_detai";

// Execute the query
$result = $conn->query($sql);

// Check if the query was successful
if ($result === false) {
    die("Error executing the query: " . $conn->error);
}

// Check if there are any results
if ($result->num_rows > 0) {
    // Output data of each row
    while ($row = $result->fetch_assoc()) {
    
      
        
    }
} else {
    echo "0 results"; // Output if there are no results
}

// Close the database connection
$conn->close();
?>
</div>

<!-- Bootstrap JS (Optional, if needed) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
