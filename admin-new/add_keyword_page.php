<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "mango7h1_cadets-website-user", "Cadets@#192", "mango7h1_cadets-website-database");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Image upload folder
$upload_dir = "uploads/";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $slug = $conn->real_escape_string($_POST['slug']);
    $title = $conn->real_escape_string($_POST['title']);
    $meta_title = $conn->real_escape_string($_POST['meta_title']);
    $meta_description = $conn->real_escape_string($_POST['meta_description']);
    $meta_keywords = $conn->real_escape_string($_POST['meta_keywords']);
    $heading_h1 = $conn->real_escape_string($_POST['heading_h1']);
    $heading_h2 = $conn->real_escape_string($_POST['heading_h2']);
    $focus_keyword = $conn->real_escape_string($_POST['focus_keyword']);
    $secondary_keywords = $conn->real_escape_string($_POST['secondary_keywords']);
    $description = $conn->real_escape_string($_POST['description']);
    $image_alt = $conn->real_escape_string($_POST['image_alt']);

    // Image Upload
    $image_name = "";
    if (!empty($_FILES['image']['name'])) {
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_name = basename($_FILES['image']['name']);
        $target_path = $upload_dir . $image_name;

        if (move_uploaded_file($image_tmp, $target_path)) {
            // Upload successful
        } else {
            $error = "Failed to upload image.";
        }
    }

    $sql = "INSERT INTO coaching_centers (slug, title, meta_title, meta_description, meta_keywords, heading_h1, heading_h2, focus_keyword, secondary_keywords, description, image, image_alt)
            VALUES ('$slug', '$title', '$meta_title', '$meta_description', '$meta_keywords', '$heading_h1', '$heading_h2', '$focus_keyword', '$secondary_keywords', '$description', '$image_name', '$image_alt')";

    if ($conn->query($sql) === TRUE) {
        $success = "New record created successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Fetch all data
$result = $conn->query("SELECT id, slug, title, meta_title, meta_description, meta_keywords, heading_h1, heading_h2, focus_keyword, secondary_keywords, description, image, image_alt FROM coaching_centers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Keyword Page</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f2f2f2;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            background: white;
            padding: 20px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            color: green;
            font-weight: bold;
        }
        .error {
            text-align: center;
            margin-bottom: 20px;
            color: red;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 30px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        img {
            max-width: 100px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Add Keyword Page</h2>

<?php if (!empty($success)): ?>
    <div class="message"><?= $success ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="error"><?= $error ?></div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <input type="text" name="slug" placeholder="Slug" required>
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="meta_title" placeholder="Meta Title">
    <input type="text" name="meta_description" placeholder="Meta Description">
    <input type="text" name="meta_keywords" placeholder="Meta Keywords">
    <input type="text" name="heading_h1" placeholder="Heading H1">
    <input type="text" name="heading_h2" placeholder="Heading H2">
    <input type="text" name="focus_keyword" placeholder="Focus Keyword">
    <input type="text" name="secondary_keywords" placeholder="Secondary Keywords">
    <textarea name="description" placeholder="Description"></textarea>
    <input type="file" name="image">
    <input type="text" name="image_alt" placeholder="Image Alt Text">
    <button type="submit">Add Coaching Center</button>
</form>

<h2>All Coaching Centers</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Slug</th>
            <th>Title</th>
            <th>Meta Title</th>
            <th>Meta Description</th>
            <th>Meta Keywords</th>
            <th>Heading H1</th>
            <th>Heading H2</th>
            <th>Focus Keyword</th>
            <th>Secondary Keywords</th>
            <th>Description</th>
            <th>Image</th>
            <th>Image Alt</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['slug']) ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['meta_title']) ?></td>
                    <td><?= htmlspecialchars($row['meta_description']) ?></td>
                    <td><?= htmlspecialchars($row['meta_keywords']) ?></td>
                    <td><?= htmlspecialchars($row['heading_h1']) ?></td>
                    <td><?= htmlspecialchars($row['heading_h2']) ?></td>
                    <td><?= htmlspecialchars($row['focus_keyword']) ?></td>
                    <td><?= htmlspecialchars($row['secondary_keywords']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['image_alt']) ?>">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['image_alt']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="13" style="text-align:center;">No records found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</div>

</body>
</html>

<?php
$conn->close();
?>
