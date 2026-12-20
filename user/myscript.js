var rem_value = "";
//------------ function "editable()" starts here -------------------- userid // password /mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
  proper_colname1 = "input#"+"userid"+colid ;
   proper_colname2 = "input#"+"password"+colid ;
    proper_colname3 = "input#"+"mobile"+colid ;
     proper_colname4 = "input#"+"email"+colid ;
    //  proper_colname5 = "input#"+"phone"+colid ; 
    //  proper_colname6 = "input#"+"phones"+colid ; 
     // proper_colname7 = "input#"+"phonez"+colid ; 
      //  proper_colname8 = "input#"+"phonez2"+colid ;
          //proper_colname9 = "input#"+"phonez3"+colid ;
  
  //////////////// saving Data in to variables 
    var btnavlue = $( "#"+btnName).val();
    rem_userid = $(proper_colname1).val();
      rem_password = $(proper_colname2).val();
        rem_mobile = $(proper_colname3).val();
          rem_email = $(proper_colname4).val();
            //rem_phone = $(proper_colname5).val();
             // rem_phones = $(proper_colname6).val();
               // rem_phonez = $(proper_colname7).val();
                 // rem_phonez2 = $(proper_colname8).val();
                   // rem_phonez3 = $(proper_colname9).val();
    
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
      row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else  //-------------- for Save Button exists  ,'cancel1'
    {
		
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // password /mobile //email
		rem_userid   = $(proper_colname1).val();
		rem_password = $(proper_colname2).val();
        rem_mobile   = $(proper_colname3).val();
        rem_email   = $(proper_colname4).val();
		//alert(rem_userid);
		
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: 'update_customers.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {userid:rem_userid,password:rem_password , mobile: rem_mobile, email: rem_email, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				alert(data);
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		
				
      var row = $("#"+rowid);
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");
      row.find(cancelBtn).hide();
	  row.find(deleteBtn).show();
      //$(proper_colname4).val("===============");
    }

}
//------------ function "rowCancel()" starts here --------------------userid // password /mobile //email
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
      colid = rowid;
      rowid = "row"+ rowid ;
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");
      row.find(cancelBtn).hide();
      row.find(deleteBtn).show();
      //row.siblings().find('input:text').attr('disabled', true);
      //-----------setting existing value in input fields
      $(proper_colname1).val(rem_userid);
       $(proper_colname2).val(rem_password);
        $(proper_colname3).val(rem_mobile);
         $(proper_colname4).val(rem_email);
          //$(proper_colname5).val(rem_phone);
          // $(proper_colname6).val(rem_phones);
          //  $(proper_colname7).val(rem_phonez);
           //   $(proper_colname8).val(rem_phonez1);
            //    $(proper_colname9).val(rem_phonez2);

    }
	
function rowCancel(rowid,btnName)
    {   //-------------- for cancel Button
      colid = rowid;
      rowid = "row"+ rowid ;
      var row = $("#"+rowid);
      row.find('input:text').removeAttr('readonly');
      row.find('input:text').attr( "readonly", "readonly" );
      $("#"+btnName).attr('value','Edit');
      $("#"+btnName).html('<i class="fa fa-pencil"></i>');
      row.find('input:text').css("border","0px").css("color","Black").css("padding","0px");
      row.find(cancelBtn).hide();
      row.find(deleteBtn).show();
      //row.siblings().find('input:text').attr('disabled', true);
      //-----------setting existing value in input fields
      $(proper_colname1).val(rem_userid);
       $(proper_colname2).val(rem_password);
        $(proper_colname3).val(rem_mobile);
         $(proper_colname4).val(rem_email);
          //$(proper_colname5).val(rem_phone);
          // $(proper_colname6).val(rem_phones);
          //  $(proper_colname7).val(rem_phonez);
           //   $(proper_colname8).val(rem_phonez1);
            //    $(proper_colname9).val(rem_phonez2);

    }
