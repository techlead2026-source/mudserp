                                      <?php 
                                      include_once('chklogin.php');
                                          if ($val==1)
                                          {
                                            $myqry = "select * from user where r_type='".$_COOKIE['user_id']."'";
                                          $rs = mysql_query($myqry,$db);
                                          $userid = '';
                                          while($row = mysql_fetch_array($rs))
                                          {
                                          $userid .= '<option>'.$row['userid'].'</option>';
                                          }
                                            
                                                      
                                                      $myqry ="select * from licence_info where partner_id='".$_SESSION['user_id']."'";
                                          $rs = mysql_query($myqry,$db);
                                          $company = '';
                                          while($row = mysql_fetch_array($rs))
                                          {
                                          $company .= '<option>'.$row['company'].'</option>';
                                          }
                                      //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
                                        //---------------------------------------------------------------// 
                                        /*-------------*/   include_once("head.php");		/*----------*/
                                        /*-------------*/   include_once("header.php"); 	/*----------*/
                                        /*-------------*/   include_once("sidebar.php"); 	/*----------*/
                                        //==============================================================// 
                                      ?>
<script>
    $(function() {
        $('#s_date').datepick({
            dateFormat: 'dd-mm-yyyy'
        });
        $('#e_date').datepick({
            dateFormat: 'dd-mm-yyyy'
        });
        $('#s_date').datepick();
        $('#e_date').datepick();
    });
</script>
                                        <?php

$qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."'";
$result1=  mysql_query($qrytrans);   

echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';       
$a = mysql_num_rows($result1);
$max= ceil($a/50);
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

$s=($p-1)*50;
$t=($r*50);
$s_date = date('Y-m-d', strtotime($_GET['s_date']));
if (isset($_GET['e_date'])) {
  $e_date = date('Y-m-d', strtotime($_GET['e_date']));
} else {
  $e_date = date('Y-m-d');
}
                                        if (isset($_GET['submit'])) {
                                            $aaa='';
                                            if($s_date){
                                                $aaa.="cre_date between '" . $s_date . "' and '" . $e_date . "'"; 
                                            }
                                            
                                          if ($_GET['keyword']!='') {
                                          $erer='';
                                          $key_data=$_GET['keyword'];
                                          if($key_data){
                                            // $erer .=" or extra_col1 like '%".$key_data."%'";
                                            // $erer .=" or extra_col2 like '%".$key_data."%'";
                                            // $erer .=" or extra_col3 like '%".$key_data."%'";
                                            // $erer .=" or extra_col4 like '%".$key_data."%'";
                                            // $erer .=" or extra_col5 like '%".$key_data."%'";
                                            // $erer .=" or extra_col6 like '%".$key_data."%'";
                                            // $erer .=" or extra_col7 like '%".$key_data."%'";
                                            // $erer .=" or extra_col8 like '%".$key_data."%'";
                                            // $erer .=" or extra_col9 like '%".$key_data."%'";
                                            // $erer .=" or extra_col10 like '%".$key_data."%'";
                                            // $erer .=" or extra_col11 like '%".$key_data."%'";
                                            // $erer .=" or extra_col12 like '%".$key_data."%'";
                                            // $erer .=" or extra_col13 like '%".$key_data."%'";
                                            // $erer .=" or extra_col14 like '%".$key_data."%'";
                                            // $erer .=" or extra_col15 like '%".$key_data."%'"; 
                                          }
                                          $aaa = "(lic_price like '%" . $_GET['keyword'] . "%' or lic_key like '%".$_GET['keyword']."%' or status like '%" . $_GET['keyword'] . "%' or product_type like '%" . $_GET['keyword'] . "%' or sno like '%" . mysql_real_escape_string($_GET['keyword'])."%' $erer)";
                                        }

                                        }

                                        else {
                                          $aaa = "partner_id='".$_COOKIE['user_id']."' and comp_type='user'";
                                        }

                          //select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and comp_type='user' order by expired_date desc limit $s,50
                                      $qrytrans= "select * from partner_license_info where $aaa order by expired_date desc limit $s,50";
                                    // echo  $qrytrans;
                                        // $qr="select * from partner_license_info";
                                        $rstrans1 = mysql_query($qrytrans, $db) or die(mysql_error($db));
                                       // $rowtrans = mysql_fetch_array($rstrans);
                                       // print_r($rowtrans);
                                      //  $total_records = mysql_num_rows($rstrans);
echo $total_records;
                                        ?> 
                                        
                                            <!-- Content Wrapper. Contains page content -->
                                            <div style="min-height: 903px;" class="content-wrapper">
                                              <section class="content-bar">
                                                <ol class="breadcrumb">
                                                  <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
                                                  <li class="active">Dashboard</li>
                                                </ol>
                                                
                                              </section>
                                              <section class="content-header">
                                                <h1>User License In-Trans</h1>
                                            
                                              </section>
                                              <!--BEGIN DASHBOARD ROW-->
                                                  <div class="container-fluid">
                                                      <div class="row centered-form">
                                                          <div class="row centered-form" style="background-color:#e1e8f0; margin-bottom:15px; min-height:50px;">
                                                        <h1 style="text-align:center; font-family:verdana; color:#2ECCFA;">"Hit the iron when it is hot"</h1>
                                                          </div>
                                                          <div class="row" style="margin-left: 15px;">
                                                                      <!-- new filter -->
                                                                      <div class="col-md-12">
                                                                        
                                                                      <?php 
                                                                      if(isset($_POST['search_field_update'])){
                                                                      if(!empty($_POST['menu'])){
                                                                      $menu = implode(",",$_POST['menu']);
                                                                      } else {
                                                                      $menu = "";
                                                                      }
                                                                      $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'in_trans'";
                                                                      $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
                                                                      if( mysqli_num_rows($searchList) > 0){
                                                                      $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'in_trans' AND company_id = '".$_SESSION['company_id']."'";
                                                                      $exe_tkt=$conn->query($qry_tkt);

                                                                      } else {
                                                                      $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','in_trans', '".$_SESSION['company_id']."')";
                                                                      $exe_tkt=$conn->query($qry_tkt);

                                                                      }

                                                                      ?>
                                                                      <script type="text/javascript">
                                                                      alert ("Search Fields Updated Successfully");
                                                                      window.location.assign('in_trans.php?p=1'); 
                                                                      </script>
                                                                      <?php
                                                                      }

                                                                      $searchFiels="";
                                                                      $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'in_trans'";
                                                                      $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));

                                                                      while($searchListR = mysqli_fetch_assoc($searchList)){
                                                                      $searchFiels = $searchListR['search_field'];
                                                                      }
                                                                      $searchFiels = explode(",",$searchFiels);?>
                                                                      <form method="get" action="in_trans.php?p=1" name="seach-box" id="search-box">
                                                                      <div class="col-md-2 no-padding-left">
                                                                      <div class="form-group">
                                                                      <input type="hidden" name="p" value="1">
                                                                      <input type="text" name="keyword" class="form-control" placeholder="Keywords">
                                                                      </div>
                                                                      </div>

                                                                      <?php if( in_array('1', $searchFiels)){ ?>
                                                                      <div class="col-md-2 no-padding-left">
                                                                      <div class="form-group">
                                                                      <input type="text" name="s_date" id="s_date" class="form-control" autocomplete="off" placeholder="Select Start Date" >

                                                                      </div>
                                                                      </div>
                                                                      <?php } ?>
                                                                      <?php if( in_array('2', $searchFiels)){ ?>
                                                                      <div class="col-md-2 no-padding-left">
                                                                      <div class="form-group">

                                                                      <input type="text" name="e_date" id="e_date" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date" >
                                                                      </div>
                                                                      </div>
                                                                      <?php } ?>


                                                                      <div class="col-md-1 no-padding-left">
                                                                      <div class="form-group">
                                                                      <select class="form-control select2" name="r_page">
                                                                      <option value="15"> 15 Records Per Page</option>
                                                                      <option value="30"> 30 Records Per Page</option>
                                                                      <option value="50"> 50 Records Per Page</option>
                                                                      </select>
                                                                      </div>
                                                                      </div>

                                                                      <div class="col-md-1 no-padding-left">
                                                                      <div class="form-group">
                                                                      <input type="submit" name="submit" value="Filter" class="btn blue">
                                                                      </form>
                                                                      <form method="post" action="" class="display-inline">
                                                                      <div class="search_icon">
                                                                      <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                                                                      <div class="search_icon_div" id="search_icon_div">
                                                                      <ul class="list-unstyled">

                                                                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> start Date</label></li>
                                                                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>                                                      
                                                                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                                                                      </ul>
                                                                      </div>
                                                                      </div>
                                                                      </form>
                                                                      </div>
                                                                      </div>
                                                                      
                                                                      </div>


                                                                      <!-- /new filter  -->
                                                          </div>


                                                          <div class="box box-info">
                                                  <div class="box-header ui-sortable-handle" style="cursor: move;">
                                                    <i class="fa fa-envelope"></i>

                                                    <h3 class="box-title">User License In-Trans</h3>
                                                  </div>  
                                                      <div class="box-body">
                                                          
                                                          
                                                            <?php
                                      $qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."'";
                                      $result1=  mysql_query($qrytrans);   

                                      echo '<div class="col-md-12" style="overflow-x:scroll; padding:0px;">';       
                                      $a = mysql_num_rows($result1);
                                      $max= ceil($a/50);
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

                                      $s=($p-1)*50;
                                      $t=($r*50);
                                      $qrytrans="select * from partner_license_info where partner_id='".$_COOKIE['user_id']."' and comp_type='user' order by expired_date desc limit $s,50";
                                      if($rstrans1!=''){
                                        $rstrans=$rstrans1;
                                      }  else{  
                                      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                                    } 
                                            echo "<table id='lic_info' style='border:1px solid lightgrey; margin:0 0 15px; width:100%; text-align:center;'>"
                                            . "<tr style='color:white; background-color:#007ca6; height:30px;'>";
                                          
                                            echo "<th style='text-align:center'>Sno</th>"
                                                    . "<th style='text-align:left;'>License Price</th>"
                                          . "<th style='text-align:center'>License Key</th>"
                                          . "<th style='text-align:center'>License Credited Date</th>"
                                          . "<th style='text-align:center'>Expired Date</th>"   
                                          . "<th style='text-align:center'>License Status</th>"
                                                    . "<th style='text-align:center'>Product Type</th>" 
                                                        . "<th style='text-align:center'>Expiry Status</th>" 
                                                    . "</tr>";
                                      $i=1;
                                      $o=0;
                                            while ($rowtrans = mysql_fetch_array($rstrans))
                                      {
                                          echo "<tr";
                                            if ($o==0)
                                          {
                                              echo' style="background-color:#cfeafc; "';
                                          
                                              $o=1;
                                          }
                                          else{
                                              $o=0;
                                          }
                                          $e_date = date('Y-m-d',strtotime($rowtrans['expired_date']));
                                          $dat  =date('Y-m-d');
                                          //echo "><td><input type='checkbox' name='check_list[]' value=".$rowtrans['sno']." style='height:13px;'></td>";
                                          echo">"
                                          . "<td>".$i."</td>"
                                                  . "<td>".$rowtrans['lic_price']."</td>"            
                                                  . "<td>".$rowtrans['lic_key']."</td>"
                                                  . "<td>".$rowtrans['cre_date']."</td>"
                                                  . "<td>".$rowtrans['expired_date']."</td>"
                                                
                                                  . "<td>".$rowtrans['status']."</td>"
                                                  ;
                                        // echo "<td>".$rowtrans['comp_type']."</td>";
                                      echo "<td>".$rowtrans['product_type']."</td>". "<td>";
                                      //    echo $e_date;
                                          if($e_date>=$dat)
                                          {
                                            echo "Live";  
                                          }
                                          else{
                                              echo "Expired";
                                          }
                                              //$rowtrans['status'];
                                      //            echo "</td><td>".$rowtrans['cre_date']."</td>";
                                        echo "</tr>";
                                          $i++;
                                      }
                                      echo '</table></div>';

                                      ?><div class="clearfix"></div>
                                      <center> <?php
                                          $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
                                      $pag='p='.$_REQUEST['p'];
                                      $lop=$_REQUEST['p']-1;
                                      $pop=$_REQUEST['p']+1;
                                      $amla='p='.$lop;
                                      $amlp='p='.$pop;
                                      $frt ='p=1';
                                      $lst='p='.$max;
                                      echo "<a href='".str_replace($pag, $frt, $change)."'>First</a> | ";
                                      //if ($_REQUEST['p']>1)
                                      //{ 
                                      echo "<a href='".str_replace($pag, $amla, $change)."'>Previous</a> | "; 
                                      //}
                                      for($i=1; $i<=$max; $i++)
                                      { 
                                        if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
                                          {
                                        $pag='p='.$_REQUEST['p'];
                                          $aml='p='.$i;
                                          echo " <a href='".str_replace($pag, $aml, $change)."'>";
                                        
                                          echo $i;
                                          
                                          echo "</a> |";
                                        }}

                                      //if ($_REQUEST['p']<$max)
                                      //{ 
                                      echo "<a href='".str_replace($pag, $amlp, $change)."'>Next</a> | <a href='".str_replace($pag, $lst, $change)."'>Last</a>"; 
                                      //}
                                      ?></center>


                                                      </div>
                                                      
                                                </div>		 
                                                </div>
                                          </div>
                                      </div>

                                        <?php include_once("footer.php");
                                        
                                        }

                                      ?> 
                                            <link rel="stylesheet" href="select2.css">

                                            <script src="select2.js"></script>
                                            <script type='text/javascript'> 
                                      (function(){  $("#comp_list").select2({ maximumSelectionSize: 1 }); })();  
                                      </script> <script type="text/javascript">
                                      $(document).ready(function(){		

                                      //================== Select All =================
                                          $('#setall').click(function() {
                                                  var checkedStatus = this.checked;
                                                  $('#lic_info tr').find('td input[name="check_list[]"]').each(function() {
                                                          $(this).prop('checked', checkedStatus);
                                                  });
                                          });

                                      });
                                      </script>
                                        </script>
                                
                                <script> function searchDiv(){
                                    var x = document.getElementById("search_icon_div");
                                    if (x.style.display === "block") {
                                      $("#search_icon_div").slideUp("slow");
                                    } else {
                                      $("#search_icon_div").slideDown("slow");
                                    }
                                  }
                                
                                  </script>