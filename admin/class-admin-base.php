<?php
namespace CHT\admin;

use CHT\includes\CHT_Widget;
/**
 * Class CHT_Admin_Base
 * @since 1.0
 */

require 'class-social-icons.php';

class CHT_Admin_Base
{
    public $page;
    public $socials;
    public $colors;
    protected $token;
    protected static $response = null;
    protected static $checked_token = false;
    protected $upgrade_slug;


    public function __construct()
    {
        $plugin              = CHT_Widget::get_instance();
        $this->plugin_slug   = $plugin->get_plugin_slug();
        $this->friendly_name = $plugin->get_name();
        $this->socials       = CHT_Social_Icons::get_instance()->get_icons_list();
        $this->colors        = CHT_Social_Icons::get_instance()->get_colors();
        $this->token         = $this->get_token();
        $this->upgrade_slug  = $this->plugin_slug.'-upgrade';

        if ( is_admin() ) { // admin actions
            add_action('admin_menu', array($this, 'cht_admin_setting_page'));
            // Adds all of the options for the administrative settings
            add_action('admin_init', array($this, 'cht_register_inputs'));
            add_action('admin_head', array($this, 'cht_inline_css_admin'));
            add_action('init', array($this, 'check_page_available'));
        }
        add_action('updated_option', array($this, 'cht_clear_all_caches'));
    }

    public function del_space($text){
        return str_replace('_',' ',$text);
    }

