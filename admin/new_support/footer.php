<footer class="main-footer">
         <!--- <strong>Copyright © 2015-2017 <a href="#">Borg Suite</a>.</strong> All rights reserved. --->
<?php 
			$main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
            if(in_array('https://'.$visited_url,$main_url))
            { ?>
                               <strong><?php echo copy_right($_SESSION['company_id']);?> <a href="#">Borg Suite</a>.<a href = "https://borgerp.com/">www.borgerp.com</a></strong> 
            <?php }
            else{ ?>
<!--                 <span class="logo-mini">XYZ</span> -->
                <!-- logo for regular state and mobile devices -->
                <?php
                                // $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                                // $result = mysqli_query($db, $query) or die (mysqli_error($db));
                                // $row= mysqli_fetch_assoc($result);
								
$url = "www.borgerp.com";
$brand_url = "https://borgerp.com/";
$brand_name = "";

$partner_id = mysqli_real_escape_string($db, $_SESSION['r_type']);

$query = "
    SELECT brand_name, url
    FROM partners
    WHERE partner_id = '$partner_id' AND white_label = 'Yes'
    ORDER BY sno DESC
    LIMIT 1
";

$result = mysqli_query($db, $query) or die(mysqli_error($db));
if ($row = mysqli_fetch_assoc($result)) {

    if (!empty(trim($row['brand_name']))) {
        $brand_name = $row['brand_name'];
    }

    if (!empty(trim($row['url']))) {
        $url = trim($row['url']);
    }
}


if (!preg_match('#^https?://#', $url)) {
    $brand_url = 'https://' . $url;
} else {
    $brand_url = $url;
}
?>
               <!----<span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>  --->
                        <strong>
    <?php echo copy_right($_SESSION['company_id']); ?>
    <a href="#"><?php echo ucwords(strtolower($brand_name)); ?></a>.
    <a href="<?php echo $brand_url; ?>" target="_blank">
        <?php echo $url; ?>
    </a>
</strong>
            <?php } ?>
      </footer>
</div><!-- ./wrapper -->
  <!-- jQuery 2.1.4 -->
   <?php $page_url11 = "//".$_SERVER['HTTP_HOST']."/admin/"; ?>
    <!--<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
     <link rel="stylesheet" href="<?php echo $page_url11; ?>css/summernote.css">
    <script src="<?php echo $page_url11; ?>js/summernote.min.js"></script>
    <script src="<?php echo $page_url11; ?>js/jquery.slimscroll.min.js"></script>
    <script src="<?php echo $page_url11; ?>bootstrap/js/bootstrap.min.js"></script>
    <!-- Slimscroll -->
    <!--<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>-->
    <!-- FastClick -->
    <!--<script src="plugins/fastclick/fastclick.min.js"></script>-->
    <!-- AdminLTE App -->
    <script src="<?php echo $page_url11; ?>dist/js/app.min.js"></script>
     <script src="<?php echo $page_url11; ?>js/moment.min.js"></script>
    <!--<script src="http://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>-->
    <!--<script src="build/table-edits.min.js"></script>-->
	
    <!-- AdminLTE for demo purposes 
    <script src="dist/js/demo.js"></script>-->
	<script src="<?php echo $page_url11; ?>datepicker/jquery.plugin.js"></script>
    <script src="<?php echo $page_url11; ?>datepicker/jquery.datepick.js"></script>
   
   <!-- ===== Select2 Function ======-->
		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- ===== Select2 Function ====== -->
   
   <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
	
    </script>
	
	<script>
 $(document).ready(function(){
	$('select').select2(); 
 });
 
 
 $(document).ready(function() {
    var pageIdentifier = window.location.pathname;  
    if (sessionStorage.getItem('sectionVisible_' + pageIdentifier) === 'true') {
        $('#hideshow').show(); 
    } else {
        $('#hideshow').hide();  
    }
    $('#open_srch').click(function() {
        $('#hideshow').slideToggle();  
        if ($('#hideshow').is(':visible')) {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'true');  
        } else {
            sessionStorage.setItem('sectionVisible_' + pageIdentifier, 'false');  
        }
    });
});
</script>

<!-- === SummerNOte === --->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

	<script type="text/javascript">
  $(document).ready(function() {
      $('#summernote').summernote({
          height: 200
      });
  });
</script>
<script>

 document.addEventListener("DOMContentLoaded", function() {
    const currentUrl = window.location.href;
    const ref = document.referrer;

    if (ref && ref !== currentUrl) {
        localStorage.setItem("leadChatReferrer", ref);
    }
});

function closeref() {
    const referrer = localStorage.getItem("leadChatReferrer");
    if (referrer) {
        localStorage.removeItem("leadChatReferrer");
        window.location.href = referrer;
    } else {
        window.location.href = 'index.php?p=1';
    }
}


function closePage(){
			window.close(); 
		}
		
	function goback(){
		window.history.back(); 
	}
		
	
let openedTabs = {};  	
function openInNewTab(url) {
    var height = window.innerHeight;
    var width;

    // Set width based on screen size
    if (window.innerWidth < 1024) {
        width = 840; // Tablet landscape
    } else if (window.innerWidth < 1280) {
        width = 1080; // Small laptop
    } else if (window.innerWidth < 1440) {
        width = 1150; // Medium laptop
    } else if (window.innerWidth < 1680) {
        width = 1320; // Large laptop
    } else if (window.innerWidth < 1920) {
        width = 1400; // Small desktop
    } else if (window.innerWidth < 2560) {
        width = 1600; // Large desktop
    } else {
        width = 1800; // Ultra-wide desktop
    }

    if (openedTabs[url] && !openedTabs[url].closed) {
        openedTabs[url].focus(); 
    } else {
        openedTabs[url] = window.open(url, '_blank', 'width=' + width + ',height=' + height + ',left=0,top=0');
    }
}
</script>



</body>
</html>
