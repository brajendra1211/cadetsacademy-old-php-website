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
        
        
    }
} else {
    echo "0 results"; // Output if there are no results
}

// Close the database connection



$url_id = "5";
// SQL query to fetch data
$sql = "SELECT `url_id`, `url_name`, `url_title`, `course_name`, `course_keyword`, `course_duration`, `course_desc`, `course_img`, `img_alt`, `course_price` FROM `course_page_detai` WHERE `url_name` = '$url_name'";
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
    <style>
        /* Custom Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa; /* Light gray background */
            color: #333; /* Dark text color */
        }

        /* Header Styles */
        .page-header {
            background-color: rgb(219, 184, 71); /* Primary color */
            color: #d61a91; /* White text color */
            padding: 20px;
            text-align: center;
            width: 100%;
        }

        /* NDA Coaching Section Styles */
        .section-content {
            padding: 15px;
            background-color: #fff; /* White background */
            border-radius: 10px; /* Rounded corners */
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1); /* Shadow */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .section-content {
                padding: 15px;
            }
        }

        /* Flexbox Styles */
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
        }

        .col-lg-8 {
            flex: 0 0 60%; /* Set width for large screens */
            max-width: 60%;
            margin-right: 20px; /* Add margin for spacing */
        }

        .col-lg-4 {
            flex: 0 0 30%; /* Set width for large screens */
            max-width: 30%;
        }

        /* Image Styles */
        .img-fluid {
            max-width: 100%;
            height:auto;
            border: 2px solid rgb(83, 42, 42);
            padding: 5px;
        }
        /* Course Detail Styles */
/* Course Detail Styles with Slower Animation */
.course-detail {
    background-color: #fff; /* White background */
    padding: 30px;
    border-radius: 10px; /* Rounded corners */
    box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1); /* Shadow */
    height: 100%; /* Set height to fill the column */
    animation-name: slideInRight; /* Animation name */
    animation-duration: 5s; /* Longer animation duration */
}
/* For mobile devices */
@media (max-width: 768px) {
    .course-detail {
        padding: 15px; /* Decrease padding for smaller screens */
        height: auto; /* Allow height to adjust based on content */
        animation-duration: 2s; /* Shorter animation duration for smaller screens */
    }
}

/* For tablet devices */
@media (min-width: 768px) and (max-width: 992px) {
    .course-detail {
        padding: 20px; /* Adjust padding for tablet screens */
        height: auto; /* Allow height to adjust based on content */
        animation-duration: 3s; /* Longer animation duration for tablet screens */
    }
}

/* Keyframes for Slower Animation */
@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.course-detail h1,
.course-detail h2,
.course-detail h3,
.course-detail p {
    margin-bottom: 10px; /* Add some space between elements */
}
  
/* Image Styles with Animation */
.img-fluid {
    max-width: 100%;
    height: auto;
    animation-name: fadeInUp; /* Animation name */
    animation-duration: 1.5s; /* Animation duration */
}

/* Keyframes for Image Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

    /* Related Course Section Styles */
section {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between; /* Distribute items evenly */
    margin-top: 15px; /* Add margin at the top for spacing */
}


.headding-sec {
    width: 100%;
    background-color:rgb(355, 185, 155);
    height: 100px;
}

.related-course {
    display: flex; /* Set display to flex */
    flex-wrap: wrap; /* Allow items to wrap to the next line if needed */
    justify-content: space-between; /* Distribute items evenly along the main axis */
    margin-top: 15px; /* Add margin at the top for spacing */
}

/* Related Course Item Styles */
.related-course .col-lg-3 {
    flex: 0 0 calc(25% - 20px); /* Set width for large screens */
    max-width: calc(25% - 20px); /* Set max width for large screens */
    margin-bottom: 20px; /* Add margin at the bottom for spacing */
}

/* Course Detail Styles */
.related-course .course-detail {
    background-color: #fff; /* White background */
    padding: 5px;
    border-radius: 10px; /* Rounded corners */
    box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1); /* Shadow */
    height:100%; /* Set height to auto */
    animation-name: slideInRight; /* Animation name */
    animation-duration: 4s; /* Longer animation duration */
}

/* Image Styles */
.related-course .course-detail img {
    max-width: 100%; /* Ensure image doesn't exceed container width */
    height: auto; /* Allow image to scale proportionally */
}

/* Course Name Styles */
.related-course .course-detail h4 {
    color: crimson; /* Red color */
}

/* Course Duration Styles */
.related-course .course-detail h5 {
    color: #007bff; /* Blue color */
}

/* Course Description Styles */
.related-course .course-detail p {
    color: #333; /* Dark text color */
    margin-bottom: 10px; /* Add space between paragraphs */
}

/* Course Price Styles */
.related-course .course-detail h4:last-of-type {
    color: rgb(248, 5, 5); /* Red color */
}

