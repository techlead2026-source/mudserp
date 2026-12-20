<!DOCTYPE html>
<?php

  if (isset($_POST['submit'])){
    if(!empty($_POST['name'])){
      // die;
      $qryupdate = "insert into template_stage2 (stage,status,type, text, company_id) values('".$_POST['stage']."','1','".$_POST['name']."','".$_POST['editor1']."','".$_SESSION['company_id']."')";
      $result = mysql_query($qryupdate, $db) or die(mysql_error($db));
      print'<script>alert ("Template saved successfully");</script>';  
    } else {
      print'<script>alert ("There is some error, please try again");</script>';
    }
   
}

    
         
  ?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
        <section class="cus-list">
            <div class="container-fluid">
                <div class="row">
                    <div class="">
                     <!--BEGIN SAMPLE TABLE PORTLET-->
                        <!---<div class="portlet box yellow">

                            <div class="portlet-title">
                                <div class="caption pull-left">
                                  <i class="fa fa-cogs"></i>Add Template
                                </div>
                            </div>

                            <div class="portlet-body" style="display: block;">-->
                            <div class="box box-primary">
                            <div class="box-header">
                                <div class="caption pull-left">
                                <h4 class="box-title">Add Template </h4>
                                </div>
                                <div class="caption pull-right">
                                  <span onclick="openTemplate()" class="fa fa-times-circle-o fa-2x ticket-cross"></span>
                                </div>
                                
                            </div>
                            <div class="box-body">
                                <form role="form" method="post" action="">
                                  <label>Select Type</label>
                                    <select name="stage" class="form-control">
                                      <option value="">Select </option>
                                      <option value="1">Stage 2</option>
                                      <option value="2">Stage 3</option>
                                    </select>
                                    <br>
                                     <label>Template Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Template Name">
                                    <br>
                                    <textarea class="ckeditor" name="editor1" id="editor1"></textarea>
                                   <br>
                  <div class="form-actions right" style="text-align:right;">
                <button type="submit" name="submit" class="btn btn-primary blue no-border-radius">Save Template</button>
                              <button type="reset" class="btn default no-border-radius">Reset</button>
                              
                            </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
<!-- End : Your page Content -->
<script src="//cdn.ckeditor.com/4.5.7/full/ckeditor.js"></script>
