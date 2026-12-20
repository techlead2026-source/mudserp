<?php 
include_once('chklogin.php');
if ($val==1)
    {
    visited($_SERVER['REMOTE_ADDR'], 'Visited Support/Service Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
    $tday=date("Y-m-d");
    $yday=date("Y-m-d",strtotime("-1 days"));
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    
    
    //-------------------------------------------------------// 
    $qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
    $rscat = $conn->query($qrycat);
    $cat='<option value="" > Select any category</option>';
     while ($rowcat = $rscat->fetch_assoc())
    {
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
    }
    //===========================Close===============================// 
    
    //-------------------------------------------------------//
    //************** Service Category List ******************//  
    //-------------------------------------------------------// 
    
    //===========================Close===============================// 
    $menu_active="services";
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar.php");   /*----------*/
    //============================Close===============================// 
 ?>

<?php

if (isset($_GET['search'])) {
  $agg="where (service like '%".$_GET['keyword']."%' or feature like '%". $_GET['keyword']."%' or category like '%".$_GET['keyword']."%' or remark like '%".$_GET['keyword']."%') and company='".$_SESSION['company']."'";
} else{
  $agg = "where company='".$_SESSION['company']."'";
}

?>

<!----------------------- Start : Your page Content ----------------------->
<!----- Pagination ---->

<section class="content-header col-md-12">
<div class="row">
<?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from services $agg";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
        if (isset($_GET['p']))
        { 
            if ($_GET['p']<1)
                { $p=1; }
                else{
            $p= $_REQUEST['p']; }}
        else
        { $p=1; }

        if ($p>=$max)
        { if ($p==1)
                { $q=$r=1; }
                
            else
                { $q= $p-1;
                $r= $p;
            }
        }
        elseif ($p=="1") 
            { $q= $p;
                $r= $p;
            } 
        else 
        { $q= $p-1;
            $r= $p;
        }

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

        <div class="col-md-12 pagination_new">
          <div class="col-md-5 ">
            <div class="col-md-3">
              <a href="<?=str_replace($pag, $frt, $change)?>"><i class="fa fa-fast-backward" aria-hidden="true"></i></a> &nbsp;&nbsp;&nbsp;&nbsp;
              <?php if($_REQUEST['p'] > 1){ ?>
              <a href="<?=str_replace($pag, $amla, $change);?>"><i class="fa fa-step-backward" aria-hidden="true"></i></a>
              <?php } ?>                 
            </div>
            <div class="col-md-6 text-center">
              Page <?=$_REQUEST['p'];?> of <?=$max;?> (Total Contacts: <?=$a;?>)
            </div>
            <div class="col-md-3 text-right">
                <?php if ($_REQUEST['p']<$max) {  ?>
                    <a href="<?=str_replace($pag, $amlp, $change);?>"><i class="fa fa-step-forward" aria-hidden="true"></i></a>
                <?php } ?>
                &nbsp;&nbsp;&nbsp;&nbsp;
                <a href="<?=str_replace($pag, $lst, $change);?>"><i class="fa fa-fast-forward" aria-hidden="true"></i></a>
            </div>
          </div>
          <div class="col-md-7 text-right">
          <button onclick="displaySubMenu()" class="btn btn-primary btn-sm pull-right actn_btn"><i class="fa fa-plus"></i> Action</button>
          <ul class="list-unstyled actn_btn_menu" id="actn_btn_menu">
          <li><a data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i> Add New Service</a>
              <!-- Modal -->
              <div class="modal fade text-left" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="box box-primary">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                      <h4 class="modal-title" id="myModalLabel">Add New Service</h4>
                    </div>
                    <div class="modal-body mart15">
                      <form class="form-horizontal" id="serviceRes" action="services.php?p=1" method="post"><!----------- Form Starts here ----------------->
                        <div class="box-body form">
                        <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Category</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <select name="category" id="category" class="form-control input-circle-right" placeholder="Service Name" >
                                  <?php echo $cat; ?> <!----------------Service List--------------------->
                                </select>
                                    <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_category"></span><!---Alredy exists  ! -->
                                    <label class="control-label text-center" style=" position:absolute;margin-left:-26px;margin-top:-3px;">
                                            <span data-original-title="Add New Category" title="" data-toggle="tooltip" data-placement="top">
                                              <a href="" id="" class="new-cat yellow-cat" data-toggle="modal" data-target="#deModal"><i class="fa fa-plus"></i></a>
                                            </span>
                                </label>
                              </div>
                            </div>
                            </div>
            
                            <div class="form-group add-new">
                            <label class="col-md-4 control-lable text-left">Add New Category</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input name="n_cat" id="n_cat" class="form-control input-circle-right" placeholder="New Category Name" type="text" >
                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_new_category"></span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
              
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Service Name</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <input class="form-control input-circle-right"  name="service" id="service" placeholder="Enter Service Name.." type="text" >
                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_service"></span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
              
                          <div class="form-group">
                            <label class="col-md-4 control-lable text-left">Remark</label>
                            <div class="col-md-8">
                              <div class="input-group padr20">
                                <span class="input-group-addon input-circle-left">
                                  <i class="fa fa-building"></i>
                                </span>
                                <textarea class="form-control input-circle-right" name="remark" id="remark" placeholder="Remark" type="text" ></textarea>
                                <span style="display:none;font-weight:bold;color:red; position:absolute;color: white;border-radius:13px;position: absolute;padding:4px;font-size: 11px;background-color:grey;z-index: 17;  right: 27px; top: 5px;" id="span_remark">asdadasd</span><!---Alredy exists  ! -->
                              </div>
                            </div>
                          </div>
            
                          
                           <div class="form-group mart30">
                            <div class="form-action">
                              <div class="col-md-offset-2 col-md-9">
                                
                                <input type="button" class="btn btn-circle blue " value="Added" onclick="formValidJson();" />
                                <input type="reset" id="reset" class="btn btn-circle default">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>       <!----------- Form Ends here ----------------->
                    </div>
                  </div>
                </div>
              </div>
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            <li><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                <form action="download_ser.php" method="get">
                    <input type="hidden" name="userid" value="<?=$_GET['userid'];?>">
                    <input type="hidden" name="mobile" value="<?=$_GET['mobile'];?>">
                    <!-- <button type="submit" class="btn_download"  value="Export Customer Details"><i class="fa fa-download"></i> Export Customer Details</button> -->

                    <a href="download_ser.php" class="btn_download"  value="Export Customer Details"><i class="fa fa-download"></i>Download Services</a>
                </form>
            </li>
          </ul>
          </div>
        </div>
        <!--- Pagination #END --->
        
        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="services.php?p=1" name="seach-box" id="search-box">
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                    <input type="hidden" name="p" value="1">
                   <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option <?php if($_GET['r_page'] == "15"){ echo "selected"; } ?> value="15"> 15 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "30"){ echo "selected"; } ?> value="30"> 30 Records Per Page</option>
                    <option <?php if($_GET['r_page'] == "50"){ echo "selected"; } ?> value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                
                </div>
              </div>

          </section>
        </div>
        
        
        </div>
        </section>
      <!-- Content Wrapper. Contains page content -->
      
        
        

        <!--BEGINS SERVICES LISTS-->
        <section class="ser-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <!---<div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Services Lists
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                -->
                <div class="box box-primary">
                  <div class="box-header">
                    <div class="caption pull-left">
                      <h4 class="box-title">Services Lists </h4>
                    </div>
                    
                  </div>
                    <div class="box-body">
                    <div class="table-scrollable">
                      <table class="table  table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Service ID</th>
                            <th>Service Name</th>
                            <th>Service Category</th>
                            <th>Remark</th>
                            <!-- <th>Action</th> -->
                          <!---  <th>Delete</th>  -->
                          </tr>
                        </thead>
            
                        <tbody class="bg-same">
            
                          <?php
            
              
              $qrytrans="select * from services $agg order by sno limit $s,$r_page";
              $rstrans=  $conn->query($qrytrans); 
              
              
                 
              $i=1; /// intializing for row generation
              $o=0;
                  
                    
                   while ($rowtrans = $rstrans->fetch_assoc())
              {
                $j=(($_REQUEST['p']-1)*$r_page)+$i;
                echo '<tr id="row'.$j.'">';   //---Row Started 
                echo '<td>'.$j.'</td>';    //--- serial Number
                echo '<td id="ser_id'.$j.'">'.$rowtrans['sno'].'</td>';      //--- service unique sno
                echo '<td class="wd200" id="service'.$j.'">'.$rowtrans['service'].'</td>';  //--- service name
                echo '<td><input class="wd200" type="text" readonly="readonly"  name="category'.$j.'" id="category'.$j.'" value ="'.$rowtrans['category'].'"></td>';             //--- service catagory name 
                echo '<td><input class="wd150" type="text" readonly="readonly"  name="remark'.$j.'" id="remark'.$j.'" value ="'.$rowtrans['remark'].'"></td>'; //--remark
                ?>

<!-- <td class="text-center">
      <span onclick="displaySubMenu1('<?=$rowtrans['sno'];?>')" class="tbl_actn_btn"><i class="fa fa-ellipsis-v"></i></span>
      <ul class="list-unstyled tbl_actn_btn_menu" id="tbl_actn_btn_menu<?=$rowtrans['sno'];?>">
        <li>
          <li><a href="nwbtn<?=$j;?>" onclick="editable(<?=$j;?>,'nwbtn<?=$j;?>')"  type="button" value="Edit Services" class="btn_download" title="Edit"><i class="fa fa-pencil"> </i> Edit Services</li></a>
        </li>
        <li>
          <button id="delbtn<?=$j;?>" onclick="delbtn(<?=$j;?>,'delbtn<?=$j;?>')"  type="button" class="btn_download" title="Delete"><i class="fa fa-trash"></i> Delete Services</button>
          <button id="cancel<?=$j;?>" onclick="rowCancel(<?=$j;?>, 'nwbtn<?=$j;?>')" type="button" class="hide-btn btn_download"><i class="fa fa-close"></i></button>
        </li>
      </ul>
</td> -->
                <?php 
                
               
                echo '</tr>';
                $i++;
              }
            ?>
                        </tbody>
                      </table>
                    </div>
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
        <!--ENDS SERVICES LISTS-->
      </div>
      
<!----------------------- End : Your page Content ----------------------->
<script src="js/servicesScript.js"></script>  <!------------Customers Page Script ------------>
    <?php include_once("footer.php");
  }

 ?>
 <script type="text/javascript">
 $(document).ready(function(){      //------- To show New Catgory Box 
    $(".new-cat").click(function(){
        $(".add-new").show();
    
    });
  
  
  
  $('#n_cat').keyup( function() {   //------- To reset Cataegory List on choosing new category
    $("select#category > option:first").prop( 'selected', 'selected' );
    

  });
  
  $("#category").on('change',function(){//------- To hide New Catgory Box after selecting category
        category_value = $(this).val();
    if(category_value != ""){
      $('#n_cat').val("");
      $(".add-new").hide();
    }
    });
  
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