<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 




<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Goodpick Borg</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="card.css?ver=1.1.1" rel="stylesheet" type="text/css" />
 
<style>
.boxbottomnote{border-top: 1px solid grey;
height:80px;}

</style>
</head>
<body>
<div id="wrapper">
    <div id="head">&nbsp;</div>
    <div id="content">
            <div class="ptxt">Thank You ! <br>
            </div>
        <div id="cont_wrapper">
            <table border="0" cellpadding="0" cellspacing="0" id="tb_box">
            <tr><td class="boxhead" style="color: #333333;"><div>Transaction Acknowledgment</div></td></tr>
            <tr><td class="boxbg">
                <table cellpadding="0" cellspacing="0" border="0" id="tb_detail">
                    <tr>    
                        <td></td>
                        <td></td>
                        <td></td>                                        
                    </tr>
                     <tr>
                            <td>Transaction Status</td>  <td></td>
                            <td><?php echo $_REQUEST['Transacton_Status'];?></td>
                        </tr>
                        <tr>
                            <td>Tracking ID</td>  <td></td>
                            <td><?php echo $_REQUEST['tracking_id'];?></td>
                        </tr>
                        <tr>
                            <td>Transaction Reference Number</td>  <td></td>
                            <td><?php echo $_REQUEST['Transacton_Reference_Number'];?></td>
                        </tr>
                        <tr>
                            <td>Transaction Date and Time</td>  <td></td>
                            <td><?php echo $_REQUEST['Transacton_Date_and_Time'];?></td>
                        </tr>
                        <tr>
                            <td>Email ID</td>  <td></td>
                            <td><?php echo $_REQUEST['billing_email'];?></td>
                        </tr>
                        <tr>
                            <td>Mobile No</td>  <td></td>
                            <td><?php echo $_REQUEST['billing_tel'];?></td>
                        </tr>
                        <tr>
                            <td>Payment Amount (Rs.)</td>  <td></td>
                            <td><?php echo $_REQUEST['amount'];?></td>
                        </tr>
                        <tr>
                            <td>Payment Mode</td>  <td></td>
                            <td><?php echo $_REQUEST['Payment_Mode'];?></td>
                        </tr> 
                    <tr>    
                        <td> </td>
                        <td></td>
                        <td>
                            <div id="bank_sel"></div>
                        </td>                                        
                    </tr>            
                    <tr><td style="font-size: 2px;">&nbsp;</td></tr>                                                 
                </table>
            </td></tr>         
            <hr/>
 
            
            
            
          </tr>            
        </table>
        </div>
           
      <div class="whitespace">&nbsp;</div>
        <div class="ptxt">
            &nbsp;
        </div>        
    </div>
            
</div>
</body>
</html>
