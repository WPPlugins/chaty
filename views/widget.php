<?php
$social = $this->int_arr();
$cht_active = get_option("cht_active");
$bg_color = $this->get_current_color();?>
<?php $len = count($this->int_arr());?>
<?php $cta = $this->getCallToAction();
?>

<?php
$positionSide = get_option('positionSide');
$cht_bottom_spacing = get_option('cht_bottom_spacing');
$cht_side_spacing = get_option('cht_side_spacing');
$cht_widget_size = get_option('cht_widget_size');
$cta = str_replace("'","&#39;",$cta);
$cta = str_replace('"',"&#34;",$cta);

$settings = array();
$settings['isPRO'] = 0;
$settings['position'] = get_option('cht_position');
$settings['social'] = $this->int_arr();
$settings['pos_side'] = empty($positionSide) ? 'right' : $positionSide;
$settings['bot'] = ($cht_bottom_spacing) ? $cht_bottom_spacing : '25';
$settings['side'] = ($cht_side_spacing) ? $cht_side_spacing : '25';
$settings['device'] = $this->device();
$settings['color'] = ($bg_color) ? $bg_color : '#A886CD';;
$settings['widget_size'] = ($cht_widget_size) ? $cht_widget_size: '54';
$settings['widget_type'] = get_option('widget_icon');
$settings['widget_img'] = $this->getCustomWidgetImg();
$settings['cta'] = wp_slash($cta);
$settings['link_active'] = get_option('cht_credit');
$settings['isMobile'] = (wp_is_mobile())?"1":"0";
$settings['is_mobile'] = (wp_is_mobile())?"1":"0";
$settings['ajax_url'] = admin_url('admin-ajax.php');
$settings['active'] = ($cht_active && $len > 0 && $len < 3) ? "true" : "false";
$data = array();
$data['object_settings'] = $settings;
if($len > 0 && $len < 3) {
    ob_start()
    ?>
    <style>
    .chaty-widget-is a{display: block; margin:0; padding:0; }
    .chaty-widget-is svg{margin:0; padding:0;}
    .chaty-widget.one_widget .chaty-get-btn {padding-top: 5px;}
    .chaty-main-widget { display: none; }
    .chaty-in-desktop .chaty-main-widget.is-in-desktop { display: block; }
    .chaty-in-mobile .chaty-main-widget.is-in-mobile { display: block; }
    .chaty-widget.hide-widget { display: none !important; }
    </style>
    <?php
    echo ob_get_clean();
    wp_enqueue_script("chaty-front-end", CHT_PLUGIN_URL."assets/js/cht-front-script.js", array('jquery'), CHT_VERSION);
    wp_localize_script('chaty-front-end', 'chaty_settings',  $data);
    ?>
<?php
}
?>
