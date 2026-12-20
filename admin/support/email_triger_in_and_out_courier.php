<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */
// include_once "chklogin.php";


date_default_timezone_set("Asia/Calcutta");

$HOST = "localhost";
$USER = "gsumer";
$PASS = "Kp_Sumer@09876";

($db = mysql_connect($HOST, $USER, $PASS)) or die(mysql_error($db));
mysql_select_db("mudsborg", $db) or die(mysql_error($db));

$servername = "localhost";

//$username = "birkhera";
//$password = "Kp_G00d@210502";
$username = "gsumer";
$password = "Kp_Sumer@09876";
$dbname = "mudsborg";-

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}





    $qrytransv =
        "select * from stage_master_status where email_send_status_in_stage3 != '1' and Documents_Enclosed_in_Courier_stage3   != '' and Date_of_Receiving_stage3   != '' and Courier_Inward_stage3 != ''  and Courier_Agency_stage3 != ''   ";
        // "select * from stage_master_status where  Documents_Enclosed_in_Courier_stage3   != '' and Date_of_Receiving_stage3   != '' and Courier_Inward_stage3 != ''  and Courier_Agency_stage3 != ''   ";


    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));



    while ($rowre = mysql_fetch_assoc($rstransv)) {

        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_in_stage3 = '1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";
            $exe_update1=$conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }
        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier IN stage 3'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        // $date = date('Y-m-d');
        $POD_Stage2 = $rowre['POD_Stage2'];
    $Documents_Enclosed_in_Courier_Stage3 = $rowre['Documents_Enclosed_in_Courier_stage3'];
        $Date_of_Receiving_Stage3 = $rowre['Date_of_Receiving_Stage3'];
            $Courier_Inward_Stage3 = $rowre['Courier_Inward_Stage3'];
    $Courier_Agency_Stage3 = $rowre['Courier_Agency_Stage3'];

        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],

            '{$Documents_Enclosed_in_Courier_stage3}' => $rowre['Documents_Enclosed_in_Courier_Stage3'],
            '{$Date_of_Receiving_stage3}' => $Date_of_Receiving_Stage3,
            '{$Courier_Inward_stage3}' => $Courier_Inward_Stage3,
            '{$Courier_Agency_stage3}' => $Courier_Agency_Stage3,
        ];
        $message = strtr($get_template["text"], $vars);
        $subject = strtr($get_template["subject"], $vars);




        $to_email = $rowre['cust_email'];
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );

               $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier IN stage 3' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));


        

        echo "Mail Send Succesfully" ;
    }


    $qrytransv =
        "select * from stage_master_status where email_send_status_in_stage4 != '1' and Documents_Enclosed_in_Courier_stage4 != '' and Date_of_Receiving_stage4 != '' and Courier_Inward_stage4 != '' and Courier_Agency_stage4 != ''  ";
        // "select * from stage_master_status where  Documents_Enclosed_in_Courier_stage4 != '' and Date_of_Receiving_stage4 != '' and Courier_Inward_stage4 != '' and Courier_Agency_stage4 != ''  ";


    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {

        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_in_stage4 = '1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";
            $exe_update1 = $conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }
               $Documents_Enclosed_in_Courier_Stage4 = $rowre['Documents_Enclosed_in_Courier_Stage4'];
                   $Date_of_Receiving_Stage4 = $rowre['Date_of_Receiving_Stage4'];
                       $Courier_Inward_Stage4 = $rowre['Courier_Inward_Stage4'];
                           $Courier_Agency_Stage4 = $rowre['Courier_Agency_Stage4'];
                                              

        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier IN stage 4'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],
   
            '{$Documents_Enclosed_in_Courier_stage4}' => $Documents_Enclosed_in_Courier_Stage4,
            '{$Date_of_Receiving_stage4}' => $Date_of_Receiving_Stage4,
            '{$Courier_Inward_stage4}' => $Courier_Inward_Stage4,
            '{$Courier_Agency_stage4}' => $Courier_Agency_Stage4,
        ];

        $message = strtr($get_template["text"], $vars);
        $subject = strtr($get_template["subject"], $vars);
        $to_email = $rowre['cust_email'];
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );


               $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier IN stage 4' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));


                echo "Mail Send Succesfully" ;

    }



    $qrytransv =
        "select * from stage_master_status where email_send_status_in_stage5 != '1' and Documents_Enclosed_in_Courier_stage5 != '' and Date_of_Receiving_stage5 != '' and Courier_Inward_stage5 != '' and Courier_Agency_stage5 != ''  ";
        // "select * from stage_master_status where Documents_Enclosed_in_Courier_stage5 != '' and Date_of_Receiving_stage5 != '' and Courier_Inward_stage5 != '' and Courier_Agency_stage5 != ''  ";



    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {


      // print_r($rowre);                 
        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_in_stage5='1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";
            $exe_update1 = $conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }
               $Documents_Enclosed_in_Courier_Stage5 = $rowre['Documents_Enclosed_in_Courier_Stage5'];
                   $Date_of_Receiving_Stage5 = $rowre['Date_of_Receiving_Stage5'];
                       $Courier_Inward_Stage5 = $rowre['Courier_Inward_Stage5'];
    $Courier_Agency_Stage5 = $rowre['Courier_Agency_Stage5'];

        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier IN stage 5'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],
   
            '{$Documents_Enclosed_in_Courier_stage5}' => $Documents_Enclosed_in_Courier_Stage5,
            '{$Date_of_Receiving_stage5}' => $Date_of_Receiving_Stage5,
            '{$Courier_Inward_stage5}' => $rowre["Courier_Inward_Stage5"],
            '{$Courier_Agency_stage5}' => $rowre['Courier_Agency_Stage5'],
        ];            

        $message = strtr($get_template["text"], $vars);



        $subject = strtr($get_template["subject"], $vars);
        $to_email = $rowre['cust_email'];
        // $to_email = 'sauravdahiya870@gmail.com';
        // $to_email = "techsupport1@muds.co.in";
        // $to_email = "servicedesk@borgerp.com";
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",                                 
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );
           $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier IN stage 4' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                echo "Mail Send Succesfully" ;

    }





    // Stage 5 out 

    $qrytransv =
        "select * from stage_master_status where email_send_status_out_stage5 != '1' and Date_of_Dispatch_stage5 != '' and Courier_POD_stage5 != '' and Courier_Outward_to_RTA_stage5 != '' and Status_Of_POD_Stagee5 != ''  ";
        // "select * from stage_master_status where  Date_of_Dispatch_stage5 != '' and Courier_POD_stage5 != '' and Courier_Outward_to_RTA_stage5 != '' and Status_Of_POD_Stagee5 != ''  ";


    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {


      // print_r($rowre);
        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_out_stage5='1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";                                                                             
            $exe_update1 = $conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }        
            $Date_of_Dispatch_stage5 = $rowre['Date_of_Dispatch_Stage5'];
                $Date_of_Receiving_stage5 = $rowre['Date_of_Receiving_Stage5'];

                $Courier_POD_stage5 = $rowre['Courier_POD_Stage5'];


        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier OUT stage 5'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],
   
            '{$Date_of_Dispatch_stage5}' => $Date_of_Dispatch_stage5,
            '{$Courier_POD_stage5}' => $rowre['Courier_POD_Stage5'],
            '{$Courier_Outward_to_RTA_stage5}' => $rowre["Courier_Outward_to_RTA_Stage5"],
            '{$Status_Of_POD_Stage5}' => $rowre['Status_Of_POD_Stagee5'],
        ];             

        $message = strtr($get_template["text"], $vars);

        $subject = strtr($get_template["subject"], $vars);
        $to_email = $rowre['cust_email'];
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );

           $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier OUT stage 5' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));

    }





    $qrytransv =
        "select * from stage_master_status where email_send_status_out != '1' and Date_of_Dispatch_Stage2   != '' and Courier_Outward_to_RTA_Stage2   != '' and POD_stage2 != ''  and Status_of_POD_Stage2 != ''   ";


    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {

        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_out='1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";
            $exe_update1=$conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }
        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier OUT'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        // $date = date('Y-m-d');
        $POD_Stage2 = $rowre['POD_Stage2'];
        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],
            '{$stage_status_1}' => $rowre["stage1"],
            '{$stage_status_2}' => $rowre["stage2"],
            '{$stage_status_3}' => $rowre["stage3"],
            '{$stage_status_4}' => $rowre["stage4"],
            '{$stage_status_5}' => $rowre["stage5"],
            '{$stage_status_6}' => $rowre["stage6"],
            '{$stage_status_7}' => $rowre["stage7"],
            '{$srn_number}' => $rowre["srn_number"],
            '{$POD}' => $rowre["POD"],
            '{$Date}' => $rowre["delivered"],
            '{$Courier_Outward_RTA}' => $rowre["Courier_Outward_to_RTA_Stage2"],
            '{$Date_of_Dispatch}' => $rowre["Date_of_Dispatch_Stage2"],
            '{$Status_of_POD_Stage2}' => $rowre["Status_of_POD_Stage2"],
            '{$POD_stage2}' => $POD_Stage2,
        ];
        $message = strtr($get_template["text"], $vars);
        $subject = strtr($get_template["subject"], $vars);
        $to_email = $rowre['cust_email'];
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );

             $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier OUT' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));

        echo "Mail Send Succesfully" ;
    }





    $qrytransv =
        "select * from stage_master_status where email_send_status_in != '1' and Documents_Enclosed_in_Courier_Stage2 != '' and Date_of_Receiving_stage2 != '' and Courier_Inward_Stage2 != '' and Courier_Agency_stage2 != ''  ";


    ($rstransv = mysql_query($qrytransv, $db)) or die(mysql_error($db));
    while ($rowre = mysql_fetch_assoc($rstransv)) {

        $qrytransv2 =
            "select * from support_tktdetails where tkt_id = '" .
            $rowre["cust_id"] .
            "'  ";
        ($rstransv2 = mysql_query($qrytransv2, $db)) or die(mysql_error($db));
        $get_script_name = mysql_fetch_assoc($rstransv2);

        if (!empty($get_script_name)) {
            $qry_update1 =
                "update stage_master_status set email_send_status_in='1'  where cust_id='" .
                $rowre["cust_id"] .
                "' ";
            $exe_update1 = $conn->query($qry_update1);
        }
        if (strlen($get_script_name["sub_ticket"] > 3)) {
            $ticket = $get_script_name["sub_ticket"];
        } else {
            $ticket =
                $get_script_name["tkt_id"] . $get_script_name["sub_ticket"];
        }
            $Documents_Enclosed_in_Courier_Stage2 = $rowre['Documents_Enclosed_in_Courier_Stage2'];
                $Date_of_Receiving_Stage2 = $rowre['Date_of_Receiving_Stage2'];
                $Courier_Agency_Stage2 = $rowre['Courier_Agency_Stage2'];

        $qrytransv =
            "select * from stage_email_template where template_name = 'Courier IN'  ";
        ($rstransv1 = mysql_query($qrytransv, $db)) or die(mysql_error($db));
        $get_template = mysql_fetch_assoc($rstransv1);
        $vars = [
            '{$ticket_id}' => $ticket,
            '{$company_name}' => $get_script_name["name_of_script"],
            '{$stage_status}' => $rowre["stage"],
            '{$name}' => $get_script_name["subject"],
   
            '{$Documents_Enclosed_in_Courier_stage2}' => $Documents_Enclosed_in_Courier_Stage2,
            '{$Date_of_Receiving_stage2}' => $rowre['Date_of_Receiving_Stage2'],
            '{$Courier_Inward}' => $rowre["Courier_Inward_Stage2"],
            '{$Courier_Agency_stage2}' => $rowre['Courier_Agency_Stage2'],
        ];

        $message = strtr($get_template["text"], $vars);

        $subject = strtr($get_template["subject"], $vars);
        $to_email = $rowre['cust_email'];
        // $to_email = 'sauravdahiya870@gmail.com';
        // $to_email = "techsupport1@muds.co.in";
        $from_email = "customercare@muds.co.in";
        $company1 = $_SESSION["company_id"];
        // leadofy_mail_api(
        //     "YmJhYTVjOGQwYjBmMGNlMDEyMTZmNzI0ZTVmN2VkNjU=",
        //     $subject,
        //     $to_email,
        //     "1",
        //     $message,
        //     "#",
        //     $company1,
        //     $from_email,
        //     $company1,
        //     $from_email
        // );
        //         echo "Mail Send Succesfully" ;

                $created_date = date('Y-m-d');
       $qrytransv = "INSERT INTO mudsborg_email_history.email_history SET ticket_id = '".$ticket ."' , user_id = '' ,date = '".$created_date."', type = 'Courier IN' , status = 'Queued' ,company_id  = '".$rowre['company_id']."' , from_email = '".$from_email."', to_email = '".$to_email."' , message = '".$message."', subject = '".$subject."',mail_status = 0";
                    $rstransv1 = mysql_query($qrytransv, $db) or die(mysql_error($db));
                    

    }



    



?>
