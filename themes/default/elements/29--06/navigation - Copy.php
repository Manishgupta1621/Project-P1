<?php
if( $this->session->userdata('user_name')!="") {
	$getnotificationList = getNotficationList($this->session->userdata('user_id'));
			$tolalNotification = $CountJobLeadNotification + count($getnotificationList);
			$loggedUserInfomation = getUserProfileInfo($this->session->userdata('user_id'));
			$totalnotification = $CountJobLeadNotification+ $getpendingRequestList+$getpendingKeyList;
			//pr($loggedUserInfomation);
} 

/* pr($SS_Account_list);
die; */
/* error_reporting(E_ALL);
ini_set('display_errors',1); */

$SSAccountlist_group_arr = array();
$SSAccountlist_group = array();
if(!empty($SS_Account_list)){
	foreach($SS_Account_list as $SSAccountlist){
			$SSAccountlist_group_arr[$SSAccountlist['Type']][$SSAccountlist['Category']][]= $SSAccountlist;
	}
}

//pr($SSAccountlist_group_arr);die();
$SSAccountlist_group["Asset"] = array('bank_cash'=>'Bank & Cash','Fixed Asset'=>'Fixed Assets','Inventory'=>'Inventory','Other'=>'Other','Undeposited Funds'=>'Undeposited Funds'); 

//$SSAccountlist_group_arr["Asset"];

$SSAccountlist_group["Liability"] = array('Short Term Liabilities'=>'Short Term Liabilities'); //$SSAccountlist_group_arr["Liability"];
$SSAccountlist_group["Charge Accounts"] = array('Vendors'=>'Vendors','Sales Reps'=>'Sales Reps','Sales Managers'=>'Sales Managers','Sub Contractors'=>'Sub Contractors','Insurance Adjustors'=>'Insurance Adjustors','Owners'=>'Owners','General Managers'=>'General Managers','Accountants'=>'Accountants','Clients'=>'Clients'); //$SSAccountlist_group_arr["Liability"];
$SSAccountlist_group["Expense Accounts"] = array('Expenses'=>'Expenses','COGS'=>'COGS');
//array_merge($SSAccountlist_group_arr["Expenses"],$SSAccountlist_group_arr["COGS"]);
//pr($SSAccountlist_group);die();
//$SSAccountlist_group = $SSAccountlist_group_arr;
?>
  
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/filter_option.js"></script>

<div id="loading-jobcapper"></div>
<div class="JobCrapperTopHeader">
  <div class="container"> <a class="navbar-brand" href="<?php echo site_url('jobs');?>"><img src="<?php echo SITE_THEME;?>default/assets/images/logo1.png" ></a>
    <?php  if($this->session->userdata('user_id')!=''){ ?>
	
    <?php }else { ?>
    <div class="contact_details"> <a class="contact_part" href="tel:(254)853-5070;"><span><i aria-hidden="true" class="fa fa-phone"></i></span>(254)853-5070</a> <a class="contact_part" href="mailto:sales@jobcapper.com;"><span><i aria-hidden="true" class="fa fa-envelope"></i></span>sales@jobcapper.com</a> <a class="contact_part fb_ic" href="https://www.facebook.com/jobcapper" target="https://www.facebook.com/jobcapper"><span><i aria-hidden="true" class="fa fa-facebook"></i></span>Like us</a> 
	
	<span style="display: inline-block; vertical-align: top;"><a style="font-size: 12px; padding: 11px;" href="<?php echo site_url('login');?>">Login</a> </span> <span style="display: inline-block;"> <a href="<?php echo site_url('signup');?>" style="font-size: 12px; padding: 11px;">Signup</a> </span>
	
	
	</div>
    <?php } ?>
    <div class="JobCrapperTopHeaderRight">
	
      <?php if($this->session->userdata('user_id')!=''){ ?>
	   <div class=" wizard_btn feedback padding-0"><a href="<?php echo base_url('forum');?>">
        <span class="key-span-header">Forum </span>       </a></div>
	  
      <div class="user_bx">
        <div class="user_icon"> <a class="toggleProfile" href="#userProfilebox">
          <?php  if(file_exists(FCPATH.'/assets/UserProfiles/'.$loggedUserInfomation['Filepath']) && $loggedUserInfomation['Filepath']!=""){ 
			$userProfileImage=base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];
		  ?>
          <!--<img src="<?php //echo base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];?>" >-->
          <div id="SetFeatureImage" style="background:url(<?php echo $userProfileImage?>) center center no-repeat;"></div>
          </a> </div>
        <?php }else { ?>
        <!--<img src="<?php //echo base_url();?>/themes/default/assets/images/user_img.jpg" >-->
        <div id="SetFeatureImage" style="background:url(<?php echo SITE_THEME ?>/default/assets/images/user_img.jpg) center center no-repeat;"></div>
      </div>
      <?php } ?>
      <div id="userProfilebox" class="user_detail hidden">
        <div class="user_detail_top">
          <div class="user_detail_pic">
            <?php  if(file_exists(FCPATH.'/assets/UserProfiles/'.$loggedUserInfomation['Filepath']) && $loggedUserInfomation['Filepath']!=""){ ?>
            <img src="<?php echo base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];?>" ></div>
          <?php }else { ?>
          <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" ></div>
        <?php } ?>
        <div class="user_details">
          <h5 id="navigationWelcomeUserName">Welcome
            <?php $loggedUserInfomation['FirstName']=$loggedUserInfomation['FirstName'];
			echo $loggedUserInfomation['FirstName'];
		  ?>
          </h5>
          <p><?php echo $loggedUserInfomation['UserEmail'];?></p>
        </div>
      </div>
      <div class="user_detail_btm"> <a class="pull-left button1" href="<?php echo site_url('profile');?>">My Account</a> <a class="pull-right button1" href="<?php echo site_url('logout');?>">Log out</a> </div>
    </div>
  </div>
  <div class="enable_chat"></div>
  <div class="new_header_right">
    <div class="jc-view-document-top-navigation"> 
      <script type="text/javascript">
		$(document).ready(function(){
			$(".searchActionHeader").click(function(){
				$(".jc-search-topBar").slideToggle("fast");
			});
			
			 $("form-top-navigation-search-box input").keypress(function (e) {
				if ((e.which && e.which == 13) || (e.keyCode && e.keyCode == 13)) {
					$('button[type=submit] .default').click();
					return false;
				} else {
					return true;
				}
			});
			var IsSubscriptionOver = '<?php echo $IsSubscriptionOver?>';
			
			
			if(IsSubscriptionOver == 'yes') {
			
				$(".fa-edit,.addAction,.editAction,.deleteAction").click(function(){	
					$('#subscriptionOverMessage').modal('show');       
					return false;
				});
				$(".fa-close,.glyphicon-trash").click(function(){				
					$('#subscriptionOverMessage').modal('show');       
					return false;
				});
				$(".jobcapper-give-key").click(function(){				
					$('#subscriptionOverMessage').modal('show');       
					return false;
				});
				$(".open-AddDialog").click(function(){				
					$('#subscriptionOverMessage').modal('show');     	  
					return false;
				});
				
			}
			
			$(".searchActionHeader").click(function(){
				$(".jc-search-topBar").slideToggle("fast");
			});
			$.replaceSpecial=function(input){
				var input1=input.replace(/\"/g, '');
				return input1.replace(/\\/g, '');
			};
			//var navigationWelcomeUserName=$('#navigationWelcomeUserName').text();
			//$('#navigationWelcomeUserName').text($.replaceSpecial(navigationWelcomeUserName));
		});
	</script>
      <?php if($this->session->userdata('user_id')!=''){ ?>
      <div class="notofication_bx">
        <div class="search-icon-topheader"><a href="#search-icon-top-header" class="toggleSearchIcon fa fa-search fa-cstm-size-only-search"></a></div>
        <div class="user_detail hidden" id="search-icon-top-header">
          <form method="get" id="form-top-navigation-search-box" name="form-top-navigation-search-box" action="<?php echo site_url('jobs');?>">
            <div class="input-group stylish-input-group input-append">
              <input type="text" class="form-control"  placeholder="Search" name="search-keyword" value="<?php echo $this->input->get('search-keyword');?>">
              <span class="input-group-addon">
              <button type="submit"> <span class="glyphicon glyphicon-search"></span> </button>
              </span> </div>
          </form>
        </div>
      </div>
      <?php
	  if(check_privileges('documents-page')==true){ ?>
      <div class="notofication_bx">
        <div class="search-icon-topheader-one"><a href="#add-document-icon-top-header" class="toggleAddDocument fa fa-file-text fa-cstm-size-only-search"></a></div>
        <div class="user_detail hidden" id="add-document-icon-top-header">
          <form name="" action="<?php echo site_url('documents/upload_document/');?>" method="post" enctype="multipart/form-data">
            <h4  class="modal-title">Add Document</h4>
            <div class="row">
              <div class="form-group" >
                <label>Job </label>
                <select class="form-control" name="job_id" id="job_id" >
                  <?php 
				  if(isset($companyjobsList) && is_array($companyjobsList) && count($companyjobsList)>0){
				  foreach($companyjobsList as $record){ ?>
                  <option value="<?php echo $record['JobID'];?>"><?php echo $record['JobPreset']."-".	$record['JobNumber'];?></option>
                  <?php }
						} ?>
                </select>
                <div class="help-block with-errors"></div>
              </div>
            </div>
            <div class="row">
              <div class="form-group" >
                <label>Upload Document </label>
                <input type="file" name="Jobdocument" id="Jobdocument">
                <div class="help-block with-errors"></div>
              </div>
            </div>
            <div class="row">
              <input class="btn btn-success mrg_btn_top" type="submit" value="Save" id="QuickDocumentSave">
            </div>
          </form>
        </div>
      </div>
      <?php } ?>
      <div class="notofication_bx ">
        <div class="notofication_icon"><a href="#notofication" class="toggleNotification noNotification fa fa-bell  fa-cstm-size"> <span class="countNoti"><span class="countInner"><?php echo $totalnotification;?></span></span> 
          <!--<i class="fa fa-exclamation"></i>--></a></div>
        <div class="user_detail hidden" id="notofication">
          <div class="notofication_list">
            <p class="text-center">you have <a href="javascript:void(0)" onclick="getleads()"><?php echo $CountJobLeadNotification;?> </a>new leads.
            <p class="text-center">you have <a href="javascript:void(0)" onclick="getHandshakeRequest()"><?php echo $getpendingRequestList;?></a> handshake(s) pending.</p>
            <p class="text-center"> you have <a href="javascript:void(0)" onclick="getKeyRequest()"><?php echo $getpendingKeyList;?> </a> key(s) pending</p>
          </div>
          <?php 
			if($tolalNotification > 0) {
			if(isset($getnotificationList) && count($getnotificationList)>0 && is_array($getnotificationList)){

				foreach($getnotificationList as $request){ ?>
          <div class="notofication_list">
            <p><?php echo $this->session->userdata('user_name');?> u have a request from <?php echo $request['Username'];?>.</p>
          </div>
          <?php } 
				} 
				
			if(isset($KeyRequest) && count($KeyRequest)>0 && is_array($KeyRequest)){
				foreach($KeyRequest as $keyrequest){ ?>
          <div class="notofication_list"> 
            <!--<i class="fa fa-bell"></i>-->
            <p><?php echo $this->session->userdata('user_name');?> u have a key request from <?php echo $keyrequest['IssuedByName'];?>.</p>
          </div>
          <?php } ?>
          <?php } ?>
          <div class="notofication_list">
            <p class="text-center"><a href="<?php echo site_url('activity/request');?>">View all </a></p>
          </div>
          <?php } else { ?>
          <div class="notofication_list">
            <p class="text-center">No new notification now.</p>
          </div>
          <?php } ?>
        </div>
      </div>
      <?php } ?>
    </div>
    <div class="pull-left loctionDivision">
      <div class="wizard_btn feedback padding-0"> <a href="<?php echo site_url('pricing');?>">
        <?php 
	  echo '<span  class="key-span-header">'.userKeys($this->session->userdata('user_id')).'</span>';
	  echo '<span class="">'. usercompanyLocation($this->session->userdata('user_id')).'/';
	  echo userTotalLocation($this->session->userdata('user_id')) . ' <i class="fa fa-map-marker" title="Locations"></i> </span>';
		
	  
	  ?>
        </a></div>
    </div>
  </div>
  <div class="loctionDivision">
    <?php if($IsSubscriptionOver=='yes'){ ?>
    <span>You can view items only</span>
    <?php } ?>
    <label class="label-header-country"> <i  class="fa fa-map-marker"></i> &nbsp;Location:</label>
    <div class="notofication_bx">
      <div class="location-display-top-header"> <a href="#location-select-top-header" class="toggleCompanyLocation">
        <?php
		
			$selectCompany = '';
			foreach($getMyCompanyList as $record) {
				if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany) ) {
				continue;
				}
				
				$selectedCompanyLocation = '';
				if($this->session->userdata('CompanyID')==$record['CompanyID'] && $this->nativesession->get( 'company_database' )==$record['dbname']){
					$selectCompany = $record['CompanyName'];
				} 
				
			}
			if($selectCompany!=''){
			echo $selectCompany;
			}else{echo 'No Record found';}
					//echo $this->session->userdata('CompanyID'); 
					?>
        <i class="fa fa-caret-down"></i> </a> </div>
	
		
      <div class="user_detail hidden" id="location-select-top-header">
        <form class="pull-left" name="company_location_form" id="company_location_form" method="post" 	action="<?php echo site_url('dashboard/location');?>">
          <!--  <select class="form-control" id="company_location" name="company_location" multiple>-->
          <input type='hidden' name='company_location' value='<?php echo $this->session->userdata('CompanyID')?>' id='company_id'>
          <input type='hidden' name='company_database' value='<?php echo $this->session->userdata('company_database')?>' id='company_database'>
		  
		  
          <ul id='company_location'>
            <li id="add-new-location">Add New Location</li>
			
            <?php 
			
			if(isset($getMyCompanyList) && is_array($getMyCompanyList) && count($getMyCompanyList)) { 
					foreach($getMyCompanyList as $record) {
					$selectedCompanyLocation = '';
					if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany)) { 
					continue;
					}
					if($this->session->userdata('CompanyID')==$record['CompanyID']){
						$selectedCompanyLocation = 'class="active_location"';
					}
					?>
				<li data-db='<?php echo $record['dbname'];?>' id='<?php echo $record['CompanyID'];?>' <?php echo $selectedCompanyLocation; ?> >
              <?php 
				if($record['CompanyOwner'] == $this->session->userdata('user_id')){
					echo '* ';
				}else {
					echo '-> ';
				}
				echo $record['CompanyName'];
			
			?>
            </li>
			
            <?php } 
			}
			?>
			<li id="try_trial_account"><a href="<?php echo site_url('signup/trail_account');?>">Try a Trial Account</a></li>
          </ul>
          
          <!--<select class="form-control" id="company_location" name="company_location">
            <option value="add-new-location">Add New Location</option>-->
          <?php /*if(isset($getMyCompanyList) && is_array($getMyCompanyList) && count($getMyCompanyList)) { 
					foreach($getMyCompanyList as $record) {
					$selectedCompanyLocation = '';
					if($this->session->userdata('CompanyID')==$record['CompanyID']){
						$selectedCompanyLocation = 'selected="selected"';
					}
					?>
            <option value="<?php echo $record['CompanyID'];?>" <?php echo $selectedCompanyLocation;?>>
            <?php 
				if($record['CompanyOwner'] == $this->session->userdata('user_id')){
					echo '* ';
				}else {
					echo '-> ';
				}
				echo $record['CompanyName'];
			
			?>
            </option>
            <?php } } */ ?>
          <!--  </select>-->
          
        </form>
      </div>
    </div>
  </div>
  <?php } ?>
  <?php if($this->session->userdata('user_id')!=''){
				
			?>
  <?php /* <div class="wizard_btn"><a href="<?php echo site_url('dashboard/checkwizard?iswizard=1');?>">Wizard</a></div>*/?>
  <?php /*<div class="jc-add-document-top-navigation"><a  href="javascript:void(0)" data-id="browse_Salesperson" data-toggle="modal" data-target="#mymodel_top_header_add_document" id="row_modal_1"><img src="<?php echo SITE_THEME;?>default/assets/images/AddDocument.png" ></a></div>*/?>
  <?php } ?>
