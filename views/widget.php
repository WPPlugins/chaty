<div id="fb-root"></div>
  <script>(function(d, s, id) {
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = 'https://connect.facebook.net/locale/sdk.js#xfbml=1&version=v3.0';
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));
</script>

<?php $bg_color = $this->get_current_color();?>
<?php $len = strlen( $this->int_arr());?>

<script src="https://go.chaty.app/js/chaty_api.js?<?php echo rand();?>" settings='
{
  "object_settings":{
    "token":"<?php echo ($this->is_pro()) ? get_option('cht_token') : '' ;?>",
    "domain":"<?php echo $this->get_site();?>",
    "position":"<?php echo get_option('cht_position');?>",
    "social":<?php echo $this->int_arr()?>,
    "pos_side":"<?php echo get_option('positionSide');?>",
    "bot":"<?php echo get_option('cht_bottom_spacing');?>",
    "side": "<?php echo get_option('cht_side_spacing'); ?>",          
    "device":"<?php echo $this->device();?>",
    "color":"<?php echo ($bg_color) ? $bg_color : '#A886CD'; ?>",
    "cta":"<?php
      if(get_option('cht_cta')){
             $cta =nl2br(htmlspecialchars(addslashes(get_option('cht_cta'))));
             echo str_replace(array("\r","\n"),"",$cta);
      }  ?>",
    "link_active":"<?php echo get_option('cht_credit') ?>",
    "active":"<?php echo (get_option('cht_active') && $len>2) ? 'true' : 'false' ?>"
  }
}'>
</script>
