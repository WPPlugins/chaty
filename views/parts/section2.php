<section class="section">
    <h1 class="section-title">
        <strong><?php _e('Step', CHT_OPT);?> 2:</strong> <?php _e('Customize your widget', CHT_OPT);?>
    </h1>

    <div class="form-horizontal" style="left: -59px;position: relative;">
        <div class="form-horizontal__item">
            <label><?php _e('Devices', CHT_OPT);?>:</label>
            <div>
                <?php $devices = get_option('cht_devices'); ?>
                <label class="custom-control custom-checkbox">
                    <input type="checkbox"
                           name="cht_devices[desktop]"
                           value="1"
                           class="custom-control-input"
                           <?php echo (!empty($devices['desktop'])) ? 'checked' : ''; ?>
                    >
                    <span class="custom-control-label"><?php _e('Desktop', CHT_OPT);?></span>
                </label>

                <label class="custom-control custom-checkbox">
                    <input type="checkbox"
                           name="cht_devices[mobile]"
                           value="1"
                           class="custom-control-input"
                           <?php echo (!empty($devices['mobile'])) ? 'checked' : ''; ?>
                    >
                    <span class="custom-control-label"><?php _e('Mobile', CHT_OPT);?></span>
                </label>
            </div>
        </div>

        <?php
            // Color
            $color = $this->get_current_color();
        ?>
        <div class="form-horizontal__item">
            <label class="align-top"><?php _e('Color', 'chaty'); ?>:</label>
            <div>
                <div class="color-picker-dropdown">
                    <div class="color-picker">
                        <div class="color-picker-radio">
                            <label style="background-color: #A886CD">
                                <input type="checkbox" name="cht_color" value="#A886CD" title="Purple"
                                       <?php
                                       if (!$color) {
                                           echo 'checked';
                                       } elseif($color === '#A886CD') {
                                           echo 'checked';
                                       }
                                       ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #86CD91">
                                <input type="checkbox" name="cht_color" value="#86CD91" title="Green"
                                       <?php echo ($color === '#86CD91') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #4F6ACA">
                                <input type="checkbox" name="cht_color" value="#4F6ACA" title="Blue"
                                    <?php echo ($color === '#4F6ACA') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #FF6060">
                                <input type="checkbox" name="cht_color" value="#FF6060" title="Red"
                                    <?php echo ($color === '#FF6060') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #000">
                                <input type="checkbox" name="cht_color" value="#000" title="Black"
                                    <?php echo ($color === '#000') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #EEF075">
                                <input type="checkbox" name="cht_color" value="#EEF075" title="Yellow"
                                    <?php echo ($color === '#EEF075') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>

                            <label style="background-color: #FF95EE">
                                <input type="checkbox" name="cht_color" value="#FF95EE" title="Pink"
                                    <?php echo ($color === '#FF95EE') ? 'checked' : ''; ?>
                                >
                                <span></span>
                            </label>
                        </div>

                        <div class="color-picker-custom">
                            <?php if ($this->is_pro()) : ?>
                                <div>
                                <?php 
                                  $os = array("#86CD91", "#A886CD", "#4F6ACA", "#FF6060", "#000", "#EEF075", "#FF95EE");
                                    if (in_array($color, $os)) {
                                      $color = '';
                                    }
                                ?>
                                    <?php if($color): ?>
                                        <div class="circle" style="background-color: <?php echo $color;?> ">
                                          
                                        </div><?php _e('Custom color', CHT_OPT);?>
                                    <?php else: ?>
                                       <div class="circle">?</div><?php _e('Custom color', CHT_OPT);?>
                                    <?php endif ?>                                   
                                </div>

                                <div>
                                    <input type="input" name="cht_custom_color" placeholder="HEX code: #ffffff"
                                           value="<?php echo $color; ?>"
                                    >
                                    <button class="btn-red">Ok</button>
                                </div>
                            <?php else : ?>

                                <div><div class="circle">?</div><?php _e('Custom color', CHT_OPT);?> <a class="easy-modal-open" href="#upgrade-modal"> (<?php _e('upgrade to pro', CHT_OPT);?>)</a>

                                  
                                </div>

                                <div>
                                  <input type="input" name="cht_custom_colo" placeholder="HEX code: #ffffff"
                                           value="" readonly style="cursor:not-allowed;width: 172px;"
                                    >
                                    <button class="btn-red"><?php _e('Ok', CHT_OPT);?></button>
                                </div>
                            <?php endif; ?>
                        </div>
                          <?php $color = $this->get_current_color();?>
                        <button class="color-picker-btn-close">
                            <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 0L4.31505 3.77708L8.63008 0" transform="translate(1.37436 1.31006)" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M0 0L4.31505 3.77708L8.63008 0" transform="translate(1.37436 1.31006)" stroke="#4F4F4F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>

                    <button class="color-picker-btn">
                        <span class="circle" style="background-color: <?php echo (!empty($color)) ? $color : '#A886CD'; ?>"></span>
                        <span class="text">
                            <?php
                                if (!empty($color)) {
                                    $colors = $this->colors;
                                    if (isset($colors[$color])) {
                                        echo $colors[$color];
                                    } else {
                                        echo __('Custom', CHT_OPT);
                                    }
                                } else {
                                    _e('Purple', CHT_OPT);
                                }
                            ?>
                        </span>

                        <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 0L4.31505 3.77708L8.63008 0" transform="translate(1.37436 1.31006)" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M0 0L4.31505 3.77708L8.63008 0" transform="translate(1.37436 1.31006)" stroke="#4F4F4F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <?php // Position ?>
        <div class="form-horizontal__item">
            <label class="align-top">Position:</label>
            <div>
                <?php $position = get_option('cht_position'); ?>
                <label class="custom-control custom-radio">
                    <input type="radio"
                           name="cht_position"
                           class="custom-control-input"
                           <?php echo ($position === "left") ? 'checked' : ''; ?>
                           value="left"
                    >
                    <span class="custom-control-label"><?php _e('Left', CHT_OPT);?></span>
                </label>

                <label class="custom-control custom-radio">
                    <input type="radio"
                           name="cht_position"
                           class="custom-control-input"
                           <?php echo ($position === "right") ? 'checked' : ''; ?>
                           value="right"
                    >
                    <span class="custom-control-label"><?php _e('Right', CHT_OPT);?></span>
                </label>

                <?php if ($this->is_pro()) : ?>
                    <label class="custom-control custom-radio">
                        <input type="radio"
                               id="positionCustom"
                               name="cht_position"
                               class="custom-control-input position-pro-radio"
                               <?php echo ($position === 'custom') ? 'checked' : ''; ?>
                               value="custom"
                        >
                        <span class="custom-control-label">
                            <?php _e('Custom', CHT_OPT);?>
                        </span>
                    </label>

                    <div id="positionPro" style="left: -145px;  position: relative;">
                        <div class="position-pro">
                            <div>
                                <label>Side selection:</label>
                                <?php $pos_custom = get_option('positionSide'); ?>
                                <div class="custom-control-group">
                                    <label class="custom-control custom-radio custom-radio-btn">
                                        <input type="radio" value="left" name="positionSide" class="custom-control-input"
                                               <?php echo (!empty($pos_custom) && $pos_custom === 'left') ? 'checked' : ''; ?>
                                        >
                                        <span class="custom-control-label">
                                          <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.92473 5.70473L2.4086 0.20886C2.30824 0.00901022 2.00717 -0.0909147 1.70609 0.108935L0.200717 1.30803C0.100358 1.40796 0 1.50788 0 1.70773C0 1.90758 -9.72047e-08 1.90758 0.100358 2.00751L3.31183 6.00451L0.100358 10.0015C-9.72047e-08 10.1014 0 10.2014 0 10.3013C0 10.4012 0.100358 10.6011 0.200717 10.6011L1.70609 11.8002C1.80645 12 1.90681 12 2.00717 12C2.10753 12 2.30824 11.9001 2.4086 11.8002L6.92473 6.30428C7.02509 6.10443 7.02509 5.90458 6.92473 5.70473Z" transform="translate(7 12) rotate(180)" fill="#E0E0E0"/>
                                          </svg>
                                          <?php _e('Left', CHT_OPT); ?>
                                        </span>
                                    </label>
                                    <label class="custom-control custom-radio custom-radio-btn">
                                        <input type="radio" value="right" name="positionSide" class="custom-control-input"
                                            <?php echo (!empty($pos_custom) && $pos_custom === 'right') ? 'checked' : ''; ?>
                                        >
                                        <span class="custom-control-label">
                                          <?php _e('Right', CHT_OPT); ?>
                                          <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6.92473 5.70473L2.4086 0.20886C2.30824 0.00901022 2.00717 -0.0909147 1.70609 0.108935L0.200717 1.30803C0.100358 1.40796 0 1.50788 0 1.70773C0 1.90758 -9.72047e-08 1.90758 0.100358 2.00751L3.31183 6.00451L0.100358 10.0015C-9.72047e-08 10.1014 0 10.2014 0 10.3013C0 10.4012 0.100358 10.6011 0.200717 10.6011L1.70609 11.8002C1.80645 12 1.90681 12 2.00717 12C2.10753 12 2.30824 11.9001 2.4086 11.8002L6.92473 6.30428C7.02509 6.10443 7.02509 5.90458 6.92473 5.70473Z" fill="#E0E0E0"/>
                                          </svg>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label><?php _e('Bottom spacing', CHT_OPT); ?>:</label>
                                <input type="number"
                                       name="cht_bottom_spacing"
                                       id="positionBottom"
                                       value="<?php echo esc_attr(get_option('cht_bottom_spacing')); ?>"
                                       placeholder="25">px
                            </div>

                            <div>
                                <label><?php _e('Side spacing', CHT_OPT); ?>:</label>
                                <input type="number"
                                       name="cht_side_spacing"
                                       id="positionSide"
                                       value="<?php echo esc_attr(get_option('cht_side_spacing')); ?>"
                                       placeholder="25">px
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <label class="custom-control custom-radio free-custom-radio">
                        <input type="radio" class="custom-control-input" disabled>
                        <span class="custom-control-label"><?php _e('Custom', CHT_OPT);?> <a class="easy-modal-open" href="#upgrade-modal">(<?php _e('upgrade to pro', CHT_OPT);?>)</a></span>
                    </label>
                <?php endif; ?>
            </div>
        </div>

        <?php // Call to Action ?>
        <div class="form-horizontal__item">
            <label><?php _e('Call to action', CHT_OPT);?>:</label>
            <div> <script type="text/javascript">
               var keynum, lines = 1;

      function limitLines(obj, e) {
        // IE
        if(window.event) {
          keynum = e.keyCode;
        // Netscape/Firefox/Opera
        } else if(e.which) {
          keynum = e.which;
        }
        if(keynum == 13) {
            var text = jQuery(".test_textarea").val();   
            var lines = text.split(/\r|\r\n|\n/);
            var count = lines.length;
            console.log(count); // Outputs 4
          if(count >= obj.rows) {
            return false;
          }else{
            lines++;
          }
        }
      }
            </script>
        <textarea type="text" class="test_textarea" cols="40" rows="2" name="cht_cta" value="<?php  $cta =nl2br(get_option('cht_cta'));
         echo str_replace(array("\r","\n"),"",$cta); ?>" placeholder="<?php _e('Message us!', CHT_OPT);?>" onkeydown="return limitLines(this, event)"><?php  echo get_option('cht_cta'); ?></textarea>
            </div>
        </div>

        <?php // Credit ?>
        <div class="form-horizontal__item credit">
            <?php if ($this->is_pro()) : ?>
                <label></label>
                <div>
            <?php else: ?>
                <label>Credit:</label>
                    <div>
                        <label class="custom-control custom-checkbox free-custom-checkbox">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   disabled
                            >
                            <span class="custom-control-label"><?php _e('Remove "Get widget" link', CHT_OPT);?> <a class="easy-modal-open" href="#upgrade-modal">(<?php _e('upgrade to pro', CHT_OPT);?>)</a></span>
                        </label>
            <?php endif; ?>
            </div>
        </div>
    </div>
</section>