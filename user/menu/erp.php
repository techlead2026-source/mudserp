  


<?php // include './../admin/menu/common_function.php';
   // print_r($_Se)
   $path_link = $_SERVER['DOCUMENT_ROOT'];
$path_link .= "/admin/menu/common_function.php";
//   echo $path_link;
include_once($path_link);
?>
<?php // echo $_SESSION['company_id']; echo $db; print_r($db); ?>
<body class="<?php echo theme_set($db,$_SESSION['company_id']); ?> sidebar-mini"> 

<!--<style>
#loader{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
       background:rgba(255,255,255,0.5);
    z-index:999999;
}
.loader-spinner{
    position:absolute;
    top:50%;
    left:50%;
    width:60px;
    height:60px;
    margin:-30px 0 0 -30px;
    border:6px solid #ddd;
    border-top:6px solid #007bff;
    border-radius:50%;
    animation:spin 1s linear infinite;
}

@keyframes spin{
    100%{transform:rotate(360deg);}
}
</style>
<div id="loader">
    <div class="loader-spinner"></div>
</div>-->
    <div class="wrapper">
        <?php $page_link1 = "//".$_SERVER['HTTP_HOST']."/"; ?>
<?php 
//echo $page_link."KKR#4";
$main_url=array('https://app.goodpickborg.com');
                       $visited_url=$_SERVER['HTTP_HOST'];
                       
                       $page_link ="//".$visited_url;?>
      <header class="main-header">
        <!-- Logo -->
        <a class="logo" href="<?php echo $page_link;?>/user/index.php">
          <!-- mini logo for sidebar mini 50x50 pixels -->
                   <?php 
			
//                      echo "KKR3";
            if(1==1)
            // if(in_array('https://'.$visited_url,$main_url))
            { ?>
                        <span class="logo-mini">MUDS</span>
                        <span class="logo-lg"><b>MUDS ERP</b></span>
            <?php }
            else{ ?>
<!--                 <span class="logo-mini">XYZ</span> -->
                <!-- logo for regular state and mobile devices -->
                <?php
                                $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                                $result = mysql_query($query, $db) or die (mysql_error($db));
                                $row= mysql_fetch_assoc($result);
                              
                ?>
                <span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>
            <?php } ?>
