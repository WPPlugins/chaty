
<section class="section one" <?php echo ($this->is_pro()) ? 'id="pro"' : ''; ?> style="padding-bottom: 0; margin-bottom: -94px;
">
    <h1 class="section-title">
        <strong><?php _e('Step', CHT_OPT);?> 1:</strong> <?php _e('Choose your channels', CHT_OPT);?>
    </h1>
        <?php $social_app= get_option('cht_numb_slug'); ?>
        <?php $social_app= explode(",", $social_app); ?>
        <?php $social_app= array_unique($social_app); ?>    

    <div class="channels-icons">
        <?php if ($this->socials) : ?>
            <?php foreach ($this->socials as $key => $social) : ?>
                <?php $value = get_option('cht_social_' . $social['slug']); ?>
                 <div class="icon icon-sm 
                       <?php foreach ($social_app as $key_soc):?> 
                           <?php  if($key_soc == $social['slug']){ ?>
                                active
                        <?php }  ?>                        
                        <?php endforeach;?>
                        " data-social="<?php echo esc_attr($social['slug']); ?>"
                     data-title="<?php echo esc_attr($this->del_space($social['slug'])); ?>">
                    <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <?php echo $social['svg']; ?>
                    </svg>
                </div>
                <?php echo ($key === 7) ? '<div class="col-12"></div>' : ''; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
   <input type="text" class="add_slug"
                       name="cht_numb_slug"
                       placeholder="test"
                       value="<?php echo esc_attr(get_option('cht_numb_slug')); ?>"
               hidden >
    <div class="channels-selected">
        <?php if ($this->socials) : 
            $social= get_option('cht_numb_slug'); ?>
            <?php $social = explode(",", $social); ?>
            <?php $social= array_unique($social); ?>    
            <?php foreach ($social as $key_soc):?> 
                <?php foreach ($this->socials as $key => $social) : ?>
                     <?php if( $social['slug'] != $key_soc){
                        continue;
                    }?>
                    <?php $value = get_option('cht_social_' . $social['slug']) ?>
                        <div class="channels-selected__item <?php echo ($this->is_pro()) ? 'pro' : 'free'; ?> 1 available">
                            <div class="icon icon-md active" data-title="<?php echo esc_attr($this->del_space($social['slug'])); ?>">
                                <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg" >
                                    <?php echo $social['svg']; ?>
                                </svg>
                            </div>
                            <input type="text"
                                   name="cht_social_<?php echo esc_attr($social['slug']); ?>"
                                  
                                   value="<?php echo esc_attr($value); ?>"
                            >
                            <div class="input-example">
                                <?php _e('For example', CHT_OPT);?>: <?php echo $social['example']; ?>
                            </div>
                            <button class="btn-cancel" data-social="<?php echo esc_attr($social['slug']); ?>">
                                <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(2.26764 0.0615997) rotate(45)" fill="white"/>
                                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(13.3198 1.649) rotate(135)" fill="white"/>
                                </svg>
                            </button>
                        </div>             
                <?php endforeach; ?>
            <?php endforeach?>
        <?php endif; ?>
     
        <div class="channels-selected__item disabled" style="opacity: 0;">
            <div class="icon icon-md active" style="opacity: 0;"
                 data-toggle="tooltip"
                 data-placement="top"
                 data-title="VK">
                <svg width="39" height="39" viewBox="0 0 39 39" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle class="color-element" cx="19.4395" cy="19.4395" r="19.4395" fill="#5076AA"/>
                    <path d="M11.0953 12.4775H12.5097C12.5097 12.4775 12.934 12.4774 13.0755 12.1971C13.2169 12.0569 13.2169 11.6363 13.2169 11.6363C13.2169 11.6363 13.2169 9.81373 14.0656 9.53334C14.9142 9.25294 15.9043 11.2157 17.0359 12.0569C17.8845 12.6176 18.5917 12.4775 18.5917 12.4775H21.562C21.562 12.4775 23.1178 12.3373 22.4106 11.2157C22.4106 11.0755 21.9863 10.2343 20.1476 8.69216C18.3088 7.0098 18.4503 7.29019 20.8548 4.20588C22.2692 2.38333 22.835 1.26176 22.6935 0.700978C22.5521 0.28039 21.562 0.42059 21.562 0.42059H18.1674C18.1674 0.42059 17.8845 0.420588 17.7431 0.560784C17.6016 0.70098 17.4602 0.981371 17.4602 0.981371C17.4602 0.981371 16.8944 2.38333 16.1872 3.6451C14.6313 6.16863 14.0656 6.30882 13.7827 6.16863C13.2169 5.74804 13.3584 4.62647 13.3584 3.92549C13.3584 1.40196 13.7827 0.420589 12.6512 0.140197C12.2268 1.06543e-06 11.944 -2.13922e-06 11.0953 -2.13922e-06C9.82233 -2.13922e-06 8.83224 -1.06543e-06 8.26647 0.280391C7.84215 0.420587 7.55927 0.841177 7.70071 0.841177C7.9836 0.841177 8.40792 0.98137 8.6908 1.40196C8.97368 1.82255 8.97368 2.94412 8.97368 2.94412C8.97368 2.94412 9.11513 5.88824 8.54936 6.16863C8.12503 6.44902 7.41783 5.88824 6.14485 3.6451C5.43764 2.52353 4.87188 1.12157 4.87188 1.12157C4.87188 1.12157 4.73044 0.841174 4.589 0.700978C4.30611 0.560782 4.02323 0.560784 4.02323 0.560784H0.770071C0.770071 0.560784 0.345746 0.560785 0.0628629 0.841177C-0.0785787 0.981374 0.0628629 1.40196 0.0628629 1.40196C0.0628629 1.40196 2.60881 7.2902 5.43764 10.2343C8.12503 12.7578 11.0953 12.4775 11.0953 12.4775Z" transform="translate(6.78613 14.4898)" fill="white"/>
                </svg>
            </div>
                
            <input type="text" placeholder="<?php _e('Phone number', CHT_OPT);?>">

            <div class="input-example">
                <?php _e('For example', CHT_OPT);?>: +1507854875
            </div>

            <button class="btn-cancel">
                <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(2.26764 0.0615997) rotate(45)" fill="white"/>
                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(13.3198 1.649) rotate(135)" fill="white"/>
                </svg>
            </button>

        </div>
               <?php if (!$this->is_pro()) : ?>
                <div class="popover" style="position: relative;top: -121px;display: block;max-width: 448px;left: -12px;">
                    <a class="easy-modal-open" href="#upgrade-modal">
                        <?php _e('Get unlimited channels in the Pro plan', CHT_OPT);?>
                        <strong><?php _e('Upgrade Now', CHT_OPT);?></strong>
                    </a>
                </div>
            <?php endif; ?>


        <div class="preview">
            <h2><?php _e('Preview', CHT_OPT); ?>:</h2>

            <div class="page">
                <div class="page-header">
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <svg width="33" height="38" viewBox="0 0 33 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g filter="url(#filter0_d)">
                            <ellipse cx="0.855225" cy="0.745508" rx="0.855225" ry="0.745508" transform="translate(15.6492 13.0053) scale(1 -1)" fill="#828282"/>
                        </g>
                        <g filter="url(#filter1_d)">
                            <ellipse cx="0.855225" cy="0.745508" rx="0.855225" ry="0.745508" transform="translate(15.6492 15.6891) scale(1 -1)" fill="#828282"/>
                        </g>
                        <g filter="url(#filter2_d)">
                            <ellipse cx="0.855225" cy="0.745508" rx="0.855225" ry="0.745508" transform="translate(15.6492 18.373) scale(1 -1)" fill="#828282"/>
                        </g>
                        <defs>
                            <filter id="filter0_d" x="0.64917" y="0.514328" width="31.7105" height="31.491" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 255 0"/>
                                <feOffset dy="4"/>
                                <feGaussianBlur stdDeviation="7.5"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
                            </filter>
                            <filter id="filter1_d" x="0.64917" y="3.1981" width="31.7105" height="31.491" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 255 0"/>
                                <feOffset dy="4"/>
                                <feGaussianBlur stdDeviation="7.5"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
                            </filter>
                            <filter id="filter2_d" x="0.64917" y="5.88202" width="31.7105" height="31.491" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 255 0"/>
                                <feOffset dy="4"/>
                                <feGaussianBlur stdDeviation="7.5"/>
                                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.1 0"/>
                                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow"/>
                                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow" result="shape"/>
                            </filter>
                        </defs>
                    </svg>
                </div>

                <?php $position = $this->get_position_style(); ?>
                <div class="page-body">
                    <div class="chaty-widget chaty-widget-icons-<?php if(get_option('cht_position') == "custom"){
                         echo get_option('positionSide');
                    }else{
                        echo get_option('cht_position');
                    }?>  " style="<?php echo $position; ?>">
                        <div class="icon icon-xs active tooltip-show tooltip" style="height: 30px;" data-title="<?php echo (get_option('cht_cta') ? get_option('cht_cta') : __('Contact Us')) ?>">
                            <svg width="52" height="53" viewBox="0 0 52 53" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <?php  $bg_color = $this->get_current_color(); ?>
                                <ellipse class="color-element" cx="26" cy="26.1" rx="26" ry="26.1" fill="<?php echo ($bg_color) ? $bg_color : '#A886CD'; ?>"/>
                                <path d="M22 0H4C1.8 0 0 1.80692 0 4.01538V16.0615C0 18.27 1.8 20.0769 4 20.0769H18.6L24.4 25.8992C24.6 26.1 24.8 26.1 25.2 26.1C25.4 26.1 25.4 26.1 25.6 26.1C26 25.8992 26.2 25.4977 26.2 25.0962V4.01538C26 1.80692 24.2 0 22 0Z" transform="translate(8 18.0691)" fill="white"/>
                                <path d="M22 0H4C1.8 0 0 1.80692 0 4.01538H16C19.4 4.01538 22 6.62538 22 10.0385V23.49L24.2 25.6985C24.4 25.8992 24.6 25.8992 25 25.8992C25.2 25.8992 25.2 25.8992 25.4 25.8992C25.8 25.6985 26 25.2969 26 24.8954V4.01538C26 1.80692 24.2 0 22 0Z" transform="translate(13.9999 12.0461)" fill="white"/>
                            </svg>
                             <span class="tooltiptext" style='<?php if(get_option('cht_cta')==""){ echo 'display:none'; }?>'><?php  $cta =nl2br(get_option('cht_cta'));
                             echo str_replace(array("\r","\n"),"",$cta); ?></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    
    <div class="btn-help ">
       <a style="color: #fff; text-decoration: none;"> <?php _e('help', CHT_OPT); ?>       
    </div>


    <div class="easy-modal" id="modal1">
        <div class="easy-modal-inner">
            <button class="easy-modal-close" title="Close">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(1.5874) rotate(45)" fill="#4F4F4F"/>
                    <rect width="15.6301" height="2.24494" rx="1.12247" transform="translate(12.6396 1.58742) rotate(135)" fill="#4F4F4F"/>
                </svg>
            </button>

            <h2><?php _e('Upgrade', CHT_OPT); ?></h2>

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

            <div class="form-horizontal__item">
                <label><?php _e('Token number', CHT_OPT); ?>:</label>
                <div>
                    <input type="text" placeholder="XXXX-XXXX-XXXX">
                </div>
            </div>

            <div class="text-center">
                <button class="btn-red">
                    <?php _e('Upgrade Now', CHT_OPT); ?>
                    <svg width="17" height="19" viewBox="0 0 17 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.4674 7.42523L11.8646 0.128021C11.7548 0.128021 11.6449 0 11.4252 0C11.3154 0 11.0956 0 10.9858 0.128021L9.44777 1.92032C9.22806 2.17636 9.22806 2.56042 9.33791 2.81647L11.7548 6.017H0.549289C0.219716 6.017 0 6.27304 0 6.6571V9.21753C0 9.60159 0.219716 9.85763 0.549289 9.85763H11.8646L9.44777 13.0582C9.22806 13.3142 9.22806 13.6983 9.44777 13.9543L11.0956 15.6186C11.2055 15.7466 11.3154 15.7466 11.4252 15.7466C11.5351 15.7466 11.7548 15.6186 11.8646 15.4906L17.4674 8.19336C17.5772 8.06534 17.5772 7.68127 17.4674 7.42523Z" transform="translate(0.701416 18.3653) rotate(-90)" fill="white"/>
                    </svg>
                </button>
            </div>

            <div class="text-center">
                <a href="#upgrade-modal" class="easy-modal-link"><?php _e('Change to free version', CHT_OPT); ?></a>
            </div>

        </div>
    </div>

</section>