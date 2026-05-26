<?php require_once("./admin/include/db.php"); ?>

<?php require_once("./admin/include/sessions.php"); ?>

<?php require_once("./admin/include/Funtions.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="Template Mo">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

  <title>Education - List of Meetings</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png"/>


  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-edu-meeting.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/lightbox.css">

  <style>
    .meeting-item {
      min-height: 450px;
      /* Adjust as needed */
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    .img {
      max-height: 220px;
      /* Adjust as needed */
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
</head>

<body>


  <!-- Sub Header -->
  <?php include './admin/include/header.php'; ?>

  <!-- ***** Header Area End ***** -->

  <section class="heading-page header-text" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h6>Quick Reads</h6>
          <h2>All Blogs</h2>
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
              <div class="filters">
                <ul>
                  <li data-filter="*" class="active">Blog Posts</li>
                </ul>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="row grid">

                <div class="row">
                  <?php
                  $ViewQuery = "SELECT * FROM admin_panel ORDER BY id desc LIMIT 100";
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
                    <div class="col-lg-4 templatemo-item-col all soon">
                      <div class="meeting-item h-100 d-flex flex-column">
                        <div class="thumb">
                          <a href="blog.php?id=<?php echo $PostId; ?>">
                            <img class="img" src="admin/Upload/<?php echo $Image; ?>" alt="" class="img-fluid">
                          </a>
                        </div>
                        <div class="down-content flex-grow-1 d-flex flex-column">
                          <a href="blog.php?id=<?php echo $PostId; ?>">
                            <h4><?php echo htmlentities($Title); ?></h4>
                          </a>
                          <p><?php if (strlen($Post) > 80) {
                                $Post = substr($Post, 0, 80) . '...';
                              }
                              echo $Post; ?></p>
                          <a href="blog.php?id=<?php echo $PostId; ?>" class="read-more-link">Read More</a>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>



              </div>
            </div>
            <!-- <div class="col-lg-12">
              <div class="pagination">
                <ul>
                  <li><a href="#">1</a></li>
                  <li class="active"><a href="#">2</a></li>
                  <li><a href="#">3</a></li>
                  <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                </ul>
              </div>
            </div> -->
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
  <script src="assets/js/isotope.js"></script>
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