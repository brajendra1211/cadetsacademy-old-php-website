<?php
// Database connection
$conn = new mysqli("localhost", "mango7h1_cadets-website-user", "Cadets@#192", "mango7h1_cadets-website-database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$slug = $_GET['slug'] ?? '';

if ($slug) {
    $stmt = $conn->prepare("SELECT * FROM coaching_centers WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $coaching = $result->fetch_assoc();

    if (!$coaching) {
        echo "Coaching center not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($coaching['meta_title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($coaching['meta_description']); ?>">
    <?php if (!empty($coaching['meta_keywords'])): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($coaching['meta_keywords']); ?>">
    <?php endif; ?>

    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: #333;
            line-height: 1.6;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .hero {
            background: linear-gradient(to right, #0066cc, #004080);
            color: #fff;
            padding: 60px 30px;
            text-align: center;
        }

        .hero h1 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .content {
            padding: 40px 30px;
        }

        .coaching-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        h2 {
            font-size: 28px;
            color: #004080;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .info-box {
            background: #e9f5ff;
            padding: 20px;
            border-left: 5px solid #007bff;
            margin-bottom: 30px;
            border-radius: 8px;
        }

        a.back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background 0.3s;
        }

        a.back-link:hover {
            background: #0056b3;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .coaching-image {
                height: 250px;
            }

            .hero h1 {
                font-size: 28px;
            }

            h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>

    <?php include("menuexamle.php"); ?>

    <div class="container">
        <div class="hero">
            <h1><?php echo htmlspecialchars($coaching['heading_h1']); ?></h1>
        </div>

        <div class="content">
            <?php if (!empty($coaching['image'])): ?>
                <img class="coaching-image" src="admin-new/uploads/<?php echo htmlspecialchars($coaching['image']); ?>" alt="<?php echo htmlspecialchars($coaching['image_alt']); ?>">
            <?php endif; ?>

            <h2><?php echo htmlspecialchars($coaching['heading_h2']); ?></h2>

            <div class="info-box">
                <strong>Focus Keyword:</strong> <?php echo htmlspecialchars($coaching['focus_keyword']); ?>
            </div>

            <?php if (!empty($coaching['secondary_keywords'])): ?>
                <div class="info-box">
                    <strong>Related Keywords:</strong> <?php echo htmlspecialchars($coaching['secondary_keywords']); ?>
                </div>
            <?php endif; ?>

            <div>
                <?php echo nl2br(htmlspecialchars($coaching['description'])); ?>
            </div>

            <a href="/index.php" class="back-link">⬅️ Back to List</a>
        </div>
    </div>

</body>
</html>
