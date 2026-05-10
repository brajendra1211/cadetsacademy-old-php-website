<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Course - Cadets Academy</title>
    <meta content="cadets academy, best defence academy in delhi ncr, best coaching in delhi, top 10 coaching in mukherjee nagar" name="keywords">
    <meta content="we are providing best course curriculum and top ranking faculty." name="description">
    <link href="img/logo.png" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="nav.css" rel="stylesheet">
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
        h3 {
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
    <script>
        function fetchCourses(city) {
            if (city) {
                fetch('get_courses.php?city=' + city)
                    .then(response => response.json())
                    .then(data => {
                        const courseSelect = document.getElementById('course');
                        courseSelect.innerHTML = '<option value="" disabled selected>Select Course</option>';
                        data.forEach(course => {
                            const option = document.createElement('option');
                            option.value = course.url_name;
                            option.textContent = course.url_name;
                            courseSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching courses:', error));
            } else {
                document.getElementById('course').innerHTML = '<option value="" disabled selected>Select Course</option>';
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h3>Select Course</h3>
        <form action="" method="post">
            <label for="city">City</label>
            <select id="city" name="city" required onchange="fetchCourses(this.value)">
                <option value="" disabled selected>Select City</option>
                <?php
                // Fetch cities from the database
                $conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                $sql = "SELECT DISTINCT city FROM city";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<option value="' . htmlspecialchars($row['city']) . '">' . htmlspecialchars($row['city']) . '</option>';
                    }
                }
                $conn->close();
                ?>
            </select>
            <label for="course">Course URL</label>
            <select id="course" name="course" required>
                <option value="" disabled selected>Select Course</option>
                <!-- Courses will be populated based on the selected city -->
            </select>
            <button type="submit" name="submit">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
