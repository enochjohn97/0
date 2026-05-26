<?php
// Get the protocol (HTTP or HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Get the host name and port
$host = $_SERVER['HTTP_HOST'];

// Get the folder path where the script is located
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// Combine to get the base URL
$baseUrl = $protocol . $host . $basePath;
$baseUrl = str_replace('/admin', '', $baseUrl);
?>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<div class="col-sm-2">
    <br>
    <ul id="side_Menue" class="nav nav-pills nav-stacked">
        <li class="active"><a href="dashboard.php"> <i class="fas fa-th"></i> Dashboard</a></li>
        <li><a href="AddNewPost.php"><i class="fas fa-list-alt"></i> &nbsp;Add New Post</a></li>
        <!-- <li><a href="categories.php"><i class="fas fa-tags"></i> &nbsp;Student Dues</a></li> -->
        <li><a href="admins.php"><i class="fas fa-user"></i> &nbsp;Manage Admins</a></li>
        <!-- <li><a href="comments.php"><i class="fas fa-comments"></i> &nbsp;Messages -->
        <?php
            /*
            $QueryTotal="SELECT COUNT(*) FROM test WHERE status ='OFF'";
            $ExecuteTotal = mysqli_query($connection, $QueryTotal);
            $RowsTotal = mysqli_fetch_array($ExecuteTotal);
            $Total = array_shift($RowsTotal);
            if($Total > 0){
        ?>  
        <div class="label pull-right label-warning">   
            <?php echo $Total; ?>
        </div> 
        <?php } */ ?>
        <!-- </a> -->
        </li>
        <li><a href="<?php echo $baseUrl ?>/all-blogs.php"><i class="fas fa-chart-bar"></i> &nbsp;Live Blog</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> &nbsp;Logout</a></li>
    </ul>
</div>
