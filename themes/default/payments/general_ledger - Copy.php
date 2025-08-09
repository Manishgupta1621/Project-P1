
	
	<h2 class="balance_sheet_title">
		General
		<span>Ledger</span>
	</h2>
	<div class="finance_page chart_row_finance">  		
	
	<h3 class="company_name">Prepared On:<?php echo date('m/d/Y');?></h3>
    
	 <div class="filters_outer">
                    <div class="row">
                        <div class="col-sm-37">
						<form method="get" action="<?php echo base_url()?>payments/accounts">
                            <div class="form-control-inline">
                                <div class="slider_content_row_2 datepicker_field">
                                    <div class="slider_txtfield">
                                        <input type="text" class="datepicker_field_input" value="<?php echo $report_from;?>" name="report_from"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-control-inline">
                                <div class="slider_content_row_2 datepicker_field">
                                    <div class="slider_txtfield">
										<input type="text" class="datepicker_field_input" value="<?php echo $report_to;?>" name="report_to"/>
                                        <input type="hidden" value="<?php echo $report_from;?>" id="postedDate" name="client"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-control-inline">
                                <input type="submit" id="submitReport" class="btn redbtn btn-action" value="Search">
                            </div>
							<input type="hidden" name="tab" value="journal" >
							</form>
							
                        </div>
						  <div class="col-md-25">
                            <div class="statement_txt">
								<span>Report for:</span>
								<span id="datepickerStartDate"><?php echo date("F",strtotime($report_from))?> <?php echo date("Y",strtotime($report_from))?></span> - <span id="datepickerEndDate"><?php echo date("F",strtotime($report_to))?> <?php echo date("Y",strtotime($report_to))?></span>
							</div>
                        </div>
                        </div>
                      
                    </div>
                </div>
                
							
	<div class=" balanceSheetTable">
	<div class=" tab-content newchartTab">
	<?php
	if(!empty($ledgerdata)){
	foreach($ledgerdata as $data){
	
	
	?>
	
	<div class="col-md-80 "><h2 class="align-left text-left"><?php echo $data["Name"];?></h2></div>
	<div class="col-md-20 "><h2 class="align-left text-left"><?php echo $data["Amount"];?></h2></div>
	<div class="balance_sheet_row_th  ">
        <div class="col-sm-20 ">Date</div>
        <div class="col-sm-40">Account</div>
        <div class="col-sm-20">Debit</div>
        <div class="col-sm-20">Credit</div>
        <div class="col-sm-20">Amount</div>
        <div class="col-sm-20">Balance</div>
	
	</div>	
	<?php
	if(!empty($data["Account"])){
	foreach($data["Account"] as $ledger){
	//pr($ledger);
	if(isset($ledger["SplitPayment"]) && !empty ( $ledger["SplitPayment"] ) ){
	
	$ii = 0;
	foreach($ledger["SplitPayment"] as $ledgersplit){
	$ii++;
	$dateclass = 'col-sm-20';
	$accountnameclass = 'col-sm-40';
	if($ledgersplit["ptype"]=='Credit'){
	$dateclass = 'col-sm-35';
	$accountnameclass = 'col-sm-25';
	}
	
	?>
	<div class="row <?php if(count($ledger["SplitPayment"])==$ii){echo 'journal_separate_entry'; }else{ echo 'journal_entries'; } ?>">
        <div class="<?php echo $dateclass;?> text-left"><?php echo date("M/d/Y",strtotime($ledgersplit["Date"]));?></div>
        <div class="<?php echo $accountnameclass;?> text-left"><?php echo $ledgersplit["AccountName"]//.'('.$ledgersplit["Debit"].')';?></div>
		
		<?php
		if($ledgersplit["ptype"]=='Credit'){
		?>
		<div class="col-sm-15 ">&nbsp;</div>
        <div class="col-sm-15 "><?php echo $ledgersplit["sumAmount"];?></div>
		<?php
		}else{
		?>
		<div class="col-sm-15 "><?php echo $ledgersplit["sumAmount"];?></div>
        <div class="col-sm-15 ">&nbsp;</div>
		<?php
		}
		?>
		
		<div class="col-sm-15 ">&nbsp;</div>
		<div class="col-sm-15 ">&nbsp;</div>
	
	</div>
	
	<?php
	
	}
	
	}else{
	
	?>
	<div class="row journal_entries">
        <div class="col-sm-15 text-left"><?php echo date("M/d/Y",strtotime($ledger["Date"]));?></div>
        <div class="col-sm-25 text-left"><?php echo $ledger["Debitname"]//.'('.$ledger["Debit"].')';?></div>
        <div class="col-sm-15 "><?php echo $ledger["Amount"];?></div>
        <div class="col-sm-15 "></div>
		<div class="col-sm-15 "><?php echo $ledger["Amount"];?></div>
		<div class="col-sm-15 ">&nbsp;</div>
		
	</div>
	
	<?php
	}
	}
	
	}
	}
	}
	?>
		
	
	
	</div>
	</div>

<div class="pagination-custom"><?php echo $paginglinks_ledger;?></div>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>
	<script>
   $(document).ready(function() {
        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
            $(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
        });
        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
            $(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
        });
    });
</script>