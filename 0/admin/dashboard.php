<?php
ob_start(); // Start output buffering
ini_set("display_errors", "1");
ini_set("display_startup_errors", "1");
error_reporting(E_ALL);
?>

<?php require_once("include/db.php"); ?>
<?php require_once("include/sessions.php"); ?>
<?php require_once("include/Funtions.php"); ?>
<?php confirm_login(); ?>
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
<!DOCTYPE html>
<html>
    <head>
        <title>Admin Dashboard</title>
        <link rel="stylesheet" href="css/bootstrap.css">
        <script src="js/jquery-3.6.0.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
  <link rel="icon" type="image/png" href="http://coeg.edu.ng/0/wp-content/uploads/2021/04/logo-2.png"/>

        <link rel="stylesheet" href="css/adminstyles.css">
    </head>
    <body>
       
    <div class="container-fluid">
    <div class="row">
    <?php include 'include/sidebar.php'; ?>

        <!--ending of sidebar-->  
        <div class="col-sm-10">
        <div> <?php echo Message(); echo SuccessMessage(); ?> </div>
        <br>
            <h1>Admin Dashboard</h1>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <tr>
                        <th>No</th>
                        <th>Post Title</th>
                        <th>Date & Time</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Banner</th>
                        <th>Action</th>
                        <th>Details</th>
                    </tr>
                    <?php
                    $ViewQuery = "SELECT * FROM admin_panel ORDER BY id desc;";
                    $Execute = mysqli_query($connection, $ViewQuery);
                    $SrNo = 0;
                    while($DataRows=mysqli_fetch_array($Execute)){
                        $Id = $DataRows["id"];
                        $DateTime = $DataRows["datetime"];
                        $Title = $DataRows["title"];
                        $Category = $DataRows["category"];
                        $Admin = $DataRows["author"];
                        $Image = $DataRows["image"];
                        $Post = $DataRows["post"];
                        $SrNo++;
                    ?>
                    <tr>
                        <td><?php echo $SrNo; ?></td>
                        <td style="color:#5e5eff"><?php
                        if(strlen($Title)>20){$Title=substr($Title,0,20.).'...';}echo $Title; ?></td>
                        <td><?php
                        if(strlen($DateTime)>11){$DateTime=substr($DateTime,0,11.).'...';}echo $DateTime; ?></td>
                        <td><?php echo $Admin ?></td>
                        <td><?php echo $Category ?></td>
                        <td><img src="Upload/<?php echo $Image ?>" width="170" height="50px"> </td>
                       
                        <td>
                            <a href="EditPost.php?Edit=<?php echo $Id?>" target= "_blank">
                            <span class="btn btn-warning">Edit</span>
                            </a>
                            <a href="DeletePost.php?Delete=<?php echo $Id?>">
                            <span class="btn btn-danger">Delete</span>
                            </a>
                        </td>
                        <td>
                            <a href="<?php echo $baseUrl ?>/blog.php?id=<?php echo $Id;?>" target= "_blank">
                                <span class="btn btn-primary">Live Preview</span>
                            </a>
                    </td>
                    </tr>
                    <?php }?>
                </table>
            </div>

        </div>
        </div>
    </div>
        <div style="height: 10px; background:#27aae1;"></div>
    </body>
</html> 