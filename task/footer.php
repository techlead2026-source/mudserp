<footer class="main-footer">
        <!--- <strong>Copyright © 2015-2017 <a href="#">Borg Suite</a>.</strong> All rights reserved. --->
<?php 
			$main_url=array('https://app.goodpickborg.com');
                        $visited_url=$_SERVER['HTTP_HOST'];
            if(in_array('https://'.$visited_url,$main_url))
            { ?>
                               <strong><?php echo copy_right($_SESSION['company_id']);?> <a href="#">Borg Suite</a>.</strong> All rights reserved.
            <?php }
            else{ ?>
<!--                 <span class="logo-mini">XYZ</span> -->
                <!-- logo for regular state and mobile devices -->
                <?php
                    $query="SELECT brand_name FROM partners WHERE url =  '". $visited_url ."' LIMIT 0 , 30";
                    $result = mysql_query($query, $db) or die (mysql_error($db));
                    $row= mysql_fetch_assoc($result);
                              
                ?>
               <!----<span class="logo-lg"><b><?php echo $row['brand_name']; ?></b></span>  --->
                        <strong><?php echo copy_right($_SESSION['company_id']);?> <a href="#"><?php echo $row['brand_name']; ?></a>.</strong> All rights reserved.
            <?php } ?>
      </footer>
</div><!-- ./wrapper -->
   <?php $page_url11 = "//".$_SERVER['HTTP_HOST']."/admin/"; ?>
    <link rel="stylesheet" href="<?php echo $page_url11; ?>css/summernote.css">
    <link rel="stylesheet" href="_all.css">
    <script src="<?php echo $page_url11; ?>js/summernote.min.js"></script>
    <script src="<?php echo $page_url11; ?>js/jquery.slimscroll.min.js"></script>
    <script src="<?php echo $page_url11; ?>bootstrap/js/bootstrap.min.js"></script>
    <script src="<?php echo $page_url11; ?>dist/js/app.min.js"></script>
    <!--<script src="<?php echo $page_url11; ?>js/moment.min.js"></script>-->
     <script src="icheck.min.js"></script>
   
	<script src="<?php echo $page_url11; ?>datepicker/jquery.plugin.js"></script>
    <script src="<?php echo $page_url11; ?>datepicker/jquery.datepick.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	
	<script type="text/javascript">
	$(document).ready(function() {
		$('.selects2').select2();
		
	});
	</script> 
   
    <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });

    $(document).ready(function() {

        $(".remove_task").click(function(){
              var sno = $(this).data("sno");
              var delurl = "<?php echo SITE_URL.'task/delete_task.php'?>";
              if(confirm('Are you sure to remove this record ?'))
              {
                  $.ajax({
                     url: delurl,
                     type: 'GET',
                     data: {sno: sno},
                     dataType: "json",
                     error: function() {
                        alert('Something is wrong');
                     },
                     success: function(data) {
                      if(data.type=='success'){
                          alert("Record removed successfully");
                          location.reload();
                      }else{
                          alert('Something is wrong');
                          return false;
                      }
                     }
                  });
              }
        });

    });
	
	
		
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
	
    </script>

</body>
</html>
