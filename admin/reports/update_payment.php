<?php

include_once('chklogin.php');

$id = $_POST['id'];


$check = mysqli_query($conn,"
    SELECT id 
    FROM revenue_due_master
    WHERE tkt_id = '$id' AND company_id='".$_SESSION['company_id']."'
");

$exists = mysqli_num_rows($check);



// ================= PAYMENT TYPE =================

if(isset($_POST['payment_type'])){

    $payment_type = $_POST['payment_type'];

    if($exists > 0){

        // UPDATE
        mysqli_query($conn,"
            UPDATE revenue_due_master 
            SET payment_type = '$payment_type'
            WHERE tkt_id = '$id'
        ");

        echo "Payment Type Updated";

    } else {

        // INSERT
        mysqli_query($conn,"
            INSERT INTO revenue_due_master
            (tkt_id, payment_type,company_id)
            VALUES
            ('$id', '$payment_type','".$_SESSION['company_id']."')
        ");

        echo "Payment Type Inserted";
    }
}




// ================= Remarks =================

if(isset($_POST['remark'])){

    $remark = $_POST['remark'];

    if($exists > 0){

        // UPDATE
        mysqli_query($conn,"
            UPDATE revenue_due_master 
            SET remarks = '$remark'
            WHERE tkt_id = '$id'
        ");

        echo "Remarks Updated";

    } else {

        // INSERT
        mysqli_query($conn,"
            INSERT INTO revenue_due_master
            (tkt_id, remarks,company_id)
            VALUES
            ('$id', '$remark','".$_SESSION['company_id']."')
        ");

        echo "Payment Type Inserted";
    }
}


// ================= PAYMENT DATE =================

if(isset($_POST['payment_date'])){

    $payment_date = $_POST['payment_date'];

    if($exists > 0){

        // UPDATE
        mysqli_query($conn,"
            UPDATE revenue_due_master 
            SET date = '$payment_date'
            WHERE tkt_id = '$id'
        ");

        echo "Payment Date Updated";

    } else {

        // INSERT
        mysqli_query($conn,"
            INSERT INTO revenue_due_master
            (tkt_id, date,company_id)
            VALUES
            ('$id', '$payment_date','".$_SESSION['company_id']."')
        ");

        echo "Payment Date Inserted";
    }
}

?>