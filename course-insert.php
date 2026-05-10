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

    // Check if the form was submitted via POST method
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect data from POST
        $url_id = $_POST['url_id'];
        $url_name = $_POST['url_name'];
        $url_title = $_POST['url_title'];
        $course_name = $_POST['course_name'];
        $course_keyword = $_POST['course_keyword'];
        $course_duration = $_POST['course_duration'];
        $course_desc = $_POST['course_desc'];
        $course_img = $_POST['course_img'];
        $img_alt = $_POST['img_alt'];
        $course_price = $_POST['course_price'];

        // SQL query with prepared statement
        $sql = "INSERT INTO `course_page_detai`(`url_id`, `url_name`, `url_title`, `course_name`, `course_keyword`, `course_duration`, `course_desc`, `course_img`, `img_alt`, `course_price`) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Prepare the statement
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bind_param("ssssssssss", $url_id, $url_name, $url_title, $course_name, $course_keyword, $course_duration, $course_desc, $course_img, $img_alt, $course_price);

        // Execute the statement
        if ($stmt->execute()) {
            echo "New record created successfully";
        } else {
            throw new Exception("Error: " . $sql . "<br>" . $conn->error);
        }

        // Close the statement
        $stmt->close();
    }
} catch (Exception $e) {
    echo "Caught exception: ", $e->getMessage(), "\n";
} finally {
    // Close connection
    if (isset($conn)) {
        $conn->close();
    }
}
?>
