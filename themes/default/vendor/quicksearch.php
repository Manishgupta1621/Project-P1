<div class="col-sm-65 text-right top-margin">

  <form name="search" id="search" method="get" action="">

    <div class="clearfix col-md-30 col-sm-30 col-xs-70">

     <div class="slider_content_row_2">

              <div class="slider_txtfield">  <input type="text"  class="form-control vendor_name" name="vendorname" id="vendorname" value="<?php echo $this->input->get('vendorname');?>" placeholder ="Search Vendor" >

      <input type="hidden" name="vendor" id="vendor" class="vendor" value="<?php echo $this->input->get('vendor');?>"></div></div>

    </div>

    <div class="col-sm-35 text-left">

      <input type="submit" class="btn redbtn btn-action" value="Search" >

    </div>
  </form>

</div>
<div class="col-sm-35 text-right top-margin">
    <div class="form-control-xs">
    <?php echo paginationDropdown();?>
    </div>
      <?php  if(check_privileges('add-vendor')==true){

              if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>

            <a target="_blank" id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Vendor')" class="btn greenbtn smallbtn btn-action" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add Vendor</a>

            <?php }else{ ?>

            <a target="_blank" href="<?php echo site_url('add-vendor');?>" class="btn greenbtn smallbtn btn-action">Add Vendor</a>

            <?php } } ?>
    </div>
