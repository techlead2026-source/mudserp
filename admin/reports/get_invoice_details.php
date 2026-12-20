<?php require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 helpers */

include_once('chklogin.php');

$ticket_id = mysqli_real_escape_string($conn,$_POST['ticket_id']);

/* ==================================
   PROFORMA INVOICE
================================== */

$proforma_invoice_array = array();

$queryck_pi="
SELECT maxid
FROM proforma_pre
WHERE ticket_id='$ticket_id'
AND company_id='".$_SESSION['company_id']."'
";

$rstrans_pi = mysql_query($queryck_pi,$db) or die(mysql_error());

while($rowpro_pre1 = mysql_fetch_assoc($rstrans_pi))
{
    $proforma_pre_maxid[] = $rowpro_pre1['maxid'];
}

if(!empty($proforma_pre_maxid))
{
    $proforma_pre_maxid_str="'".implode("','",$proforma_pre_maxid)."'";

    $qry_ps_no="
    SELECT DISTINCT invoice
    FROM proforma_sales
    WHERE maxid IN ($proforma_pre_maxid_str)
    AND invoice!=''
    ";

    $rs_ps_no=mysqli_query($conn,$qry_ps_no);

    while($row_ps_no=mysqli_fetch_assoc($rs_ps_no))
    {
        $proforma_invoice_array[]=$row_ps_no['invoice'];
    }
}


/* ==================================
   TAX INVOICE + MILESTONE
================================== */

$invoice_mapping=array();

$qry_inv="
SELECT
    s.invoice,
    sp.milestone_stage
FROM sales_pre sp

LEFT JOIN sales s
ON s.maxid=sp.maxid

WHERE sp.ticket_id='$ticket_id'
AND sp.company_id='".$_SESSION['company_id']."'

ORDER BY s.invoice
";

$rs_inv=mysqli_query($conn,$qry_inv);

while($row_inv=mysqli_fetch_assoc($rs_inv))
{
    $invoice_mapping[]=$row_inv;
}

?>

<div class="row">

    <div class="col-md-4">

        <div class="panel panel-primary">

            <div class="panel-heading">
                <strong>Proforma Invoice</strong>
            </div>

            <div class="panel-body">

                <?php

                if(php8_count($proforma_invoice_array)>0)
                {
                    echo '<ul class="list-group">';

                    foreach($proforma_invoice_array as $pi)
                    {
                        echo '
                        <li class="list-group-item">
                            '.$pi.'
                        </li>';
                    }

                    echo '</ul>';
                }
                else
                {
                    echo '<div class="alert alert-warning">
                            No Proforma Invoice Found
                          </div>';
                }

                ?>

            </div>

        </div>

    </div>

    <div class="col-md-8">

        <div class="panel panel-success">

            <div class="panel-heading">
                <strong>Tax Invoice & Milestone</strong>
            </div>

            <div class="panel-body">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>
                            <th>Tax Invoice</th>
                            <th>Milestone</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    if(php8_count($invoice_mapping)>0)
                    {
                        foreach($invoice_mapping as $row)
                        {

                            $milestone=trim($row['milestone_stage']);

                            $badge='default';

                            if(strtolower($milestone)=='fresh')
                            {
                                $badge='success';
                            }
                            elseif(strtolower($milestone)=='final')
                            {
                                $badge='primary';
                            }
                            elseif(strtolower($milestone)=='pending')
                            {
                                $badge='warning';
                            }

                            ?>

                            <tr>

                                <td>
                                    <?php echo $row['invoice'];?>
                                </td>

                                <td>

                                    <span class="label label-<?php echo $badge;?>">

                                        <?php
                                        echo $milestone!=''
                                        ? $milestone
                                        : 'No Milestone';
                                        ?>

                                    </span>

                                </td>

                            </tr>

                            <?php
                        }
                    }
                    else
                    {
                        ?>

                        <tr>

                            <td colspan="2" align="center">

                                No Invoice Found

                            </td>

                        </tr>

                        <?php
                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>



