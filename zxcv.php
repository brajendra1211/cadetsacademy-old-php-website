<?php
// Create connection
$conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql1= "SELECT url_name FROM course_page_detai";

// Execute the query
$result1 = $conn->query($sql1);

// Check if the query was successful
if ($result1 === false) {
    die("Error executing the query: " . $conn->error);
}

// Check if there are any results
if ($result1->num_rows > 0) {
    // Output data of each row
    while ($row = $result1->fetch_assoc()) {
    
        $url_name=$row["url_name"];
        echo $row["course_img"];
        echo $row["url_name"];
        echo $row["course_img"];
        echo $row["url_name"];
        echo $row["course_img"];
        echo $row["url_name"];
        
        
    }
} else {
    echo "0 results"; // Output if there are no results
}

// Close the database connection



$url_id = "10";
// SQL query to fetch data
$sql = "SELECT * FROM `course_page_detai` WHERE `url_name` = '$url_name'";
$result = $conn->query($sql);

// Step 3: Retrieve and display data in HTML
if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
          
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Cadets Academy Course Coaching</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="course_keyword">
    <meta content="" name="course_desc">
    <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">-->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <div include-html="nav.html" id="nav_file"></div>
    <!-- Navbar End -->
    
    
    <!-- Header Start -->
    <div class="container-fluid py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 animated slideInDown"><?php echo $row["url_name"]; ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a class="text-white" href="index.html">Home</a></li>
                            <!--<li class="breadcrumb-item"><a class="text-white" href="services.html">Courses</a></li>-->
                            <li class="breadcrumb-item text-white active" aria-current="page"> <?php echo $row["course_name"]; ?>Coaching</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->

    <!-- NDA Coaching Section Start -->
    <section class="container py-5">
        <div class="row">
            <!-- Content -->
            <div class="col-lg-7">
                <div class="section-content">
                    <h2 class="mb-4"><?php echo $row["course_name"]; ?> Coaching</h2>
                    <p>Welcome to Cadets Academy, your gateway to success in the National Defence Academy <?php echo $row["course_name"]; ?> entrance examination. We are committed to providing comprehensive and result-oriented coaching to aspiring candidates who dream of joining the prestigious armed forces of our nation.</p>
                    <p>At Cadets Academy, we understand the unique challenges and requirements of the <?php echo $row["course_name"]; ?> exam. Our expert faculty, proven teaching methodologies, and dedicated support system make us the preferred choice for <?php echo $row["course_name"]; ?> coaching.</p>
                    <h2>Why Choose Us:</h2>
                    <p>• Experienced Faculty: Our team of experienced and highly qualified faculty members are experts in their respective subjects, ensuring that you receive top-notch guidance in every aspect of the <?php echo $row["course_name"]; ?> exam.</p>
                    <p>• Comprehensive Study Material: We provide meticulously curated study material that covers the entire <?php echo $row["course_name"]; ?> syllabus, helping you build a strong foundation and excel in the examination.</p>
                    <h2>Courses Offered:</h2>
                    <p>Ready to embark on your <?php echo $row["course_name"]; ?> journey with Cadets Academy? Contact us today to schedule a counseling session, and let's work together to turn your dream of joining the armed forces into a reality.</p>
                    <p>•<?php echo $row["course_name"]; ?> Written Exam Coaching<br>
                    • <?php echo $row["course_name"]; ?> Interview Preparation<br>
                    • <?php echo $row["course_name"]; ?>Personality Development Sessions<br>
                    • <?php echo $row["course_name"]; ?>Physical Fitness Training</p>
                    <h2>Success Stories:</h2>
                    <p>Explore the success stories of our past students who have successfully cleared the <?php echo $row["course_name"]; ?> examination and are now serving in the armed forces. Their journeys inspire and motivate, highlighting the effectiveness of our coaching programs.</p>
                    <h2>Contact Us:</h2>
                    <p>Ready to embark on your <?php echo $row["course_name"]; ?> journey with Cadets Academy? Contact us today to schedule a counseling session, and let's work together to turn your dream of joining the armed forces into a reality.</p>
                </div>
            </div>
            <!-- Images -->
            <div class="col-lg-3">
                <div class="course-detail">
                    <img src="<?php echo $row["course_img"]; ?>" alt="NDA Coaching Image, best nda coaching, top nda coaching" class="img-fluid"><br><br><br>
                    <h4 >Course Name: <span style="color: crimson;"><?php echo $row["course_name"]; ?></span> </h4>
                    <h5 style="color: #007bff;">Course Duration: <?php echo $row["course_duration"]; ?></h5>
                    <p>Course Description:<?php echo $row["course_desc"]; ?></p>
                    <h4>Course Price: <span style="color: rgb(248, 5, 5);">₹<?php echo $row["course_price"]; ?></span></h4>
                </div> 
            </div>
        </div>
    </section>
 <section class="headding-sec">
    <h1 class="headding">Related course</h1>
</section>

<!-- Flex container for related courses -->
<div class="related-course">
    <?php
    // SQL query to fetch the first 4 records in ascending order
    $sql = "SELECT * FROM `course_page_detai` ORDER BY url_id ASC LIMIT 4";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are any results
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            // Output course details using HTML
    ?>
    <!-- Related Course -->
    <div class="col-lg-3 col-md-6">
        <div class="course-detail">
            <img src="<?php echo $row["course_img"]; ?>" alt="<?php echo $row["img_alt"]; ?>" class="img-fluid"><br><br><br>
            <h4>Course Name: <span style="color: crimson;"><?php echo $row["course_name"]; ?></span></h4>
            <h5 style="color: #007bff;">Course Duration: <?php echo $row["course_duration"]; ?></h5>
            <p>Course Description: <?php echo $row["course_desc"]; ?></p>
            <h4>Course Price: <span style="color: rgb(248, 5, 5);">₹<?php echo $row["course_price"]; ?></span></h4>
        </div>
    </div>
    <?php
        }
    } else {
        echo "0 results";
    }
    ?>
</div>
   <!-- Footer Start -->
    <div include-html="footer.html" id="footer_file"></div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/jquery-3.6.0.min.js"></script>
    <script src="js/include-html.min.js"></script>
    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>
 
<?php
    }
}
 else {
    echo "0 results";
}

// Step 4: Close the database connection
$conn->close();
?>
