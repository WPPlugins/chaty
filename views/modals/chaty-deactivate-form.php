<style>
    .chaty--hidden {
        overflow: hidden;
    }

    .chaty--popup-overlay .chaty--internal-message {
        margin: 3px 0 3px 22px;
        display: none;
    }

    .chaty--reason-input {
        margin: 3px 0 3px 22px;
        display: none;
    }

    .chaty--reason-input input[type="text"] {
        width: 100%;
        display: block;
    }

    .chaty--popup-overlay {
        background: rgba(0, 0, 0, .8);
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        z-index: 1000;
        overflow: auto;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease-in-out :
    }

    .chaty--popup-overlay.chaty--active {
        opacity: 1;
        visibility: visible;
    }

    .chaty--serveypanel {
        width: 600px;
        background: #fff;
        margin: 65px auto 0;
    }

    .chaty--popup-header {
        background: #f1f1f1;
        padding: 20px;
        border-bottom: 1px solid #ccc;
    }

    .chaty--popup-header h2 {
        margin: 0;
    }

    .chaty--popup-body {
        padding: 10px 20px;
    }

    .chaty--popup-footer {
        background: #f9f3f3;
        padding: 10px 20px;
        border-top: 1px solid #ccc;
    }

    .chaty--popup-footer:after {
        content: "";
        display: table;
        clear: both;
    }

    .action-btns {
        float: right;
    }

    .chaty--anonymous {
        display: none;
    }

    .attention, .error-message {
        color: red;
        font-weight: 600;
        display: none;
    }

    .chaty--spinner {
        display: none;
    }

    .chaty--spinner img {
        margin-top: 3px;
    }

    .chaty--hidden-input {
        padding: 10px 0 0;
        display: none;
    }

    .chaty--hidden-input input[type='text'] {
        padding: 0 10px;
        width: 100%;
        height: 26px;
        line-height: 26px;
    }

    .chaty--hidden-input textarea {
        padding: 10px;
        width: 100%;
    }

    span.chaty--error-message {
        color: #dd0000;
        font-weight: 600;
    }

</style>

<div class="chaty--popup-overlay">
    <div class="chaty--serveypanel">
        <form action="#" method="post" id="chaty--deactivate-form">
            <div class="chaty--popup-header">
                <h2><?php _e('Quick feedback about Chaty', CHT_PRO_OPT); ?></h2>
            </div>
            <div class="chaty--popup-body">
                <h3><?php _e('Your feedback will help us improve the product, please tell us why did you decide to deactivate Chaty :)', CHT_PRO_OPT); ?></h3>
                <ul id="chaty--reason-list">
                    <li class="chaty--reason" data-input-type="" data-input-placeholder="">
                        <label>
                          <span>
                            <input type="radio" name="chaty--selected-reason" value="1">
                          </span>
                            <span><?php _e('I don’t need it anymore', CHT_PRO_OPT); ?></span>
                        </label>

                        <div class="chaty--internal-message"></div>
                    </li>
                    <li class="chaty--reason" data-input-type="" data-input-placeholder="">
                        <label>
                          <span>
                            <input type="radio" name="chaty--selected-reason" value="2">
                          </span>
                            <span><?php _e('I found an alternative plugin', CHT_PRO_OPT); ?></span>
                        </label>
                        <div class="chaty--hidden-input">
                            <input class="" type="text" name="alt_plugin" id="alt_plugin" placeholder="<?php _e("What's the plugin's name?", CHT_PRO_OPT); ?>" />
                        </div>
                        <div class="chaty--internal-message"></div>
                    </li>
                    <li class="chaty--reason" data-input-type="" data-input-placeholder="">
                        <label>
                          <span>
                            <input type="radio" name="chaty--selected-reason" value="3">
                          </span>
                            <span><?php _e('It doesn’t work on my site', CHT_PRO_OPT); ?></span>
                        </label>

                        <div class="chaty--internal-message"></div>
                    </li>
                    <li class="chaty--reason" data-input-type="" data-input-placeholder="">
                        <label>
                          <span>
                            <input type="radio" name="chaty--selected-reason" value="4">
                          </span>
                            <span><?php _e('I’ll come back later', CHT_PRO_OPT); ?></span>
                        </label>

                        <div class="chaty--internal-message"></div>
                    </li>
                    <li class="chaty--reason" data-input-type="" data-input-placeholder="">
                        <label>
                          <span>
                            <input type="radio" name="chaty--selected-reason" value="5">
                          </span>
                            <span><?php _e('Other', CHT_PRO_OPT); ?></span>
                        </label>
                        <div class="chaty--hidden-input">
                            <input class="" type="text" name="other_reason" id="other_reason" placeholder="<?php _e("Would you like to share what's other reason?", CHT_PRO_OPT); ?>"  />
                        </div>
                        <div class="chaty--internal-message"></div>
                    </li>
                </ul>
            </div>
            <div class="chaty--popup-footer">
                <label class="chaty--anonymous"><input type="checkbox"/><?php _e('Anonymous feedback', CHT_PRO_OPT); ?>
                </label>
                <input type="button" class="button button-secondary button-skip chaty--popup-skip-feedback"
                       value="Skip &amp; Deactivate">

                <div class="action-btns">
                    <span class="chaty--spinner"><img src="<?php echo admin_url('/images/spinner.gif'); ?>"
                                                      alt=""></span>
                    <input type="submit" class="button button-secondary button-deactivate chaty--popup-allow-deactivate"
                           value="Submit &amp; Deactivate" disabled="disabled">
                    <a href="#"
                       class="button button-primary chaty--popup-button-close"><?php _e('Cancel', CHT_PRO_OPT); ?></a>

                </div>
            </div>
        </form>
    </div>
