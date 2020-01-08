<?php
$social_channels = $this->int_arr();
$cht_active = get_option("cht_active");
$bg_color = $this->get_current_color();
$len = count($social_channels);
$cta = $this->getCallToAction();


$current_count = get_option("chaty_total_channel_click");
if($current_count === false || empty($current_count)) {
    $current_count = 0;
}
$current_count = intval($current_count);
$save_user_clicks = ($current_count < 35)?"1":"0";

$positionSide = get_option('positionSide');
$cht_bottom_spacing = get_option('cht_bottom_spacing');
$cht_side_spacing = get_option('cht_side_spacing');
$cht_widget_size = get_option('cht_widget_size');
$cta = str_replace("'","&#39;",$cta);
$cta = str_replace('"',"&#34;",$cta);
$font_family = get_option('cht_widget_font');


$animation_class = get_option("chaty_attention_effect");
$animation_class = empty($animation_class)?"":$animation_class;

$time_trigger = get_option("chaty_trigger_on_time");
$time_trigger = empty($time_trigger)?"no":$time_trigger;

$trigger_time = get_option("chaty_trigger_time");
$trigger_time = (empty($trigger_time) || !is_numeric($trigger_time) || $trigger_time < 0)?"0":$trigger_time;

$exit_intent = get_option("chaty_trigger_on_exit");
$exit_intent = empty($exit_intent)?"no":$exit_intent;

$on_page_scroll = get_option("chaty_trigger_on_scroll");
$on_page_scroll = empty($on_page_scroll)?"no":$on_page_scroll;

$page_scroll = get_option("chaty_trigger_on_page_scroll");
$page_scroll = (empty($page_scroll) || !is_numeric($page_scroll) || $page_scroll < 0)?"0":$page_scroll;

$state = get_option("chaty_default_state");
$state = empty($state)?"click":$state;

$has_close_button = get_option("cht_close_button");
$has_close_button = empty($has_close_button)?"yes":$has_close_button;
$button_text = get_option("cht_close_button_text");
$button_text = ($button_text === false)?"Hide":$button_text;

$settings = array();
$settings['isPRO'] = 0;
$settings['position'] = get_option('cht_position');
$settings['social'] = $social_channels;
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
$settings['save_user_clicks'] = $save_user_clicks;
$settings['isMobile'] = (wp_is_mobile())?"1":"0";
$settings['is_mobile'] = (wp_is_mobile())?"1":"0";
$settings['ajax_url'] = admin_url('admin-ajax.php');
$settings['active'] = ($cht_active && $len > 0 && $len < 3) ? "true" : "false";
$settings['animation_class'] = $animation_class;
$settings['time_trigger'] = $time_trigger;
$settings['trigger_time'] = $trigger_time;
$settings['exit_intent'] = $exit_intent;
$settings['on_page_scroll'] = $on_page_scroll;
$settings['page_scroll'] = $page_scroll;
$settings['display_state'] = $state;
$settings['has_close_button'] = $has_close_button;
$settings['button_text'] = $button_text;
$data = array();
$data['object_settings'] = $settings;
//echo "<pre>"; print_r($settings['social']); die;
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
    .chaty-widget, .chaty-widget .get, .chaty-widget .get a { width: <?php echo esc_attr($cht_widget_size+8); ?>px }
    .facustom-icon { width: <?php echo esc_attr($cht_widget_size); ?>px; line-height: <?php echo esc_attr($cht_widget_size); ?>px; height: <?php echo esc_attr($cht_widget_size); ?>px; font-size: <?php echo esc_attr(intval($cht_widget_size/2)); ?>px; }
    <?php if(!empty($font_family)) { ?>
    .chaty-widget { font-family: <?php echo esc_attr($font_family) ?>; }
    <?php } ?>
    <?php foreach($settings['social'] as $social) {
        if(!empty($social['color']) && $social['color'] != "#ffffff") {?>
            .facustom-icon.chaty-btn-<?php echo esc_attr($social['slug']) ?> {background-color: <?php echo esc_attr($social['color']) ?>}
            .chaty-<?php echo esc_attr($social['slug']) ?> .color-element {fill: <?php echo esc_attr($social['color']) ?>}
        <?php }
    } ?>
    body div.chaty-widget.hide-widget { display: none !important; }
    </style>
    <?php
    echo ob_get_clean();
    if(!empty($font_family)) {
        wp_enqueue_style( 'custom-google-fonts', 'https://fonts.googleapis.com/css?family='.urlencode($font_family), false );
    }
    wp_enqueue_style( 'chaty-front-css', CHT_PLUGIN_URL."assets/css/chaty-front.css", array(), CHT_VERSION);
    wp_enqueue_script("chaty-front-end", CHT_PLUGIN_URL."assets/js/cht-front-script.js", array('jquery'), CHT_VERSION, '1.0', true);
    wp_localize_script('chaty-front-end', 'chaty_settings',  $data);
    ?>
<?php
}
?>
