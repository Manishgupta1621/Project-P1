<?php  $showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!=""){ $showSearchForm = true; }
$showSearchFormBottom = 0;
if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){ $showSearchFormBottom = true; } ?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css" >
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">

function moveScroll(){
    var scroll = $(window).scrollTop();
    var anchor_top = $("#vendorpagetop").offset().top;
    var anchor_bottom = $("#bottom_anchor").offset().top;
    if (scroll>anchor_top && scroll<anchor_bottom) {
    clone_table = $("#clone");
    if(clone_table.length == 0){
        clone_table = $("#vendorpagetop").clone();
        clone_table.attr('id', 'clone');
        clone_table.css({position:'fixed',
                 'pointer-events': 'none',
                 top:0});
        clone_table.width($("#vendorpagetop").width());
        $("#table-container").append(clone_table);
        $("#clone").css({visibility:'hidden'});
        $("#clone thead").css({visibility:'visible'});
    }
    } else {
    $("#clone").remove();
    }
}
$(window).scroll(moveScroll);


$(function(){
	var showSearch = '<?php echo $showSearchForm;?>';
	if(showSearch==1){
		$( "#SearchFormArea" ).show();
		$( ".advance-search" ).hide();
	}else{ $( "#SearchFormArea" ).hide(); 
	}
	
	//SearchFormShow
	$( "#SearchFormShow, .shprc" ).click(function() {
		$( "#SearchFormArea" ).slideToggle( "slow" );
		$( ".advance-search" ).slideToggle("slow" );
	});

	$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
		$( "#SearchFormArea" ).slideToggle( "slow" );	
		if(showSearch==0){ $( ".advance-search" ).slideToggle("slow" ); }
		else{ $( ".advance-search" ).slideDown();}
	});
	
	//Bottom Search Form 
	var showSearchBottom = '<?php echo $showSearchFormBottom;?>';
	if(showSearchBottom==1){
		$( "#SearchFormAreaBottom" ).show();
		$( ".advance-search-bottom" ).hide();
	}else{
		$( "#SearchFormAreaBottom" ).hide(); 
	}
	
	//SearchFormShowBottom
	$( "#SearchFormShowBottom" ).click(function() {
		$( "#SearchFormAreaBottom" ).slideToggle( "slow" );
		$( ".advance-search-bottom" ).slideToggle("slow" );
		$('html,body').animate({ scrollTop: $("#SearchFormBottom").offset().top},'slow');
	});
	
	//SearchFormHideBottom //SearchCancelBottom
	$( "#SearchFormHideBottom, .shprc,.SearchCancelBottom" ).click(function() {
		$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	
		if(showSearchBottom==0){ $( ".advance-search-bottom" ).slideToggle("slow" ); }
		else{
			$( ".advance-search-bottom" ).slideDown();
		}
	});
	//End Search Bottom Form
	
	//autocomplete vendorname
	$('.vendorname').autocomplete({	
		source: function( request, response ) {
			$.ajax({
				url : '<?php echo site_url('vendor/autocomplete');?>',
				dataType: "json",
				method: 'post',
				data: { vendorname: request.term, },
				success: function( data ) {
					response( $.map( data, function( item ) {			 
						return {
							label: item.Name,
							value: item.Name ,
							data : item
						}
					}));
				}
			});
		},
		autoFocus: true,
		minLength: 0,
		select: function( event, ui ) {	}     	
	});
	
	//autocomplete vendornickname
	$('.vendornickname').autocomplete({	
		source: function( request, response ) {
			$.ajax({
				url : '<?php echo site_url('vendor/autocomplete');?>',
				dataType: "json",
				method: 'post',
				data: { vendornickname: request.term},
				success: function( data ) {
					response( $.map( data, function( item ) {
						return {
							label: item.NickName,
							value: item.NickName ,
							data : item
						}
					}));
				}
			});
		},
		autoFocus: true, 
		minLength: 0,
		select: function( event, ui ) {	}
	});
	
	<!--Quick Search-->
	$('.vendor_name').autocomplete({
		source: function( request, response ) {
			$.ajax({
				url : '<?php echo site_url('vendor/autocomplete');?>',
				dataType: "json",
				method: 'post',
				data: { vendorname: request.term},
				success: function( data ) {
					response( $.map( data, function( item ) {			 
						return {
							label: item.Name,
							value: item.Name ,
							data : item
						}
					}));
				}
			});
		},
		autoFocus: true,
		minLength: 0,
		select: function( event, ui ) {	
			$('.vendor_name').val(ui.item.data.Name);
			$('.vendor').val(ui.item.data.VendorID);	
		}     	
	});

  });
  
  //deleteItem
  function deleteItem() {		
	if (confirm("Are you sure you want to delete this vendor?")) {
		return true;		
	}		
	return false;
  }

	</script>

