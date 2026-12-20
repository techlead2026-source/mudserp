<footer class="main-footer">
        <strong><?php echo copy_right($_SESSION['company_id']);?> <a ><?php echo $_SERVER['HTTP_HOST']; ?></a>.</strong> All rights reserved.
      </footer>

      <?php  $page_url_u = "//".$_SERVER['HTTP_HOST']."/admin/"; ?>
      <?php  $page_url_u1 = "//".$_SERVER['HTTP_HOST']."/support/customer/"; ?>
      <!-- Add the sidebar's background. This div must be placed
           immediately after the control sidebar -->
      <div style="position: fixed; height: auto;" class="control-sidebar-bg"></div>
    </div><!-- ./wrapper -->
  <!-- jQuery 2.1.4 -->
    <!--<script src="<?php echo $page_url_u1;?>plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
    <script src="<?php echo $page_url_u1;?>bootstrap/js/bootstrap.min.js"></script>
    <!-- Slimscroll -->
    <script src="<?php echo $page_url_u1;?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo $page_url_u1;?>plugins/fastclick/fastclick.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?php echo $page_url_u1;?>dist/js/app.min.js"></script>
    <!--<script src="dist/js/jquery.datetimepicker.full.min.js"></script>-->
    <script src="//cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/summernote/0.8.1/summernote.js"></script>
    <!-- AdminLTE for demo purposes -->
    <!--<script src="dist/js/demo.js"></script>-->
     <script src="<?php echo $page_url_u;?>datepicker/jquery.plugin.js"></script>
	<script src="<?php echo $page_url_u;?>datepicker/jquery.datepick.js"></script>
<!--     <script src="./../../admin/datepicker/jquery.plugin.js"></script>
	<script src="./../../admin/datepicker/jquery.datepick.js"></script>-->
    <!--<script src="slimscroll.min.js"></script>-->
    <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
    </script>
<!--    <script type="text/javascript">
    jQuery('#datetimepicker').datetimepicker();
    </script>
    <script type="text/javascript">
      $('select').select2();
      $(document).ready(function() {
        $(".js-example-basic-single").select2();
      });
    </script>-->
</body>
</html>
