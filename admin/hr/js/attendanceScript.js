//------------------------ validation thru getjson : ADD CUSTOMER -------------------------
function formValidJson(){
	
	 formName = "form#cusRes"; name = "input#cmpny_name";userid = "input#cmpny_userid";
	  contact = "input#cmpny_name";email = "input#cmpny_email";address = "input#cmpny_address";
	 
			//---Capturing Edited Data ---------------------
			rem_name    = $(name).val(); // --- customer id 
			  rem_userid   = $(userid).val();
				rem_contact = $(contact).val();
			   rem_email   = $(email).val();
		    rem_address    = $(address).val();
		 //-------End ---------------------------
	
		//------------ Start : ajax json------------------
		$.ajax({
		   type: "POST",
		   url: "update_attendance.php",
		   async: false,
		   data: {datafor:'validCusForm',name : rem_name,userid:rem_userid, contact: rem_contact, email: rem_email,address :  rem_address, },                     
		   dataType: "json",
		   success: function(mdata){             
				//alert(mdata.length);
				// form Name validation---------------------
				if(mdata[0] == 1){		
					$('#span_name').show().html("Can't be empty !");									
					$('#span_email').html("");
				}
				if(mdata[0] == 2){
					$('#span_name').show().html("Already exist !");		
					$('#span_email').html("");						
				}
				
				// form Email validation---------------------
				if(mdata[0] == 3){						
					$('#span_name').html("");
					$('#span_name').hide();					
					$('#span_email').show().html("Can't be empty !");
				}
				if(mdata[0] == 4) {
					$('#span_email').html("");
					$('#span_email').html("Invalid Email id !");	
					$('#span_name').hide();			
				}
				if(mdata[0] == 5) {
					$('#span_email').html("Already exist !");	
					$('#span_name').hide();
				}
			
				if(mdata[0] == 6) {
					$('reset').click(); 
					alert("Customer successfully added.")
					//$('reset').click(); 
					$(formName).submit(); 
					
				}//alert(mdata[0] == "Niraj");
		   }
		}); 
	
		//------------- End : ajax json---------------

}
//++++++++++++++++++++++++++++++ USELESS FUNCTION YET+++++++++++++++++++++++++++++++++++++++++++++++++
//----here idzzz : cusRes;cmpny_name;cmpny_userid;cmpny_contact;cmpny_email;cmpny_address;
function validateReg()
    {   
	  //------------------- All idz ---------------  
	  formName = "form#cusRes"; name = "input#cmpny_name";userid = "input#cmpny_userid";
	  contact = "input#cmpny_name";email = "input#cmpny_email";address = "input#cmpny_address";
	  //--------------------------------------
			//---Capturing Edited Data ---------------------
			rem_name    = $(name).val(); // --- customer id 
			  rem_userid   = $(userid).val();
				rem_contact = $(contact).val();
			   rem_email   = $(email).val();
		    rem_address    = $(address).val();
		 //-------End ----------------------------
		alert(rem_name);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------

			$.ajax({
			  url: 'update_attendance.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'cusAdd',name : rem_name,userid:rem_userid, contact: rem_contact, email: rem_email,address :  rem_address, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					//row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 

		 //----------------End -------------------------------
	}

	
//+++++++++++++++++++++++++++++++++++ NEW FUNCTION ++++++++++++++++++++++++++++++++++++++++++++++++++	
	
	rem_name    = "";   rem_userid   = "";rem_contact =""; rem_email   = "";  rem_address    = "";
 




//------------ function "editable()" starts here -------------------- userid // password /mobile //email
 function editable(rowid,btnName) {
  colid = rowid;
  rowid = "row"+ rowid ;  //----- proper row id
  cancelBtn = "#cancel"+ colid ;  //----- cancel button name
  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
  
  proper_custid = "input#"+"id"+colid ;
  //proper_colname1 = "input#"+"user_name"+colid ;
   proper_colname2 = "input#"+"date"+colid ;
    proper_colname3 = "input#"+"punch_in"+colid ;
     proper_colname4 = "input#"+"punch_out"+colid ;
      proper_colname5 = "work_hour"+colid ; 
    //  proper_colname6 = "input#"+"phones"+colid ; 
     // proper_colname7 = "input#"+"phonez"+colid ; 
      //  proper_colname8 = "input#"+"phonez2"+colid ;
          //proper_colname9 = "input#"+"phonez3"+colid ;
  //////////////// saving Data in to variables 
    var btnavlue = $( "#"+btnName).val();
	
    rem_cusid = $(proper_custid).val();
     //rem_userid = $(proper_colname1).val();
      rem_date = $(proper_colname2).val();
        rem_punchin = $(proper_colname3).val();
          rem_punchout = $(proper_colname4).val();
		  function diff(start, end) {
    start = start.split(":");
    end = end.split(":");
    var startDate = new Date(0, 0, 0, start[0], start[1], 0);
    var endDate = new Date(0, 0, 0, end[0], end[1], 0);
    var diff = endDate.getTime() - startDate.getTime();
    var hours = Math.floor(diff / 1000 / 60 / 60);
    diff -= hours * 1000 * 60 * 60;
    var minutes = Math.floor(diff / 1000 / 60,2);
    
    return (hours < 9 ? "0" : "") + hours + ":" + (minutes < 9 ? "0" : "") + minutes;
    //return (hours < 9 ? "0" : "") + parseInt(hours+1);
}
var diff_hour = diff(rem_punchin, rem_punchout);
//alert(diff_hour);
//document.getElementById(proper_colname5).innerHTML="hello";
document.getElementById(proper_colname5).innerHTML=diff_hour;
		  //$(proper_colname5).html() = $(proper_colname4).val() - $(proper_colname3).val();
            //rem_phone = $(proper_colname5).val();
             // rem_phones = $(proper_colname6).val();
               // rem_phonez = $(proper_colname7).val();
                 // rem_phonez2 = $(proper_colname8).val();
                   // rem_phonez3 = $(proper_colname9).val();
    
    if(btnavlue == "Edit") //-------------- Checking Edit Button exists
    {
      var row = $("#"+rowid);
      row.find('input').removeAttr('readonly');
      $("#"+btnName).attr('value','Save');
      $("#"+btnName).html('<i class="fa fa-save"></i>');
	  row.find('input:text').css("color","#555").css("background-color", "#fff").css("height", "29px");
      row.find(deleteBtn).hide();
      row.find(cancelBtn).show();
    }
    else				  
    {
		//-------------- IF SAVE BUTTON BEING CLICKED
		//------- UPDATING DATA AFTER CLICK ON SAVE BUTTON----------userid // date /punch_in //punch_out
		//rem_userid   = $(proper_colname1).val();// --- customer User ID 
		rem_date = $(proper_colname2).val();// --- customer Password
        rem_punchin   = $(proper_colname3).val();// --- customer Contact No. 
        rem_pucnhout    = $(proper_colname4).val();// --- customer Email ID 
		rem_cusid = $(proper_custid).val();// --- customer id 
		
		//-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
			$.ajax({
			  url: 'update_attendance.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowupdate',id : rem_cusid,  date:rem_date , in: rem_punchin, out: rem_punchout, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				 if(data.trim() == 'success')
    {
        alert('Attendance Updated');
        location.reload();
    }
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   });  
		//-------------------------------------------------------
	  //--------IF CANCEL BUTTON BEING CLICKED	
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
	  //--------IF CANCEL BUTTON BEING CLICKED	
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
	//------------ function "delbtn()" starts here --------------------userid // password /mobile //email
function delbtn(rowid,btnName)
    {   //-------------- for cancel Button
	  colid = rowid;
	  rowid = "row"+ rowid ;  //----- proper row id
	  row = $("#"+rowid);
	  //cancelBtn = "#cancel"+ colid ;  //----- cancel button name
	  deleteBtn = "#delbtn"+ colid ;  //----- delete button name
	  var yesnoRes = confirm("are you sure to delete");
	   if(yesnoRes)
	    {
		 //---Capturing Edited Data ---------------------
		 proper_colname1 = "input#"+"userid"+colid ;
		   proper_colname2 = "input#"+"password"+colid ;
			proper_colname3 = "input#"+"mobile"+colid ;
			 proper_colname4 = "input#"+"email"+colid ;
			 rem_cusid    = $("#cus_id"+colid).html(); // --- customer id 
			 rem_userid   = $(proper_colname1).val();
			rem_password = $(proper_colname2).val();
		   rem_mobile   = $(proper_colname3).val();
		  rem_email    = $(proper_colname4).val();
		 //-------End ----------------------------
		 //alert(rem_email);
		 //-------- AJAX CALL TO UPDATE DADTABASE ----------------------------
		
		
			$.ajax({
			  url: 'update_attendance.php',
			  type : 'POST', //the way you want to send datas to your URL
			  data: {datafor:'rowdelete',cus_id : rem_cusid,userid:rem_userid,password:rem_password , mobile: rem_mobile, email: rem_email, },                     
			  success : function(data)
			  { //probably this request will return anything, it'll be put in var "data"
				//$('body').html(data);                   
				if(data)
				{
					row.remove();  // -------Row delete
					alert(data);
				}
				
				// $('#Updateinfo').html("data");
				// $('#Updateinfo').delay(1000).fadein();
				// $('#Updateinfo').delay(1000).fadeOut();
			  }
		   }); 
			
		 //----------------End -------------------------------
	    }


    }
