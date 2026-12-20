<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {





    $sql = "UPDATE chat_bot  SET status= 1 where customer_id ='".mysql_real_escape_string($_GET['id'])."' ";

                  $rstransNCE = mysql_query($sql, $db) or die(mysql_error($db));



  visited($_SERVER['REMOTE_ADDR'], 'Visited:View All Lead Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  




   $temp_list=''; 
                  $comp_list =array('0',$_SESSION['company_id']);
                  $comp_li =implode("','", $comp_list);
                  $qrytransv="select * from interakt_template ";
                    $rstransv = mysql_query($qrytransv, $db) or die (mysql_error($db));
                    while($rowre = mysql_fetch_assoc($rstransv))
                     {
                     $temp_list.= '<option value="'.$rowre['template_name'].'">'.$rowre['lable_name'].'</option> '; //$rowre['temp_name']; 
                     }  

  //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
  //---------------------------------------------------------------// 
  /*-------------*/
  include_once("head.php");    /*----------*/
  /*-------------*/
  include_once("header.php");   /*----------*/
  /*-------------*/
  include_once("sidebar.php");   /*----------*/
  //==============================================================// 

?>
  <script>
    $(document).ready(function() {
      $('#p_log').scrollTop($('#p_log')[0].scrollHeight);
    });
  </script>
  <div style="min-height: 903px;" class="content-wrapper">
    <section class="content-bar">
      <ol class="breadcrumb">
        <?php
        if ($_SESSION['product_type'] == 'ERP') {
        ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
          <li><a href="index.php">Marketing & Sales</a></li>
          <li><a href="lead.php?p=1">Manage All Leads</a></li>
          <li><a href="track_followup.php?p=1">Pending Followup</a></li>
          <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>
          <li class="active">Lead Tracking Logs</li><?php
                                                  } else {
                                                    ?> <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
          <li><a href="lead.php?p=1">Manage All Leads</a></li>
          <li class="active">Lead Tracking Logs</li>
          <li><a href="track_followup.php?p=1">Pending Followup</a></li>
          <li><a href="lead_assign.php?p=1">Lead Distribution</a></li>


        <?php

                                                  }
        ?>
      </ol>
    </section>
    <section class="content-header">
      <h1>Facebook Comment </h1>



            <div style="text-align: right;" class="right">
                     
                     <form action="facebook_comment_data_save.php" method="GET">

                      <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>">
                      <input type="hidden" name="comment_id" value="<?php echo $_GET['comment_id']; ?>">
                      <button class="btn btn-warning">Save Chat </button>
                     </form>
                  </div>

    </section>






    <!--============-->
    <section class="tab-info">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12 col-sm-12 col-xs-12">
            <!-- common search -->

            <!-- /common search -->
           
            <style>
.chat-box {
    height: 400px;
    overflow-y: scroll;
  
    padding: 10px;
}
.chat-message {
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
}
.chat-message.bot {
    background-color: #e1ffc7;
    text-align: left;
}
.chat-message.user {
    background-color: #dcf8c6;
    text-align: right;
}


            </style>

          </div>

          <div id="home" class="tab-pane fade in active">
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="portlet box yellow">
                <div class="portlet-title">
                  <div class="caption">
                    <i class="fa fa-gift"></i>Facebook Comment
                    
                  </div>

                

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>



                      </div>


<?php


$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://graph.facebook.com/v12.0/'.$_GET['comment_id'].'/comments?message=hii&access_token=EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_POSTFIELDS => array(),
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer EAAQ5Qp5y1UQBO5ZBfcUZAS3vGXWIiEhD3UH684SscQQNVATIo1i1So64BxumbYchXi7JgCa1jPrXmCa34ta8CjkiK78ZBAbwkzlSpbfzOcjr1HSZAAJMohDZAnA1pNMkZAAmtueRyFa9fPmDflXmWo0YHvZAlFXUS9dxQA3VqVY2uFDOB4XKKxtGql7rf8pqScc',
    'Cookie: ps_l=1; ps_n=1; sb=jsunZbvv_TTyfCHuoajqLTCb'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$result = json_decode($response,true);

// $result =  $result[0];
// print_r($result);
   $data = $result['data'];
// echo $response;
$user_name = "";
 foreach ($data as $key => $value) {
 $side = $value['from']['name'];

 // print_r($side);
                      $message = $value['message'];
                      $created_time = $value['created_time'];

                      if($side != "Muds Management Private Limited"){

                        // echo $side;
                        $user_name = $side;
                        $user_id = $value['from']['id'];
                        break;
                      }
 }


?>







<div >
    <div class="row">
        <div class="col-md-12 ">
            <div class="panel panel-default">
                <div class="panel-heading text-center">Reply To <?php echo $user_name; ?></div>
                <div class="panel-body chat-box" id="chat-box">
                    <!-- Messages will appear here -->
                    <?php
                    $data = $result['data'];
                    
                    // print_r($data);

                    foreach ($data as $key => $value) {
                      # code...
                      $side = $value['from']['name'];
                      $message = $value['message'];
                      $created_time = $value['created_time'];

                      if($side == "Muds Management Private Limited"){
                    ?>


                       <div class="container" style="float: right;">
                        <img style="float: right;width: 20px; margin-left: 5px;" src="https://muds.co.in/wp-content/uploads/2022/02/logo.png">
                      <p style="background-color: #e1ffc7; display: inline-block; padding: 10px; border-radius: 10px; float: right;">
                      <?php echo str_replace("Muds Management Private Limited",'',$message); ?>
                      <br>
                     <span style="font-size: 10px; float: right;"> <?php echo $created_time; ?> </span>
                    </p>
                    </div>
                    <br>
                    <br>
                    <br>


                  

                  <?php }else{
                    ?>
                     
  <div class="container" >
                     <i class="fa fa-user" aria-hidden="true"></i>

                      <p style="background-color: #e1ffc7; display: inline-block; padding: 10px; border-radius: 10px; ">
                      <?php echo str_replace("Muds Management Private Limited",'',$message); ?>
                      <br>
                     <span style="font-size: 10px;"> <?php echo $created_time; ?> </span>
                    </p>
                    </div>
                    <br>

                    <?php
                  } 



                    }
                     ?>






                </div>
                <div class="panel-footer">
                    <form id="chat-form" method="GET" action="facebook_reply_comment.php">
                        <div class="input-group">
                          <input type="hidden" value="<?php echo $_GET['id']; ?>" name="lead_id">
                          <input type="hidden" value="<?php echo $_GET['comment_id']; ?>" name="comment_id">
                            <input type="text" class="form-control" name="message" id="message" placeholder="Type a message...">
                            <span class="input-group-btn">
                                <button class="btn btn-success" type="submit">Send</button>
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>




                    </div>
                  </div>
                </div>
              </div>
            </div>
                            </section>
  </div>
  <!--============-->
  <?php include_once("footer.php"); ?>

  <script>
    $(function() {
      $('#s_date').datepick({
        dateFormat: 'dd-mm-yyyy',
        minDate: 0
      });
      $('#p_date').datepick({
        dateFormat: 'dd-mm-yyyy',
        minDate: 0
      });
      $('#s_date').datepick();
      $('#p_date').datepick();
    });
  </script>
<?php
  visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);
}