<!--          <span class="logo-mini">BORG</span>
           logo for regular state and mobile devices 
          <span class="logo-lg"><b>BORG SUITE </b></span>-->
        </a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
           <span class="sr-only">Toggle navigation</span>  
          <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span> 
          </a>   
          <div class="navbar-custom-menu pull-left">
            <ul class="nav navbar-nav">
                <?php
                $qrytransv_mu="select * from select_module where company_id='".$_SESSION['company_id']."'";
                $rstransv_mu = mysql_query($qrytransv_mu, $db) or die (mysql_error($db));
                $rowre_mu = mysql_fetch_assoc($rstransv_mu); 
                if($rowre_mu){
                      if($rowre_mu['rees'] =='Yes'){                                     
                         ?> <li><a href="<?php echo $page_link."/user/";?>research/index.php"><i class="fa fa-hand-o-up"></i> Research</a></li><?php 
                    } 

                    if($rowre_mu['ms'] =='Yes'){ 
                       ?> <li><a href="<?php echo $page_link."/user/";?>lead/index.php"><i class="fa fa-hand-o-up"></i> Marketing & Sales</a></li><?php 
                    } 
                    if($rowre_mu['af'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/user/";?>accounts/index.php"><i class="fa fa-pencil"></i> Accounts Book</a></li><?php  
                    } 
                    if($rowre_mu['sd'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/user/";?>support/index.php"><i class="fa fa-clipboard"></i> Service Desk</a></li><?php  
                    } 
                    if($rowre_mu['iss'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/user/";?>inventory/index.php"><i class="fa fa-file-text-o"></i> Inventory & SCM</a></li><?php  
                    } 
                    if($rowre_mu['hr'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/user/";?>hr/index.php"><i class="fa fa-user-plus"></i> Human Resource</a></li><?php  
                    } 
                    if($rowre_mu['task_s'] =='Yes'){ 
                       ?><li><a href="<?php echo $page_link."/task/";?>index.php"><i class="fa fa-tasks"></i> Task Force</a></li><?php  
                    } 

                    if($rowre_mu['re'] =='Yes'){                                
                       ?>
                       <li>
                        <a href="">
                       <form action="https://rosapp.mudserp.co.in/login1.php" method="GET">
                         <input type="hidden" name="company" value="<?php echo $_SESSION['company'] ?>">
                         <input type="hidden" name="user_sno" value="<?php echo $_SESSION['user_sno'] ?>">
                         <input type="hidden" name="user" value="<?php echo $_SESSION['user'] ?>">
                         <input type="hidden" name="user_name" value="<?php echo $_SESSION['user_name'] ?>">
                         <input type="hidden" name="ac_type" value="<?php echo $_SESSION['ac_type'] ?>">
                         <input type="hidden" name="product_type" value="<?php echo $_SESSION['product_type'] ?>">
                         <input type="hidden" name="level" value="<?php echo $_SESSION['level'] ?>">
                         <input type="hidden" name="r_type" value="<?php echo $_SESSION['r_type'] ?>">
                         <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id'] ?>">
                         <input type="hidden" name="id_lock" value="<?php echo $_SESSION['id_lock'] ?>">
                         <input type="hidden" name="company_id" value="<?php echo $_SESSION['company_id'] ?>">
                         <input type="hidden" name="user_session" value="<?php echo $_SESSION['user_session'] ?>">
                         <input type="hidden" name="tin_no" value="<?php echo $_SESSION['tin_no'] ?>">
                         <input type="hidden" name="phone_p" value="<?php echo $_SESSION['phone_p'] ?>">
                         <input type="hidden" name="email_p" value="<?php echo $_SESSION['email_p'] ?>">
                         <input type="hidden" name="follio_p" value="<?php echo $_SESSION['follio_p'] ?>">
                         <input type="hidden" name="company_p" value="<?php echo $_SESSION['company_p'] ?>">
                         <input type="hidden" name="research" value="<?php echo $_SESSION['research'] ?>">
                          <button class="btn btn-warning"><i class="fa fa-hand-o-up"></i>Research</button>         
                       </form>
                       </a>

                     </li>
                       <?php            
                    }
                    $before_dis_gst= $rowre_mu['gst_dis'] ; 
                }else{  $before_dis_gst='No';
                ?>
              <!-- Messages: style can be found in dropdown.less-->
             <li><a href="<?php echo $page_link."/user/";?>lead/index.php"><i class="fa fa-hand-o-up"></i> Marketing & Sales</a></li>
                <li><a href="<?php echo $page_link."/user/";?>accounts/index.php"><i class="fa fa-pencil"></i> Accounts Book</a></li>
                <li><a href="<?php echo $page_link."/user/";?>support/index.php"><i class="fa fa-clipboard"></i> Service Desk</a></li>
                <li><a href="<?php echo $page_link."/user/";?>inventory/index.php"><i class="fa fa-file-text-o"></i> Inventory & SCM</a></li>
                <li><a href="<?php echo $page_link."/user/";?>hr/index.php"><i class="fa fa-user-plus"></i> Human Resource</a></li>
                <li><a href="<?php echo $page_link."/task/";?>index.php"><i class="fa fa-tasks"></i> Task Force</a></li>
                <?php }?>
            </ul>
          </div>
          <div class="navbar-custom-menu pull-right">
            <ul class="nav navbar-nav">
            <li class="dropdown messages-menu">
        <a href="lead_whatsapp_chat.php?p=1">
          <i class="fa fa-bell"></i>

            <span class="fa-stack fa-1x">

           
            <span style=" position: relative;
            margin-top: -60%;" class="badge">
          <?php
              $result=mysql_query("SELECT count(*) as total from chat_bot where status = 0  ");
                                          $data=mysql_fetch_assoc($result);
        echo $data['total'];

         ?>

        </span>
          </span>
        </a>
      </li>
              
              <li class="dropdown messages-menu">
                <a href="<?php echo $page_link1;?>logout.php" > 
                  <i class="fa fa-lock"></i>
                    <span class="hidden-xs" style="color:white; font-weight:bold;">Log Out</span>
                </a>
                 
              
                   </li>
 
            </ul>
          </div>
        </nav>
      </header>
	  
	  
      	  <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
		
		<?php 
$qry_int = "select screenshot_interval from user_task where company_id='".$_SESSION['company_id']."'";
$rs_int = mysqli_query($conn,$qry_int);
$row_int = mysqli_fetch_assoc($rs_int);

$screenshot_interval = !empty($row_int['screenshot_interval']) 
    ? $row_int['screenshot_interval'] 
    : 3;
?>

<script>
// var isDownload = false;

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('btn_download');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('dow-btn');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('dld');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

// document.addEventListener('DOMContentLoaded', function() {

    // var btns = document.getElementsByClassName('export-btn');

    // for (var i = 0; i < btns.length; i++) {
        // btns[i].addEventListener('click', function() {
            // isDownload = true;
        // });
    // }

// });

</script>

<script>

// $(window).on('load', function () {
    // $('#loader').fadeOut();
// });

// $(window).on('beforeunload', function () {
    // if (!isDownload) {
        // $('#loader').show();
    // }
// });
</script>


<script>

function captureERPPage() {

    console.log("Screenshot Started : " + new Date());

    html2canvas(document.body, {
        scale: 0.7
    }).then(function(canvas) {

        let image = canvas.toDataURL("image/jpeg", 0.6);

       fetch(window.location.origin + "/user/save_screenshot.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                image: image,
                page: window.location.href
            })
        })
        .then(response => response.text())
        .then(data => {
            console.log("Screenshot Saved :", data);
        })
        .catch(error => {
            console.log("Fetch Error :", error);
        });

    })
    .catch(error => {
        console.log("Canvas Error :", error);
    });
}

var screenshotInterval = <?php echo $screenshot_interval; ?>;

var intervalMs = screenshotInterval * 60 * 1000;

setInterval(function () {
    captureERPPage();
}, intervalMs);

// setTimeout(function () {
    // captureERPPage();
// }, 5000);

</script>
        