</div>
</div>
</div>
<div class="navbar navbar-inverse navbar-fixed-top JobCrapperNavigation" >
  <div class="container">
    <?php if( $this->session->userdata('user_name')=="") { ?>
    <div class="main_menus">
      <div class="trigger"><span></span><span></span><span></span></div>
      <div class="closser_slide"></div>
      <ul>
        <li><a href="<?php echo site_url('home/featurelist') ?>">Features</a></li>
        <li><a href="<?php echo site_url('forum/viewforum.php?f=2') ?>">FAQ</a></li>        
        <li><a href="<?php echo site_url('home/about') ?>">About Us</a></li>
        <!--<li><a href="<?php echo site_url('home/free_account') ?>">Free Account</a></li>-->
        <li>
          <?php if($this->session->userdata('user_id')!=''){ ?>
          <?php }else { ?>
          <a href="<?php echo site_url('pricing');?>">Pricing</a>
          <?php } ?>
        </li>
        <li><a  href="<?php echo site_url('signup');?>">Signup </a></li>
        <li><a  href="<?php echo site_url('login');?>"> <font size="4"><b>Login</b></font> </a></li>
      </ul>
    </div>
    <?php } ?>
    <?php if($this->session->userdata('user_id')!=''){ ?>
    <div class="main_menus" id="navigationman">
      <div class="trigger"><span></span><span></span><span></span></div>
      <div class="closser_slide"></div>
      <ul>
        <li <?php echo $HomeActiveclass;?> class="home-top-menu"><a class="btn"><i class="fa fa-plus"></i>&nbsp;Add New</a>
          <ol id="Administration" class="breadcrumb">
            <li><a class="btn" href="//jobcapper.com/client/client_option?action=addjob">Add Job</a></li>
            <li><a class="btn" href="//jobcapper.com/slam/add">Add Slam</a></li>
            <li><a class="btn" href="//jobcapper.com/add-vendor">Add Vendor</a></li>
            <li><a class="btn" href="//jobcapper.com/add-client">Add Client</a></li>
            <li><a class="btn" href="//jobcapper.com/add-people">Add People</a></li>
          </ol>
        </li>
        <?php if(check_privileges('jobs-page')==true) { ?>
        <li <?php echo $JobActiveclass;?>><a href="<?php echo site_url('jobs');?>" class="btn" id="jobs-top-menu">Jobs</a></li>
        <?php } ?>
        <?php //if(check_privileges('jobs-page')==true) { ?>
        <!--<li <?php //echo $LeadActiveclass;?>><a href="<?php //echo site_url('leads');?>" class="btn" id="jobs-top-menu">Leads</a></li>-->
        <?php //} ?>
        <?php if(check_privileges('slam-page')==true) { ?>
        <li <?php echo $ScenariosActiveclass;?> class="home-top-menu"><a href="<?php echo site_url('slam');?>" class="btn" >Slam</a></li>
        <?php } ?>
        <?php if(check_privileges('vendors-page')==true) { ?>
        <li <?php echo $VendorSelectedclass;?> class="home-top-menu"><a href="<?php echo site_url('vendor-management');?>" class="btn" >Vendors</a></li>
        <?php } ?>
        <?php if(check_privileges('clients-page')==true) { ?>
        <li <?php echo $ClientSelectedclass;?> class="home-top-menu"><a href="<?php echo site_url('client-management');?>" class="btn">Clients</a></li>
        <?php } ?>
        <?php if(check_privileges('payments-page')==true) { ?>
        <li <?php echo $PaymentActiveclass?> class="dropdown " id=""> <a href="<?php echo site_url('payments/accounts');?>" class="dropdown-toggle btn">Finance</a>
          <ol class="breadcrumb" id="">
            <?php if(check_privileges('Add-Payment')==true) { ?>
            <?php /*<li><a href="<?php echo site_url('add-payment');?>" class="btn">Add Payment</a></li>*/?>
            <?php } ?>
          </ol>
        </li>
        <?php } ?>
        <?php if(check_privileges('reports-page')==true) { ?>
        <li class="dropdown <?php echo $reportActiveclass?>" id=""> <a class="dropdown-toggle btn">Reports<b class="caret"></b></a>
          <ol class="breadcrumb" id="Administration">
            
            <?php if(check_privileges('commission-reports')==true) { ?>
            <li><a href="<?php echo site_url('reports/commission');?>" class="btn">Commission Report</a></li>
            <?php } ?>
			<?php if(check_privileges('capped-reports')==true) { ?>
            <li><a href="<?php echo site_url('reports/jobs');?>" class="btn">Jobs Report</a></li>
            <?php } ?>
			<?php if(check_privileges('equity-reports')==true) { ?>
            <li><a href="<?php echo site_url('reports/profitLoss');?>" class="btn">Profit Loss</a></li>
            <?php } ?>
			<?php //if($this->session->userdata('UserRoleID')== USER_ROLE_ADMINISTRATOR) { ?>
            <li><a href="<?php echo site_url('administration/subscription-report');?>" class="btn">Subscription report</a></li>
            <?php //} ?>
			
          </ol>
        </li>
        <?php } ?>
        <?php if(check_privileges('people-page')==true) { ?>
        <li class="dropdown <?php echo $PeopleSelectedclass;?>"> <a class="dropdown-toggle " href="<?php echo site_url('people-management');?>">People</a>
          <ol class="breadcrumb" id="">
            <?php /*if(check_privileges('insurance-company-page')==true) { ?>
              <?php <li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('insurance-company-management');?>" class="btn">Insurance Company</a></li>
              <li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('people-management');?>" class="btn">People Management</a></li>
              <?php } ?>*/?>
          </ol>
        </li>
        <?php } ?>
        <?php if(check_privileges('administration-page')==true) { ?>
        <li class="dropdown <?php echo $adminActiveclass;?>" id="AdministrationList" > <a class="dropdown-toggle btn" >Administration<b class="caret"></b></a>
          <?php } ?>
          <ol class="breadcrumb" <?php echo $showDroddownMenu ;?> id="Administration">
            <?php /*if(check_privileges('company-settings-page')==true ||  $this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) { ?>
              <li <?php echo $CompanySelectedclass;?>><a href="<?php echo site_url('company-settings');?>" class="btn">Company Settings</a></li>
              <?php } ?>
              <?php if(check_privileges('clients-page')==true) { ?>
              <li <?php echo $ClientSelectedclass;?>><a href="<?php echo site_url('client-management');?>" class="btn">Clients Management</a></li>
              <?php } ?>
              <?php if(check_privileges('vendors-page')==true) { ?>
              <li <?php echo $VendorSelectedclass;?>><a href="<?php echo site_url('vendor-management');?>" class="btn">Vendors Management </a></li>
              <?php } ?>
              
              <?php if(check_privileges('company-page')==true) { ?>
              <li <?php echo $CompanyManageSelectedclass;?>><a href="<?php echo site_url('administration/company-management');?>" class="btn">Company Management</a></li>
              <?php } */?>
            <?php if(check_privileges('users-page')==true) { ?>
            <li <?php echo $UserSelectedclass;?>><a href="<?php echo site_url('administration/user-management');?>" class="btn">User Management</a></li>
            <?php } ?>
            <?php if(check_privileges('privileges-page')==true) { ?>
            <li <?php echo $PrivilegesSelectedclass;?>><a href="<?php echo site_url('administration/privileges');?>" class="btn">Privileges Management</a></li>
            <?php } ?>
            <?php if(check_privileges('system-tips')==true) { ?>
            <li <?php echo $systemTipSelectedclass;?>><a href="<?php echo site_url('systemtip');?>" class="btn">System tips</a></li>
            <?php } ?>
            <?php if(check_privileges('access-admin-tools')==true) { ?>
            <li <?php echo $adminToolSelectedClass;?>><a href="<?php echo site_url('admin-tools');?>" class="btn">Admin Tools</a></li>
            <?php } ?>
            <?php if(check_privileges('announcement-page')==true) { ?>
            <li <?php echo $adminToolSelectedClass;?>><a href="<?php echo site_url('administration/announcement-management');?>" class="btn">Announcements</a></li>
            <?php } ?>
            <?php if(check_privileges('insurance-company-page')==true) { ?>
            <li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('insurance-company-management');?>" class="btn">Insurance Company</a></li>
            <?php } ?>
          </ol>
        </li>
        <?php if(check_privileges('business-cards-page')==true ) { ?>
        <li class="dropdown <?php echo $BusinessActiveclass;?>"  id="businessCard"  >
          <?php if(check_privileges('business-cards-page')==true ) { 

			if(check_privileges('business-categories')==true) { ?>
          <a class="dropdown-toggle btn" href="<?php echo site_url('cards/my_business_cards');?>">Business Cards</a>
          <?php }elseif(check_privileges('business-cards')==true) { ?>
          <a class="dropdown-toggle btn" href="<?php echo site_url('cards/my_business_cards');?>">Business Cards</a>
          <?php } ?>
          <?php } ?>
          <ol class="breadcrumb" <?php echo $showDroddownMenuCard ;?> id="businessCardList" >
            <?php if(check_privileges('business-cards')==true) { ?>
            <!--<li <?php //echo $listCardSelected;?> ><a href="<?php //echo site_url('list-business-cards');?>" class="btn">Business Card List</a></li>
			  <li <?php //echo $listCardSelected;?> ><a href="<?php echo site_url('cards/my_business_cards');?>" class="btn">My Business Card</a></li>-->
            
            <?php } ?>
            <?php /* if(check_privileges('business-cards')==true) { ?>
              <li <?php echo $cardSelectedclass;?> ><a href="<?php echo site_url('cards');?>" class="btn">Add Business Card</a></li>
              <?php } ?>
              <?php if(check_privileges('business-cards')==true) { ?>
              <li <?php echo $cardViewSelectedclass;?> ><a href="<?php echo site_url('cards/view');?>" class="btn">View Business Card</a></li>
              <?php
			} */?>
          </ol>
        </li>
        <?php }
		if(check_privileges('documents-page')==true){
		?>
        <?php /*<li <?php echo $documentSelectedclass;?> ><a class="btn last" href="<?php echo site_url('documents');?>" >Documents</a></li>*/?>
        <?php } ?>
      </ul>
    </div>
    <?php } ?>
    <?php /* if($this->session->userdata('user_id')!=''){ ?>
    <div class='header_mid JobCrapperHeaderContent'>
      <?php 
					$message = getSystemMessage();
					if(strlen($message)>310){ ?>
      <p><?php echo substr($message,0,310);?></p>
      <?php }else{
							echo $message;
					}
				?>
    </div>
    <?php }else { ?>
    <?php /*<div class='header_mid JobCrapperHeaderContent'>
	 <p >Release date of February 1st</p>
	</div>?>
    <?php } */?>
  </div>
  <!--end_container--> 
  
