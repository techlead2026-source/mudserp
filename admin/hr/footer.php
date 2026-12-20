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
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div style="position: fixed; height: auto;" class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
  
  <!-- jQuery 2.1.4 -->
    <!--<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!--<script src="js/dataTables.bootstrap.min.js"></script>-->
    <!-- Slimscroll -->
    <!--<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>-->
    <!-- FastClick -->
    <!--<script src="plugins/fastclick/fastclick.min.js"></script>-->
    <!-- AdminLTE App -->
	
    <script src="dist/js/app.min.js"></script>
     <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>
    <!-- Date Time JS -->
    <script src="../datepicker/jquery.plugin.js"></script>
    <script src="../datepicker/jquery.datepick.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- AdminLTE for demo purposes -->

<!--    <script src="../datepicker/jquery.plugin.js"></script>
    <script src="jquery.datetimepicker.full.min.js"></script>
    <script src="js/bootstrap-datepicker.min.js"></script>-->
    <!-- AdminLTE for demo purposes -->
    <!--<script src="dist/js/demo.js"></script>-->
    <!--<script src="slimscroll.min.js"></script>-->
    <!-- Selectize JS -->
    <!--<script src="plugins/selectize/selectize.js"></script>-->
    <script type="text/javascript" src="js/jquery-confirm.js"></script>
 <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/user"; ?>
<script src="<?php echo $page_url; ?>/selectize/selectize.js"></script>
	<!--<script src="plugins/ang/select/select2.full.min.js"></script>-->
	
	
	

    <script type="text/javascript">
		$(document).ready(function(){
		 
		  // Initialize select2
		$(".select2").select2();});
    </script>
    <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
    </script>

