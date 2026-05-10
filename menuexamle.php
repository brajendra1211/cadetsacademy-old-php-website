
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
    <!-- Spinner Start -->
 <div class="navbar">
    <div class="container">
        <p class="nav-item header-content"><b>NDA :</b><a href="tel:9818355591,8750936709"c style="color: white;">9818355591, 8750936709</a></p>
        <p class="nav-item header-content"><b>SSB INTERVIEW:</b><a href="tel:7011407911,9654885009" style="color: white;">7011407911, 9654885009</a></p>
        <p class="nav-item header-content"><b>CDS/AFCAT/CAPF/INDIAN COAST GUARD:</b></p><p class="nav-item"><a href="tel:9211050549" style="color: white;" class="header-content">9211050549</a></p>
    </div>
</div>
<!-- Navbar End -->

<style>
@media (max-width: 576px) { 
.header-content {
    font-size:12px!important;
}
     .navbar {
       
        padding: 0px 0!important;
    }
    .nav-item {
            margin-bottom: 0px!important;
        }
}
    /* Spinner CSS */
    .spinner-container {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }

    /* Navbar CSS */
    .navbar {
        background-color: #007bff;
        padding: 10px 0;
    }

    .container {
        display: flex;
        justify-content: space-around;
    }

    .nav-item {
        color: white;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            flex-direction: column;
            align-items: center;
        }

        .nav-item {
            margin-bottom: 10px;
        }
        .imglogo img{
            width:60%!important;
            padding:10px 0 10px 0!important;
        }
       
    }
</style>
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0" >
       <div class="imglogo ps-2">
        <img src="img/logo.png" alt="Cadets Academy,Leadership Training,Military Education,Character Development,Youth Empowerment,Discipline Program,Cadet Program,Leadership Skills,Character Building,Leadership Academy,Military School,Youth Leadership,Cadet Training,Leadership Development,Academic Excellence">
        <a  href="index.html">
            <!--<span class="fnt">Cadets</span>-->
            <!--<h3 class="tittle">Cadets</h3>-->
            <!--<h3 class="tittle">Academy</h3>-->
        </a>
       </div>
        <h3 class="tittle">Cadets</h3>
            <h3 class="tittle">Academy</h3>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link ">Home</a>
                <a href="about-us.html" class="nav-item nav-link">About</a>
                <!-- <a href="courses.html" class="nav-item nav-link">Pages</a> -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Courses</a>
                    <div class="dropdown-menu fade-down m-0">
        <?php
        // Step 1: Establish a database connection
        $conn = new mysqli("localhost", "mango7h1_cadet-website-user", "Cadet@#121", "mango7h1_website-cadet");

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Step 2: Define the SQL query
        $sql = "SELECT url_name,course_name FROM course_page_detai";

        // Step 3: Execute the query
        $result = $conn->query($sql);

        // Step 4: Check if there are results
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Sanitize course_name: replace + with -, convert to lowercase
                $url_name_sanitized =(str_replace('+', '-', $row['url_name']));
                // Create a URL based on sanitized course_name and add .php extension
                $url = urlencode($url_name_sanitized) . '.php';
                echo '<a class="dropdown-item" href="' . htmlspecialchars($url) . '">' . $row['course_name'] . '</a>';
               
            }
        } else {
            echo '<a class="dropdown-item" href="#">No records found</a>';
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
</div>
<a href="cadets-academy-in-delhi-contact.html" class="nav-item nav-link">Contact</a>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Join Now<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    	<section >
	   <div class="line" style="color: white;">
    <p><b>Join Our Classes For -:</b> <span id="dynamic-text"></span></p>
</div>
	</section>
    <br>
   
    <script src="script.js"></script>
    <!-- Navbar End -->

  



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
</body>

</html>
               
	</section>
	
</body>
</html>









