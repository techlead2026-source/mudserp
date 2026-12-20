
// Dashboard Page Here =====


setTimeout(function(){
    getTotalLeadCount();
  }, 100);

  setTimeout(function(){
    getFollwupLeadCount();
  }, 200);

  setTimeout(function(){
    getNewLeadCount();
  }, 300);

  setTimeout(function(){
    getConvLeadCount();
  }, 400);

  setTimeout(function(){
    recentlyAddedList();
  }, 500);

  setTimeout(function(){
    recentlyQuoteList();
  }, 600);


  function getTotalLeadCount(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/total_lead.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#total_lead").html(data); 
            $("#total_lead").removeClass("loader");
        }
    });
  }
  
  function getFollwupLeadCount(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/tot_followup.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#followup_lead").html(data); 
            $("#followup_lead").removeClass("loader");
        }
    });
  }
  
  function getNewLeadCount(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/new_lead.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#new_lead").html(data); 
            $("#new_lead").removeClass("loader");
        }
    });
  }
  
  function getConvLeadCount(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/conv_lead.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#conv_lead").html(data); 
            $("#conv_lead").removeClass("loader");
        }
    });
  }
  
  function recentlyAddedList(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/recent_list.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#recent_added_list").html(data); 
            $("#recent_added_list").removeClass("loader1");
        }
    });
  }
  
  function recentlyQuoteList(){
    $.ajax({    
        type: "GET",
        url: "ajax/dashboard/recent_quote.php",             
        dataType: "html",                  
        success: function(data){                    
            $("#recent_quote_list").html(data); 
            $("#recent_quote_list").removeClass("loader1");
        }
    });
  }

// Dashboard Page Here #END =====



