<?php include_once("head.php");
      include_once("header.php"); 
      include_once("sidebar.php"); 

 ?>
<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content ---->
     <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active">Vconnect</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Send Mail<small>reports & statistics</small></h1>
        </section>
        <!-- new section starts here-->
        <section class="tab-sec">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12">
                <ul class="nav nav-tabs">
                  <li class="active"><a data-toggle="pill" href="#email">Send Email</a></li>
                  <li><a data-toggle="pill" href="#sms">Payment Alert SMS</a></li>
                  <li><a data-toggle="pill" href="#other">Other SMS</a></li>
                </ul>
              </div>
            </div>
          </div>
        </section>
        <section class="tab-info">
          <div class="container-fluid">
            <div class="row">
              <div class="tab-content">
                <div id="email" class="tab-pane fade in active padd-15">
                  <div class="col-md-6 col-sm-10 col-xs-12">
                    <div class="form-group">
                      <label>Select Customer</label>
                      <select class="form-control" name="select">
                        <option value="">Select...</option>
                        <option value="Category 1">Category 1</option>
                        <option value="Category 2">Category 2</option>
                        <option value="Category 3">Category 5</option>
                        <option value="Category 4">Category 4</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <label>Sender Email ID</label>
                      <input class="form-control" placeholder="Sender Email ID" type="email">
                    </div>
                    <div class="form-group">
                      <label>Subject</label>
                      <input class="form-control" placeholder="Subject" type="text">
                    </div>
                    <div class="input-group">
                    </div>
                    <div class="form-action">
                      <button class="btn blue" type="submit">Send Email</button>
                    </div>
                  </div>
                </div>
                <div id="sms" class="tab-pane fade padd-15">
                  <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Name</label>
                  <select class="form-control" name="select">
                    <option value="">Select...</option>
                    <option value="Category 1">Category 1</option>
                    <option value="Category 2">Category 2</option>
                    <option value="Category 3">Category 5</option>
                    <option value="Category 4">Category 4</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Product/Service</label>
                  <select class="form-control" name="select">
                    <option value="">Select...</option>
                    <option value="Category 1">Category 1</option>
                    <option value="Category 2">Category 2</option>
                    <option value="Category 3">Category 5</option>
                    <option value="Category 4">Category 4</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Sender ID</label>
                  <input class="form-control" placeholder="GUDPIK" readonly="true">
                </div>
                <div class="form-action">
                  <button class="btn blue" type="submit">Send SMS</button>
                </div>
                </div>
                </div>
                <div id="other" class="tab-pane fade padd-15">
                  <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                  <label>Customer Name</label>
                  <select class="form-control" name="select">
                    <option value="">Select...</option>
                    <option value="Category 1">Category 1</option>
                    <option value="Category 2">Category 2</option>
                    <option value="Category 3">Category 5</option>
                    <option value="Category 4">Category 4</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Sender ID</label>
                  <input class="form-control" placeholder="GUDPIK" readonly="true">
                </div>
                <div class="form-group">
                  <label>Message</label>
                  <textarea type="text" class="form-control input-sm" placeholder="Message"></textarea>
                </div>

                <div class="form-action">
                  <button class="btn blue" type="submit">Send SMS</button>
                </div>
                </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!--ends section here-->
      </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
    