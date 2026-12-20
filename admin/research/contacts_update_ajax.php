<?php 
include_once('chklogin.php');

      $sno = $_POST['sno'];
      $contacts = $_REQUEST['contacts'];
      $email = $_REQUEST['email'];
      $purchase_date = $_REQUEST['purchase_date'];
      $bounse_1 = $_REQUEST['bounse_1'];
      $bounse_2 = $_REQUEST['bounse_2'];
      $bounse_3 = $_REQUEST['bounse_3'];
      $split = $_REQUEST['split'];
      $cruent_share = $_REQUEST['cruent_share'];
      $script_code = $_REQUEST['script_code'];
      $company_name = $_REQUEST['company_name'];
      $live_share_price = $_REQUEST['live_share_price'];
      $valuation = $_REQUEST['valuation'];
      $iepf = $_REQUEST['iepf'];
      $date_of_transfer_ief = $_REQUEST['date_of_transfer_ief'];
      $ief_type = $_REQUEST['ief_type'];

      if (!empty($contacts)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        contact = '".$contacts."' 
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
      if (!empty($email)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        email = '".$email."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($purchase_date)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        purchase_date = '".$purchase_date."' 
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }




       if (!empty($_REQUEST['1985'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1985 = '".$_REQUEST['1985']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['1986'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1986 = '".$_REQUEST['1986']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['1987'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1987 = '".$_REQUEST['1987']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['1988'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1988 = '".$_REQUEST['1988']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['1989'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1989 = '".$_REQUEST['1989']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['1990'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        1990 = '".$_REQUEST['1990']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2000'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2000 = '".$_REQUEST['2000']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2001'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2001 = '".$_REQUEST['2001']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2002'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2002 = '".$_REQUEST['2002']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2003'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2003 = '".$_REQUEST['2003']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2004'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2004 = '".$_REQUEST['2004']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2005'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2005 = '".$_REQUEST['2005']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2006'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2006 = '".$_REQUEST['2006']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2007'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2007 = '".$_REQUEST['2007']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2008'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2008 = '".$_REQUEST['2008']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2009'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2009 = '".$_REQUEST['2009']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2010'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2010 = '".$_REQUEST['2010']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2011'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2011 = '".$_REQUEST['2011']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2012'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2012 = '".$_REQUEST['2012']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2013'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2013 = '".$_REQUEST['2013']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2014'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2014 = '".$_REQUEST['2014']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2015'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2015 = '".$_REQUEST['2015']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2016'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2016 = '".$_REQUEST['2016']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2017'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2017 = '".$_REQUEST['2017']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2018'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2018 = '".$_REQUEST['2018']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2019'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2019 = '".$_REQUEST['2019']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2020'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2020 = '".$_REQUEST['2020']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2021'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2021 = '".$_REQUEST['2021']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2022'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2022 = '".$_REQUEST['2022']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }



       if (!empty($_REQUEST['2023'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2023 = '".$_REQUEST['2023']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }

       if (!empty($_REQUEST['2024'])) {
        $query = "update  mudsborg_research.research_contact_details SET 
        2024 = '".$_REQUEST['2024']."' 
         where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }

       if (!empty($bounse_2)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        bounse_2 = '".$bounse_2."'
      where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($bounse_3)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        bounse_3 = '".$bounse_3."'
       where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($split)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        split = '".$split."'
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($cruent_share)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        cruent_share = '".$cruent_share."'
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($script_code)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        script_code = '".$script_code."'
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($company_name)) {

        $query = "update  mudsborg_research.research_contact_details SET 
        company_name = '".$company_name."'
       where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($live_share_price)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        live_share_price = '".$live_share_price."'
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($valuation)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        valuation = '".$valuation."'
        where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
       if (!empty($iepf)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        iepf = '".$iepf."'  where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      } if (!empty($date_of_transfer_ief)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        date_of_transfer_ief = '".$date_of_transfer_ief."'  where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }if (!empty($ief_type)) {
        $query = "update  mudsborg_research.research_contact_details SET 
        ief_type = '".$ief_type."'  where sno  = '".$sno."'
         ";
        $rstrans = $conn->query($query);
      }
      print_r($query);
?>