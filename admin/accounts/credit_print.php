
<body onload="window.print()">
<?php 
    include_once('chklogin.php');
  $pdf_file_link = $_SERVER['DOCUMENT_ROOT'];
   $pdf_file_link .= "/admin/accounts/all_pdf/pdf_file_credit_note.php";
//   echo $path_link;
   include_once($pdf_file_link);

?>
   </body>
