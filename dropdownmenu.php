<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetched URL Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 60%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        #details {
            margin-top: 20px;
        }

        #details p {
            background: #f9f9f9;
            padding: 10px;
            border-left: 4px solid #007BFF;
            margin: 5px 0;
        }
    </style>
    <script>
        function fetchData(urlName) {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "fetch_data.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.error) {
                        alert(response.error);
                    } else {
                        const details = `
                            <p>URL Name: ${response.url_name}</p>
                            <p>City: ${response.city}</p>
                            <p>Course Name: ${response.course_name}</p>
                            <p>Course Description: ${response.course_desc}</p>
                            <p>Course Price: ${response.course_price}</p>
                        `;
                        document.getElementById("details").innerHTML = details;
                    }
                }
            };
            xhr.send("url_name=" + encodeURIComponent(urlName));
        }
    </script>
</head>
<body>

    <div class="container">
        <h2>Fetched URL Info</h2>
        <table>
            <tr>
                <th>URL Name</th>
                <th>City</th>
                <th>Button</th>
            </tr>
            <?php
// Create connection
$conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
            $sql = "SELECT * FROM `course_page_detai`";
$result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["course_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["city"]) . "</td>";
                    echo "<td><button onclick=\"etchData('" . htmlspecialchars($row["course_name"]) . "')\">Select</button></td>";
                    echo "</tr>";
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
