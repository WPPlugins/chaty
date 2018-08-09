<div class="easy-modal" id="upgrade-modal">
    <div class="easy-modal-inner">
        <button class="easy-modal-close" title="Close">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(1.5874) rotate(45)" fill="#4F4F4F"/>
                <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(12.6396 1.58742) rotate(135)" fill="#4F4F4F"/>
            </svg>
        </button>
        <?php if($this->data_check() && $this->is_pro()): ?>
            <h2><?php _e('Renew your Pro plan', CHT_OPT); ?></h2>      
        <?php elseif(!$this->is_pro && get_option('cht_token')==''): ?>
            <h2><?php _e('Upgrade', CHT_OPT); ?></h2>      
        <?php else:?>
            <h2><?php _e('Your Pro plan has expired', CHT_OPT); ?></h2>
        <?php endif?>

        <p class="text-center">
            <?php _e('Unlock all Pro features for just', CHT_OPT); ?>
            <strong class="text-primary">$2.39/<?php _e('month', CHT_OPT); ?></strong> (<?php _e('paid annually', CHT_OPT); ?>)
        </p>

        <ul>
            <li><?php _e('One website', CHT_OPT); ?></li>
            <li><?php _e('Unlimited channels', CHT_OPT); ?></li>
            <li><?php _e('Custom color (HEX code)', CHT_OPT); ?></li>
            <li><?php _e('Custom location (X,Y)', CHT_OPT); ?></li>
            <li><?php _e('Remove “Get widget” link', CHT_OPT); ?></li> 
        </ul>

        <div class="text-center">
             <form method="post" action= "https://www.paypal.com/cgi-bin/webscr">
                <input type="hidden" name="cmd" value="_xclick">
                <input type="hidden" name="business" value="contact@poptin.com">
                <input type="hidden" name="item_name" value="<?php echo esc_attr($this->get_site()); ?>">
                <input type="hidden" name="item_number" value="Chaty Pro Plan (Year)">
                <input type="hidden" name="amount" value="28.68"> 
                <input type="hidden" name="no_shipping" value="1">
                <input type="hidden" name="return" value="https://go.chaty.app/api/success-payment">
                <input type="hidden" name="rm" value="2"> 
                <input type="hidden" name="cancel_return" value="<?php echo esc_attr($this->get_site()); ?>/wp-admin/admin.php?page=chaty-app">
                <?php if($this->is_pro()): ?>
                     <input type="hidden" name="on0" value="<?php echo esc_attr($this->data_activ()); ?>">
                <?php endif ?>               
                <input type="hidden" name="notify_url" value="http://go.chaty.app/api/send-payment-data">
                <?php if(!$this->is_pro && get_option('cht_token') == ''): ?>
                    <div class="domain_input">
                    Domain:<input name="custom" class="valid_domain_input" value="<?php echo esc_attr($this->get_site()); ?>">
                    <span class="valid_domain"><?php _e('Please enter a valid domain', 'chaty'); ?></span>
                    </div>
                <?php endif ?>
               
                <button class="btn-red upg" style=" text-transform: inherit;">
                    <?php if(!$this->is_pro() && get_option('cht_token')!=''):?>
                        <?php _e('Renew your subscription', CHT_OPT); ?>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle;">
                            <path d="M3.0746 9.2C2.5746 7 4.2746 5 6.4746 5H6.9746V6.5C6.9746 6.7 7.0746 6.9 7.2746 7C7.4746 7 7.6746 7 7.7746 6.9L10.7746 3.9C10.9746 3.7 10.9746 3.4 10.7746 3.2L7.7746 0.2C7.6746 0 7.4746 0 7.2746 0C7.0746 0.1 6.9746 0.3 6.9746 0.5V2H6.4746C2.5746 2 -0.525402 5.4 0.0745975 9.4C0.274598 10.9 1.0746 12.3 2.1746 13.3C2.3746 13.5 2.6746 13.5 2.8746 13.3L4.2746 11.9C4.4746 11.7 4.4746 11.4 4.2746 11.2C3.5746 10.6 3.1746 10 3.0746 9.2Z" fill="white"/>
                            <path d="M8.95 0.15C8.75 -0.0500001 8.45 -0.0500001 8.25 0.15L6.85 1.55C6.65 1.75 6.65 2.05 6.85 2.25C7.35 2.75 7.75 3.35 7.95 4.15C8.45 6.35 6.75 8.35 4.55 8.35H4.05V6.85C4.05 6.65 3.95 6.45 3.75 6.35C3.55 6.25 3.35 6.35 3.15 6.55L0.15 9.55C-0.0500001 9.75 -0.0500001 10.05 0.15 10.25L3.15 13.25C3.35 13.35 3.55 13.35 3.75 13.35C3.95 13.25 4.05 13.05 4.05 12.85V11.35H4.55C8.45 11.35 11.55 7.95 10.95 3.95C10.75 2.45 10.05 1.15 8.95 0.15Z" transform="translate(4.92456 2.64999)" fill="white"/>
                         </svg>
                    <?php elseif($this->data_check() && $this->is_pro()):?>
                         <?php _e('Renew now', CHT_OPT); ?>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle;">
                            <path d="M3.0746 9.2C2.5746 7 4.2746 5 6.4746 5H6.9746V6.5C6.9746 6.7 7.0746 6.9 7.2746 7C7.4746 7 7.6746 7 7.7746 6.9L10.7746 3.9C10.9746 3.7 10.9746 3.4 10.7746 3.2L7.7746 0.2C7.6746 0 7.4746 0 7.2746 0C7.0746 0.1 6.9746 0.3 6.9746 0.5V2H6.4746C2.5746 2 -0.525402 5.4 0.0745975 9.4C0.274598 10.9 1.0746 12.3 2.1746 13.3C2.3746 13.5 2.6746 13.5 2.8746 13.3L4.2746 11.9C4.4746 11.7 4.4746 11.4 4.2746 11.2C3.5746 10.6 3.1746 10 3.0746 9.2Z" fill="white"/>
                            <path d="M8.95 0.15C8.75 -0.0500001 8.45 -0.0500001 8.25 0.15L6.85 1.55C6.65 1.75 6.65 2.05 6.85 2.25C7.35 2.75 7.75 3.35 7.95 4.15C8.45 6.35 6.75 8.35 4.55 8.35H4.05V6.85C4.05 6.65 3.95 6.45 3.75 6.35C3.55 6.25 3.35 6.35 3.15 6.55L0.15 9.55C-0.0500001 9.75 -0.0500001 10.05 0.15 10.25L3.15 13.25C3.35 13.35 3.55 13.35 3.75 13.35C3.95 13.25 4.05 13.05 4.05 12.85V11.35H4.55C8.45 11.35 11.55 7.95 10.95 3.95C10.75 2.45 10.05 1.15 8.95 0.15Z" transform="translate(4.92456 2.64999)" fill="white"/>
                            </svg>
                <?php else:?>
                    <?php _e('Upgrade Now', CHT_OPT); ?>
                    <svg width="17" height="19" viewBox="0 0 17 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.4674 7.42523L11.8646 0.128021C11.7548 0.128021 11.6449 0 11.4252 0C11.3154 0 11.0956 0 10.9858 0.128021L9.44777 1.92032C9.22806 2.17636 9.22806 2.56042 9.33791 2.81647L11.7548 6.017H0.549289C0.219716 6.017 0 6.27304 0 6.6571V9.21753C0 9.60159 0.219716 9.85763 0.549289 9.85763H11.8646L9.44777 13.0582C9.22806 13.3142 9.22806 13.6983 9.44777 13.9543L11.0956 15.6186C11.2055 15.7466 11.3154 15.7466 11.4252 15.7466C11.5351 15.7466 11.7548 15.6186 11.8646 15.4906L17.4674 8.19336C17.5772 8.06534 17.5772 7.68127 17.4674 7.42523Z" transform="translate(0.701416 18.3653) rotate(-90)" fill="white"/>
                    </svg>
                <?php endif?>
                    
                    
                </button>
            </form>
        </div>

        <?php if(!$this->is_pro && get_option('cht_token')!='' ): ?>
            <div class="text-center">
                <a href="#" class="easy-modal-link del_token"><?php _e('Change to free version', CHT_OPT); ?></a>
            </div>
        <?php endif ?>

    </div>
</div>


