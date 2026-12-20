<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {




  visited($_SERVER['REMOTE_ADDR'], 'Visited:Send email Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
  $temp_list = '';
  $comp_list = array('0', $_SESSION['company_id']);
  $comp_li = implode("','", $comp_list);


  if(!empty($_GET['template_name'])){


        $query1="update interakt_template set template_name='".mysql_real_escape_string($_GET['template_name'])."',"
                   . " lable_name='".mysql_real_escape_string($_GET['lable_name'])."' where id = ".$_GET['id']."";
                         $rs = mysql_query($query1, $db) or die (mysql_error($db));

                         header('Location: https://mudserp.co.in//admin/add_template_whatsaap.php?p=1');



                       }


  $id = $_GET['id'];

  // $sql = "Select * FROM interakt_template WHERE id= ".$id." ";
  // $rstran = mysql_query($sql, $db) or die(mysql_error($db));
  //                    while($rowre = mysql_fetch_assoc($rstransv)){
  //                     echo $rowre;
  //                    }



        $qrytransv="select * from interakt_template where id='".$_REQUEST['id']."'";
      $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
      $rowre = mysql_fetch_assoc($rstransv);

   


//   if(isset($_GET['delete']))
// {

//   $d = $_GET['template_name_delete'];

//   $sql = "DELETE FROM interakt_template WHERE id= ".$d." ";
//         $rstran = mysql_query($sql, $db) or die(mysql_error($db));

//   // die;
// }
  // if (isset($_GET['submit'])) {


    // die;


    // $lable_name = $_GET['lable_name'];
    // $template_name = $_GET['template_name'];
    // $status  = 0;



    // if (!empty($lable_name) && !empty($template_name)) {
    //   $query = "INSERT INTO interakt_template(lable_name,template_name,status)
    //             VALUES ('$lable_name','$template_name', $status)";
    //   $rstran = mysql_query($query, $db) or die(mysql_error($db));
    // }
  // }



  // $qrytransv="select * from sms_templates where comp_id in ('".$comp_li."')";
  //   $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
  //   while($rowre = mysql_fetch_assoc($rstransv))
  //    {
  //    $temp_list.= '<option value="'.$rowre['sno'].'">'.$rowre['temp_name'].'</option> '; //$rowre['temp_name']; 
  //    }  

  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <!----------------------- Start : Your page Content ----------------------->

  <!-- Content Wrapper. Contains page content -->
  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
        <!--- <li><a href="index.php">Marketing & Sales</a></li>  -->
        <li class="active">WhatsApp Messages</li>

      </ol>
    </section>
    <section class="content-header">
      <h1>WhatsApp Messages</h1>
    </section>

    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Compose Messages
                  </div>
                  <!--  <div class="pull-right" style="padding-right:35px";><p style="padding: 11px 0px 0px;"><strong>Available SMS Balance : <?php echo $sms_bal; ?></strong></p></div> -->
                </div>


                <div class="portlet-body form">
                  <!-- BEGIN FORM-->
                  <form action="edit_template_whatsaap.php?id=<?php $_GET['id'] ?>" class="horizontal-form" method="get">
                    <div class="form-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label">Enter Template Name</label>
                            <!-- <select name="temp_id" class="form-control no-border-radius">
                                        <option value="">Select Blank</option>
                                        <?php echo $temp_list; ?>
                                    </select> -->
                            <input type="text" name="template_name" value="<?php echo $rowre['template_name'] ?>" class="form-control no-border-radius">
                          </div>
                        </div>


                        <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label">Template Lable Name</label>
                            <!-- <select name="temp_id" class="form-control no-border-radius">
                                        <option value="">Select Blank</option>
                                        <?php echo $temp_list; ?>
                                    </select> -->
                            <input type="text" name="lable_name" class="form-control no-border-radius" value="<?php echo $rowre['lable_name'] ?>">

                            <input type="hidden" value="<?php echo $rowre['id'] ?>" name="id">
                          </div>
                        </div>

                      </div>




                      <div class="row">
                        <div class="form-actions right" style="text-align:right;">
                          <button type="submit" name="submit" class="btn blue no-border-radius"> Submit</button>
                          <button type="reset" class="btn default no-border-radius">Reset</button>
                        </div>
                      </div>
                    </div>
                  </form>
                  <!-- END FORM-->
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Important Note about page -->
      <!--   <div class="row">
          <div class="col-md-12">
            <div class="box box-default no-border-radius">
              <div style="cursor: move;" class="box-header ui-sortable-handle">
                <h3 class="box-title">Template List</h3>
              </div>
              <div class="box-body">


                 

                <div class="table-scrollable">
                  <table class="table table-bordered ">
                    <tbody>
                      <tr>
                        <th>sno</th>
                        <th>Lable Name</th>
                        <th>Template Name</th>
                        <th>Action</th>
                      </tr>


                        <?php

                  $qrytransv = "select * from interakt_template ";
                  $rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));

                  $i = 1;
                  while ($rowre = mysql_fetch_assoc($rstransv)) {

                    // print_r($rowre['template_name']);

                  ?>






                      <tr id="row1">
                       <td><?php echo $i; ?></td>
                      <td><?php echo $rowre['lable_name']; ?></td>
                      <td><?php echo $rowre['template_name']; ?></td>
                      <td>

                        <form action="add_template_whatsaap.php?p=1" method="get">
                          <input type="hidden" name="template_name_delete" value="<?php echo $rowre['id']; ?>">
                        <button name="delete">   <i style="color: red;" class="fa fa-trash"></i></button>

                          <button name="delete" >   <i style="color: blue;" class="fa fa-edit"></i>

                            
                          </button>

                         </form>



                      </td>
                      </tr>
                          <?php
                    $i++;
                  }

                  ?>
                      
                    </tbody>
                  </table>
                </div>







              







              </div>
            </div>
          </div>
        </div> -->
        <!-- /Important Note about page -->
      </div>
    </section>
  </div>
  <?php include_once("footer.php"); ?>
<?php
}

?>