</div>

<?php
 if($this->session->userdata('user_id')!='' && (check_privileges('jobs-page')==true || check_privileges('vendors-page')==true || check_privileges('payments-page')==true || check_privileges('clients-page')==true || check_privileges('people-page')==true  )  && ($this->router->fetch_method()!='confirm_account' && $this->router->fetch_method()!='set_details' ) ){
?>
<div class="container">
<div class="row">
	<div class="col-md-100 top-margin siteSearch">
		<!--<input type="button" name="search" id="advanced_search" class="toggleAdvancedSearch" value="Site Search" />-->
		<?php include('advanced_search_forms.php');?>
		<div class="advanced_search_detail hidden" id="search-select-top-header">
			<div id='filters' class='sections'>
			
			</div>
		</div>
	</div>

	<div class="col-md-40 top-margin siteSearch">
		<div id="selected_filters">

		</div>
	</div>
</div>
</div>
<?php 
}
?>


<div class="modal fade" id="myModal_2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<?php 
//echo $this->router->fetch_method().'---'.$this->router->fetch_class()
//pr($PaymentExpenseRecords);
?>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<?php /* ?><script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script><?php */ ?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 

<script type="text/javascript">


function updateBusinessCardFilter(th){
	
	if($(th).val() == 'business' ){
		$('#advance_site_filter option[value="business_first_name"]').fadeOut();
		$('#advance_site_filter option[value="business_last_name"]').fadeOut();
		$('#site_search_header_div div[name="business_first_name"]').fadeOut();
		$('#site_search_header_div div[name="business_last_name"]').fadeOut();
	}else{
		$('#advance_site_filter option[value="business_first_name"]').fadeIn();
		$('#advance_site_filter option[value="business_last_name"]').fadeIn();
	}
	
	
}


var JobStatusHtml='<div class="dynamic_common_advance_filter SScommen_search" name="job_number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><select class="form-control" name="job_status_modal" id="job_status_modal"><option value="all_status" <?php if(!isset($_GET["job_status_modal"]) || $_GET["job_status_modal"]=='all_status'){ echo 'selected="selected"'; } ?>>All </option><option value="" <?php if(!isset($_GET["job_status_modal"]) || $_GET["job_status_modal"]==''){ echo 'selected="selected"'; } ?>>Active</option><option value="inactive" <?php if(isset($_GET["job_status_modal"]) && $_GET["job_status_modal"]=='inactive'){ echo 'selected="selected"'; } ?>>Inactive</option>';
			<?php    
			foreach($ASJobStatus	 as $status) { 
				$selectedJobStatus = '';  
				if( isset($_GET["job_status_modal"]) && $_GET["job_status_modal"] == $status['JobStatusID'] ) {
					$selectedJobStatus = 'selected="selected"';  
				}elseif(trim($status['JobStatusName'])=='Active'){
				continue;
					//$selectedJobStatus = 'selected="selected"';  
				}  
			?>
			JobStatusHtml+='<option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>';
			<?php } ?>
JobStatusHtml+='</select></div></div></div>';

var JobNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="job_number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><input type="text" class="form-control job_number_auto job_number ui-autocomplete-input ui-autocomplete-loading" name="job_number" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('job_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var ClientHtml='<div class="dynamic_common_advance_filter SScommen_search" name="client"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control clients_auto ui-autocomplete-input ui-autocomplete-loading dropdown_arrow" name="client_name" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('client_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var RepHtml='<div class="dynamic_common_advance_filter SScommen_search" name="rep"><div class=" col-md-20 side_srch" ><label class="col-md-40">Rep :</label> <div class="sidesrch_select"><input type="text" class="form-control sales_rep_auto ui-autocomplete-input ui-autocomplete-loading" name="repname" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('repname'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var ReportRepHtml='<div class="dynamic_common_advance_filter SScommen_search" name="report_rep"><div class=" col-md-20 side_srch" ><label class="col-md-40">Sales Rep :</label> <div class="sidesrch_select"><input type="text" class="form-control sales_rep_auto ui-autocomplete-input ui-autocomplete-loading" placeholder="All Rep" name="report_repname" onblur="setSiteFilter(\'report\')" value="<?php echo $this->input->get('report_repname'); ?>" /></div></div></div>';
//<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>
var Contracthtml='<div class="dynamic_common_advance_filter SScommen_search" name="contract"><div class=" col-md-20 side_srch" ><label class="col-md-40">Contract$ Min:</label> <div class="sidesrch_select"><input type="text" class="form-control ui-autocomplete-input ui-autocomplete-loading" name="contract_amt_min" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('contract_amt_min'); ?>"  /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max :</label> <div class="sidesrch_select"><input type="text" class="form-control ui-autocomplete-input ui-autocomplete-loading" name="contract_amt_max" onblur="setSiteFilter(\'job\')" value="<?php echo $this->input->get('contract_amt_max'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var Daterange='<div class="dynamic_common_advance_filter SScommen_search" name="date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Start :</label> <div class="sidesrch_select"><input type="text" class="form-control" name="SSstart_date" id="start_date_job" onblur="setSiteFilter(\'SSstart_date\')" value="<?php echo $this->input->get('SSstart_date'); ?>" /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select"><input type="text" class="form-control" name="SSend_date" id="end_date_job" onblur="setSiteFilter(\'SSend_date\')" value="<?php echo $this->input->get('SSend_date'); ?>" /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div> </div>'; 


var VendorNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="vendor_name" onblur="setSiteFilter(\'Vendor_Name\')" value="<?php echo $this->input->get('vendor_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorNickNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Nick_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Nick Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_nick_name" onblur="setSiteFilter(\'vendor_nick_name\')" value="<?php echo $this->input->get('vendor_nick_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_email" onblur="setSiteFilter(\'vendor_email\')" value="<?php echo $this->input->get('vendor_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorAddressHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Address"><div class=" col-md-20 side_srch" ><label class="col-md-40">Address :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_address" onblur="setSiteFilter(\'vendor_address\')" value="<?php echo $this->input->get('vendor_address'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorCityHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_City"><div class=" col-md-20 side_srch" ><label class="col-md-40">City :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_city" onblur="setSiteFilter(\'vendor_city\')" value="<?php echo $this->input->get('vendor_city'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';



var VendorStateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_State"><div class=" col-md-20 side_srch" ><label class="col-md-40">State :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_state" onblur="setSiteFilter(\'vendor_state\')" value="<?php echo $this->input->get('vendor_state'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorZipcodeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Zipcode"><div class=" col-md-20 side_srch" ><label class="col-md-40">Zip :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_zipcode" onblur="setSiteFilter(\'vendor_zipcode\')" value="<?php echo $this->input->get('vendor_zipcode'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var VendorPhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="Vendor_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="vendor_phone_number" id="vendor_phone_number" onblur="setSiteFilter(\'vendor_phone_number\')" value="<?php echo $this->input->get('vendor_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSclientNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class="client_name_auto form-control " name="SSclient_name" onblur="setSiteFilter(\'SSclient_Name\')" value="<?php echo $this->input->get('SSclient_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SSclientEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_email" onblur="setSiteFilter(\'SSclient_email\')" value="<?php echo $this->input->get('SSclient_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SSclientAddressHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Address"><div class=" col-md-20 side_srch" ><label class="col-md-40">Address :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_address" onblur="setSiteFilter(\'SSclient_address\')" value="<?php echo $this->input->get('SSclient_address'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSclientCityHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_City"><div class=" col-md-20 side_srch" ><label class="col-md-40">City :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_city" onblur="setSiteFilter(\'SSclient_city\')" value="<?php echo $this->input->get('SSclient_city'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSclientStateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_State"><div class=" col-md-20 side_srch" ><label class="col-md-40">State :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_state" onblur="setSiteFilter(\'SSclient_state\')" value="<?php echo $this->input->get('SSclient_state'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSclientZipcodeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Zipcode"><div class=" col-md-20 side_srch" ><label class="col-md-40">Zip :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_zipcode" onblur="setSiteFilter(\'SSclient_zipcode\')" value="<?php echo $this->input->get('SSclient_zipcode'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSclientPhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSclient_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSclient_phone_number" id="SSclient_Phone_Number" onblur="setSiteFilter(\'SSclient_phone_number\')" value="<?php echo $this->input->get('SSclient_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSpeopleNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Name"><div class=" col-md-20 side_srch" ><label class="col-md-40">Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class="people_name_auto form-control " name="SSpeople_name" onblur="setSiteFilter(\'SSclient_Name\')" value="<?php echo $this->input->get('SSpeople_name'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SSpeopleEmailHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Email"><div class=" col-md-20 side_srch" ><label class="col-md-40">Email :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSpeople_email" onblur="setSiteFilter(\'SSclient_email\')" value="<?php echo $this->input->get('SSpeople_email'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';



var SSpeopleTypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_type"><div class=" col-md-20 side_srch_FILTER" ><label class="col-md-40">Role :</label> <div class="sidesrch_select_FILTER"><select name="SSpeople_type[]"  id="SSpeople_type" class=" form-control " multiple > <?php 
foreach($CompanyRole as $comRole) { 
$selected='';
if( in_array($comRole['ID'], $_GET["SSpeople_type"]) ){  $selected= 'selected="selected"';} ?><option value="<?php echo $comRole['ID'];?>" <?php echo $selected;?>><?php echo $comRole['Label'];?></option><?php } ?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SSpeoplePhoneNumberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SSpeople_Phone_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Phone Number :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SSpeople_phone_number" id="SSpeople_Phone_Number" onblur="setSiteFilter(\'SSpeople_phone_number\')" value="<?php echo $this->input->get('SSpeople_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


/* var SS_AccountHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SS_account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Type :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_account" onblur="setSiteFilter(\'SS_account\')" value="<?php echo $this->input->get('SS_account'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */

var SS_AccountTypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="SS_Account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Account Type :</label> <div class="sidesrch_select"><select name="AccountType" id="AccountType" class="form-control select_dropdown paymentaccount_dropdown" onchange="select_search_area(\'FinanceOpt\')"    data-parsley-error-message=""><option value="">Select Type</option>';
//<option value="">Chart of Accounts</option>
<?php

foreach($SSAccountlist_group as $AccountGroupkey => $AccountGroupValue){ ?>
	SS_AccountTypeHtml+='<optgroup label="<?php echo $AccountGroupkey ?>">';
	<?php 
	foreach($AccountGroupValue as $acCat=>$accountList){ 
		$selectedtext =  "";
	
		if($acCat==$_GET['AccountType']){
		 $selectedtext = "selected" ;
		}
		?>
		SS_AccountTypeHtml+='<option value="<?php echo $acCat;?>" data-acType="<?php echo $AccountGroupkey ?>" <?php echo $selectedtext;?> <?php echo $selectedtext;?>  ><?php echo $accountList;?></option>';
	<?php } ?>
	SS_AccountTypeHtml+='</optgroup">';
<?php } ?>

SS_AccountTypeHtml+='</select></div></div></div>';


//var SS_AccountHtml = getAccountHtml();


<!--<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>-->

var SS_Finance_DateHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_Finance_Date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Date Start :</label> <div class="sidesrch_select datepicker_field"><input autocomplete="off" type="text" id="start_date_job" class=" form-control " name="SS_finance_start_date" onblur="setSiteFilter(\'SS_finance_start_date\')" value="<?php echo $this->input->get('SS_finance_start_date'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select datepicker_field"><input autocomplete="off" type="text" class=" form-control " id="end_date_job" name="SS_finance_end_date" onblur="setSiteFilter(\'SS_finance_end_date\')" value="<?php echo $this->input->get('SS_finance_end_date'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SS_FinancePaymentCategoryHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinancePaymentCategory"><div class=" col-md-30 side_srch" ><label class="col-md-40">Payment Category :</label> <div class="sidesrch_select"><select name="SS_finance_payment_category" class="form-control  select_dropdown paymentcategory_dropdown" data-parsley-error-message=""><option value="">Select</option>';

<?php
foreach($PaymentExpenseRecords as $AccountGroupkey => $AccountGroupValue){?>
	SS_FinancePaymentCategoryHtml+='<optgroup label="<?php echo key($AccountGroupValue);?>">';
	<?php
	foreach($AccountGroupValue[key($AccountGroupValue)] as $expense_key=>$expenseval){ 
	$selectedtext =  "";
	if($expenseval['EntityID']==$_GET['SS_finance_payment_category']){
	 $selectedtext = "selected" ;
	}?>
	SS_FinancePaymentCategoryHtml+='<option value="<?php echo $expenseval['EntityID'];?>" <?php echo $selectedtext;?> ><?php echo $expenseval['Name'];?></option>';
	<?php 
	}?>
	SS_FinancePaymentCategoryHtml+='</optgroup>';
	<?php
	}
	
?>
SS_FinancePaymentCategoryHtml+='</select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SS_FinancePayeeHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinancePayee"><div class=" col-md-20 side_srch" ><label class="col-md-40">Payee :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control finance_payee_auto" name="SS_finance_payee" onblur="setSiteFilter(\'SS_finance_payee\')" value="<?php echo $this->input->get('SS_finance_payee'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SS_FinanceCheckHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceCheck"><div class=" col-md-20 side_srch" ><label class="col-md-40">Check Min:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_finance_check_min" onblur="setSiteFilter(\'SS_finance_check_min\')" value="<?php echo $this->input->get('SS_finance_check_min'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_finance_check_max" onblur="setSiteFilter(\'SS_finance_check_max\')" value="<?php echo $this->input->get('SS_finance_check_max'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var SS_FinanceJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceJob"><div class=" col-md-20 side_srch" ><label class="col-md-40">Job # :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_finance_job" onblur="setSiteFilter(\'SS_finance_job\')" value="<?php echo $this->input->get('SS_finance_job'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SS_FinanceClientJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceClient"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class="finance_name_auto  form-control " name="SS_finance_client" onblur="setSiteFilter(\'SS_finance_client\')" value="<?php echo $this->input->get('SS_finance_client'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var SS_FinanceAmountJobHtml='<div class="dynamic_common_advance_filter SScommen_search financial_addtional_filter" name="SS_FinanceAmount"><div class=" col-md-20 side_srch" ><label class="col-md-40">Amount Min:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_finance_amount_min" onblur="setSiteFilter(\'SS_finance_amount_min\')" value="<?php echo $this->input->get('SS_finance_amount_min'); ?>" ></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">Max:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="SS_finance_amount_max" onblur="setSiteFilter(\'SS_finance_amount_max\')" value="<?php echo $this->input->get('SS_finance_amount_max'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

<?php

$report_from = ($this->input->get('report_from')!='')?$this->input->get('report_from'):date("m/d/Y", strtotime("-1 month", strtotime(date("Y-m-d"))) );
$report_to = ($this->input->get('report_to')!='')?$this->input->get('report_to'):date("m/d/Y");
?>

var SS_ReportDateHtml='<div class="dynamic_common_advance_filter SScommen_search" name="report_date"><div class=" col-md-20 side_srch" ><label class="col-md-40">Start: </label> <div class="sidesrch_select datepicker_field1"><input type="text" class="form-control" name="report_from" id="start_date_job" onblur="setSiteFilter(\'report_from\')" value="<?php echo $report_from; ?>" /></div></div><div class=" col-md-20 side_srch" ><label class="col-md-40">End :</label> <div class="sidesrch_select datepicker_field1"><input type="text" class="form-control" name="report_to" id="end_date_job" onblur="setSiteFilter(\'report_to\')" value="<?php echo $report_to; ?>" /></div></div> </div>'; 

//<div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div>

/* Business Card page searching variables */

var business_FirstNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_first_name"><div class="col-md-15 side_srch" ><label>First Name: &nbsp;</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="first_name" onblur="setSiteFilter(\'first_name\')" value="<?php  echo $_GET['first_name'] ; ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';


var business_LastNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_last_name"><div class="col-md-15 side_srch"><label>Last Name: &nbsp;</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="last_name" onblur="setSiteFilter(\'last_name\')" value="<?php echo $this->input->get('last_name'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var business_CompanyNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_company"><div class=" col-md-20 side_srch" ><label>Company Name: &nbsp;</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="company" onblur="setSiteFilter(\'company\')" value="<?php echo $this->input->get('company'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';



var business_TradeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_trade"><div class=" col-md-15 side_srch" ><label>Trade: &nbsp;</label> <div class="sidesrch_select"><select name="profile_skill" class="form-control"><option value=""> Select Trade</option><?php echo AllTrades();?></select></div></div> <div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div> <div class="dynamic_common_advance_filter SScommen_search" name="trade"><div class=" col-md-10 side_srch upper_btns_cards_business " > <a href="#" data-target="#example-content" data-toggle="modal" id="selectTradeFilter">Select Trade</a>   </div></div></div>';
/* var business_TypeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_type"><div class=" col-md-20 side_srch" ><label class="col-md-40">Type:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="type" onblur="setSiteFilter(\'type\')" value="<?php echo $this->input->get('type'); ?>" ></div></div></div>'; */

var business_RoleNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_role"><div class=" col-md-15 side_srch" ><label>Role: &nbsp;</label> <div class="sidesrch_select"><select name="role" class="form-control"><option value=""> Select Role</option><?php foreach($profileCategoryMain as $comRole) { ?><option value="<?php echo $comRole['ID']; ?>" <?php if ($_GET['role']==$comRole['ID']){echo "selected";}?>> <?php echo $comRole['Label']; ?></option><?php }?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var business_StateNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_State"><div class=" col-md-10 side_srch" ><label>State: </label> <div class="sidesrch_select"><select name="state" class="form-control" id="businessStateDropdown" onchange="statedrodown(this);"><option value=""> Select State</option><?php echo LeadState(); ?><input type="hidden" name="tabs" value="<?php echo $_GET['tabs'];?>"/></select></div></div></div>';

 var business_CityNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_city"><div class=" col-md-15 side_srch" ><label>City: &nbsp;</label> <div class="sidesrch_select"><select name="city" class="form-control" id="business_city_dropdown" ><option> Select City</option><?php //echo Leadcity(); ?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; 


/*  var business_CityNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_City"><div class=" col-md-20 side_srch" ><label>City:</label> <div class="sidesrch_select"><input type="text" name="city" class=" vendor_name_auto form-control "/></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */

var business_ZipcodeNameHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_Zipcode"><div class=" col-md-10 side_srch" ><label>Zipcode:&nbsp; </label> <div class="sidesrch_select"><input type="text" name="zipcode" class=" vendor_name_auto form-control" value="<?php echo $this->input->get('zipcode'); ?>"/></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>';

var business_TypeHtml='<div class="dynamic_common_advance_filter SScommen_search" name="business_Zipcode"><div class=" col-md-12 side_srch" ><label>Type:&nbsp; </label> <div class="sidesrch_select"><select class="form-control" name="search_type" onchange="updateBusinessCardFilter(this)">	  <option value="">All</option> <option value="user" <?php if($_GET['search_type']=='user') {
	  echo "selected"; }?>>User</option> <option value="business" <?php if($_GET['search_type']=='business') {
	  echo "selected"; }?>>Business</option></select></div></div></div>';


<?php

$loaddefault = 0;

if($this->router->fetch_method()=='index' && $this->router->fetch_class()=='jobs'){
?>
select_search_area('Job');
$('#ASpage_name').val('Job');
//$("#site_export_link").attr('href','<?php echo base_url('jobs/export_jobs/'.$_GET['AccountID'].'?'.$_SERVER["QUERY_STRING"]); ?>');
<?php
}

if($this->router->fetch_method()=='index' && $this->router->fetch_class()=='vendor'){

?>
select_search_area('Vendor');
$('#ASpage_name').val('Vendor');
<?php
}

if($this->router->fetch_method()=='index' && $this->router->fetch_class()=='client'){
?>
select_search_area('Client');
$('#ASpage_name').val('Client');
<?php
}
if($this->router->fetch_method()=='index' && $this->router->fetch_class()=='people'){
?>
select_search_area('People');
$('#ASpage_name').val('People');
<?php
}
if(($this->router->fetch_method()=='index' || $this->router->fetch_method()=='accounts' ) && $this->router->fetch_class()=='payments'){

$Actypename = getAccountType();

//pr($Actypename);die();
?>
//select_search_area('Finance');
select_search_area('Finance');
$('#ASpage_name').val('Finance');
$('#AccountType').val('<?php echo $Actypename;?>');
//$("#site_export_link").attr('href','<?php echo base_url('payments/export_payments/'.$_GET['AccountID'].'?'.$_SERVER["QUERY_STRING"]); ?>');
<?php
}

if($this->router->fetch_method()=='commission' && $this->router->fetch_class()=='reports'){
?>
$('#ASpage_name').val('reports');
$('#report_status_modal').val('reports_commission');
select_search_area('reports');
<?php
$loaddefault = 1;
}

if($this->router->fetch_method()=='jobs' && $this->router->fetch_class()=='reports'){
?>
$('#ASpage_name').val('reports');
$('#report_status_modal').val('reports_jobs');
select_search_area('reports');


<?php
$loaddefault = 1;
}

if($this->router->fetch_method()=='profitLoss' && $this->router->fetch_class()=='reports'){
?>
$('#ASpage_name').val('reports');
$('#report_status_modal').val('reports_profit');
select_search_area('reports');
<?php
$loaddefault = 1;
}

if($this->router->fetch_method()=='subscription_report' && $this->router->fetch_class()=='users'){
?>
$('#ASpage_name').val('reports');
$('#report_status_modal').val('reports_subscription');
select_search_area('reports');
<?php
$loaddefault = 1;
}



if($this->router->fetch_method()=='my_business_cards' && $this->router->fetch_class()=='cards'){
?>
$('#ASpage_name').val('business_card');
select_search_area('business_card');

<?php
}



?>
var Job=Client=Rep=Contract=Dated=Vendor_Name=Vendor_Nick_Name=Vendor_Email=Vendor_Address=Vendor_Phone_Number=SSclient_Name=SSclient_Email=SSclient_Address=SSclient_City=SSclient_State=SSclient_Zipcode=SSclient_Phone_Number=SSpeople_Name=SSpeople_Email=SSpeople_type=SSpeople_Phone_Number=SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=Vendor_City=Vendor_State=Vendor_Zipcode=report_date=report_rep=business_State=0;




var openedreprot = 0; 
function select_search_area(section, special = 0){
$( "#export" ).show();
$("#advance_site_filter").show();

Job=Client=Rep=Contract=Dated=Vendor_Name=Vendor_Nick_Name=Vendor_Email=Vendor_Address=Vendor_Phone_Number=SSclient_Name=SSclient_Email=SSclient_Address=SSclient_City=SSclient_State=SSclient_Zipcode=SSclient_Phone_Number=SSpeople_Name=SSpeople_Email=SSpeople_type=SSpeople_Phone_Number=SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=Vendor_City=Vendor_State=Vendor_Zipcode=report_date=business_State=0;
//
<?php
if(isset($_GET["report_repname"])){
?>
report_rep=1;
<?php
}else{
?>
report_rep=0;
<?php
}
?>

<?php
if(isset($_GET["report_from"])){
?>
report_date=1;
<?php
}else{
?>
report_date=0;
<?php
}
?>

if(special==1){
report_rep=0;
report_date=0;
}



	$("#report_status_opt_div").hide();
	$("#job_status_opt_div").hide();
	
	if(section!='reports' ){
	$("#report_status_modal").val('');
	}
	
	
	if(section=='Job'){
	$("#site_search_form").attr('action','<?php echo site_url('jobs');?>');
	$(".SScommen_search").remove();
	$("#job_status_opt_div").show();
	$(".job_search").show();
	//$(".vendor_search_filter").prop('disable',true);
	$("#job_status_modal").prop('disable',false);
	
	//$(".vendor_search_filter").attr('disable','disabled');
	$("#job_status_modal").removeAttr('disabled'); /* */
	
	
	
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option><option value="job_number" >Job#</option><option value="client" >Client</option><option value="rep">Rep</option><option value="contract">Contract$</option><option value="date">Date</option>')
    .val('');
	
	
	}else
	if(section=='reports' ){
	$reportOpt = $("#report_status_modal :selected").val();
	
	<?php
	if(isset($_GET["report_repname"])){
	?>
	//report_rep=1;
	<?php
	}?>
	
	//report_rep=0;
	//alert('dsf');
	$("#report_status_opt_div").show();
	$(".SScommen_search").remove();
	
	$("#advance_site_filter").show();
	
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option>')
    .val('');
	
	if($reportOpt=='reports_commission'){
	openedreprot = 1;
	
	$("#site_search_form").attr('action','<?php echo site_url('reports/commission');?>');
	morefilter_on_change('SS_jobstatus');
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option><option value="report_rep">Sales Rep</option>')
    .val('');
	morefilter_on_change('report_date');
	morefilter_on_change('report_rep');
	}else
	if($reportOpt=='reports_jobs'){openedreprot = 1;
	$("#site_search_form").attr('action','<?php echo site_url('reports/jobs');?>');
	morefilter_on_change('SS_jobstatus');
	
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option><option value="report_rep">Sales Rep</option>')
    .val('');
	
	morefilter_on_change('report_date');
	morefilter_on_change('report_rep');
	
	}else
	if($reportOpt=='reports_profit'){openedreprot = 1;
	$("#site_search_form").attr('action','<?php echo site_url('reports/profitLoss');?>');
	$("#advance_site_filter").hide();
	morefilter_on_change('report_date');
	}else	
	if($reportOpt=='reports_subscription'){openedreprot = 1;
	$("#site_search_form").attr('action','<?php echo site_url('administration/subscription-report');?>');
	
	$("#advance_site_filter").hide();
	
	}else{
	openedreprot = 0;
	}
	
	//$("#site_search_form").attr('action','<?php echo site_url('jobs');?>');
	//if(openedreprot == 0 ){}
	
	
	
	}
	else if(section=='Vendor'){
	$("#site_search_form").attr('action','<?php echo site_url('vendor-management');?>');
	
	$(".SScommen_search").remove();
	$(".vendor_search").show();
	$("#job_status_opt_div").hide();
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option>			<option value="Vendor_Name" >Name</option>			<option value="Vendor_Nick_Name" >Nick Name</option>			<option value="Vendor_Email">Email Address</option>			<option value="Vendor_Address">Address</option><option value="Vendor_City">City</option>	<option value="Vendor_State">State</option><option value="Vendor_Zipcode">Zip Code</option>		<option value="Vendor_Phone_Number">Phone Number</option>')
    .val('');
	$("#job_status_modal").prop('disable',true);
	$("#job_status_modal").attr('disable','disabled');
	}else if(section=='Client'){
	
	$("#site_search_form").attr('action','<?php echo site_url('client-management');?>');
	$(".SScommen_search").remove();
	$("#job_status_opt_div").hide();
	
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option> <option value="SSclient_Name" >Name</option> <option value="SSclient_Email">Email Address</option> <option value="SSclient_Address">Address</option><option value="SSclient_City">City</option><option value="SSclient_State">State</option><option value="SSclient_Zipcode">Zip Code</option>	<option value="SSclient_Phone_Number">Phone Number</option>')
    .val('');
	$("#job_status_modal").prop('disable',true);
	$("#job_status_modal").attr('disable','disabled');
	}else if(section=='People'){
	
	$("#site_search_form").attr('action','<?php echo site_url('people-management');?>');
	$(".SScommen_search").remove();
	$("#job_status_opt_div").hide();
	
	$("#advance_site_filter").find('option')
    .remove()
    .end()
    .append('<option value="" selected="selected">Select Filter</option> <option value="SSpeople_Name" >Name</option> <option value="SSpeople_Email">Email Address</option> <option value="SSpeople_type">Role</option>	<option value="SSpeople_Phone_Number">Phone Number</option>')
    .val('');
	$("#job_status_modal").prop('disable',true);
	$("#job_status_modal").attr('disable','disabled');
	}else if(section=='Finance' || section=='FinanceOpt' || section=='FinanceAcc' ){
	
		
		
		if(section=='FinanceAcc'){
			SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
			//morefilter_on_change('SS_Account');
			
			if($(".finalaccountnumber").val()!=''){
			$("#site_search_form").attr('action','<?php echo site_url('payments/index?AccountID=');?>'+$(".finalaccountnumber").val());
			$("#advance_site_filter").find('option')
			.remove()
			.end()
			.append('<option value="" selected="selected">Select Filter</option><option value="SS_Finance_Date">Date</option> <option value="SS_FinancePaymentCategory">Payment Category</option>	<option value="SS_FinancePayee">Payee</option><option value="SS_FinanceCheck">Check</option><option value="SS_FinanceJob">Job#</option><option value="SS_FinanceClient">Client Name</option><option value="SS_FinanceAmount">Amount</option>')
			.val('');
			}else{
			$(".financial_addtional_filter").remove();
			SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
			//$("#siteSearchAppendArea").html('');
			//morefilter_on_change('SS_AccountType');
			
			$("#advance_site_filter").find('option')
			.remove()
			.end()
			.append('<option value="" selected="selected">Select Filter</option>')
			.val('');
			
			}
		
		
		}else
		if(section=='FinanceOpt'){
			
			morefilter_on_change('SS_Account');
			SS_AccountType=SS_Account=SS_Finance_Date=SS_FinancePaymentCategory=SS_FinancePayee=SS_FinanceCheck=SS_FinanceJob=SS_FinanceClient=SS_FinanceAmount=0;
			/* $("#siteSearchAppendArea").html('');
			morefilter_on_change('SS_AccountType'); */
			
			$("#advance_site_filter").find('option')
			.remove()
			.end()
			.append('<option value="" selected="selected">Select Filter</option>')
			.val('');
			
		}else{
		
		$("#site_search_form").attr('action','<?php echo site_url('payments/index');?>');
		$(".SScommen_search").remove();
		$("#job_status_opt_div").hide();
		
		morefilter_on_change('SS_AccountType');
		
		$("#advance_site_filter").find('option')
		.remove()
		.end()
		.append('<option value="" selected="selected">Select Filter</option>')
		.val('');	
		//alert($(".paymentaccount_dropdown :selected").val());
		$("#job_status_modal").prop('disable',true);
		$("#job_status_modal").attr('disable','disabled');
		
		}
	
	
	
	
	
	}else if(section=='business_card'){
		
		$( "#export" ).hide();
		$("#site_search_form").attr('action','<?php echo site_url('cards/my_business_cards');?>');
		
		
		
		$(".SScommen_search").remove();
		$("#job_status_opt_div").hide();
		//morefilter_on_change('business_City');
		morefilter_on_change('business_type');
		morefilter_on_change('business_State');
		
		$("#advance_site_filter").find('option')
		.remove()
		.end()
		.append('<option value="">Select Filter</option> <option value="business_first_name" style="display: block;">First Name</option><option value="business_last_name">Last Name</option>  <option value="business_company">Company</option> <option value="business_trade">Trade</option> <option value="business_role">Role</option>  <option value="business_city">City</option><option value="business_Zipcode">Zipcode</option></select>')
		.val('');
		$("#job_status_modal").prop('disable',true);
		$("#job_status_modal").attr('disable','disabled');
		
		
	}
/* SS_Account,SS_Finance_Date, SS_FinancePaymentCategory, SS_FinancePayee, SS_FinanceCheck, SS_FinanceJob, SS_FinanceClient, SS_FinanceAmount
 */

	
}

/* function display_options(opt){

	if(opt=='job_number'){
	$( "#job_number_div" ).show();
	}else{
	$( "#job_number_div" ).hide();
	}

} */

function setSiteFilter(pagename){

/* if(pagename=='job'){
$("#site_search_form").submit();

location.href = '';
} */

////$( ".site_search_header_div" ).append( "<p>Test</p>" );

}


/*SS_Account,SS_Finance_Date, SS_FinancePaymentCategory, SS_FinancePayee, SS_FinanceCheck, SS_FinanceJob, SS_FinanceClient, SS_FinanceAmount
 var FianceAccountNUmberHtml='<div class="dynamic_common_advance_filter SScommen_search" name="FinanceAccount_Number"><div class=" col-md-20 side_srch" ><label class="col-md-40">Client :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" form-control " name="FinanceAccount_Number" onblur="setSiteFilter(\'finance_account_number\')" value="<?php echo $this->input->get('vendor_phone_number'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedSearchHtml(this);">X</a></div></div>'; */


/* <div class=" col-md-20 side_srch" ><label class="col-md-40">Start :</label> <input type="text" name=""> &nbsp; <label class="col-md-40" class="form-control">Start :</label> <input type="text" name=""  class="form-control"> */
function changemultiselect(){
	if($('#SSpeople_type').length){
	$('#SSpeople_type').multiselect({
			buttonText: function(options) {
				if (options.length == 0) {
				  return 'None selected ';
				}

				else if (options.length > 1) {
				  return options.length + ' selected ';
				}else {
				  var selected = '';
				  options.each(function() {
					selected += $(this).text() + ', ';
				  });
				  return selected.substr(0, selected.length -2) + ' ';
				}
			  },	

		});
		}
}
   
$(function() {
    
changemultiselect();
	
<?php 
$allfieldssearch = array('job_number'=>'job_number', 'client_name'=>'client','report_repname'=>'report_rep', 'repname'=>'rep', 'contract_amt_min'=>'contract', 'SSstart_date'=>'date', 'vendor_name'=>'Vendor_Name', 'vendor_nick_name'=>'Vendor_Nick_Name', 'vendor_email'=>'Vendor_Email', 'vendor_address'=>'Vendor_Address','vendor_city'=>'Vendor_City','vendor_state'=>'Vendor_State','vendor_zipcode'=>'Vendor_Zipcode', 'vendor_phone_number'=>'Vendor_Phone_Number', 'SSclient_name'=>'SSclient_Name', 'SSclient_email'=>'SSclient_Email', 'SSclient_address'=>'SSclient_Address','SSclient_city'=>'SSclient_City','SSclient_state'=>'SSclient_State','SSclient_zipcode'=>'SSclient_Zipcode', 'SSclient_phone_number'=>'SSclient_Phone_Number','SSpeople_name'=>'SSpeople_Name','SSpeople_email'=>'SSpeople_Email','SSpeople_type'=>'SSpeople_type','SSpeople_phone_number'=>'SSpeople_Phone_Number','AccountID'=>'SS_Account','entityid'=>'SS_Account','SS_finance_start_date'=>'SS_Finance_Date','SS_finance_payment_category'=>'SS_FinancePaymentCategory','SS_finance_payee'=>'SS_FinancePayee','SS_finance_check_min'=>'SS_FinanceCheck','SS_finance_job'=>'SS_FinanceJob','SS_finance_client'=>'SS_FinanceClient','SS_finance_amount_min'=>'SS_FinanceAmount','first_name'=>'business_first_name','last_name'=>'business_last_name','company'=>'business_company','profile_skill'=>'business_trade','role'=>'business_role','zipcode'=>'business_Zipcode','city'=>'business_city','report_from'=>'report_date'
 );
if(!empty($_GET)){
foreach($allfieldssearch as $getkey=>$getvalue){ 
if(isset($_GET[$getkey])){
if(($getkey=='entityid' || $getkey=='AccountID') && $_GET[$getkey]!=''){
?>

select_search_area('FinanceOpt');
select_search_area('FinanceAcc');
<?php
}

?>
morefilter_on_change('<?php echo $getvalue;?>');
<?php

}

?>

<?php }
}

?>
});

function showHideFilter(){
	//$("#advance_site_filter").show();
	//alert($("#advance_site_filter").find('option:visible').length);
	var visiblecount=totcount = 0;
	$('#advance_site_filter').find('option').each(function(){
		if($(this).css('display') != 'none'){
			visiblecount++;
		}
		totcount++;
	 });
	
	if(visiblecount>1){
	$("#advance_site_filter").show();
	}else{
	$("#advance_site_filter").hide();
	}
	
	
}

var citydropdown=true;
function morefilter_on_change(currentElement){
//alert(currentElement);

//switch section for appending html
		$('#advance_site_filter option[value="'+currentElement+'"]').fadeOut().promise().then(function(){
		showHideFilter();
		});
		$("#advance_site_filter").val($("#advance_site_filter option:first").val());
		
		//alert($("#advance_site_filter").find('option:visible').length);
		
		
		
		switch (currentElement) {
			case 'job_number':
				if(Job==0){
					$('#siteSearchAppendArea').append(JobNumberHtml);
					Job=1;
					
					<!--Quick Search Client Name and Job# --> 
					$('.job_number_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
								   job_no: request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											label: item.JobNumber  ,
											value: item.JobNumber ,
											data : item
								
										}
									}));
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
							
					  });
					  
					  
					  
				}
				break;
			case 'client':
				if(Client==0){
					$('#siteSearchAppendArea').append(ClientHtml);
					Client=1;
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.clients_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
							//url : '<?php echo site_url('jobs/auto_complete_client');?>',
								url : '<?php echo site_url('jobs/getClientAutoComplete');?>',
								dataType: "json",
								method: 'post',
								data: {
									autocomplate_search_type: 'client_searching',
								   job_client: isClicked?'':request.term,
								   <?php
								   if($this->input->get('client_job') !=''){
								   ?>
								   clientname:'<?php echo $this->input->get('client_job');?>',
								   <?php
								   }
								   if($this->input->get('showleads') =='on'){
								   ?>
								   showleads:'<?php echo $this->input->get('showleads');?>',
								   <?php
								   }
								   if($this->input->get('showcappeds') =='on'){
								   ?>
								   showcappeds:'<?php echo $this->input->get('showcappeds');?>',
								   <?php
								   }
								   if($this->input->get('job_status_modal') !=''){
								   ?>
								   job_status:'<?php echo $this->input->get('job_status_modal');?>',
								   <?php
								   }
								   if($this->input->get('repname') !=''){
								   ?>
								   repname:'<?php echo $this->input->get('repname');?>',
								   <?php
								   }
								   if($this->input->get('job_number') !=''){
								   ?>
								   job_number:'<?php echo $this->input->get('job_number');?>',
								   <?php
								   }
								    if($this->input->get('contract_amt_min') !=''){
								   ?>
								   contract_amt_min:'<?php echo $this->input->get('contract_amt_min');?>',
								   <?php
								   }
								   if($this->input->get('contract_amt_max') !=''){
								   ?>
								   contract_amt_max:'<?php echo $this->input->get('contract_amt_max');?>',
								   <?php
								   }
								   if($this->input->get('SSstart_date') !=''){
								   ?>
								   SSstart_date:'<?php echo $this->input->get('SSstart_date');?>',
								   <?php
								   }
								   
								   if($this->input->get('SSend_date') !=''){
								   ?>
								   SSend_date:'<?php echo $this->input->get('SSend_date');?>',
								   <?php
								   }
								   
								   ?>
								   
								   //activejobclient:'yes',
								},
								 success: function( data ) {
								console.dir(data);
								 if(data == null){
									  var result = [
									   {
									   label: 'No records found', 
									   value: response.term
									   }
									 ];
									   response(result);
									 }
									 else{
										 response( $.map( data, function( item ) {
											return {
												label: item.Name  ,
												value: item.Name ,
													data : item
									
											}
										}));
									}
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.clients_auto').autocomplete('search').addClass('dropdown_arrow');
					});
					
				}
				
				break;
			case 'rep':
				if(Rep==0){
					$('#siteSearchAppendArea').append(RepHtml);
					Rep=1;
					
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.sales_rep_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/getClientAutoComplete');?>',
								dataType: "json",
								method: 'post',
								data: {
								  // repname: isClicked?'':request.term,
								  autocomplate_search_type: 'sales_rep_searching',
								  job_client: isClicked?'':request.term,
								   <?php
								   if($this->input->get('client_job') !=''){
								   ?>
								   clientname:'<?php echo $this->input->get('client_job');?>',
								   <?php
								   }
								   if($this->input->get('showleads') =='on'){
								   ?>
								   showleads:'<?php echo $this->input->get('showleads');?>',
								   <?php
								   }
								   if($this->input->get('showcappeds') =='on'){
								   ?>
								   showcappeds:'<?php echo $this->input->get('showcappeds');?>',
								   <?php
								   }
								   if($this->input->get('job_status_modal') !=''){
								   ?>
								   job_status:'<?php echo $this->input->get('job_status_modal');?>',
								   <?php
								   }
								   if($this->input->get('client_name') !=''){
								   ?>
								   client_name:'<?php echo $this->input->get('client_name');?>',
								   <?php
								   }
								   if($this->input->get('job_number') !=''){
								   ?>
								   job_number:'<?php echo $this->input->get('job_number');?>',
								   <?php
								   }
								    if($this->input->get('contract_amt_min') !=''){
								   ?>
								   contract_amt_min:'<?php echo $this->input->get('contract_amt_min');?>',
								   <?php
								   }
								   if($this->input->get('contract_amt_max') !=''){
								   ?>
								   contract_amt_max:'<?php echo $this->input->get('contract_amt_max');?>',
								   <?php
								   }
								   if($this->input->get('SSstart_date') !=''){
								   ?>
								   SSstart_date:'<?php echo $this->input->get('SSstart_date');?>',
								   <?php
								   }
								   
								   if($this->input->get('SSend_date') !=''){
								   ?>
								   SSend_date:'<?php echo $this->input->get('SSend_date');?>',
								   <?php
								   }
								   
								   ?>
								},
								 success: function( data ) {
									if(data == null){
									  var result = [
									   {
									   label: 'No records found', 
									   value: response.term
									   }
									 ];
									   response(result);
									 }
									 else{
									 response( $.map( data, function( item ) {
									 if(item.Rep_Name!=''){
										return {
										
											label: item.Rep_Name  ,
											value: item.Rep_Name ,
											data : item
										}
									  }
										
									}));
									}
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
						
							
					  }).click(function (request) {
						//request.term = '';
						//$(this).val('');
						isClicked = true;
						//alert($._data( $(".clients_auto")[0], "events" ));
						$('.sales_rep_auto').autocomplete('search').addClass('dropdown_arrow');						
						});
						
						
						
				}
				
				break;
				
			case 'report_rep':
				if(report_rep==0){
					$('#siteSearchAppendArea').append(ReportRepHtml);
					report_rep=1;
					
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.sales_rep_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/auto_complete_sales_rep');?>',
								dataType: "json",
								method: 'post',
								data: {
								  // repname: isClicked?'':request.term,
								  autocomplate_search_type: 'sales_rep_searching',
								  job_client: isClicked?'':request.term,
								   
								},
								 success: function( data ) {
									if(data == null){
									  var result = [
									   {
									   label: 'No records found', 
									   value: response.term
									   }
									 ];
									   response(result);
									 }
									 else{
									 response( $.map( data, function( item ) {
									 if(item.Name!=''){
										return {
										
											label: item.Name  ,
											value: item.Name ,
											data : item
										}
									  }
										
									}));
									}
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
						
							
					  }).click(function (request) {
						//request.term = '';
						//$(this).val('');
						isClicked = true;
						//alert($._data( $(".clients_auto")[0], "events" ));
						$('.sales_rep_auto').autocomplete('search').addClass('dropdown_arrow');						
						});
						
						
						
				}
				
				break;

				
			case 'contract':
				if(Contract==0){
					$('#siteSearchAppendArea').append(Contracthtml);
					Contract=1;
				}
				
				break;
				
			case 'date':
				if(Dated==0){
					$('#siteSearchAppendArea').append(Daterange);
					Dated=1;
					$("#start_date_job").datepicker({changeYear: true,});
					$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					$("#end_date_job").datepicker({changeYear: true,});
					$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
				}
				
				break;
			
			case 'Vendor_Name':
				if(Vendor_Name==0){
					$('#siteSearchAppendArea').append(VendorNameHtml);
					Vendor_Name=1;
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.vendor_name_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('vendor/autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
								   vendorname: isClicked?'':request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											label: item.Name  ,
											value: item.Name ,
												data : item
								
										}
									}));
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.vendor_name_auto').autocomplete('search').addClass('dropdown_arrow');
					});
					
					
					
					
				}
				break;
				
				
			case 'Vendor_Nick_Name':
				if(Vendor_Nick_Name==0){
					$('#siteSearchAppendArea').append(VendorNickNameHtml);
					Vendor_Nick_Name=1;
					
				}
				break;	
				
				
			case 'Vendor_Email':
				if(Vendor_Email==0){
					$('#siteSearchAppendArea').append(VendorEmailHtml);
					Vendor_Email=1;
					
				}
				break;	
				
				
			case 'Vendor_Address':
				if(Vendor_Address==0){
					$('#siteSearchAppendArea').append(VendorAddressHtml);
					Vendor_Address=1;
					
				}
				break;	
			
				case 'Vendor_Zipcode':
				if(Vendor_Zipcode==0){
				$('#siteSearchAppendArea').append(VendorZipcodeHtml);
				Vendor_Zipcode=1;

				}
				break;	
				case 'Vendor_City':
				if(Vendor_City==0){
				$('#siteSearchAppendArea').append(VendorCityHtml);
				Vendor_City=1;

				}
				break;	
				case 'Vendor_State':
				if(Vendor_State==0){
				$('#siteSearchAppendArea').append(VendorStateHtml);
				Vendor_State=1;

				}
				break;					
				
			case 'Vendor_Phone_Number':
				if(Vendor_Phone_Number==0){
					$('#siteSearchAppendArea').append(VendorPhoneNumberHtml);
					Vendor_Phone_Number=1;
					$("#vendor_phone_number").mask("(999)-999-9999");
				}
				break;

			case 'SSclient_Name':
				if(SSclient_Name==0){
					$('#siteSearchAppendArea').append(SSclientNameHtml);
					SSclient_Name=1;
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.client_name_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/auto_complete_client');?>',
								dataType: "json",
								method: 'post',
								data: {
								   job_client: isClicked?'':request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											label: item.Name  ,
											value: item.Name ,
												data : item
								
										}
									}));
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.client_name_auto').autocomplete('search').addClass('dropdown_arrow');
					});
					
				}
				break;
			
			case 'business_first_name':
				$('#siteSearchAppendArea').append(business_FirstNameHtml);
				
				
			break;
			
			case 'business_last_name':
				$('#siteSearchAppendArea').append(business_LastNameHtml);
				
			break;
			case 'business_company':
				$('#siteSearchAppendArea').append(business_CompanyNameHtml);
							
			break;
			case 'business_trade':
					$('#siteSearchAppendArea').append(business_TradeNameHtml);
											
			break;
			case 'business_role':
					$('#siteSearchAppendArea').append(business_RoleNameHtml);
											
			break;
			case 'business_State':
			if(business_State==0){
				$('#siteSearchAppendArea').append(business_StateNameHtml);
			business_State=1;
			}
			
			break;
			case 'business_city':
				if(citydropdown){
				$('#siteSearchAppendArea').append(business_CityNameHtml);
				citydropdown=false;
				} else {
					//$('#business_city_dropdown')
				$('#siteSearchAppendArea').append(business_CityNameHtml);
				
				//$('#business_city_dropdown').html ('<option> Select City</option>');	
					
				}
				statedrodown();				
			break;
			case 'business_Zipcode':
					$('#siteSearchAppendArea').append(business_ZipcodeNameHtml);
											
			break;
			case 'business_type':
					$('#siteSearchAppendArea').append(business_TypeHtml);
											
			break;
			
					
			case 'SSclient_Email':
				if(SSclient_Email==0){
					$('#siteSearchAppendArea').append(SSclientEmailHtml);
					SSclient_Email=1;
					
				}
				break;	
				
				
			case 'SSclient_Address':
				if(SSclient_Address==0){
					$('#siteSearchAppendArea').append(SSclientAddressHtml);
					SSclient_Address=1;
					
				}
				break;
				
			case 'SSclient_City':
			if(SSclient_City==0){
				$('#siteSearchAppendArea').append(SSclientCityHtml);
				SSclient_City=1;
				
			}
			break;	
				
			case 'SSclient_State':
			if(SSclient_State==0){
				$('#siteSearchAppendArea').append(SSclientStateHtml);
				SSclient_State=1;
				
			}
			break;	
				
			case 'SSclient_Zipcode':
			if(SSclient_Zipcode==0){
				$('#siteSearchAppendArea').append(SSclientZipcodeHtml);
				SSclient_Zipcode=1;
				
			}
			break;	
				
			case 'SSclient_Phone_Number':
				if(SSclient_Phone_Number==0){
					$('#siteSearchAppendArea').append(SSclientPhoneNumberHtml);
					SSclient_Phone_Number=1;
					$("#SSclient_Phone_Number").mask("(999)-999-9999");
				}
				break;


			case 'SSpeople_Name':
				if(SSpeople_Name==0){
					$('#siteSearchAppendArea').append(SSpeopleNameHtml);
					SSpeople_Name=1;
					var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.people_name_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('people/autocomplete');?>',
								dataType: "json",
								method: 'post',
								data: {
								   peoplefirstname: isClicked ? '' :request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											label: item.Name  ,
											value: item.Name ,
												data : item
								
										}
									}));
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.people_name_auto').autocomplete('search').addClass('dropdown_arrow');
					});
					
				}
				break;
				
			case 'SSpeople_Email':
				if(SSpeople_Email==0){
					$('#siteSearchAppendArea').append(SSpeopleEmailHtml);
					SSpeople_Email=1;
					
				}
				break;	
				
				
			case 'SSpeople_type':
				if(SSpeople_type==0){
					$('#siteSearchAppendArea').append(SSpeopleTypeHtml);
					changemultiselect();
					SSpeople_type=1;
					
				}
				break;	
				
			case 'SSpeople_Phone_Number':
				if(SSpeople_Phone_Number==0){
					$('#siteSearchAppendArea').append(SSpeoplePhoneNumberHtml);
					SSpeople_Phone_Number=1;
					$("#SSpeople_Phone_Number").mask("(999)-999-9999");
				}
				break;
			/* Finance */
			
			case 'SS_AccountType':
				if(SS_AccountType==0){
					$('#siteSearchAppendArea').append(SS_AccountTypeHtml);
					SS_AccountType=1;
					
				}
				
				break;
			case 'SS_Account':
				//var accountData = getAccountHtml();
				//alert(accountData);
				
				$.ajax({
					type: "POST",
					url:  "<?php echo site_url('payments/getAccountsList');?>",
					data: {category : $(".paymentaccount_dropdown :selected").val(),Actype:$(".paymentaccount_dropdown :selected").attr('data-acType'),"selectedAccount":"<?php echo $_GET["AccountID"]; ?>","selectedEntyityId":"<?php echo $_GET["entityid"]; ?>","selectedEntyity":"<?php echo $_GET["entity"]; ?>"},	
					success: function(data1){
					//	alert("ddd");
					//alert($('#AccountByCathtml').length);
						$('#AccountByCathtml').remove();
						$('#AccountByCathtml2').remove();
						$('#siteSearchAppendArea').append(data1);
					}	
				});
				
				if(SS_Account==0){
					
					SS_Account=1;
					
				}
				
				break;	
				
			case 'SS_Finance_Date':
				if(SS_Finance_Date==0){
					$('#siteSearchAppendArea').append(SS_Finance_DateHtml);
					SS_Finance_Date=1;
					$("#start_date_job").datepicker({changeYear: true,});
					$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					$("#end_date_job").datepicker({changeYear: true,});
					$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					
				}
				break;
				
			case 'SS_FinancePaymentCategory':
				if(SS_FinancePaymentCategory==0){
					$('#siteSearchAppendArea').append(SS_FinancePaymentCategoryHtml);
					SS_FinancePaymentCategory=1;
					
				}
				break;	
				
			case 'SS_FinancePayee':
			
		
				if(SS_FinancePayee==0){
					$('#siteSearchAppendArea').append(SS_FinancePayeeHtml);
					SS_FinancePayee=1;
					var isClicked = false;
					
					jQuery.widget( "custom.catcomplete", jQuery.ui.autocomplete, {
					  _create: function() {
						this._super();
						this.widget().menu( "option", "items", "> :not(.ui-autocomplete-category)" );
					  },
					  _renderMenu: function( ul, items ) {
						var that = this,
						  currentCategory = "";
						jQuery.each( items, function( index, item ) {
						  var li;
						  if ( item.category != currentCategory ) {
							ul.append( "<li class='ui-autocomplete-category'>" + item.category + "</li>" );
							currentCategory = item.category;
						  }
						  li = that._renderItemData( ul, item );
						  if ( item.category ) {
							li.attr( "aria-label", item.category + " : " + item.label );
						  }
						});
					  }
					});
					jQuery( ".finance_payee_auto" ).catcomplete({
					
					  source: '<?php echo site_url();?>jobs/getPayeeList'
					});
				
				
					
					
					<!--Quick Search Client Name and Job# --> 
					/* $('.finance_payee_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/getPayeeList');?>',
								dataType: "json",
								method: 'post',
								data: {
								   job_client: isClicked?'':request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											category: item.category,
											label: item.Name  ,
											value: item.Name ,
											data : item
								
										}
									}));
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.finance_payee_auto').autocomplete('search').addClass('dropdown_arrow');
					}); */
					
					
				}
				break;
				
			case 'SS_FinanceCheck':
				if(SS_FinanceCheck==0){
					$('#siteSearchAppendArea').append(SS_FinanceCheckHtml);
					SS_FinanceCheck=1;
					
				}
				break;	
				
			case 'SS_FinanceJob':
				if(SS_FinanceJob==0){
					$('#siteSearchAppendArea').append(SS_FinanceJobHtml);
					SS_FinanceJob=1;
				
				}
				break;

			case 'SS_FinanceClient':
				if(SS_FinanceClient==0){
					$('#siteSearchAppendArea').append(SS_FinanceClientJobHtml);
					SS_FinanceClient=1;
					
						var isClicked = false;
					<!--Quick Search Client Name and Job# --> 
					$('.finance_name_auto').autocomplete({
						source: function( request, response ) {
							$.ajax({
								url : '<?php echo site_url('jobs/auto_complete_client');?>',
								dataType: "json",
								method: 'post',
								data: {
								   job_client: isClicked?'':request.term,
								},
								 success: function( data ) {
									 response( $.map( data, function( item ) {
										return {
											label: item.Name  ,
											value: item.Name ,
												data : item
								
										}
									}));
									isClicked = false;
								}
							});
						},
						autoFocus: true, 
						minLength: 0,
					  }).click(function (request) {
						isClicked = true;
						$('.finance_name_auto').autocomplete('search').addClass('dropdown_arrow');
					});
					
					
					
					
				}
				break;	
				
			case 'SS_FinanceAmount':
				if(SS_FinanceAmount==0){
					$('#siteSearchAppendArea').append(SS_FinanceAmountJobHtml);
					SS_FinanceAmount=1;
					
				}
				break;
			
			case 'report_date':
				if(report_date==0){
				
					$('#siteSearchAppendArea').append(SS_ReportDateHtml);
					report_date=1;
					
					$("#start_date_job").datepicker({changeYear: true,});
					$("#start_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					$("#end_date_job").datepicker({changeYear: true,});
					$("#end_date_job").datepicker( "option", "dateFormat", "mm/dd/y" );
					
					$("#start_date_job,.datepicker_field1:first").click(function(){ $('#start_date_job').datepicker().datepicker( "show" );});
					$("#end_date_job,.datepicker_field1:last").click(function(){ $('#end_date_job').datepicker().datepicker( "show" );});
					
					
				}
				break;
				
			case 'SS_jobstatus':
				$('#siteSearchAppendArea').append(JobStatusHtml);
				
			break;
				
				
				
				
				
				
		}
		$('.advanceFilterHideButtons').fadeIn();
		
	//alert($("#advance_site_filter").find('option:visible').length);
	
	

}