<div id="vendorpage">
	<div class="maintopbg vendorbg1">
		<div class="container text-center">
			<div class="page-name-display"> <h2>Vendor <strong>Management</strong></h2></div>
			<?php if($_GET['debug']==1){ ?>
				<div class="text-left page-name-btns">
				  <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn">		<?php  if(check_privileges('Add-Vendor')==true){ 
								if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

				<?php } } ?>

				</div>
		<?php } ?>

      <div class="clear invis"></div>

    </div>

  </div>

  <div class="custom-change-width">

    <div class="add_deletepaging col-md-100 postnRelatve">

      <?php include 'searchvendorform.php' ; ?>

    </div>

  </div>

  <div class="container text-center">

    <div class="">

      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>

  

        <div class="row">

          <?php include 'quicksearch.php';?>

          <div>

            <div class="col-sm-20" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>

            <div class="col-sm-60" style="text-align:center">

              <div class="aplhaAbhtsSort" style="display:none;">

                <?php 

					foreach (range('A', 'Z') as $char) { 

						$seletedAlphaclass = 'Alpha';

						if($this->input->get('keyword')==$char){

							$seletedAlphaclass ="Alphaactive";

						}

				?>

                <a href="<?php echo site_url('vendor-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"> <?php echo $char;?></a>

                <?php }?>

              </div>

            </div>

            <div class="col-sm-20" style="text-align:right"><div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div></div>

          </div>

        </div>

  

      <div class="clear invis">&nbsp;</div>

     
        <div id="table-container" class="vendorDivTable">
		
		
        

			<div class="row people-list-row job_row_list_first">
				<div class="col-md-4 col-xs-3"></div>
				<div class="col-md-16 person_header col-xs-49"><a class="jc_black_link" href="<?php echo site_url('vendor-management'.$SearchPaging.'&sortfield=name&sortorder='.$sortOrderName);?>" title="Click to Sort By Name" > Vendor

                <?php if($sortOrderName=='asc' &&  $showCursorName=='on' ) { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderName=='desc' &&  $showCursorName=='on' ) {  ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a></div>
				<div class="col-md-30 details_header col-xs-48">Details</div>
				<div class="col-md-34 roles_header hidden-xs"><a class="jc_black_link" href="<?php echo site_url('vendor-management'.$SearchPaging.'&sortfield=nickname&sortorder='.$sortOrderNickName);?>" title="Click to Sort By Nick Name" >Nick Name

                <?php if($sortOrderNickName=='asc' &&  $showCursorNickName=='on' ) { ?>

                <i class="fa fa-sort-asc text-right"></i>

                <?php } elseif($sortOrderNickName=='desc' &&  $showCursorNickName=='on' ) {  ?>

                <i class="fa fa-caret-up"></i>

                <?php } else {} ?>

                </a></div>
				
				<div class="col-md-16 actions_header hidden-xs">Actions</div>
			</div>
			
           

         
            <?php

		if(check_privileges('vendors')==true){

		if(isset($vendorRecords) && $vendorRecords!="") {

			foreach($vendorRecords as $record){

		?>

            <div class="row people-list-row">
            <?php /* <td scope="row"><input type="checkbox" name="ActionID" value="<?php echo $record['VendorID'] ?>" class="Actioncheckbox" id="checkboxId-<?php echo $record['VendorID'] ?>"></td>*/ ?>
			<div class="col-md-4 col-xs-12"> 
			<div class="people_circle"> 
			<?php 
			$splitname = explode(' ', $record['Name']);
			echo strtoupper(substr($splitname[0],0,1).substr($splitname[1],0,1));
			
			?></div>
			</div>
			
            <div class="col-md-16 col-xs-42" scope="row" onclick="selectRow('<?php echo $record['VendorID'] ?>')" id="<?php echo $record['VendorID'] ?>" >
			  <span class="nameAnchor">
				 <?php 
			  if(strlen($record['Name'])>13){
			  echo substr($record['Name'],0,13).'...';
			  }else{
			  echo $record['Name'];
			  }
			  ?>  
			  </span>
			  <span class="phone_number subnametitle">
			  <?php  
			  if($record['Number']!=""){
				  if($record['AreaCode']!=""){
					  echo '('.$record['AreaCode'].')-';
				  }
				  echo $record['Number'];
				}?>
				</span>
				 <div class="mob_nick_name hidden-md hidden-sm hidden-lg" scope="row" onclick="selectRow('<?php echo $record['VendorID'] ?>')" id="<?php echo $record['VendorID'] ?>"><?php echo $record['NickName'];?></div>
			  </div>
			
			<div class="col-md-30 col-xs-46" scope="row" onclick="selectRow('<?php echo $record['VendorID'] ?>')" id="<?php echo $record['VendorID'] ?>">
			<span class="addressDisplaydtls"><?php 
			
			$vendoraddress = ($record['AddressLine1']!=''?$record['AddressLine1'].', ':'').($record['City']!=''?$record['City'].', ':'').($record['State']!=''?$record['State'].', ':'').($record['Zip']!=''?$record['Zip'].', ':'');
			if(strlen($vendoraddress)>20){
			echo substr($vendoraddress,0,20).'...';
			}else{
			echo $vendoraddress;
			}
			?></span>
			
			<div class="mailsection"><?php echo mailto($record['EmailAddress'], $record['EmailAddress']); ?>
			
			</div>
			</div>
			
              <div class="col-md-34 col-xs-50 hidden-xs" scope="row" onclick="selectRow('<?php echo $record['VendorID'] ?>')" id="<?php echo $record['VendorID'] ?>"><?php echo $record['NickName'];?></div>

              

              <div class="col-md-16 col-xs-46 action_height outerOfaction" class="text-success" onclick="selectRow('<?php echo $record['VendorID'] ?>')" id="<?php echo $record['VendorID'] ?>" >
			  <div class="innerOfaction">
				<?php  if(check_privileges('edit-vendor')==true){ ?>
				
				<!--  
					@Developer: Ahan
					@Method: from index.php
					@Params: 
					@Creation Date: 10/29/2018
					@Description: open edit mode in new tab.
				-->
                <a href="<?php echo site_url('edit-vendor');?>/<?php echo $record['VendorID']?>" target="_blank" class="editAction fa fa-edit table_ico yellow_ico" title="Edit Vendor"></a>

                <?php } ?>

                <?php  if(check_privileges('delete-vendor')==true){ ?>

                <a href="<?php echo site_url('vendor/delete');?>/<?php echo $record['VendorID']?>" onclick="return deleteItem();" class="deleteAction fa fa-close table_ico red_ico" title="Delete Vendor"></a>

                <?php } ?>
			</div>
                <div class="clear"></div>
			  </div>

            </div>

            <?php } }else { ?>

              <div class="text-success" colspan="11" align="center" style="text-align:center">No Records found in database </div>

            <?php } } else { ?>
              <div class="text-success" colspan="11" align="center" style="text-align:center">You have not permission to access of vendor list. </div>
            <?php } ?>
		 </div>
<div id="bottom_anchor"></div>
     
      </div>

      <div class="row top-margin">

        <div class="col-sm-20" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks;?></div></div>
		<div class="col-sm-60"></div>
        <div class="col-sm-60" style="text-align:center;display:none;">

          <div class="aplhaAbhtsSort">

            <?php 

	foreach (range('A', 'Z') as $char) { 

	$seletedAlphaclass = 'Alpha';

			if($this->input->get('keyword')==$char){

				$seletedAlphaclass ="Alphaactive";

			}

	?>

            <a href="<?php echo site_url('vendor-management'.$SearchPaging."&keyword=".$char);?>" class="<?php echo $seletedAlphaclass;?>"><?php echo $char;?></a>

            <?php };?>

          </div>

        </div>

        <div class="col-sm-20" style="text-align:right">
          <div class="display_paging regular_font"><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?>
        </div>
        </div>
        <div class="col-sm-50" style="text-align:left;display:none;" >
          <input type="button" name="SearchFormShowBottom" id="SearchFormShowBottom" value="Advanced Search" class="btn redbtn smallbtn btn-action">
        </div>
        <div class="col-sm-50 text-right" style="display:none;">
          <?php  if(check_privileges('add-vendor')==true){

              if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

        <a id="row_modal_1" target="_blank" href="#" onclick="ShowFreeUserLimitMessage('Vendor')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Vendor</a>

        <?php }else{ ?>

        <a target="_blank" href="<?php echo site_url('add-vendor');?>" class="btn greenbtn smallbtn btn-action">Add Vendor</a>

        <?php } } ?>
        </div>
      </div>

    </div>

    <div class="add_deletepaging martop actionCstm postnRelatve">
      <?php //include 'searchvendorformbottom.php' ?>
    </div>

  </div>


<script type="text/javascript">

	$(function(){

	$(".vendorListTable td").click(function(){

	 var cid = $(this).attr('id');	 

	 if(cid!="" && cid!=undefined) {

		  window.location='<?php echo site_url('vendor/view/');?>'+'/'+cid;

	 }

	});

	

	})

	

	    $('.vendoraction').on('change', function() {

			  var action = this.value ;

			  var count = $(".Actioncheckbox:checked").length;

			  if(action!='' && count >0 ){

			  		if(count > 1){

					 	alert('You may perform action only one record at a time');

					}else{

						var ActionID = $( ".Actioncheckbox:checked").val();

						if(action=='edit'){

							location.href="<?php echo site_url('edit-vendor');?>/"+ActionID;

						}else if(action=='delete'){

							if (confirm("Are you sure you want to delete this vendor?")) {

								location.href="<?php echo site_url('vendor/delete');?>/"+ActionID;

							}

							return false;

						}else{

//location.href="<?php echo site_url('add-scenario');?>/"+ActionID;

						}

					}

			 }else{

			 	alert('Please chose any one action and checked one checkbox');

			 }

		});

    </script> 

<!-- Free User Add Limit -->

<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>

