<?php

global $a_temp_message;
$a_temp_message = '
<table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#e6e7e8">
  <tbody>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><table width="720" border="0" cellspacing="0" cellpadding="0" align="center" style="max-width:720px!important" bgcolor="#e6e7e8">
        <tbody>
            <tr>
              <td align="center">
                  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                     <tbody>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-top-left-radius:10px;border-top-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="right" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#414042;line-height:20px;padding-top:10px;padding-bottom:10px"><img src="http://leadofy.com/img/logo.png" alt="" width="186" style="display:block"></td>
                                <td width="60">&nbsp;</td>
                              </tr>
                              <tr>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                                <td width="600" bgcolor="#217ba5" align="left" valign="top" style="font-family:Arial,Helvetica,sans-serif;font-size:22px;color:#ffffff;line-height:24px;padding-top:15px;padding-bottom:15px"><strong> Text Messaging | Marketing Email | Transactional Email  </strong></td>
                                <td width="60" bgcolor="#217ba5">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="left" valign="top" style="color:#333333;line-height:20px;padding-top:0px;padding-bottom:25px;padding-top:15px">
                                     #mail_data 
				</td>
                                <td width="60">&nbsp;</td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                      <tr>
                        <td width="720" bgcolor="#ffffff" style="border-bottom-left-radius:10px;background: #21988d;border-bottom-right-radius:10px"><table width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tbody>
                              <tr>
                                <td width="60">&nbsp;</td>
                                <td width="600" align="left" valign="top" style="color:#444140;line-height:20px;padding-top:0px;padding-bottom:15px;">
                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
					<tbody><tr>
                                            <td style="color:#fff; line-height:20px;padding-top:0px">
                                                <br>
                                            <strong style="line-height:24px">Leadofy - A Business Communication Brand</strong><br>
                                               Visit Borg Knowledge Base<br><a href="http://support.borgsoftware.com/" target="_blank">Click here</a></td>
                                            <td valign="top" align="right">
                                            	<table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                	<tbody><tr>
                                                    	<td valign="top" align="right" height="60"><a href="https://borgerp.com/" style="line-height:20px;padding-top:0px;color:#fff" target="_blank" data-saferedirecturl="https://leadofy.com/"><br><strong>Visit our website</strong></a></td>
                                                    </tr>
                                                    <tr>
                                                    	<td valign="bottom" align="right"><a href="mailto:admin@leadofy.com" style="line-height:20px;padding-top:0px;color:#ffffff;background:#0095d6;padding-left:10px;padding-right:10px;padding-top:7px;padding-bottom:7px;border-radius:10px;text-decoration:none!important" target="_blank"><strong>Mail to Support</strong></a></td>
                                                    </tr>
                                                </tbody></table>
                                            </td>
                                        </tr>
                                    </tbody></table>
                                </td>
                                <td width="60">&nbsp;</td>
                              </tr>
                              </tbody>
                          </table></td>
                      </tr>
                    </tbody>
                  </table>
                </td>
            </tr>
          </tbody>
        </table></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table> 
';
function send_mail($message,$subject,$e_mail,$comp_mails,$comp_name)
{
	
	
	/* Old mail url  'http://demo1.salesboss.in/mail_api/index.php' */
    if($comp_mails=='') { $comp_mails = "info@goodpickborg.com"; }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,'http://borgcrm.in/api/mail.php' ); 
    curl_setopt($ch, CURLOPT_HEADER, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
    $payload = Array(
        'message' => $message,
        'subject' => $subject, 
        'email' => $e_mail,
        'comp_name' => $comp_name,
        'comp_mails' => $comp_mails
    );
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    $response = curl_exec($ch);
    curl_close($ch);  
//    echo "<script>alert('testt);</script>";
}