    public function cht_inline_css_admin(){
        echo '<style>
            #toplevel_page_chaty-app img:hover, #toplevel_page_chaty-app img {                
                opacity: 0 !important;
              } 
            #toplevel_page_chaty-app:hover .dashicons-before{
                background-color: #00b9eb; 
                } 
            #toplevel_page_chaty-app .dashicons-before{
                background-color: #A0A3A8;              
                -webkit-mask: url('.plugins_url( '../icon/chaty.svg' , __FILE__).') no-repeat center;
                mask: url('.plugins_url( '../icon/chaty.svg' , __FILE__).') no-repeat center;
            }
            .current#toplevel_page_chaty-app .dashicons-before{
                background-color: #fff; 
            }
          
             </style> ';
    }

    public function enqueue_styles()
    {
        $query_args = array(
            'family' => 'Rubik:400,700|Oswald:400,600',
            'subset' => 'latin,latin-ext'
        );
        wp_enqueue_style( 'google_fonts', add_query_arg( $query_args, "//fonts.googleapis.com/css" ), array(), null );
        wp_enqueue_style( $this->plugin_slug, plugins_url('../assets/css/cht-style.css', __FILE__));
    }

    public function enqueue_scripts()
    {

        wp_enqueue_script( $this->plugin_slug . '-jq-ui', 'https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.3/jquery-ui.min.js');
        wp_enqueue_script( $this->plugin_slug .'fileinput', plugins_url('../assets/js/fileinput.min.js', __FILE__), array( 'jquery' ));
        wp_enqueue_script( $this->plugin_slug .'pop', plugins_url('../assets/js/popper.min.js', __FILE__), array( 'jquery' ));
        wp_enqueue_script( $this->plugin_slug, plugins_url('../assets/js/cht-scripts.min.js', __FILE__), array( 'jquery' ));
//        wp_enqueue_script( $this->plugin_slug, plugins_url('../assets/js/cht-scripts.js', __FILE__), array( 'jquery' ));
        wp_enqueue_script( $this->plugin_slug.'stick', plugins_url('../assets/js/jquery.sticky.js', __FILE__), array( 'jquery' ));
        wp_localize_script($this->plugin_slug.'stick', 'cht_nonce_ajax',
            array(
                'cht_nonce' => wp_create_nonce('cht_nonce_ajax')
            )
        );
    }

    public function cht_admin_setting_page() {
    if (current_user_can('manage_options')){
        $this->page = add_menu_page(
            __('Chaty', CHT_OPT),
            __('Chaty', CHT_OPT),
            'manage_options',
            $this->plugin_slug,
            array($this, 'display_cht_admin_page'),
            plugins_url( 'chaty/icon/chaty.svg' )
        );

        add_submenu_page(
            $this->plugin_slug,
            __('Settings', CHT_OPT),
            __('Settings', CHT_OPT),
            'manage_options',
            $this->plugin_slug,
            array($this, 'display_cht_admin_page')
        );

        $upgrade_page = add_submenu_page(
            $this->plugin_slug,
            __('Upgrade to Pro', CHT_OPT),
            __('Upgrade to Pro', CHT_OPT),
            'manage_options',
            $this->upgrade_slug,
            array($this, 'display_cht_admin_upgrade_page')
        );
        add_action( 'admin_print_styles-' . $upgrade_page, array( $this, 'enqueue_styles' ) );
    }
        // Load public-facing style sheet and JavaScript.
        add_action( 'admin_print_styles-' . $this->page, array( $this, 'enqueue_styles' ) );
        add_action( 'admin_print_scripts-' . $this->page, array( $this, 'enqueue_scripts' ) );
    }

    public function check_page_available() {
        if (!isset($_GET['page'])) return;
        if ($_GET['page'] == $this->upgrade_slug && $this->is_pro() && !$this->data_check()) {
            wp_redirect(admin_url('admin.php?page=chaty-app'));
            exit;
        }

        if ($_GET['page'] == $this->plugin_slug && $this->get_token() && $this->data_has_expired()) {
            wp_redirect($this->getUpgradeMenuItemUrl());
            exit;
        }
    }

    public function getUpgradeMenuItemUrl() {
        return admin_url('admin.php?page=chaty-app-upgrade');
    }


    public function display_cht_admin_page() {
        include_once CHT_DIR . '/views/admin.php';
    }

    public function display_cht_admin_upgrade_page() {
        include_once CHT_DIR . '/views/upgrade.php';
    }

    protected function get_token()
    {
        return get_option('cht_token');
    }
    // this site domain
    public function get_site(){
       $permalink = get_home_url();
        return $permalink;
    }
      public function is_pro($token = '')
    {
        if ($token === '') {
            $token = $this->get_token();
        }

        if (empty($token)) return false;

        if (self::$response == null || self::$checked_token == false) {
             self::$response = wp_remote_request('https://go.chaty.app/api/is-pro-account-check?domain='.$this->get_site().'&token='.$token);
//             self::$response = wp_remote_request('https://dev.chaty.app/public/api/is-pro-account?domain='.$this->get_site().'&token='.$token);
        }
        $body = null;
        if(empty(self::$response->errors)){
            $body = json_decode(self::$response['body']);
        }

        if (!empty($token)) {
            self::$checked_token = true;
        }

        if (isset($body->is_pro) && $body->is_pro==true) {
            return true;
        } else {
            return false;
        }
    }

    public function data_has_expired()
    {
        return strtotime(date('Y-m-d')) > strtotime(date('Y-m-d', strtotime($this->data_activ())));
    }

    public function data_activ(){
        if (!$this->is_pro()) return;
        $body = null;
        if(empty(self::$response->errors)){
            $body = json_decode(self::$response['body']);
        }
        if (isset($body->expired_date)) return $body->expired_date->date;
    }
    public function data_check(){
        if ($this->is_pro()) {
            if (strtotime(date("Y-m-d", strtotime("+14 days"))) >= strtotime(date("Y-m-d", strtotime(date('Y-m-d', strtotime($this->data_activ())))))  ) {
                return true;
            };
            return false;
        };
    }
    public function get_current_color()
    {
        $def_color = get_option('cht_color');
        $custom_color = get_option('cht_custom_color');

        if (!$def_color) {
            $color = $custom_color;
        } else {
            $color = $def_color;
        }

        $color = strtoupper($color);
        return $color;
    }

    public function get_position_style()
    {
        $position = get_option('cht_position');

        if ($position === 'custom') {
            $pos_side = get_option('positionSide');
            $bot = (get_option('cht_bottom_spacing')) ? get_option('cht_bottom_spacing') : '25';
            $side = (get_option('cht_side_spacing')) ? get_option('cht_side_spacing') : '25';
            if ($pos_side === 'right') {
                $pos_style = 'left: auto; bottom: ' . $bot . 'px; right: ' . $side . 'px';
            } else {
                $pos_style = 'left: ' . $side . 'px; bottom: ' . $bot . 'px; right: auto';
            }
        } elseif ($position === 'right') {
            $pos_style = 'left: auto; bottom: 25px; right: 25px';
        } else {
            $pos_style = 'left: 25px; bottom: 25px; right: auto';
        }

        return $pos_style ;
    }

    public function cht_clear_all_caches()
    {
        global $wp_fastest_cache;
        // if W3 Total Cache is being used, clear the cache
        if (function_exists('w3tc_flush_all')) {
            w3tc_flush_all();
            /* if WP Super Cache is being used, clear the cache */
        } else if (function_exists('wp_cache_clean_cache')) {
            global $file_prefix, $supercachedir;
            if (empty($supercachedir) && function_exists('get_supercache_dir')) {
                $supercachedir = get_supercache_dir();
            }
            wp_cache_clean_cache($file_prefix);
        } else if (class_exists('WpeCommon')) {
            //be extra careful, just in case 3rd party changes things on us
            if (method_exists('WpeCommon', 'purge_memcached')) {
                WpeCommon::purge_memcached();
            }
            if (method_exists('WpeCommon', 'clear_maxcdn_cache')) {
                WpeCommon::clear_maxcdn_cache();
            }
            if (method_exists('WpeCommon', 'purge_varnish_cache')) {
                WpeCommon::purge_varnish_cache();
            }
        } else if (method_exists('WpFastestCache', 'deleteCache') && !empty($wp_fastest_cache)) {
            $wp_fastest_cache->deleteCache();
        } else if (function_exists( 'rocket_clean_domain' )) {
            rocket_clean_domain();
            // Preload cache.
            if ( function_exists( 'run_rocket_sitemap_preload' ) ) {
                run_rocket_sitemap_preload();
            }
        }
    }

    public function cht_register_inputs()
    {
        /**
         * Adding settings fields
         */
        // Section One
        foreach ($this->socials as $social) {
            add_settings_field(
                'cht_social_' . $social['slug'],
                ucfirst($social['slug']),
                '',
                $this->plugin_slug
            );
        }

        // Section Two
        add_settings_field('cht_devices', 'Devices', '', $this->plugin_slug);
        add_settings_field('cht_color', 'Color', '', $this->plugin_slug);
        add_settings_field('cht_custom_color', 'Color', '', $this->plugin_slug);
        add_settings_field('cht_position', 'Position', '', $this->plugin_slug);
        add_settings_field('positionSide', 'PositionSide', '', $this->plugin_slug);
        add_settings_field('cht_bottom_spacing', 'Bottom spacing', '', $this->plugin_slug);
        add_settings_field('cht_side_spacing', 'Side spacing', '', $this->plugin_slug);
        add_settings_field('cht_cta', 'CTA', '', $this->plugin_slug);
        add_settings_field('cht_credit', 'Credit', '', $this->plugin_slug);
        add_settings_field('cht_cta_switcher', 'CTA switcher', '', $this->plugin_slug);

        // section three
        add_settings_field('cht_active', 'Active', '', $this->plugin_slug);

        // token
        add_settings_field('cht_token', 'Token', '', $this->plugin_slug);

        // slug
        add_settings_field('cht_numb_slug', 'Numb', '', $this->plugin_slug);

        /**
         * Registering settings fields
         */
         // register field section one
        foreach ($this->socials as $social) {
            register_setting( $this->plugin_slug, 'cht_social_' . $social['slug']);
        }

        // register field section two
        register_setting( $this->plugin_slug, 'cht_devices' );
        register_setting( $this->plugin_slug, 'cht_color' );
        register_setting( $this->plugin_slug, 'cht_custom_color' );
        register_setting( $this->plugin_slug, 'cht_position' );
        register_setting( $this->plugin_slug, 'positionSide' );
        register_setting( $this->plugin_slug, 'cht_bottom_spacing' );
        register_setting( $this->plugin_slug, 'cht_side_spacing' );
        register_setting( $this->plugin_slug, 'cht_cta' );
        register_setting( $this->plugin_slug, 'cht_credit' );
        register_setting( $this->plugin_slug, 'cht_cta_switcher' );
        register_setting( $this->plugin_slug, 'cht_widget_size' );
        register_setting( $this->plugin_slug, 'cht_widget_img' );
        register_setting( $this->plugin_slug, 'widget_icon' );
        add_action('pre_update_option_cht_widget_img', array($this, 'uploadCustomWidget'), 10, 3);

        // register field section three
        register_setting( $this->plugin_slug, 'cht_active' );

        // register field section token
        register_setting( $this->plugin_slug, 'cht_token' );

        // register field section slug
        register_setting( $this->plugin_slug, 'cht_numb_slug' );
    }

    public function device(){
        return'desktop_active mobile_active';
        if( isset(get_option('cht_devices')['desktop']) && isset(get_option('cht_devices')['mobile'])){
           return'desktop_active mobile_active';
        }else if( isset(get_option('cht_devices')['mobile'])){
            return 'mobile_active';
        }else if(isset(get_option('cht_devices')['desktop'])){
             return 'desktop_active';
        }else{
            return 'none';
        }
    }

    public function getCustomWidgetImg()
    {
        $value = get_option('cht_widget_img');
        return isset($value['url']) ? $value['url'] : '';
    }

    public function uploadCustomWidget($value, $old_value, $option)
    {
        $option = !empty($option) ? $option : 'cht_widget_img';
        $allowed_ext = ['jpeg', 'png', 'jpg' ,'svg'];
        if ( ! function_exists( 'wp_handle_upload' ) )
            require_once( ABSPATH . 'wp-admin/includes/file.php' );

        $file = &$_FILES[$option];
        $type = wp_check_filetype($file['name']);

        if (!in_array($type['ext'], $allowed_ext)) {
            return $old_value;
        }

        if (isset($old_value['file'])) {
            wp_delete_file($old_value['file']);
        }

        $overrides = array( 'test_form' => false );
        $movefile = wp_handle_upload( $file, $overrides );
        if ( $movefile && empty($movefile['error']) ) {
            return array(
                'file' => $movefile['file'],
                'url' => $movefile['url']
            );
        }
        return '';
    }

    public function getCallToAction()
    {
        if(get_option('cht_cta')){
            $res = [];
            $str = str_replace(array("\n", "\r"), "", get_option('cht_cta'));
            $words = explode(" ", $str);

            $line = 0;
            for($i=0; $i<count($words); $i++) {
                $res[$line] .= htmlspecialchars($words[$i], ENT_QUOTES)." ";
                if ($i == count($words)-1) break;
                if (mb_strlen($res[$line]) + mb_strlen($words[$i+1]) > 26) {
                    $line++;
                }
            }

            return trim(implode('</br>', $res));
        }
        return '';
    }
}

new CHT_Admin_Base();
