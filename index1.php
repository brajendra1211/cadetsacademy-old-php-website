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
    <meta name="google-site-verification" content="D7gA8l-IwpV5bpxeKB0qr4fS6LYhSJYDfKhilkiDnTA" />
   
    <title>Cadets Academy for Defense Coaching</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta  name="keywords" content="Top Defence Academy in Mukherjee nagar in Delhi , Best Defence Academy in Mukherjee nagar in Delhi, Indian Coast Guard In Delhi , Indian Navy In Delhi , Personal Interview , CDS Coaching in delhi,
Military Training Institute, Best Defence Coaching in Delhi , Best Defence Coaching in Mukherjee Nagar ,
NDA Coaching, Armed Forces Coaching, AFCAT Coaching in Mukherjee Nagar Delhi , Best Coaching in delhi for defence ,
Army Navy Air Force Prep, AFCAT Coaching, CDS Coaching, CAPF Coaching, SSB Interview National Defence Academy
, NDA Coaching in Delhi Mukherjee nagar , Defence Entrance Exam , Military Interview Skills , Interview Panel Confidence Building , Defense Interview Techniques
SSB Interview Coaching , Cadets Academy , Cadets defence academy , cadets academy delhi . 

">
    <meta name="description" content="Welcome to Cadets Academy,We are providing best defence center on your famous location Delhi for excellent defense instruction that has been carefully planned for success." >
<!-- Favicon -->
    <link href="img/logo.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
 
    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <link href="index1.css" rel="stylesheet">
</head>

<body>
   
    <!-- Navbar End -->

   

    <br>
    
  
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
   
    <script src="js/include-html.min.js"></script>
    <!-- Template Javascript -->
 
    <script src="js/main2.js"></script>
    <script src="js/main.js"></script>
    
    
    <?php
    }
}
 else {
    echo "0 results";
}

// Step 4: Close the database connection
$conn->close();
?>
</body>

</html>