/* Related Course Section Header Styles */
.headding {
    text-align: center; 
    justify-content: center;
    align-items: center;/* Center-align the text */
    margin-bottom: 30px; /* Add some space below the header */
    color:blue; /* Dark text color */
    font-size: 30px; /* Adjust font size */
    animation-name: slideInRight; /* Animation name */
    animation-duration: 4s; /* Longer animation duration */
    margin-left: 45%;
    margin-top: 20px;
    font-weight: bolder;

}

/* Keyframes for Text Animation */
@keyframes slideInDown {
    from {
        transform: translateY(-50px); /* Start position */
        opacity: 0; /* Start opacity */
    }
    to {
        transform: translateY(0); /* End position */
        opacity: 1; /* End opacity */
    }
}

/* For small devices (phones) */
@media (max-width: 576px) {
    .headding {
        font-size: 20px; /* Decrease font size for smaller screens */
        margin-left: 0; /* Remove left margin */
        text-align: center; /* Center align text */
    }
}

/* For medium and larger devices */
@media (min-width: 576px) {
    .headding {
        font-size: 30px; /* Keep the font size as it is for medium and larger screens */
        margin-left: 45%; /* Adjust left margin as per your design */
        text-align: center; /* Center align text */
    }
}
 /* For small devices (phones) */
@media (max-width: 576px) {
    .headding {
        font-size: 20px; /* Decrease font size for smaller screens */
        margin-left: 0; /* Remove left margin */
        text-align: center; /* Center align text */
    }
} 


/* Responsive Styles */
@media (max-width: 992px) {
    .related-course .col-lg-3 {
        flex: 0 0 calc(50% - 20px); /* Set width for medium screens */
        max-width: calc(50% - 20px); /* Set max width for medium screens */
    }
}

@media (max-width: 768px) {
    .related-course .col-lg-3 {
        flex: 0 0 calc(100% - 20px); /* Set width for small screens */
        max-width: calc(100% - 20px); /* Set max width for small screens */
    }
}

    /* Truncate the content and hide overflow */
    .course-description.truncated {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }


   
</style>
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
    <?php include('menuexamle.php'); ?>
    <!-- Navbar End -->
    
    
    <!-- Header Start -->
    <div class="container-fluid py-5 mb-5 page-header">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-3 animated slideInDown"><?php echo $row["course_name"]; ?></h1>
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






<!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <h5 class="mb-3">NDA Coaching</h5>
                            <p>"At Cadets Academy, we propel you towards NDA success. Our elite coaching blends academics, physical readiness, and character development. Join us to forge your path to the National Defence Academy".</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-globe text-primary mb-4"></i>
                            <h5 class="mb-3">SSB Interview</h5>
                            <p>Our SSB interview training goes beyond conventional methods. We hone your personality, communication, and leadership skills, ensuring you stand out and excel in the challenging SSB process.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-home text-primary mb-4"></i>
                            <h5 class="mb-3">Indian Navy Coaching</h5>
                            <p>At Cadets Academy, we help you prepare for the Indian Navy with easy-to-understand coaching. Our program covers everything you need – from studies to fitness, making your dream of joining the Navy come true!</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <h5 class="mb-3">Personal Interview</h5>
                            <p>Prepare for success in personal interviews with our specialized coaching program tailored for Indian job interviews and admissions. Tips for effective communication and body language.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="img-fluid position-absolute w-100 h-100" src="img/about.jpg" alt="" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                    <h1 class="mb-4">Welcome to Cadets Academy</h1>
                    <p class="mb-4">Cadets Academy, where excellence meets aspiration. At Cadets Academy, we foster a dynamic learning environment that empowers individuals to reach new heights of achievement. Whether you're embarking on a journey of knowledge, leadership, or personal growth, our dedicated faculty and state-of-the-art facilities are here to guide you. As a cadet, you'll not only gain a world-class education but also cultivate essential skills that will prepare you for a future of success. Join us in this transformative experience, where each step taken is a stride towards a brighter and promising tomorrow. Embrace the spirit of Cadets Academy, where tomorrow's leaders are nurtured today.</p>
                    <p class="mb-4"></p>
                    <div class="row gy-2 gx-4 mb-4">
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>NDA Coaching</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>CDS Coaching</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>AFCAT Coaching</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>AFSB Interview</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>CAPF Coaching</p>
                        </div>
                        <div class="col-sm-6">
                            <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>MNS Coaching</p>
                        </div>
                    </div>
                    <a class="btn btn-primary py-3 px-5 mt-2" href="">Read More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <div class="container">
        <div class="the_slider"></div>
    </div>

    

   

   


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h2 class="mb-5">Our Achievers</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img style=" height: 400px;" class="img-fluid fluid2" src="img/team-1.jpg" alt="">
                        </div>
                       
                       
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img style=" height: 400px;" class="img-fluid fluid2" src="img/team-2.jpg" alt="">
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img style=" height: 400px;" class="img-fluid fluid2" src="img/team-3.jpg" alt="">
                        </div>
                       
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img style=" height: 400px;" class="img-fluid fluid2" src="img/team-4.jpg" alt="">
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->
  
    <!-- Footer Start -->
    <?php include('footer.php'); ?>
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
