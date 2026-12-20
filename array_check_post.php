<?php require_once __DIR__.'/mysql_compat.php'; /* PHP8 helpers */
if (isset($_REQUEST['submit'])) {
    header('Content-Type: application/json');
     $ads_ans1 = $_REQUEST['chk'];
      print_r($ads_ans1);
     echo "KKR1";
//     $ads_ans2 = $_REQUEST['chk[]'];
//     print_r($ads_ans2);
//      echo "KKR2";
//     $ads_ans3 = stripslashes($_REQUEST['chk']);
//      print_r($ads_ans3);
//      echo "KKR4";
       echo $ads_ans1 =json_encode($ads_ans1);
       echo json_decode($ads_ans1, true);
//        echo $ads_ans1 = json_encode($ads_ans1, true);
//         echo $ads_ans12 = json_encode($ads_ans11, true);
//        echo json_decode($ads_ans1);
//        echo $ads_ans11;
        $cnt =php8_count($ads_ans1);
}
