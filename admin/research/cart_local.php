<!DOCTYPE html>
<body>
<?php

include_once('chklogin.php');
  
  if ($val==1)
    {

//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /*-------------*/   include_once("head.php");   /*----------*/
    /*-------------*/   include_once("header.php");   /*----------*/
    /*-------------*/   include_once("sidebar1.php");   /*----------*/
    //==============================================================// 
        ?>

    <button onclick="savePageToLocalStorage()">Save Page</button>
    <button onclick="loadPageFromLocalStorage()">Load Page</button>

    <script>
        function savePageToLocalStorage() {
            // Get the entire HTML content of the body element
            const pageContent = document.body.innerHTML;

            // Save the HTML content to local storage
            localStorage.setItem('fullPageContent', pageContent);
            alert('Page content saved to local storage!');
        }

    $(document).ready(function(){


        console.log("okkk");
            // Retrieve the HTML content from local storage
            const savedContent = localStorage.getItem('fullPageContent');

            // Replace the current body content with the saved content
            if (savedContent) {
                document.body.innerHTML = savedContent;
            } else {
                

              window.location.href = "list_contact_cart.php?p=1";


            }
       })
    </script>

    <?php  } ?> <?php include_once("footer.php"); ?>
