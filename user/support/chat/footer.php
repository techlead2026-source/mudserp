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
  <!-- jQuery 2.1.4 -->
    <!--<script src="plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <!-- Bootstrap 3.3.5 -->
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <!-- Slimscroll -->
    <!--<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>-->
    <!-- FastClick -->
    <!--<script src="plugins/fastclick/fastclick.min.js"></script>-->
    <!-- AdminLTE App -->
    <script src="../dist/js/app.min.js"></script>
    <!--<script src="http://cdnjs.cloudflare.com/ajax/libs/moment.js/2.8.4/moment.min.js"></script>-->
    <!--<script src="build/table-edits.min.js"></script>-->
    <link rel="stylesheet" href="../../../admin/css/summernote.css">
    <script src="../../../admin/js/summernote.min.js"></script>
    <!-- AdminLTE for demo purposes 
    <script src="dist/js/demo.js"></script>-->
  <script src="../../datepicker/jquery.plugin.js"></script>
    <script src="../../datepicker/jquery.datepick.js"></script>
    <script type="text/javascript">
    $('ul.nav li.dropdown').hover(function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
    }, function() {
      $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
    });
  
    </script>

      <script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>


<script>
$(document).ready(function(){
 
  // Initialize select2
  $(".select2").select2();

  // Read selected option
  $('#but_read').click(function(){
    var username = $('.select2 option:selected').text();
    var userid = $('.select2').val();

    $('#result').html("id : " + userid + ", name : " + username);

  });
});
</script>
</body>
</html>
