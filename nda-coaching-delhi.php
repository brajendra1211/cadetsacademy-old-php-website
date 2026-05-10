<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coaching List</title>
</head>
<body>

    <?php include ("menuexamle.php"); ?>

    <h1>Coaching Centers in Delhi</h1>

    <?php
    // Database connection
    $conn = new mysqli("localhost", "mango7h1_cadets-website-user", "Cadets@#192", "mango7h1_cadets-website-database");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Fetch coaching data
    $sql = "SELECT id, title, slug FROM coaching_centers";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>
                    <a href='/" . htmlspecialchars($row['slug']) . "'>
                        " . htmlspecialchars($row['title']) . "
                    </a>
                  </li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No coaching centers found.</p>";
    }

    $conn->close();
    ?>

</body>
</html>
