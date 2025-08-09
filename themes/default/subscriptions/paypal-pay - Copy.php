<?php
$paypal_url='https://www.sandbox.paypal.com/cgi-bin/webscr'; // Test Paypal API URL
$paypal_id='jobcapper@dotsquares.com'; // Business email ID
?>
<script>
    $( document ).ready(function() {
$('#frmPayPal').submit();
});
</script>
    <form action="<?php echo $paypal_url; ?>" method="post" name="frmPayPal" id="frmPayPal">
    <input type="hidden" name="business" value="<?php echo $paypal_id; ?>">
    <input type="hidden" name="cmd" value="_xclick">
    <input type="hidden" name="item_name" value="Jobcapper <?php echo $planInfo['Name'];?> Subscription">
    <input type="hidden" name="item_number" value="1">   
    <input type="hidden" name="userid" value="<?php echo $this->session->userdata('user_id');?>">
    <input type="hidden" name="amount" value="<?php echo $planInfo['Price'];?>">   
    <input type="hidden" name="currency_code" value="USD">
    <input type="hidden" name="handling" value="0">
    <input type="hidden" name="cancel_return" value="<?php echo site_url('subscriptions/cancel');?>">
    <input type="hidden" name="return" value="<?php echo site_url('subscriptions/success');?>">
	 <input type="hidden" name="notify_url" value="<?php echo site_url('subscriptions/ipn');?>" /> 
    </form> 