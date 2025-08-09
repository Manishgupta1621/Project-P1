<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/skill-tab.css">

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui-new.js"></script>
<script type="text/javascript">
$( document ).ready(function() {
$('.tab_container h5 input').click(function(){
	$(this).parent().siblings('ul').children('input').attr('checked','checked');

alert('hello');
});
$('#verticaltabs')
    .tabs()
    .addClass('ui-tabs-vertical ui-helper-clearfix');
	});

</script>
<div class="tab_container">
  <div id="verticaltabs">
    <ul>
	<?php foreach($profileCategories as $record){ ?>
      <li> <a href="#skill-<?php echo $record['ID'];?>"><?php echo $record['Label'];?></a> </li>
      
	  <?php } ?>
    </ul>
	<?php foreach($profileCategories as $record){ ?>
    <div id="skill-<?php echo $record['ID'];?>">
      <h5><input type="checkbox" name="profileCategories[<?php echo $record['ID'];?>]" /><span>General</span><a href="">Uncheck all</a></h5>
       <ul class="skilss_list">
	   <?php foreach($record['ChildCategories'] as $child){ ?>
        <li><input type="checkbox" name="profileCategories[<?php echo $child['ID'];?>]" /><span><?php echo $child['Label'];?></span></li>
		<?php } ?>
		</ul>
      <div class="clear"></div>
    </div>
	<?php } ?>
  </div>
  <div class="clear"></div>
</div>