?>


<?php
$group_name = 'Sales Team';
?>
<script type="text/javascript">
  function click_to_call(caller_no, calling_no) {
    $.ajax({
      url: "https://app.callerdesk.io/api/click_to_call_v2?calling_party_a=" + caller_no + "&calling_party_b=" + calling_no + "&deskphone=<?= $deskphone; ?>&authcode=<?= $authcode; ?>&call_from_did=1&group_name=<?= $group_name; ?>",
      type: "GET",
      success: function(response) {
        alert(response);
      },
    });
  }


  const msgerForm = get(".msger-inputarea");
  const msgerInput = get(".msger-input");
  const msgerChat = get(".msger-chat");

  const BOT_MSGS = [
    "Hi, how are you?",
    "Ohh... I can't understand what you trying to say. Sorry!",
    "I like to play games... But I don't know how to play!",
    "Sorry if my answers are not relevant. :))",
    "I feel sleepy! :("
  ];

  // Icons made by Freepik from www.flaticon.com
  const BOT_IMG = "https://image.flaticon.com/icons/svg/327/327779.svg";
  const PERSON_IMG = "https://image.flaticon.com/icons/svg/145/145867.svg";
  const BOT_NAME = "BOT";
  const PERSON_NAME = "Sajad";

  msgerForm.addEventListener("submit", event => {
    event.preventDefault();

    const msgText = msgerInput.value;
    if (!msgText) return;

    appendMessage(PERSON_NAME, PERSON_IMG, "right", msgText);
    msgerInput.value = "";

    botResponse();
  });

  function appendMessage(name, img, side, text) {
    //   Simple solution for small apps
    const msgHTML = `
    <div class="msg ${side}-msg">
      <div class="msg-img" style="background-image: url(${img})"></div>

      <div class="msg-bubble">
        <div class="msg-info">
          <div class="msg-info-name">${name}</div>
          <div class="msg-info-time">${formatDate(new Date())}</div>
        </div>

        <div class="msg-text">${text}</div>
      </div>
    </div>
  `;

    msgerChat.insertAdjacentHTML("beforeend", msgHTML);
    msgerChat.scrollTop += 500;
  }

  function botResponse() {
    const r = random(0, BOT_MSGS.length - 1);
    const msgText = BOT_MSGS[r];
    const delay = msgText.split(" ").length * 100;

    setTimeout(() => {
      appendMessage(BOT_NAME, BOT_IMG, "left", msgText);
    }, delay);
  }

  // Utils
  function get(selector, root = document) {
    return root.querySelector(selector);
  }

  function formatDate(date) {
    const h = "0" + date.getHours();
    const m = "0" + date.getMinutes();

    return `${h.slice(-2)}:${m.slice(-2)}`;
  }

  function random(min, max) {
    return Math.floor(Math.random() * (max - min) + min);
  }
</script>