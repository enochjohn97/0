<?php require_once("./admin/include/db.php"); ?>

<?php require_once("./admin/include/sessions.php"); ?>

<?php require_once("./admin/include/Funtions.php"); ?>
<?php

if(isset($_POST["submit"])){
    $Name = mysqli_real_escape_string($connection, $_POST["name"]);
    $Email = mysqli_real_escape_string($connection, $_POST["email"]);
    $Comment = mysqli_real_escape_string($connection, $_POST["comment"]);
    $CurrentTime=time();
    $DateTime=strftime("%B-%d-%Y %H:%M:%S", $CurrentTime);
    $DateTime;
    $PostId= $_GET["id"];
    echo $Name ; 
    echo $Email ;
    echo $Comment ;
    if(empty($Name)){
        $_SESSION["ERRORMessage"] =  "All fields are required";
    }elseif(strlen($Comment) >500){
        $_SESSION["ERRORMessage"] =  "Comment cannot be above 500 characters";
    }else{
        global $connection;
        $PostIDFromURL=$_GET['id'];
        $Query="INSERT INTO test (datetime, name, email, comment, status, admin_panel_id)
        VALUES ('$DateTime', '$Name', '$Email', '$Comment', 'OFF', '$PostIDFromURL')";
        $Execute= mysqli_query($connection, $Query);
        if($Execute){
            $_SESSION["SuccessMessage"] =  "Comment Submitted Successfully";
            Redirect_to("FullPost.php?id={$PostId}");
            
        }else{
            $_SESSION["ERRORMessage"] =  "Failed to Submit Post";
            Redirect_to("FullPost.php?id={$PostId}");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Template Mo">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <title>Education Template - Meeting Detail Page</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png"/>

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-edu-meeting.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
<!--

TemplateMo 569 Edu Meeting

https://templatemo.com/tm-569-edu-meeting

-->
  </head>

<body>

   

  <!-- Sub Header -->
  <?php include './admin/include/header.php'; ?>
 
  <!-- ***** Header Area End ***** -->


  <?php
                              global $connection;
                           
                               $PostIDFromURL = $_GET["id"];
                              $ViewQuery= "SELECT * FROM admin_panel WHERE id='$PostIDFromURL'
                                 ORDER BY id desc";
              
                                  $Execute = mysqli_query($connection, $ViewQuery);
                                 while($DataRows=mysqli_fetch_array($Execute)){
                                   $PostId = $DataRows["id"];
                                  $DateTime = $DataRows["datetime"];
                                 $Title = $DataRows["title"];
                                 $Category = $DataRows["category"];
                                 $Admin = $DataRows["author"];
                                 $Image = $DataRows["image"];
                                 $Post = $DataRows["post"]; 
                           ?>
  <section class="heading-page header-text" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h6><?php echo htmlentities($Category);?></h6>
          <hr style="color: red; max-width: 60px; height: 5px; background-color: red; border: none; margin: 10px auto;">
          <h2><?php echo htmlentities($Title);?></h2>
        </div>
      </div>
    </div>
  </section>

  <section class="meetings-page" id="meetings">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-12">

              <div class="meeting-single-item">
                <div class="thumb">
                  <div class="price">
                  </div>
                
                  <a href="meeting-details.html"><img src="admin/Upload/<?php echo $Image; ?>" alt=""></a>
                </div>
                <div class="down-content">
                  <h4><?php echo htmlentities($Title);?></h4>
                  <p><?php echo htmlentities($DateTime); ?></p>
                  <p style="text-align: justify;" class="description">
                  <?php echo nl2br($Post); ?>
                  </p>
                 
                </div>
              </div>

              <?php } ?>

            </div>
            <div class="col-lg-12">
              <div class="main-button-red">
                <a href="all-blogs.php">Back To Blog List</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php include './admin/include/footer.php'; ?>


  </section>


  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/video.js"></script>
    <script src="assets/js/slick-slider.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
        //according to loftblog tut
        $('.nav li:first').addClass('active');

        var showSection = function showSection(section, isAnimate) {
          var
          direction = section.replace(/#/, ''),
          reqSection = $('.section').filter('[data-section="' + direction + '"]'),
          reqSectionPos = reqSection.offset().top - 0;

          if (isAnimate) {
            $('body, html').animate({
              scrollTop: reqSectionPos },
            800);
          } else {
            $('body, html').scrollTop(reqSectionPos);
          }

        };

        var checkSection = function checkSection() {
          $('.section').each(function () {
            var
            $this = $(this),
            topEdge = $this.offset().top - 80,
            bottomEdge = topEdge + $this.height(),
            wScroll = $(window).scrollTop();
            if (topEdge < wScroll && bottomEdge > wScroll) {
              var
              currentId = $this.data('section'),
              reqLink = $('a').filter('[href*=\\#' + currentId + ']');
              reqLink.closest('li').addClass('active').
              siblings().removeClass('active');
            }
          });
        };

        $('.main-menu, .responsive-menu, .scroll-to-section').on('click', 'a', function (e) {
          e.preventDefault();
          showSection($(this).attr('href'), true);
        });

        $(window).scroll(function () {
          checkSection();
        });
    </script>
</body>


  </body>

</html>