$(function() {

//$('#advance_site_filter').change('job_number');

		
//advanceFilterCards dropdown method
$(document).on("change","#advance_site_filter",function(){

	if($(this).val()!=''){
		var currentElement=$(this).val();
		morefilter_on_change(currentElement);
		/* $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
		});
	
		$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
		}); */
	
	}
});

});

//removeAppendedSearchHtml
function removeAppendedSearchHtml(th){
	
	
	
	var dynamicElementRemoved=$(th).parents('.dynamic_common_advance_filter').attr('name');
	$(th).parents('.dynamic_common_advance_filter').remove();
	//alert(dynamicElementRemoved);
		
		

	//var currentElement=$(th).parents('.dynamic_common_advance_filter').attr('data-id');
	$('#advance_site_filter option[value="'+dynamicElementRemoved+'"]').fadeIn().promise().then(function(){
	showHideFilter();
	});
	
	switch (dynamicElementRemoved) {
			case 'job_number':
				if(Job==1){
					Job=0;
				}
				
				break;
			case 'client':
				if(Client==1){
					Client=0;
				}
				
				break;
			case 'rep':
				if(Rep==1){
					Rep=0;
				}
			break;
			case 'report_rep':
				if(report_rep==1){
					report_rep=0;
				}
			break;
			case 'contract':
				if(Contract==1){
					Contract=0;
				}
			break;
			case 'date':
				if(Dated==1){
					Dated=0;
				}
			break;
			case 'Vendor_Name':
				if(Vendor_Name==1){
					Vendor_Name=0;
				}
			break;
			case 'Vendor_Nick_Name':
				if(Vendor_Nick_Name==1){
					Vendor_Nick_Name=0;
				}
			break;
			case 'Vendor_Email':
				if(Vendor_Email==1){
					Vendor_Email=0;
				}
			break;
			case 'Vendor_Address':
				if(Vendor_Address==1){
					Vendor_Address=0;
				}
			break;
			case 'Vendor_City':
				if(Vendor_City==1){
					Vendor_City=0;
				}
			break;
			case 'Vendor_State':
				if(Vendor_State==1){
					Vendor_State=0;
				}
			break;
			case 'Vendor_Zipcode':
				if(Vendor_Zipcode==1){
					Vendor_Zipcode=0;
				}
			break;
			case 'Vendor_Phone_Number':
				if(Vendor_Phone_Number==1){
					Vendor_Phone_Number=0;
				}
			break;
			case 'SSclient_Name':
				if(SSclient_Name==1){
					SSclient_Name=0;
				}
			break;
			case 'SSclient_Email':
				if(SSclient_Email==1){
					SSclient_Email=0;
				}
			break;
			case 'SSclient_Address':
				if(SSclient_Address==1){
					SSclient_Address=0;
				}
			break;
			case 'SSclient_City':
				if(SSclient_City==1){
					SSclient_City=0;
				}
			break;
			case 'SSclient_State':
				if(SSclient_State==1){
					SSclient_State=0;
				}
			break;
			case 'SSclient_Zipcode':
				if(SSclient_Zipcode==1){
					SSclient_Zipcode=0;
				}
			break;
			case 'SSclient_Phone_Number':
				if(SSclient_Phone_Number==1){
					SSclient_Phone_Number=0;
				}
			break;
			case 'SSpeople_Name':
				if(SSpeople_Name==1){
					SSpeople_Name=0;
				}
			break;
			case 'SSpeople_Email':
				if(SSpeople_Email==1){
					SSpeople_Email=0;
				}
			break;
			case 'SSpeople_type':
				if(SSpeople_type==1){
					SSpeople_type=0;
				}
			break;
			case 'SSpeople_Phone_Number':
				if(SSpeople_Phone_Number==1){
					SSpeople_Phone_Number=0;
				}
			break;
			
			case 'SS_AccountType':
				if(SS_AccountType==1){
					SS_AccountType=0;
				}
			break;
			case 'SS_Account':
				if(SS_Account==1){
					SS_Account=0;
				}
			break;
			case 'SS_Finance_Date':
				if(SS_Finance_Date==1){
					SS_Finance_Date=0;
				}
			break;
			
			case 'SS_FinancePaymentCategory':
				if(SS_FinancePaymentCategory==1){
					SS_FinancePaymentCategory=0;
				}
			break;
			case 'SS_FinancePayee':
				if(SS_FinancePayee==1){
					SS_FinancePayee=0;
				}
			break;
			
			case 'SS_FinanceCheck':
				if(SS_FinanceCheck==1){
					SS_FinanceCheck=0;
				}
			break;
			case 'SS_FinanceJob':
				if(SS_FinanceJob==1){
					SS_FinanceJob=0;
				}
			break;
			
			case 'SS_FinanceClient':
				if(SS_FinanceClient==1){
					SS_FinanceClient=0;
				}
			break;
			case 'SS_FinanceAmount':
				if(SS_FinanceAmount==1){
					SS_FinanceAmount=0;
				}
			break;
			case 'report_date':
				if(report_date==1){
					report_date=0;
				}
			break;
			
			case 'report_rep':
				if(report_rep==1){
					report_rep=0;
				}
			break;
			
			
			default:
				Job=0;
				
			break;
		}
	if($('.dynamic_common_advance_filter').length==0){
		$('.advanceFilterHideButtons').fadeOut();
	}
	
	//$("#advance_site_filter").show();
	//showHideFilter();
}



