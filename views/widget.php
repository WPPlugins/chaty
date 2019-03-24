<?php
$social = $this->int_arr();
$cht_active = get_option("cht_active");
if(!empty($social) && $cht_active) {
  $social = json_decode($social, true);
  if (array_key_exists("facebook_messenger", $social)) {
    ?>
    <div id="fb-root"></div>
    <script>(function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s);
        js.id = id;
        js.src = 'https://connect.facebook.net/locale/sdk.js#xfbml=1&version=v3.0';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>
  <?php }
}?>

<?php $bg_color = $this->get_current_color();?>
<?php $len = strlen( $this->int_arr());?>
<?php $cta = $this->getCallToAction(); ?>

<?php
$positionSide = get_option('positionSide');
$cht_bottom_spacing = get_option('cht_bottom_spacing');
$cht_side_spacing = get_option('cht_side_spacing');
$cht_widget_size = get_option('cht_widget_size');
$cta = str_replace("'","&#39;",$cta);
$cta = str_replace('"',"&#34;",$cta);
?>
<script src="<?php echo CHT_PLUGIN_URL ?>assets/js/cht-front-script.js?<?php echo rand();?>" settings='
{
  "object_settings":{
    "isPRO": 0,
    "position":"<?php echo (get_option('cht_position'));?>",
    "social":<?php echo $this->int_arr() ?>,
    "pos_side":"<?php echo empty($positionSide) ? 'right' : $positionSide ;?>",
    "bot":"<?php echo ($cht_bottom_spacing) ? $cht_bottom_spacing : '25';?>",
    "side": "<?php echo ($cht_side_spacing) ? $cht_side_spacing : '25';?>",
    "device":"<?php echo $this->device();?>",
    "color":"<?php echo ($bg_color) ? $bg_color : '#A886CD'; ?>",
    "widget_size":"<?php echo ($cht_widget_size) ? $cht_widget_size: '54';?>",
    "widget_type":"<?php echo get_option('widget_icon');?>",
    "widget_img":"<?php echo $this->getCustomWidgetImg();?>",
    "cta":"<?php echo addslashes($cta); ?>",
    "link_active":"<?php echo get_option('cht_credit') ?>",
    "active":"<?php echo ($cht_active && $len>2) ? 'true' : 'false' ?>"
  }
}'>
</script>
