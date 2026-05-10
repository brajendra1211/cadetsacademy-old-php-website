<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
	<link rel="stylesheet" href="asse" />
	<link href="css/course-insert-style.css" rel="stylesheet">
  </head>
  <body>
  <h2 style="text-align: center;">Insert Course Details</h2> 
    <div class="container">
        <form action="course-insert.php" method="POST">
            <!-- Assuming you have input fields for each value -->
            
            <input type="text" name="url_name" placeholder="URL Name"><br>
            <input type="text" name="url_title" placeholder="URL Title"><br>
            <input type="text" name="course_name" placeholder="Course Name"><br>
            <input type="text" name="course_keyword" placeholder="Course Keyword"><br>
            <input type="text" name="course_duration" placeholder="Course Duration"><br>
            <textarea name="course_desc" placeholder="Course Description" cols="30" rows="5"></textarea><br>
            <input type="file" name="course_img" placeholder="Choose Course Image"><br>
            <input type="text" name="img_alt" placeholder="Img Alt text"><br>
            <input type="text" name="course_price" placeholder="Course Price" required><br>
            <input type="submit" name="submit" value="Submit">
        </form>
    </div>
 </body>
</html>