function getadv_search(){
    $.ajax({
      type: "POST",
      url:"<?php echo site_url('dashboard/getadv_search');?>",   
      data: {},  
      success: function(resp){
        $('#myModal_2').html(resp).modal();
       
      }   
    });   
}

	function getleads(){
    $.ajax({   
      type: "POST",
      url:  "<?php echo site_url('dashboard/getleads');?>",   
      data: {},  
      success: function(resp){
        $('#myModal_2').html(resp).modal();
        $('.modal-dialog').css();   
      }   
    });   
}

function getKeyRequest(){
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('dashboard/get_key_request');?>",   
      data: {},  
      success: function(resp){   
        $('#myModal_2').html(resp).modal();   

      }   
    });   
} 
function getHandshakeRequest(){
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('dashboard/get_friend_request');?>",   
      data: {},  
      success: function(resp){   
        $('#myModal_2').html(resp).modal();   

      }   
    });   
} 
function deleteCKey(KeyID) {

		if (confirm("Are you sure you want to delete this key?")) {
				jQuery(document).ajaxStart(function () {   		
					ajaxindicatorstart('loading data.. please wait..');
				}).ajaxStop(function () {
					ajaxindicatorstop();
				});
			$.ajax({
					type: "POST",
					url:  "<?php echo site_url('dashboard/deletekey');?>",
					data: {KeyID : KeyID},
					dataType: "json",
					success: function(resp){	
					var trHTML = '';
					i = 1
						$.each(resp.KeyRecords, function(a, item) {
							if(i == '0'){
								i = 1;
							}
							
							if(item.Username == '' || item.Username == null){
								Uname = 'Not assigned';
							}else {
								Uname = item.Username
							}						
							
							trHTML += '<tr><td>' + i + '</td><td>'+Uname+'</td><td ><a href="javascript:void(0)" onclick="deleteKey('+item.KeyID+')">Delete Key</></td></tr>';
							i++;
						
						});
						if(trHTML == '') {
							window.location.reload();
						}
							$('#key_available_list-top').html(trHTML);
							$("#key_status_succeess_msg-top").html("key record(s) deleted sucessfully")
					}
				});
		}
		return false;
	}
            
			$(function () {
			
			
				$("#company_location").css("max-height",$(window).height()-80+"px");
				$('.toggleNotification').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					//$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
			
				$('.toggleAddDocument').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					//$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
				$('.toggleSearchIcon').click(function (event) {
				
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					//$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
				});
				$('.toggleCompanyLocation').click(function (event) {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					//$("#location-select-top-header").addClass("hidden");
					var length = $('#company_location> option').length;
					$("#company_location").attr('size',length);
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
					
				});
				
				$('.toggleAdvancedSearch').click(function (event) {
					
					$("#search-select-top-header").toggleClass('hidden show');
					
				});
				
				//company location change 
				$('ul#company_location li').click(function(){
					
					var currentCompany='<?php echo $this->session->userdata('CompanyID');?>';
					//alert($(this).attr('id'));
					var selectedVal=$(this).attr('id');										
					var selectedDb=$(this).attr('data-db');										
					$('#company_id').val(selectedVal);
					$('#company_database').val(selectedDb);
					//alert($('#company_id').val()+'sss');
                    var currenturlloc = $(location).attr('href');                  
					if($(this).attr('id')!='add-new-location' && currentCompany!=selectedVal){						
						$.ajax({ type: "POST",url:  "<?php echo site_url('dashboard/companyLocationSubscription');?>",   
								 data:{id:selectedVal,dbname:selectedDb},success: function(resp){									
										if(resp=='yes'){
											$('#subscriptionOverMessageCompany').modal('show');
										}else{								
										$('#company_location_form').submit();
										}
									}   
								});
					}else{						 
						$('#company_location_form').submit();
					}
				});
				
				$('.toggleProfile').click(function (event) {
					//$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
					event.preventDefault();
					var target = $(this).attr('href');
					$(target).toggleClass('hidden show');
					
				});
				
				$('html').click(function() {
					$("#userProfilebox").addClass("hidden");
					$("#notofication").addClass("hidden");
					$("#search-icon-top-header").addClass("hidden");
					$("#add-document-icon-top-header").addClass("hidden");
					$("#location-select-top-header").addClass("hidden");
				});
					
				
				$('.toggleCompanyLocation,#location-select-top-header,.toggleSearchIcon,#search-icon-top-header,.toggleAddDocument,#add-document-icon-top-header,.toggleProfile,#userProfilebox,.toggleNotification,#notofication').click(function(event){event.stopPropagation();});
				
				$('#notofication a').click(function (event) {
					$("#notofication").addClass("hidden");
				});
				/*$("form#company_location_form div.select_areas ul li").click(function() {
  					$("#company_location_form").submit();
				});*/
				});
				
				
