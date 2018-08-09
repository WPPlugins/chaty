/**
 * easyModal.js v1.3.2
 * A minimal jQuery modal that works with your CSS.
 * Author: Flavius Matis - http://flaviusmatis.github.com/
 * URL: https://github.com/flaviusmatis/easyModal.js
 *
 * Copyright 2012, Flavius Matis
 * Released under the MIT license.
 * http://flaviusmatis.github.com/license.html
 */

/*jslint browser: true*/
/*global jQuery*/

(function($,sr){

    // debouncing function from John Hann
    // http://unscriptable.com/index.php/2009/03/20/debouncing-javascript-methods/
    var debounce = function (func, threshold, execAsap) {
        var timeout;

        return function debounced () {
            var obj = this, args = arguments;
            function delayed () {
                if (!execAsap)
                    func.apply(obj, args);
                timeout = null;
            };

            if (timeout)
                clearTimeout(timeout);
            else if (execAsap)
                func.apply(obj, args);

            timeout = setTimeout(delayed, threshold || 100);
        };
    }
    // smartModalResize
    jQuery.fn[sr] = function(fn){  return fn ? this.bind('resize', debounce(fn)) : this.trigger(sr); };

})(jQuery,'smartModalResize');

(function ($) {
    "use strict";
    var methods = {
        init: function (options) {

            var defaults = {
                top: 'auto',
                left: 'auto',
                autoOpen: false,
                overlayOpacity: 0.5,
                overlayColor: '#000',
                overlayClose: true,
                overlayParent: 'body',
                closeOnEscape: true,
                closeButtonClass: '.close',
                transitionIn: '',
                transitionOut: '',
                onOpen: false,
                onClose: false,
                zIndex: function () {
                    return (function (value) {
                        return value === -Infinity ? 0 : value + 1;
                    }(Math.max.apply(Math, $.makeArray($('*').map(function () {
                        return $(this).css('z-index');
                    }).filter(function () {
                        return $.isNumeric(this);
                    }).map(function () {
                        return parseInt(this, 10);
                    })))));
                },
                updateZIndexOnOpen: true,
                hasVariableWidth: false
            };

            options = $.extend(defaults, options);

            return this.each(function () {

                var o = options,
                    $overlay = $('<div class="lean-overlay"></div>'),
                    $modal = $(this);

                $overlay.css({
                    'display': 'none',
                    'position': 'fixed',
                    // When updateZIndexOnOpen is set to true, we avoid computing the z-index on initialization,
                    // because the value would be replaced when opening the modal.
                    'z-index': (o.updateZIndexOnOpen ? 0 : o.zIndex()),
                    'top': 0,
                    'left': 0,
                    'height': '100%',
                    'width': '100%',
                    'background': o.overlayColor,
                    'opacity': o.overlayOpacity,
                    'overflow': 'auto'
                }).appendTo(o.overlayParent);

                $modal.css({
                    'display': 'none',
                    'position' : 'fixed',
                    // When updateZIndexOnOpen is set to true, we avoid computing the z-index on initialization,
                    // because the value would be replaced when opening the modal.
                    'z-index': (o.updateZIndexOnOpen ? 0 : o.zIndex() + 1),
                    'left' : parseInt(o.left, 10) > -1 ? o.left + 'px' : 50 + '%',
                    'top' : parseInt(o.top, 10) > -1 ? o.top + 'px' : 50 + '%'
                });

                $modal.bind('openModal', function () {
                    var overlayZ = o.updateZIndexOnOpen ? o.zIndex() : parseInt($overlay.css('z-index'), 10),
                        modalZ = overlayZ + 1;

                    if(o.transitionIn !== '' && o.transitionOut !== ''){
                        $modal.removeClass(o.transitionOut).addClass(o.transitionIn);
                    }
                    $modal.css({
                        'display' : 'block',
                        'margin-left' : (parseInt(o.left, 10) > -1 ? 0 : -($modal.outerWidth() / 2)) + 'px',
                        'margin-top' : (parseInt(o.top, 10) > -1 ? 0 : -($modal.outerHeight() / 2)) + 'px',
                        'z-index': modalZ
                    });

                    $overlay.css({'z-index': overlayZ, 'display': 'block'});

                    if (o.onOpen && typeof o.onOpen === 'function') {
                        // onOpen callback receives as argument the modal window
                        o.onOpen($modal[0]);
                    }
                });

                $modal.bind('closeModal', function () {
                    if(o.transitionIn !== '' && o.transitionOut !== ''){
                        $modal.removeClass(o.transitionIn).addClass(o.transitionOut);
                        $modal.one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
                            $modal.css('display', 'none');
                            $overlay.css('display', 'none');
                        });
                    }
                    else {
                        $modal.css('display', 'none');
                        $overlay.css('display', 'none');
                    }
                    if (o.onClose && typeof o.onClose === 'function') {
                        // onClose callback receives as argument the modal window
                        o.onClose($modal[0]);
                    }
                });

                // Close on overlay click
                $overlay.click(function () {
                    if (o.overlayClose) {
                        $modal.trigger('closeModal');
                    }
                });

                $(document).keydown(function (e) {
                    // ESCAPE key pressed
                    if (o.closeOnEscape && e.keyCode === 27) {
                        $modal.trigger('closeModal');
                    }
                });

                $(window).smartModalResize(function(){
                    if (o.hasVariableWidth) {
                        $modal.css({
                            'margin-left' : (parseInt(o.left, 10) > -1 ? 0 : -($modal.outerWidth() / 2)) + 'px',
                            'margin-top' : (parseInt(o.top, 10) > -1 ? 0 : -($modal.outerHeight() / 2)) + 'px'
                        });
                    }
                });

                // Close when button pressed
                $modal.on('click', o.closeButtonClass, function (e) {
                    $modal.trigger('closeModal');
                    e.preventDefault();
                });

                // Automatically open modal if option set
                if (o.autoOpen) {
                    $modal.trigger('openModal');
                }

            });

        }
    };

    $.fn.easyModal = function (method) {

        // Method calling logic
        if (methods[method]) {
            return methods[method].apply(this, Array.prototype.slice.call(arguments, 1));
        }

        if (typeof method === 'object' || !method) {
            return methods.init.apply(this, arguments);
        }

        $.error('Method ' + method + ' does not exist on jQuery.easyModal');

    };

}(jQuery));
(function($) {  

    $(document).ready(function() { 
        $('input, .icon, textarea, .btn-cancel ').click(function(event) {           
            window.onbeforeunload = function(e) {
                e = e || window.event;
                e.preventDefault = true;
                e.cancelBubble = true;
                e.returnValue = 'Your beautiful goodbye message';
            }
        });

        $(document).on("submit", "form", function(event){    
            window.onbeforeunload = null;
        });  

        $(".preview").sticky({topSpacing:100});

        $('.upg').click(function(event) {

       
        $('.valid_domain_input').val( $('.valid_domain_input').val().replace(' ','')); 
        if(!/^(http(s)?:\/\/)?(www\.)?[a-z0-9]+([\-\.]{1}[a-z0-9]+)*\.[a-z]{2,5}(:[0-9]{1,5})?(\/.*)?$/.test($('.valid_domain_input').val())){
           event.preventDefault(); 
            $('.valid_domain').fadeIn().css({
                'display': 'block',               
            });
        }       
         
        });
        $('.del_token').click(function(event) {
            $.ajax({
                type: 'POST',
                url: ajaxurl,                
                data: {
                    'action': 'del_token',  
                    'nonce_code': cht_nonce_ajax.cht_nonce,                                 
                },   
                success: function(bool) {
                    location.reload(); 
                },
                error: function (xhr,status,error) {

                }
            })

        });

        (function easyModal() {
            $('.easy-modal').easyModal({
                top: 150,
                overlay: 0.2
            });
            $('.easy-modal-open').click(function(e) {
                var target = $(this).attr('href');
                $(target).trigger('openModal');
                e.preventDefault();
            });
            $('.easy-modal-close').click(function(e) {
                e.preventDefault();
                $('.easy-modal').trigger('closeModal');
            });
        })();
        var count_click = 1000000003;
        $('.show_up').click(function(event) {
            count_click =  count_click +10;

            $('#upgrade-modal').css({
                'z-index': count_click,
                'display': 'block',
                'margin-left': '-258px'
            });
        });

        (function colorPicker() {
            $('.color-picker-btn, .color-picker-btn-close, .color-picker-custom button').on('click', function (e) {
                e.preventDefault();

                $('.color-picker').toggle();
                $('.color-picker-btn').toggle();
            });

            $('.color-picker-radio input').change(function() {
                var $this = $(this);
                 $('.color-picker-custom input[name="cht_custom_color"]').val('');
                 $('.color-picker-custom .circle').html('?').css({
                     'background-color': '#fff',
                 });
                if ($this.prop('checked')) {
                    $('.color-picker-radio input').prop('checked', false);
                    $this.prop('checked', true);
                    var color = $this.val();
                    var title = $this.prop("title");
                } else {
                    color = $('.color-picker-custom input').val();
                    title = 'Custom';
                }

                $('.color-picker-btn .circle').css({backgroundColor: color});
                $('.color-picker-btn .text').text(title);
            });

            $('.color-picker-custom input').change(function () {
                $('.color-picker-radio input').prop('checked', false);

                var $this = $(this);

                var color = $this.val();

                $('.color-picker-btn .circle').css({backgroundColor: color});
                $('.color-picker-btn .text').text('Custom');
            });
        })();

        (function customSelect() {
            $('[name="cht_position"]').change(function () {
                if ($('#positionCustom').prop('checked')) {                   
                    $('#positionPro').show().css({
                        'display': 'inline-block',
                        
                    });
                } else {
                    $('#positionPro').hide().css({
                        'display': 'none',
                        
                    });
                }
            })
        })();

        (function preview() {
            (function previewColor() {
                $('.color-picker-radio input').change(function() {
                    var $this = $(this);

                    if ($this.prop('checked')) {
                        var color = $this.val();
                    } else {
                        color = $('.color-picker-custom input').val();
                    }

                    $('.preview .page svg ellipse').css({fill: color});
                });

                $('.color-picker-custom input').change(function () {
                    var $this = $(this);

                    var color = $this.val();

                    $('.preview .page svg ellipse').css({fill: color});
                });
            })();
            
            (function previewTooltip() {
                var $widgetTooltip = $('#widgetTooltip');
                var $icon = $('.preview .page .icon');

                function tooltipToggle() {
                    if ($('[name=cht_cta]').val().length>=1) {
                        $icon.removeClass('no-tooltip');
                    } else {
                        $icon.addClass('no-tooltip');
                    }
                }

                tooltipToggle();

                $widgetTooltip.change(function () {
                    tooltipToggle();
                });
            })();

            function previewPosition() {

                var $inputPosBot = $('#positionBottom');
                var $inputPosSide = $('#positionSide');
                var $chatyWidget = $('.preview .page .chaty-widget');
                var customSpace = '7px';

                var value = $('[name="cht_position"]:checked').val();

                if (value === 'right') {
                    $chatyWidget.css({right: customSpace, left: 'auto', bottom: '7px'});
                } else if (value === 'left') {
                    $chatyWidget.css({left: customSpace, right: 'auto', bottom: '7px'});
                } else if (value === 'custom') {

                    if ($inputPosBot.val()) {
                        var positionBottom = $inputPosBot.val() + 'px';
                    } else {
                        positionBottom = customSpace;
                    }

                    if ($inputPosSide.val()) {
                        var positionSide = $inputPosSide.val() + 'px';
                    } else {
                        positionSide = customSpace;
                    }

                    $inputPosBot.change(function () {
                        positionBottom = $('#positionBottom').val() + 'px';

                        $chatyWidget.css({bottom: positionBottom});
                    });

                    $inputPosSide.change(function () {

                        var valueCustom = $('[name="positionSide"]:checked').val();
                        positionSide = $(this).val() + 'px';

                        if (valueCustom === 'right') {
                             $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-left')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-right')
                            $chatyWidget.css({right: positionSide, left: 'auto'});
                        } else if (valueCustom === 'left') {
                             $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-right')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-left')
                            $chatyWidget.css({left: positionSide, right: 'auto'});
                        }
                    });

                    $('[name="positionSide"]').change(function () {
                        var valueCustom = $('[name="positionSide"]:checked').val();
 
                        if (valueCustom === 'right') {
                            $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-left')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-right')
                            $chatyWidget.css({right: positionSide, left: 'auto'});
                        } else if (valueCustom === 'left') {
                             $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-right')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-left')
                            $chatyWidget.css({left: positionSide, right: 'auto'});
                        }
                    })
                }
                $('[name="cht_position"]').change(function () {
                    if ($('#positionCustom').prop('checked')) {                    
                        var $inputPosBot = $('#positionBottom');
                        var $inputPosSide = $('#positionSide');
                        var $chatyWidget = $('.preview .page .chaty-widget');   
                        $chatyWidget.css({bottom: positionBottom});
                        var valueCustom = $('[name="positionSide"]:checked').val();
                            positionSide = $('#positionSide').val() + 'px';
                        if (valueCustom === 'right') {
                            $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-left')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-right')
                            $chatyWidget.css({right: positionSide, left: 'auto'});
                        } else if (valueCustom === 'left') {
                            $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-right')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-left')
                            $chatyWidget.css({left: positionSide, right: 'auto'});
                        }
                    };
                });
            }

            previewPosition();

                

            $('[name="cht_position"]').change(function () {
                 var valueCustom = $('[name="cht_position"]:checked').val();

                if (valueCustom === 'right') {
                            $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-left')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-right')
                          
                        } else if (valueCustom === 'left') {
                          
                              $('.page-body .chaty-widget ').removeClass('chaty-widget-icons-right')
                            $('.page-body .chaty-widget ').addClass('chaty-widget-icons-left')}
                previewPosition();
            });
        })();


         /**
         * add Token
         */

        var AddTokenBtn = $('.update_token');

        AddTokenBtn.on('click', function (e) {           
            e.preventDefault();
            var token = $('input[name="cht_token"]').val();
           
            $.ajax({
                type: 'POST',
                url: ajaxurl,                
                data: {
                    'action': 'add_token',
                    'nonce_code': cht_nonce_ajax.cht_nonce,
                    'token' : token                   
                },
                beforeSend: function( xhr ) {

                },
                success: function(bool) {
                   
                    if(bool){
                        alert('Your pro plan is activated')
                        location.reload();
                    }else{
                        alert('You`ve entered a wrong token');
                    }
                },
                error: function (xhr,status,error) {

                }
            });
        });
           $('textarea[name=cht_cta]').keyup(function(event) {
            $('.tooltiptext').html($(this).val());
           if($(this).val().length == 0){
            $('.cta').hide(200);
            $('.tooltiptext').hide(200)
            
           }else{

            $('.cta').show(300);
             $('.tooltiptext').show(200)
            
           }
        });
        

    });

})(jQuery);

