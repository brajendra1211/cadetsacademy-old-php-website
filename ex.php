<?php
$servername = "localhost";
$username = "mango7h1_cadet-website-user";
$password = "Cadet@#121";
$database = "mango7h1_website-cadet";

header('Content-Type: application/json');

try {
    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }

    if (isset($_GET['city'])) {
        $city = htmlspecialchars($_GET['city']);
        $sql = $conn->prepare("SELECT url_name FROM course_page_detai WHERE city = ?");
        $sql->bind_param("s", $city);
        $sql->execute();
        $result = $sql->get_result();

        $courses = [];
        while ($row = $result->fetch_assoc()) {
            $courses[] = ['url_name' => $row['url_name']];
        }

        echo json_encode($courses);
    } else {
        throw new Exception("No city parameter provided");
    }
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