function statedrodown(obj){



var state_code=$("#businessStateDropdown").find(':selected').attr('data-state_code'); 
	$.ajax({	
		type: "POST",
		url:  "<?php echo site_url('cards/getCity');?>",	
		data: {state_code : state_code,city_name : '<?php echo $_GET["city"]; ?>'},

		success: function(resp){
			
		$("#business_city_dropdown").html(resp);
			
		}
	});
	
	
}				
 </script>
<?php //include 'top-add-document.php';?>
<div id="subscriptionOverMessage" class="modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Notification</h4>
      </div>
      <div class="modal-body">
        <p><?php echo $subscriptionOverMessage;?></p>
        <div>
          <p class="succeess" id='key_status_succeess_msg-top'></p>
        </div>
        <table class="table table-striped">
          <table class="table table-striped custab">
            <thead>
              <tr>
                <th>S.no</th>
                <th>Issued To</th>
                <th >Action </th>
              </tr>
            </thead>
            <tbody id="key_available_list-top">
              <?php
//pr($getCompanyKeys);die;
				if(isset($getCompanyKeys) && count($getCompanyKeys)>0 && is_array($getCompanyKeys)){
				$i = 1;
				foreach($getCompanyKeys as $record){ ?>
              <tr>
                <td><?php echo $i;?></td>
                <td><?php if($record['Username'] == ''){ echo 'Not assigned';} else { echo $record['Username']; } ?></td>
                <td ><a href="javascript:void(0)" onclick="deleteCKey(<?php echo $record['KeyID'];?>)">Delete Key</a></td>
              </tr>
              <?php $i++; } }else { ?>
              <tr>
                <td colspan="3">No Keys available.</td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!---subscription over pop up company location-->
<div id="subscriptionOverMessageCompany" class="modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Notification</h4>
      </div>
      <div class="modal-body">
        <p>You can only view items</p>
        <div>
          <p class="succeess" id='key_status_succeess_msg-top'></p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<a class="scrolldown pagescrolldn" href="#" style="display: inline;"><i class="fa fa-long-arrow-down"></i></a>