</div>


<script>
    (function ($) {

        $(function () {

            var pluginSlug = 'chaty';
            // Code to fire when the DOM is ready.

            $(document).on('click', 'tr[data-slug="' + pluginSlug + '"] .deactivate', function (e) {
                e.preventDefault();

                $('.chaty--popup-overlay').addClass('chaty--active');
                $('body').addClass('chaty--hidden');
            });
            $(document).on('click', '.chaty--popup-button-close', function () {
                close_popup();
            });
            $(document).on('click', ".chaty--serveypanel,tr[data-slug='" + pluginSlug + "'] .deactivate", function (e) {
                e.stopPropagation();
            });

            $(document).click(function () {
                close_popup();
            });
            $('.chaty--reason label').on('click', function () {
                $(".chaty--hidden-input").hide();
                jQuery(".chaty--error-message").remove();
                if ($(this).find('input[type="radio"]').is(':checked')) {
                    $(this).closest("li").find('.chaty--hidden-input').show();
                }
            });
            $('input[type="radio"][name="chaty--selected-reason"]').on('click', function (event) {
                $(".chaty--popup-allow-deactivate").removeAttr('disabled');
            });
            $(document).on('submit', '#chaty--deactivate-form', function (event) {
                event.preventDefault();

                var _reason = jQuery('[name="chaty--selected-reason"]:checked').val();
                var _reason_details = '';
                if (_reason == 2) {
                    if(jQuery.trim(jQuery("#alt_plugin").val()) == "") {
                        jQuery("#alt_plugin").after("<span class='chaty--error-message'>Please provide plugin name</span>");
                        return false;
                    }
                    _reason_details = jQuery.trim(jQuery("#alt_plugin").val());
                } else if (_reason == 5) {
                    if(jQuery.trim(jQuery("#other_reason").val()) == "") {
                        jQuery("#other_reason").after("<span class='chaty--error-message'>Please provide reason</span>");
                        return false;
                    }
                    _reason_details = jQuery.trim(jQuery("#other_reason").val());
                }

                jQuery('[name="chaty--selected-reason"]:checked').val();

                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'chaty_plugin_deactivate',
                        reason: _reason,
                        reason_detail: _reason_details,
                        reason_text: ''
                    },
                    beforeSend: function () {
                        $(".chaty--spinner").show();
                        $(".chaty--popup-allow-deactivate").attr("disabled", "disabled");
                    }
                }).done(function () {
                    $(".chaty--spinner").hide();
                    $(".chaty--popup-allow-deactivate").removeAttr("disabled");
                    window.location.href = $("tr[data-slug='" + pluginSlug + "'] .deactivate a").attr('href');
                });
            });

            $('.chaty--popup-skip-feedback').on('click', function (e) {
                window.location.href = $("tr[data-slug='" + pluginSlug + "'] .deactivate a").attr('href');
            })

            function close_popup() {
                $('.chaty--popup-overlay').removeClass('chaty--active');
                $('#chaty--deactivate-form').trigger("reset");
                $(".chaty--popup-allow-deactivate").attr('disabled', 'disabled');
                $(".chaty--reason-input").hide();
                $('body').removeClass('chaty--hidden');
                $('.message.error-message').hide();
            }
        });

    })(jQuery); // This invokes the function above and allows us to use '$' in place of 'jQuery' in our code.
</script>
