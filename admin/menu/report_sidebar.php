<!-- Left side column. contains the logo and sidebar -->

<style>
@media screen and (max-width:768px){
	.sidebar-mini.sidebar-collapse .sidebar-menu > li:hover > .treeview-menu {
            position: relative;
            width:99% !important;
            left: 0;
        }
}
</style>

<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section style="height: auto;" class="sidebar">
        <!-- Sidebar user panel -->
        
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo $comp_logo; ?>"
                    style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle"
                    alt="User Image">
            </div>
            <div class="pull-left info">
                <p title="<?php echo $_SESSION['company']; ?>"><?php echo mb_substr($_SESSION['company'],0,19); ?>
                </p>

                <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
        </div>
        <?php
        $userid =$_SESSION['user_id'];
        $company_name =$_SESSION['company'];
        //$userid_= get_user_sno($userid, $company_name, $db);
        //echo "###".SITE_URL_live;
        $task_site_url = SITE_URL_live.'task/';
        ?>
        <!-- search form -->

        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
            <li class="header"><b style="font-size:16px;">MIS Dashboard</b></li>
            <li class="treeview">
                <a href="index.php">
                    <i class="fa fa-dashboard"></i> <span>MIS Dashboard</span>
                </a>
            </li>
			
			       
			
			    <li class="treeview">
            <a href="#"><i class="fa fa-leaf"></i><span>MIS Master's</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>
            <ul class="treeview-menu"> 
			 <?php if(has_permissions('manage_target')){?>
			<li><a href="emp_target.php?p=1"><i class="fa fa-plus-circle"></i> Manage Targets </a></li>
			<?php }?>
			 <?php if(has_permissions('incentive_records')){?>
                <li><a href="incentive_earned.php?p=1"><i class="fa fa-plus-circle"></i> Incentive Records </a></li>
				<?php }?>
				
                <li><a href="master_stage_status.php?p=1"><i class="fa fa-file"></i> Manage Master Stage Status </a></li>
				 
				
				 <?php if(has_permissions('stage_mapping_list')){?>
                <li><a href="master_stage_mapping.php?p=1"><i class="fa fa-file"></i> Manage Stage Mapping List </a></li>
				 <?php } ?>
				 
                <li><a href="revenue_projection_master.php?p=1"><i class="fa fa-file"></i>Revenue Projection Master</a></li>
				
				<?php if(has_permissions('team_group')){?>
                <li><a href="user_list.php?p=1"><i class="fa fa-file"></i> Team Group </a></li>
				 <?php } ?>
					 <?php if(has_permissions('team_incentive')){?>
                <li><a href="team_incentive.php?p=1"><i class="fa fa-file"></i> Team Incentive </a></li>
				 <?php } ?>
					 <?php if(has_permissions('incentive_conversion')){?>
                <li><a href="incentive_conversion.php?p=1"><i class="fa fa-file"></i> Incentive Conversion </a></li>
				 <?php } ?>
					 <?php if(has_permissions('wave_off_setting')){?>
                <li><a href="wave_off_view.php?p=1"><i class="fa fa-file"></i>Conversion wave off setting </a></li> 
				 <?php } ?>
				  <?php if(has_permissions('traffic_light_setting')){?>
                <li><a href="traffic_light_setting.php?p=1"><i class="fa fa-file"></i>Set Minimum Monthly Cut-off for TL </a></li>
				 <?php } ?>
				  <?php if(has_permissions('kpi_values')){?>
                <li><a href="kpi_values.php?p=1"><i class="fa fa-file"></i>Set KPI Values </a></li>
				 <?php } ?>
            </ul>
        </li>
			
			
			
			<?php if(has_permissions('traffic_light')){?>
			<li class="treeview">
				<a href="traffic_light.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Monthly Traffic Light</span>
				</a>
			</li>
			
			<?php }?>
			
            <?php if(has_permissions('sales_report')){?>
			<li class="treeview">
				<a href="sales_report.php">
					<i class="fa fa-line-chart"></i>
					<span>Sales Report</span>
				</a>
			</li>
			
			<?php }?>
			
			 <?php if(has_permissions('sales_by_source')){?>
			<li class="treeview">
				<a href="salesfunnelreport_new.php">
					<i class="fa fa-line-chart"></i>
					<span>Sales By Source</span>
				</a>
			</li>
				<?php }?>
			
			 <?php if(has_permissions('sales_by_campaign')){?>
			<li class="treeview">
				<a href="campaign_wise_sale.php">
					<i class="fa fa-line-chart"></i>
					<span>Sales By Campaign</span>
				</a>
			</li>
			<?php }?>
			
			<?php 
			  if(has_permissions('camp_wise_mis')){?>
			
			<li class="treeview">
				<a href="marketing_camp_mis.php">
					<i class="fa fa-line-chart"></i>
					<span>Marketing Camp Wise MIS</span>
				</a>
			</li>
			<?php } ?>
			
            <?php if(has_permissions('exp_and_pur_report')){?>
			
			<li class="treeview">
				<a href="expense_report.php">
					<i class="fa fa-money"></i>
					<span>Expense & Purchase Report</span>
				</a>
			</li>
			<?php }?>

            <?php if(has_permissions('net_profit_report')){?>
			<li class="treeview">
				<a href="profit.php">
					<i class="fa fa-bar-chart"></i>
					<span>Net Profit Report</span>
				</a>
			</li>
			<?php }?>
			
            <?php if(has_permissions('bank_reco')){?>

			<li class="treeview">
				<a href="bank_reco.php">
					<i class="fa fa-university"></i>
					<span>Bank Reco</span>
				</a>
			</li>
			<?php }?>
			
            <?php if(has_permissions('sales_milestone')){?>

			<li class="treeview">
				<a href="sales_milestone.php">
					<i class="fa fa-line-chart"></i>
					<span>Sales Milestone</span>
				</a>
			</li>
			<?php }?>
            <?php if(has_permissions('product_wise_sales')){?>


			<li class="treeview">
				<a href="productwise.php">
					<i class="fa fa-cubes"></i> 
					<span>Productwise Sales</span>
				</a>
			</li>
			<?php }?>
			
            <?php if(has_permissions('order_by_wise_sales')){?>

			<li class="treeview">
				<a href="orderbywise.php">
					<i class="fa fa-user"></i> 
					<span>Order by wise Sales</span>
				</a>
			</li>
			<?php }?>
			
            <?php if(has_permissions('incentive_mis')){?>
			<li class="treeview">
				<a href="individual_incentive.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Incentive MIS</span>
				</a>
			</li>
			
			<li class="treeview">
				<a href="incentive_report_yearly.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Incentive MIS 2</span>
				</a>
			</li>
			
			<li class="treeview">
			<a href="in.php?p=1">
				<i class="fa fa-line-chart"></i>
				<span>Enhance Incentive MIS</span>
			</a>
		</li>
			
			<?php }?>
          
            <?php if(has_permissions('monthly_sales_driver')){?>
			<li class="treeview">
				<a href="monthly_sales_driver.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Monthly Sales Driver</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('assignment_pause_mis')){?>
			<li class="treeview">
				<a href="assignment_pause_mis.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Assignment Pause MIS</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('milestone_revenue_recovery')){?>
			<li class="treeview">
				<a href="milestone_revenue_recovery.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Milestone Revenue Recovery</span>
				</a>
			</li>
			
			<?php }?>
    
			
            <?php if(has_permissions('ros_execution_room_rm')){?>
			
			<li class="treeview">
				<a href="ros_execution_room.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>ROS EXECUTION ROOM (RM)</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('ros_execution_room')){?>
			<li class="treeview">
				<a href="ros_execution_room1.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>ROS EXECUTION ROOM</span>
				</a>
			</li>
			<?php }?>
			 <?php if(has_permissions('ros_execution_room_today')){?>
			<li class="treeview">
				<a href="ros_execution_room_today.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>ROS EXECUTION TODAY</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('tat_mis_month_wise')){?>
			<li class="treeview">
				<a href="tat_mis.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>TAT MIS Month-Wise</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('tat_mis_year_wise')){?>
			<li class="treeview">
				<a href="tat_mis_year.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>TAT MIS Year-Wise</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('script_count_monthly')){?>
			<li class="treeview">
				<a href="script_count_monthly.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Script Count Monthly</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('hold_for_payment')){?>
			<li class="treeview">
				<a href="hold_for_payment.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Hold For Payment</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('milestone_wise_receivable')){?>
			<li class="treeview">
				<a href="milestone_wise_receivable.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Milestone Wise Receivable</span>
				</a>
			</li>
			
			<?php }?>
            <?php if(has_permissions('monthly_revenue_stats')){?>
			<li class="treeview">
				<a href="monthly_revenue_stats.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Monthly Revenue Stats</span>
				</a>
			</li>
			<?php }?>
			
			<?php if(has_permissions('pending_followups')){?>
			<li class="treeview">
				<a href="pending_followup.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Pending Followups</span>
				</a>
			</li>
			<?php }?>
			
			<?php if(has_permissions('ros_exe_today')){?>
			<!--<li class="treeview">
				<a href="ros_execution_room_today.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>ROS Execution Today</span>
				</a>
			</li>-->
			<?php }?>
			
			<?php if(has_permissions('revenue_due_master')){?>
			<li class="treeview">
				<a href="revenue_due_master.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Revenue Dues Master</span>
				</a>
			</li>
			<li class="treeview">
				<a href="payment_desk.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Payment Desk</span>  
				</a>
			</li>
			
			
			<li class="treeview">
				<a href="revenue_due_master_new.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Revenue Dues Master New</span>
				</a>
			</li>
			
			<li class="treeview">
				<a href="auto_proforma_sales.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Auto Generated PI</span>
				</a>
			</li>
			<!--
			<li class="treeview">
				<a href="auto_proforma_sales_optimized.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Auto Generated PI</span>
				</a>
			</li>
			-->
			<li class="treeview">
				<a href="revenue_due_customer_wise.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Revenue Dues Customer wise</span>
				</a>
			</li>
			<?php }?>
			
			<?php if(has_permissions('revenue_due_master_rm')){?>
				<li class="treeview">
				<a href="rm_wise_master_view.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Revenue Dues Master RM Wise</span>
				</a>
			</li>
			<?php }?>
			
			<?php if(has_permissions('remarks_mis')){?>
				<li class="treeview">
				<a href="remarks_mis.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Remarks Wise Count MIS</span>
				</a>
			</li>
			<?php }?>
			
			<?php if(has_permissions('payment_projection_mis')){?>
			<li class="treeview">
				<a href="payment_projection.php?p=1">
					<i class="fa fa-line-chart"></i>
					<span>Payment Projection MIS</span>
				</a>
			</li>
			<?php }?>
        </ul>
    </section>
</aside>