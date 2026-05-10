<?php
// Create connection
$conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from MySQL database
$sql = "SELECT * FROM course_page_detai";
$result = $conn->query($sql);

// Define the file path
//$directory_path = "cadetsacademy.in"; // Set the directory path here

// Include the menu file

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetched URL Info</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="container">
        <h2>Fetched URL Info</h2>
        <table>
            <tr>
                <th>URL</th>
                
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    $url_name = $row["url_name"];
                    $new_url = "http://$_SERVER[HTTP_HOST]/$url_name.php";
                    echo "<td><a href='$new_url'>$url_name</a></td>";
                    
                    
                    echo "</tr>";

                    // Define the content of the PHP file
                    $file_content = "<html>\n";
                    $file_content .= "<head>\n";
                    $file_content .= "<meta charset='UTF-8'>\n";
                    $file_content .= "<meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
                    $file_content .= "<title>" . htmlspecialchars($row["$url_name"]) . "</title>\n";
                    $file_content .= "<link rel='stylesheet' href='styles.css'>\n";
                    $file_content .= "</head>\n";
                    $file_content .= "<body>\n";
                    $file_content .= "<header>\n";
                    $file_content .= "<div class='container'>\n";
                    $file_content .= "<h1>" . htmlspecialchars($row["$url_name"]) . "</h1>\n";
                    $file_content .= "<nav>\n";
                    $file_content .= "<ul>\n";
                    $file_content .= "<li><a href='" . htmlspecialchars($new_url) . "'>" . htmlspecialchars($url_name) . "</a></li>\n"; // Corrected anchor tag
                    $file_content .= "</ul>\n";
                    $file_content .= "</nav>\n";
                    $file_content .= "</div>\n";
                    $file_content .= "</header>\n";
                   
                    // Add more sections as needed
                    $file_content .= "</body>\n";
                    $file_content .= "</html>";

                    // Open the file for writing
                    $file_name = $url_name . ".php";
                    $file_path = $directory_path . $file_name;
                    $file_handle = fopen($file_path, 'w');

                    // Write the content to the file
                    if ($file_handle === false) {
                        echo "Error: Unable to open file for writing.";
                    } else {
                        if (fwrite($file_handle, $file_content) === false) {
                            echo "Error: Unable to write to file.";
                        } else {
                            //echo "PHP file '$file_name' created successfully.";
                            fclose($file_handle); // Close the file handle before copying
                            
                            // Copy content from hello1.php to the newly created PHP file
                            $source_file = 'fdata.php';
                            if (copy($source_file, $file_path)) {
                               // echo "Data copied successfully from '$source_file' to '$file_name'.";
                            } else {
                                echo "Error copying data.";
                            }
                         }
                    }
                }
            } else {
                echo "<tr><td colspan='3'>No records found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>

<?php
// Close MySQL connection
$conn->close();
?>