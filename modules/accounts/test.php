 
insert into purchase (vendor,s_type,gst_type,service,invoice,p_date,rate,unit,amt,discount,percent,samt,total,od,status,remark,company,category,maxid,session_id) 
	values ('Test Company','Multiple','','Multiple','9987',
		'2017-07-11','Multiple','Multiple','3000.00','','Multiple','540.00','3540','3540',
		'Pending' ,'','Demo India Pvt. Ltd','Multiple','945','p7kk0n6rtgapu9k0fqc2g1s2t4')
                
                INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company)
                VALUES('946','3000.00','2017-07-11','Purchase','','Demo India Pvt. Ltd')
                
                INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) 
                VALUES('946','270','2017-07-11','Current Assets','CGST Receivable','Demo India Pvt. Ltd')
                
                INSERT INTO profit_loss(purchase_id,amount,date,acc_type,acc_name,company) 
                VALUES('946','270','2017-07-11','Current Assets','SGST Receivable','Demo India Pvt. Ltd')
                
                insert into products_trans (product_id,purchase_id,product,quantity,balance,price,asset,category,date, remark,company) 
                values ('190','946','Hydrogen','1','1','1500.000','1500.00','bulk sms ','2017-07-11','','Demo India Pvt. Ltd')
                insert into products_trans (product_id,purchase_id,product,quantity,balance,price,asset,category,date, remark,company)
                values ('190','946','Hydrogen','1','1','1500.000','1500.00','bulk sms ','2017-07-11','','Demo India Pvt. Ltd')

  
    
