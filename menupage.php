
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Cadets Academy</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="cadets academy ,best defence academy in delhi ncr , best coaching in delhi , top 10 coaching in mukjerjee nagar" name="keywords">
        <meta content="we are providing best course curriculum and top ranking facalty." name="description">
    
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
        <link href="nav.css" rel="stylesheet">


    </head>
<body>
       <div class="nav">
        <div class="content">
            <p class="res"><b>NDA :</b><a style="color:white " href="tel:8750936709"><b>&nbsp 8750936709 ,9818355591</b></a> </p>
            <p class="res"><b>SSB INTERVIEW:</b><a style="color:white " href="tel:8929250549"><b> &nbsp8929250549</b></a>  </p>
            <p class="res"><b>CDS/AFCAT/CAPF/INDIAN COAST GUARD:</b><a style="color:white " href="tel:9211350549"><b>&nbsp 9211350549</b></a></p>
           
        </div>
    </div>
    
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0" >
       <div class="imglogo">
        <img src="img/logo.png" alt="Cadets Academy,Leadership Training,Military Education,Character Development,Youth Empowerment,Discipline Program,Cadet Program,Leadership Skills,Character Building,Leadership Academy,Military School,Youth Leadership,Cadet Training,Leadership Development,Academic Excellence">
        <a  href="index.html">
            <!--<span class="fnt">Cadets</span>-->
            <h3 class="tittle">Cadets</h3>
            <h3 class="tittle">Academy</h3>
        </a>
       </div>
       
       
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.html" class="nav-item nav-link ">Home</a>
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
	    <div class="line">
	        
	    </div>
	</section>
	
</body>
</html>