(function ($) {
    $(document).ready(function () {
        $('.popover').hide()
        two_soc();
        
        var socialIcon = $('.channels-icons > .icon-sm'),
        socialInputsContainer = $('.social-inputs');

        var click = 0;
        $('input[name=cht_custom_color]').keyup(function(event) {
            var color = $(this).val();        
            $('.circle').html('')    
            $('.color-picker-custom .circle').css({
                'background-color': color,                
            });
            if($(this).val().length<1){
                $('.color-picker-custom .circle').html('?')
            }


        });
        socialIcon.on('click', function() { 
            ++click;
            two_soc();
          
            var $this = $(this),
                social = $this.data('social'),
                socialItem = socialInputsContainer.find('.social-form-group');
               
            if ($this.hasClass('active')) {
                var del = ','+$(this).attr("data-social"); 
                // console.log(del);               
                var newlocaldata = $('.add_slug').val();
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata) 
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata)   
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata)   
                newlocaldata = newlocaldata.replace(del,'');
              
                            
                $('.add_slug').val(newlocaldata)
                
                $this.toggleClass('active');               
                return;

            } else {
            socialIcon.addClass('disabled');
                icon = $(this).data('social'); 

                if ($('.add_slug').val().indexOf(icon)=='1' && $('.add_slug').val()!=''){                  
                var del = ','+icon; 
                // console.log(del);               
                var newlocaldata = $('.add_slug').val();
                
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata) 
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata)   
                newlocaldata = newlocaldata.replace(del,'');
                 $('.add_slug').val(newlocaldata)  ;          
              
               } else{ 
                 $('.add_slug').val($('.add_slug').val()+','+$(this).attr("data-social") ) ;              
                                   
               }            
             
            }
           /*  if($('section').is("#pro")){
               
             }else if(click >='3'){
                // alert(click);
                $('.popover').show().effect( "shake", {times:3}, 600 );                 
                click = $('.channels-selected__item.free').length;
                return;
                
               
            }*/         
         
         if (!$('section').is("#pro") && $('.channels-icons > .icon.active').length >= 2) {
                 $('.popover').show().effect( "shake", {times:3}, 600 );
                 socialIcon.removeClass('disabled');
                return;
            }
          
             $this.toggleClass('active');

            if($('section').is("#pro")){
                var token = 'pro';                
            }else{
                var token = 'free';     
            }


                
            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: ajaxurl,               
                data: {
                    'action': 'choose_social',
                    'social': social,
                    'nonce_code': cht_nonce_ajax.cht_nonce,
                    'version': token
                },
                beforeSend: function( xhr ) {
           
                },
                success: function(data) {
                   var item = $(data);   
                     var itemName = item.find('.icon').data('title');

                     if (!$('.channels-selected div[data-title="'+ itemName+'"]').length) {
                            $('.channels-selected__item.disabled').before(item);
                           
                        }

                        socialIcon.removeClass('disabled');
                          two_soc();

                },
                error: function (xhr,status,error) {

                }
            });

             two_soc();

        });

      
        /**
         * Cancel Btn
         */
        var cancelBtn = $('body');

        cancelBtn.on('click', '.icon, .btn-cancel', function (e) {
            
            e.preventDefault();

            if ($(this).hasClass('icon') && $(this).hasClass('active')) {
                return;
            }

            icon = $(this).data('social'); 
            if($(this).hasClass('btn-cancel')){
                $('.icon.active[data-social^="'+icon+'"]').removeClass('active');

                var del = ','+icon; 
                // console.log(del);               
                var newlocaldata = $('.add_slug').val();
                newlocaldata = newlocaldata.replace(del,'');           
                 
                $('.add_slug').val(newlocaldata)
            }

            var del_item=$('.btn-cancel[data-social^="'+ icon+'"]').parent('.channels-selected__item');
            del_item.remove();
             
            var item = $(this).parent('.channels-selected__item'),
                social = $(this).data('social');

            $.ajax({
                type: 'POST',
                dataType: 'json',
                url: ajaxurl,                
                data: {
                    'action': 'remove_social',
                    'nonce_code': cht_nonce_ajax.cht_nonce,
                    'social': social
                },
                beforeSend: function( xhr ) {

                },
                success: function(bool) {
                    if (bool) {
                        item.remove();
                        del_item.remove();


                        $('.icon-sm').each(function() {
                            if ($(this).data('social') === social) {
                                 //$(this).removeClass('active');
                            }
                        });
                    }
                },
                error: function (xhr,status,error) {

                }
            });
            two_soc();
        });


        function two_soc(){  
            
            if($('section').is("#pro")){
                return;
            }

            console.log($('.channels-selected__item').length);
            if($('.channels-selected__item').length <= 1) {  

                $('.channels-selected__item').hide();
                $('.popover').hide();
            }else if($('.channels-selected__item').length >= 2){        
                $('.channels-selected__item').show();
              
            }
        }
        $('.btn-help').click(function(event) {          
            window.open(
              'https://chaty.app/help',
              '_blank' // <- This is what makes it open in a new window.
            );
        });
 
    });
})(jQuery);
(function ($) {
    $(document).ready(function() {

        var freeCustomInput = $('.free-custom-radio, .free-custom-checkbox');

        freeCustomInput.on('click', function(e) {
            e.preventDefault();
        });

        var chatyCta = $('[name=cht_cta]');
        var toolTip   = $('.preview .tooltip-show');

        chatyCta.keyup(function(){
            var $icon = $('.preview .page .icon');
            if(chatyCta.val().length>=1){
                $icon.removeClass('no-tooltip');
            } else {
                $icon.addClass('no-tooltip');
            }
            toolTip.attr('data-title', chatyCta.val());
        });

    });
})(jQuery);