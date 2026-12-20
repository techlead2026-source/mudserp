<footer class="main-footer">
        <strong>Copyright © 2015-2017 <a href="http://goodpicktech.com" target="_blank">Goodpick Technologies Pvt Ltd</a>.</strong> All rights reserved.
      </footer>


    </div> 
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
     <?php $page_url1 = "https://".$_SERVER['HTTP_HOST']."/"; ?>
    <!--./wrapper--> 
  <!-- jQuery 2.1.4 -->
    <!--<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
    <script src="<?php echo $page_url; ?>/bootstrap/js/bootstrap.min.js"></script>
    <!-- Slimscroll -->
    <!--<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>-->
    <!-- FastClick -->
    <!--<script src="plugins/fastclick/fastclick.min.js"></script>-->
    <!-- AdminLTE App -->
    <script src="<?php echo $page_url; ?>/dist/js/app.min.js"></script>
    <!--<script src="dist/js/jquery.datetimepicker.full.min.js"></script>-->
    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>
    <!--<script src="build/table-edits.min.js"></script>-->
    <script src="<?php echo $page_url; ?>/datepicker/jquery.plugin.js"></script>
    <script src="<?php echo $page_url; ?>/datepicker/jquery.datepick.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo $page_url; ?>/dist/js/demo.js"></script>

    <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
    </script>
<!--    <script type="text/javascript">
    jQuery('#datetimepicker').datetimepicker();
    </script>-->
 
<link rel="stylesheet" type="text/css" href="<?php echo $page_url1; ?>superadmin/css/bootstrap-datetimepicker.css"> 
<script type="text/javascript" src="<?php echo $page_url1; ?>superadmin/js/moment.js"></script>
<script type="text/javascript" src="<?php echo $page_url1; ?>superadmin/js/bootstrap-datetimepicker.js"></script> 
<script type="text/javascript">
        $(function () {
            $('#datetimepicker8').datetimepicker({
                    pickTime: false
                });
            });
        $(function () {
            $('#datetimepicker9').datetimepicker({
                    pickTime: false
                });
            });
 </script>

<!--<div id="footer" style="margin:0px 0px 0px; height:40px; background-color:#007ca6;">
  <div style="padding: 1px 20px;">
    <p style="margin-top:15px; color:white; font-size:13px;">© Copyright 2015-<?php echo $_SERVER['HTTP_HOST']; ?>.All Rights Reserved. </p>
	
  </div>
</div>
  </div>-->