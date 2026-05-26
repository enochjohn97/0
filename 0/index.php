<?php require_once("./admin/include/db.php"); ?>

<?php require_once("./admin/include/sessions.php"); ?>

<?php require_once("./admin/include/Funtions.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="TemplateMo">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

  <title>The official College Of Education Gindiri website</title>

  <!-- All in One SEO 4.1.5.3 -->
  <meta name="description" content="Just another WordPress site">
  <meta name="robots" content="max-image-preview:large">
  <link rel="canonical" href="index.htm">
  <meta property="og:locale" content="en_US">
  <meta property="og:site_name" content="The official College Of Education Gindiri website">
  <meta property="og:type" content="website">
  <meta property="og:title" content="The official College Of Education Gindiri website">
  <link rel="icon" type="image/png" href="assets/images/logo-2.png"/>

  <link rel="icon" type="image/png" href="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png"/>

  <meta property="og:description" content="Just another WordPress site">
  <meta property="og:url" content="http://coegindiri.org/">
  <meta property="og:image" content="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png">
  <meta property="og:image:width" content="284">
  <meta property="og:image:height" content="82">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:domain" content="coegindiri.org">
  <meta name="twitter:title" content="The official College Of Education Gindiri website">
  <meta name="twitter:description" content="Just another WordPress site">
  <meta name="twitter:image" content="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png">

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* General Layout */
    .news-section {
      display: flex;
      flex-wrap: wrap;
      background-color: #000;
      color: #fff;
      gap: 30px;
      padding: 40px;
    }

    .news-feed h2,
    .news-item h3,
    .provost-message h2 {
      color: #a12c2f;
    }

    .news-item img,
    .provost-message img {
      width: 100%;
      border-radius: 8px;
    }

    .news-item p,
    .provost-message p {
      color: #fff;
      text-align: justify;
    }

    .items {
      max-height: 10px;
    }

    .read-more-link {
      color: #D35400;
      /* Your brand color */
      text-decoration: none;
      font-weight: bold;
      margin-top: auto;
      align-self: flex-start;
    }

    .read-more-link:hover {
      color: #F39C12;
      /* Hover color */
      text-decoration: underline;
    }
  </style>

  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-edu-meeting.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/lightbox.css">
  <head>
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css"> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script> -->
</head>

</head>

<body>

  <?php include './admin/include/header.php'; ?>

  <?php include './admin/include/modal.php'; ?>
  <!-- ***** Main Banner Area Start ***** -->
  <section class="section main-banner" id="top" data-section="section1">
    <video autoplay muted loop id="bg-video">
      <source src="assets/images/bannervid.mp4" type="video/mp4" />
    </video>

    <div class="video-overlay header-text">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="quick-links animate-box">
              <h3>Quick Links</h3>
              <ul>
                <li><a href="http://coeg.edu.ng/portal/welcome/landingpage">Student Portal</a></li>
                <li><a href="http://www.coeg.edu.ng/portal/welcome/admissionresult">Check Admission Status</a></li>
                <li><a href="http://coeg.edu.ng/admissions/">Application Forms</a></li>
                <li><a href="http://coeg.edu.ng/0/givings-donations/index.htm">Donations</a></li>
                <li><a href="http://coeg.edu.ng/0/global-locations/index.htm">Global Locations</a></li>
                <li><a href="http://coeg.edu.ng/0/health-safety/index.htm">Health & Safety</a></li>
                <li><a href="http://coeg.edu.ng/0/research/index.htm">Research</a></li>
                <li><a href="https://www.coeg.edu.ng/gtjournal/gtj.php">GT Journal</a></li>
               <li><a href="https://mail.coeg.edu.ng/SOGo/" target="_blank">Staff Email & Student</a></li>
               <!-- <li><a href="https://webmail-box5195.bluehost.com/webmail">Email</a></li> -->  
             
              </ul>
            </div>
            <div class="caption">
              <h6>GINDIRI PLATEAU STATE </h6>
              <h2>WELCOME TO COLLEGE OF EDUCATION</h2>
              <p>On behalf of the Governing Council, Management, Staff and Students of this College I welcome you to the
                College of education Gindiri Webportal. As you navigate the entire mesh of information on this citadel
                of learning and fountain of knowledge, it is my fervent hope that you will gain a lot</p>
              <div class="main-button-red">
                <div class="scroll-to-section"><a href="#contact">Login</a></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ***** Main Banner Area End ***** -->

  <section class="services">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="owl-service-item owl-carousel">

            <div class="item">
              <div class="icon">
                <img src="assets/images/service-icon-01.png" alt="">
              </div>
              <div class="down-content">
                <h4>Student Portal. </h4>
                <p>Concern for the welfare and motivation of students is of prime importance to us.</p>
              </div>
            </div>

            <div class="item">
              <div class="icon">
                <img src="assets/images/service-icon-02.png" alt="">
              </div>
              <div class="down-content">
                <h4>Admissions</h4>
                <p>Smooth process of admission for qualified students into the College for quality learning. </p>
              </div>
            </div>

            <div class="item">
              <div class="icon">
                <img src="assets/images/service-icon-03.png" alt="">
              </div>
              <div class="down-content">
                <h4>Campus News and Events.
                </h4>
                <p>Stay up to date with our feeds and take advantage of the privilege information.
                </p>
              </div>
            </div>
            <!--             
            <div class="item">
              <div class="icon">
                <img src="assets/images/service-icon-02.png" alt="">
              </div>
              <div class="down-content">
                <h4>Online Meeting</h4>
                <p>Suspendisse tempor mauris a sem elementum bibendum. Praesent facilisis massa non vestibulum.</p>
              </div>
            </div>
            
            <div class="item">
              <div class="icon">
                <img src="assets/images/service-icon-03.png" alt="">
              </div>
              <div class="down-content">
                <h4>Best Networking</h4>
                <p>Suspendisse tempor mauris a sem elementum bibendum. Praesent facilisis massa non vestibulum.</p>
              </div>
            </div> -->

          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="upcoming-meetings">

    <div class="container-fluid news-section">

      <!-- News Feed Section -->
      <div class="row">

        <div style="padding-bottom: 15px;" class="col-md-12">
          <h2>NEWS | <a href="all-blogs.php" style="color: #a12c2f; "> <span class="h">All News</span></a></h2>
        </div>

        <?php
        $ViewQuery = "SELECT * FROM admin_panel ORDER BY id desc LIMIT 3";
        $Execute = mysqli_query($connection, $ViewQuery);

        while ($DataRows = mysqli_fetch_array($Execute)) {
          $PostId = $DataRows["id"];
          $DateTime = $DataRows["datetime"];
          $Title = $DataRows["title"];
          $Category = $DataRows["category"];
          $Admin = $DataRows["author"];
          $Image = $DataRows["image"];
          $Post = $DataRows["post"];
        ?>

          <div class="col-md-3 items">
  <div class="meeting-item" style=" height: 480px; display: flex; flex-direction: column;">
    <div class="thumb">
      <div class="price"></div>
      <a href="#"><img src="admin/Upload/<?php echo $Image; ?>" alt="<?php echo htmlentities($Title) ?>" style="width: 100%; height: 200px; object-fit: cover;"></a>
    </div>
    <div class="down-content" style="flex-grow: 1; display: flex; flex-direction: column;">
      <h4 style="text-transform: uppercase;"><?php echo htmlentities($Title); ?></h4>
      <p>
        <?php 
          if (strlen($Post) > 80) {
            $Post = substr($Post, 0, 75) . '...';
          }
          echo $Post; 
        ?> 
      </p>
      <a href="blog.php?id=<?php echo $PostId; ?>" class="read-more-link">Read More</a>

    </div>
  </div>
</div>



        <?php } ?>

        <!-- Provost's Message Section -->
        <div class="col-md-4 provost-message text-center">
          <img max-height="40px" src="assets/images/provostcoeg.jpg" alt="Provost, COEG">
          <h2>Welcome Message</h2>
          <p>Welcome to the College of education Gindiri, We are delighted to have you here as part of our community. Our goal is to
            provide a supportive and enriching environment where you can grow and excel. We look forward to seeing all
            that you will accomplish this semester and the sessions ahead. God bless you.</p>
        </div>

      </div>
    </div>
  </section>


  <section style="padding-top: 10px;" class="upcoming-meetings" id="meetings">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="section-heading">
            <h2>Explore our various schools
            </h2>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-6">
              <div class="meeting-item">
                <div class="thumb">
                  <div class="price">
                  </div>
                  <a href="#"><img src="assets/images/art.jpg" alt="New Lecturer Meeting"></a>
                </div>
                <div class="down-content">
                  <h4 style="text-transform: uppercase;">Arts and Social Science</h4>
                  <p>Excellent center of learning for Christian Religious Studies, Economics, Geography, History,
                    Political science, Theatre arts, and more.<br />
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="meeting-item">
                <div class="thumb">
                  <div class="price">
                  </div>
                  <a href="#"><img src="assets/images/education.jpg" alt="Online Teaching"></a>
                </div>
                <div class="down-content">

                  <h4 style="text-transform: uppercase;">School of Education</h4>
                  <p>Get enlightened with well trained staff of the School of Education departments to attain good
                    comprehension and competence. </p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="meeting-item">
                <div class="thumb">
                  <div class="price">
                  </div>
                  <a href="#"><img src="assets/images/language.jpg" alt="Higher Education"></a>
                </div>
                <div class="down-content">
                  <h4 style="text-transform: uppercase;">School of Languages</h4>
                  <p>All-round academic excellence through oral, written, auditory, and visual language proficiency for
                    proper communication. </p>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="meeting-item">
                <div class="thumb">
                  <div class="price">
                  </div>
                  <a href="meeting-details.html"><img src="assets/images/science.jpg" alt="Student Training"></a>
                </div>
                <div class="down-content">

                  <h4 style="text-transform: uppercase;">School of Sciences</h4>
                  <p>The field of science includes work in science content, science process, some social science, and
                    some teaching pedagogy. </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="apply-now" id="apply">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="item">
            <h3 style="font-size: 40px;">TEDFUND INTERVENTIONS </h3>
            <p>This are the various Tedfund special and Annual interventions to empower the college to perform better in
              growing the next generation of leaders </p>
          </div>
        </div>
      </div>
  </section>

  <section class="our-courses" id="courses">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="owl-courses-item owl-carousel">
            <div class="item">
              <img width="400px" height="250px" src="assets/images/2.jpg" alt="Course One">
              <div class="down-content">
                <h4>Academic Manuscript Development</h4>
              </div>
            </div>
            <div class="item">
              <img width="400px" height="250px" src="assets/images/1.jpg" alt="Course Two">
              <div class="down-content">
                <h4>Academic Research Journal</h4>
              </div>
            </div>
            <div class="item">
              <img width="400px" height="250px" src="assets/images/5.jpg" alt="">
              <div class="down-content">
                <h4>Entrepreneurship <br> ‎ </h4>
              </div>
            </div>
            <div class="item">
              <img width="400px" height="250px" src="assets/images/3.jpg" alt="">
              <div class="down-content">
                <h4>Academic Staff Training and Development</h4>
              </div>
            </div>
            <div class="item">
              <img width="400px" height="250px" src="assets/images/4.png" alt="">
              <div class="down-content">
                <h4>Conference Attendance <br> ‎ </h4>
              </div>
            </div>
            <div class="item">
              <img width="400px" height="250px" src="assets/images/5.jpg" alt="">
              <div class="down-content">
                <h4>Disaster Recovery <br> ‎ </h4>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="contact-us" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 align-self-center">
          <div class="row">
            <div class="col-lg-12">
              <form id="contact">
                <div class="row">
                  <div class="col-lg-12">
                    <h2>Let's get in touch</h2>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="name" type="text" id="name" placeholder="YOURNAME...*" required="">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="email" type="text" id="email" pattern="[^ @]*@[^ @]*" placeholder="YOUR EMAIL..."
                        required="">
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="subject" type="text" id="subject" placeholder="SUBJECT...*" required="">
                    </fieldset>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <textarea name="message" type="text" class="form-control" id="message"
                        placeholder="YOUR MESSAGE..." required=""></textarea>
                    </fieldset>
                  </div>
                  <div class="col-lg-12">
                    <fieldset>
                      <button class="button">SEND MESSAGE NOW</button>
                    </fieldset>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="right-info">
            <ul>
              <li>
                <h6>Phone Number</h6>
                <span>+2349091055292</span>
              </li>
              <li>
                <h6>Email Address</h6>
                <span>info@coeg.edu.ng</span>
              </li>
              <li>
                <h6>Street Address</h6>
                <span>Mangu, Plateau State, Nigeria. </span>
              </li>
              <li>
                <h6>Website URL</h6>
                <span>https://coeg.edu.ng</span>
              </li>
            </ul>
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
    // Show the modal when the page is fully loaded
    window.onload = function() {
        var myModal = new bootstrap.Modal(document.getElementById('notificationModal'));
        myModal.show();
    };
</script>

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
            scrollTop: reqSectionPos
          },
          800);
      } else {
        $('body, html').scrollTop(reqSectionPos);
      }

    };

    var checkSection = function checkSection() {
      $('.section').each(function() {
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

    $('.main-menu, .responsive-menu, .scroll-to-section').on('click', 'a', function(e) {
      e.preventDefault();
      showSection($(this).attr('href'), true);
    });

    $(window).scroll(function() {
      checkSection();
    });
  </script>
</body>

</body>

</html>