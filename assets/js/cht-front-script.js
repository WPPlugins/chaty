!function (t) {
    var e = {};

    function i(n) {
        if (e[n]) { return e[n].exports };
        var a = e[n] = {i: n, l: !1, exports: {}};
        return t[n].call(a.exports, a, a.exports, i), a.l = !0, a.exports
    }

    i.m = t, i.c = e, i.d = function (t, e, n) {
        i.o(t, e) || Object.defineProperty(t, e, {configurable: !1, enumerable: !0, get: n})
    }, i.n = function (t) {
        var e = t && t.__esModule ? function () {
            return t.default
        } : function () {
            return t
        };
        return i.d(e, "a", e), e
    }, i.o = function (t, e) {
        return Object.prototype.hasOwnProperty.call(t, e)
    }, i.p = "/", i(i.s = 10)
}({
    10: function (t, e, i) {
        i(11), t.exports = i(12)
    }, 11: function (t, e) {
        !function (t) {
            var e = chaty_settings;
            var isChatyInMobile = false; //initiate as false
            if(/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|ipad|iris|kindle|Android|Silk|lge |maemo|midp|mmp|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows (ce|phone)|xda|xiino/i.test(navigator.userAgent)
                || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(navigator.userAgent.substr(0,4))) {
                isChatyInMobile = true;
            }
            if(isChatyInMobile) {
                jQuery("body").addClass("chaty-in-mobile");
            } else {
                jQuery("body").addClass("chaty-in-desktop");
            }
            function i(t) {
                for (var e = t + "=", i = document.cookie.split(";"), n = 0; n < i.length; n++) {
                    for (var a = i[n]; " " == a.charAt(0);)a = a.substring(1);
                    if (0 == a.indexOf(e))return a.substring(e.length, a.length)
                }
                return ""
            }

            var n = new Date;

            function a() {
                setInterval(function () {
                    n.setTime(n.getTime() + 1e3), document.cookie = "display_cta=none; expires=" + n.toGMTString() + "; path=/"
                }, 500)
            }

            var animationTimer;
            var isWidgetEnabled = 0;
            var e = chaty_settings;
            var animationClass = ".i-trigger .chaty-widget-i .svg, .i-trigger .chaty-widget-i .widget-img, .i-trigger .chaty-widget-i .facustom-icon";

            function o(e) {
                var i = "", n = 0;
                return t.each(e.object_settings.social, function (t, a) {
                    var mobileTarget = a.mobile_target;
                    var desktopTarget = a.desktop_target;
                    var linkVal;
                    if("link" == t) {
                        linkVal = a.value;
                        if(linkVal.indexOf("javascript") != -1) {
                            mobileTarget = "";
                            desktopTarget = "";
                        }
                    }
                    if("custom_link" == t) {
                        linkVal = a.value;
                        if(linkVal.indexOf("javascript") != -1) {
                            mobileTarget = "";
                            desktopTarget = "";
                        }
                    }
                    var currentTarget = (jQuery("body").hasClass("chaty-in-mobile"))?mobileTarget:desktopTarget;

                    if (!e.object_settings.isPRO && "3" == ++n)return !1;

                    if(t == "whatsapp" && jQuery("body").hasClass("chaty-in-mobile")) {
                        a.value = a.mobile_url;
                    }
                    if(t == "viber") {
                        if(jQuery("body").hasClass("chaty-in-mobile")) {
                            var viberVal = a.value;
                            viberVal = viberVal.replace("+","");
                            if (navigator.userAgent.match(/(iPod|iPhone|iPad)/)) {
                                viberVal = "+"+viberVal;
                            }
                            a.value = viberVal;
                        }
                    }
                    "linkedin" == t &&      (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "twitter" == t &&       (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="https://twitter.com/' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "instagram" == t &&     (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="https://www.instagram.com/' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "custom_link" == t &&   (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "facebook_messenger" == t && (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "google_maps" == t &&   (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "link" == t &&          (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"<p>", i += "</div>", i += "</div>"),
                    "email" == t &&         (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="mailto:' + a.value + '">', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "poptin" == t &&        (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '">', i += a.icon, i += '<p><span class="mobile_none">"+a.title+"</p>', i += "</div>", i += "</div>"),
                    "skype" == t &&         (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="skype:' + a.value + '?chat">', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "sms" == t &&           (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="sms:' + a.value + '">', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "snapchat" == t &&      (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="https://www.snapchat.com/add/' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", 1 === Object.keys(e.object_settings.social).length && (i += '<div class="snap-wee-title">', i += "<p>Snapchat</p>", i += "</div>"), i += "</div>"),
                    "telegram" == t &&      (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="https://telegram.me/' + a.value + ' " target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "phone" == t &&         (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="tel:' + a.value + '">', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "viber" == t &&         (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="viber://chat?number=' + a.value+ '">', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "vkontakte" == t &&     (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="https://vk.me/' + a.value + ' "target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "waze" == t &&          (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "whatsapp" == t &&      (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "line" == t &&          (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += '<a class="chaty-'+a.slug+'" rel="noopener" href="' + a.value + '" target="'+currentTarget+ '" data-mobile-target="'+mobileTarget+'" data-desktop-target="'+desktopTarget+'" >', i += a.icon, i += "</a>", i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+"</p>", i += "</div>", i += "</div>"),
                    "wechat" == t &&        (i += '<div class="chaty-widget-i chaty-main-widget '+a.is_mobile+' '+a.is_desktop+' " data-title="' + a.value + '">', i += a.icon, i += '<div class="chaty-widget-i-title">', i += "<p>"+a.title+": " + a.value + "</p>", i += "</div>", 1 === Object.keys(e.object_settings.social).length && (i += '<div class="snap-wee-title">', i += "<p>"+a.title+": " + a.value + "</p>", i += "</div>"), i += "</div>")
                }), i
            }

            "" != i("display_cta") && a(), token = "", jQuery(document).ready(function () {
                "true" == e.object_settings.active && (!function (e, n) {
                    var a = e.object_settings.device, s = "";
                    if ("right" == e.object_settings.position)s = "left: auto;bottom: 25px; right: 25px;"; else if ("left" == e.object_settings.position)s = "right: auto; bottom: 25px; left: 25px;"; else if ("custom" == e.object_settings.position) {
                        var c = e.object_settings.pos_side, l = e.object_settings.bot, r = e.object_settings.side;
                        s = "right" === c ? "left: auto; bottom: " + l + "px; right: " + r + "px" : "left: " + r + "px; bottom: " + l + "px; right: auto"
                    }
                    var d = e.object_settings.cta, g = "", h = e.object_settings.social;
                    if (Object.keys(h).length >= 1 && (g = '<div class="chaty-widget ' + n + " " + a + ' "   style="display:block; ' + s + '" dir="ltr">', g += '<div class="chaty-widget-is" id="transition_disabled">'), g += o(e), h = e.object_settings.social, Object.keys(h).length >= 1) {
                        g += "</div>", g += '<div class="i-trigger">';
                        var C = i("display_cta");
                        var CU = current_url = window.location.origin;
                        CU = CU.replace("https://","");
                        CU = CU.replace("http://","");
                        if ("" != d && "none" != C)var p = "true"; else p = "no-tooltip";
                        g += '<div class="chaty-widget-i  i-trigger-open ' + p + ' ">', g += function (t) {
                            switch (t.object_settings.widget_type) {
                                case"chat-image":
                                    if (t.object_settings.widget_img.length > 1)return '<div class="widget-img" style="background-color:' + t.object_settings.color + '"><img src="' + t.object_settings.widget_img + '"/></div>';
                                case"chat-smile":
                                    return '<svg version="1.1" id="smile" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="-496.8 507.1 54 54" style="enable-background:new -496.8 507.1 54 54;" xml:space="preserve">\n<style type="text/css">.st1{fill:#FFFFFF;}  .st2{fill:none;stroke:#808080;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round;}</style>\n<g><circle cx="-469.8" cy="534.1" r="27" fill="' + t.object_settings.color + '"/></g>\n<path class="st1" d="M-459.5,523.5H-482c-2.1,0-3.7,1.7-3.7,3.7v13.1c0,2.1,1.7,3.7,3.7,3.7h19.3l5.4,5.4c0.2,0.2,0.4,0.2,0.7,0.2c0.2,0,0.2,0,0.4,0c0.4-0.2,0.6-0.6,0.6-0.9v-21.5C-455.8,525.2-457.5,523.5-459.5,523.5z"/>\n<path class="st2" d="M-476.5,537.3c2.5,1.1,8.5,2.1,13-2.7"/>\n<path class="st2" d="M-460.8,534.5c-0.1-1.2-0.8-3.4-3.3-2.8"/>\n</svg>';
                                case"chat-bubble":
                                    return '<svg version="1.1"  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="-496.9 507.1 54 54" style="enable-background:new -496.9 507.1 54 54;" xml:space="preserve">\n<style type="text/css">.st1{fill:#FFFFFF;}</style>\n<g><circle  cx="-469.9" cy="534.1" r="27" fill="' + t.object_settings.color + '"/></g>\n<path class="st1" d="M-472.6,522.1h5.3c3,0,6,1.2,8.1,3.4c2.1,2.1,3.4,5.1,3.4,8.1c0,6-4.6,11-10.6,11.5v4.4c0,0.4-0.2,0.7-0.5,0.9\n    c-0.2,0-0.2,0-0.4,0c-0.2,0-0.5-0.2-0.7-0.4l-4.6-5c-3,0-6-1.2-8.1-3.4s-3.4-5.1-3.4-8.1C-484.1,527.2-478.9,522.1-472.6,522.1z\n    M-462.9,535.3c1.1,0,1.8-0.7,1.8-1.8c0-1.1-0.7-1.8-1.8-1.8c-1.1,0-1.8,0.7-1.8,1.8C-464.6,534.6-463.9,535.3-462.9,535.3z\n    M-469.9,535.3c1.1,0,1.8-0.7,1.8-1.8c0-1.1-0.7-1.8-1.8-1.8c-1.1,0-1.8,0.7-1.8,1.8C-471.7,534.6-471,535.3-469.9,535.3z\n    M-477,535.3c1.1,0,1.8-0.7,1.8-1.8c0-1.1-0.7-1.8-1.8-1.8c-1.1,0-1.8,0.7-1.8,1.8C-478.8,534.6-478.1,535.3-477,535.3z"/>\n</svg>';
                                case"chat-db":
                                    return '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="-496 507.1 54 54" style="enable-background:new -496 507.1 54 54;" xml:space="preserve">\n<style type="text/css">.st1{fill:#FFFFFF;}</style>\n<g><circle  cx="-469" cy="534.1" r="27" fill="' + t.object_settings.color + '"/></g>\n<path class="st1" d="M-464.6,527.7h-15.6c-1.9,0-3.5,1.6-3.5,3.5v10.4c0,1.9,1.6,3.5,3.5,3.5h12.6l5,5c0.2,0.2,0.3,0.2,0.7,0.2c0.2,0,0.2,0,0.3,0c0.3-0.2,0.5-0.5,0.5-0.9v-18.2C-461.1,529.3-462.7,527.7-464.6,527.7z"/>\n<path class="st1" d="M-459.4,522.5H-475c-1.9,0-3.5,1.6-3.5,3.5h13.9c2.9,0,5.2,2.3,5.2,5.2v11.6l1.9,1.9c0.2,0.2,0.3,0.2,0.7,0.2c0.2,0,0.2,0,0.3,0c0.3-0.2,0.5-0.5,0.5-0.9v-18C-455.9,524.1-457.5,522.5-459.4,522.5z"/>\n</svg>\n';
                                default:
                                    return '<svg version="1.1" id="ch" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="-496 507.7 54 54" style="enable-background:new -496 507.7 54 54;" xml:space="preserve">\n<style type="text/css">.st1 {fill: #FFFFFF;}.st0{fill: #808080;}</style>\n<g><circle cx="-469" cy="534.7" r="27" fill="' + t.object_settings.color + '"/></g>\n<path class="st1" d="M-459.9,523.7h-20.3c-1.9,0-3.4,1.5-3.4,3.4v15.3c0,1.9,1.5,3.4,3.4,3.4h11.4l5.9,4.9c0.2,0.2,0.3,0.2,0.5,0.2 h0.3c0.3-0.2,0.5-0.5,0.5-0.8v-4.2h1.7c1.9,0,3.4-1.5,3.4-3.4v-15.3C-456.5,525.2-458,523.7-459.9,523.7z"/>\n<path class="st0" d="M-477.7,530.5h11.9c0.5,0,0.8,0.4,0.8,0.8l0,0c0,0.5-0.4,0.8-0.8,0.8h-11.9c-0.5,0-0.8-0.4-0.8-0.8l0,0C-478.6,530.8-478.2,530.5-477.7,530.5z"/>\n<path class="st0" d="M-477.7,533.5h7.9c0.5,0,0.8,0.4,0.8,0.8l0,0c0,0.5-0.4,0.8-0.8,0.8h-7.9c-0.5,0-0.8-0.4-0.8-0.8l0,0C-478.6,533.9-478.2,533.5-477.7,533.5z"/>\n</svg>'
                            }
                        }(e), C = i("display_cta"), "" != d && "none" != C && (g += ' <div class="chaty-widget-i-title true"> ', g += d, g += "</div>"), g += "</div>", g += '<div class="chaty-widget-i i-trigger-close" data-title="Hide" style="background-color:' + e.object_settings.color + '">', g += '<svg viewBox="0 0 54 54" fill="none" xmlns="http://www.w3.org/2000/svg">', g += '<ellipse cx="26" cy="26" rx="26" ry="26" fill="' + e.object_settings.color + '"/>', g += '<rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(18.35 15.6599) scale(0.998038 1.00196) rotate(45)" fill="white"/>', g += '<rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(37.5056 18.422) scale(0.998038 1.00196) rotate(135)" fill="white"/>', g += "</svg>", g += '<div class="chaty-widget-i-title">', g += e.object_settings.button_text, g += "</div>", g += "</div>", g += " </div>", 0 === n.length && (g += '<div class="get" style="position: absolute;width: 100%;text-align: center;display: block!important; opacity: 1 !important;visibility: visible !important; top:100%; margin-top:5px;"> <a rel="noopener" href="https://premio.io/downloads/chaty/?utm_source=wpplugin&domain='+CU+'" target="_blank" style=" font-size: 11px !important;  top: -5px !important;  position: relative !important; color: #222 !important; font-family: Lato, Helvetica, Arial, sans-serif; display: block !important; opacity: 1 !important; visibility: visible !important; " class="chaty-get-btn">Get Chaty</a></div>'), g += "</div>"

                    } else {
                        var w = "";

                    }
                    t("body").append(g)
                }(e, token), t("body").append('<style></style>')), function () {
                    var n = t(".chaty-widget"), o = e.object_settings.widget_size ? e.object_settings.widget_size : 54, s = +e.object_settings.widget_size + 8;

                    function c() {
                        var t = n.position().top, e = n.find(".chaty-widget-is .chaty-widget-i").length;
                        if(jQuery("body").hasClass("chaty-in-desktop")) {
                            e = n.find(".chaty-widget-is .chaty-widget-i.is-in-desktop").length;
                        } else {
                            e = n.find(".chaty-widget-is .chaty-widget-i.is-in-mobile").length;
                        }
                        // if (e * s > (jQuery(window).height() - (chaty_settings.object_settings.widget_size+8))) {
                        //     var i = Math.round(Math.sqrt(e)), a = Math.ceil(Math.sqrt(e));
                        //     n.find(".chaty-widget-is").css({height: a * s, width: i * s}), r(a);
                        //     n.find(".chaty-widget-is").height(e*(parseInt(s)+8));
                        //     n.find(".chaty-widget-is").width(parseInt(s)+8);
                        // } else
                        r()
                    }

                    function l() {
                        "left" === e.object_settings.position && n.addClass("chaty-widget-is-right"), "custom" === e.object_settings.position && "left" === e.object_settings.pos_side && n.addClass("chaty-widget-is-right")
                    }

                    function r(t) {
                        var e;
                        if(jQuery("body").hasClass("chaty-in-desktop")) {
                            e = n.find(".chaty-widget-is .chaty-widget-i.is-in-desktop").length;
                        } else {
                            e = n.find(".chaty-widget-is .chaty-widget-i.is-in-mobile").length;
                        }
                        n.find(".chaty-widget-i").css({
                            height: o + "px",
                            width: o + "px"
                        }), n.find(".chaty-widget-is").css({top: "-" + 100 * e + "%"});
                        jQuery(".chaty-widget-is").height(e*(parseInt(o)+8));
                        jQuery(".chaty-widget-is").width(parseInt(o)+8);
                    }

                    l(), c(), jQuery(window).resize(function () {
                        c();
                        if(Object.keys(e.object_settings.social).length == 1) {
                            jQuery(".chaty-widget").addClass("chaty-widget-show");
                            jQuery(".chaty-widget-is").css("top", "auto");
                        }
                    }), t(".chaty-widget-i.facebook").mouseenter(function () {
                        t(".facebook_two_mess").css({opacity: "1", "z-index": "1"}), t(this).addClass("before")
                    }), t(".chaty-widget-i.facebook").mouseleave(function () {
                        t(".facebook_two_mess").css({opacity: "0", "z-index": "1"}), t(this).removeClass("before")
                    }), t(".chaty-widget-i.facebook").on("click", function () {
                        t(this).addClass("active"), t(".facebook_two_mess").hide(), jQuery(".chaty-widget .get a").hide(), t(this).children(".face_title").css({
                            opacity: "1",
                            "z-index": "2"
                        }).show(), t(".chaty-widget").hasClass("one_widget") ? t(".chaty-widget").hasClass("chaty-widget-is-right") ? t(".face_title").css({
                            top: "calc(100% - 447px)",
                            left: "20px"
                        }) : t(".face_title").css({
                            top: "calc(100% - 447px)",
                            left: "auto",
                            right: "20px"
                        }) : (t(".facebook_two_mess").css({
                            opacity: "0",
                            "z-index": "10001"
                        }), t(".ico_d").hide(), t(".chaty-widget .chaty-widget-i").css({"box-shadow": "0px 3px 6px rgba(0,0,0,0)"}), t(".chaty-widget").hasClass("one_widget") || t(".i-trigger").hide())
                    }), t(".i-trigger-close").on("click", function (e) {
                        e.preventDefault(), t(".chaty-widget-i.facebook").hasClass("active") || (n.removeClass("chaty-widget-show"), n.addClass("none-widget-show"))
                    }), t("body").on("click", ".close_facebook", function () {
                        t(".facebook_two_mess").show(), jQuery(".chaty-widget .get a").show(), t(".chaty-widget-i.facebook").removeClass("active"), t(this).parent().parent().css({opacity: "1"}).hide(), t(".i-trigger").show(), t(".chaty-widget-is .chaty-widget-i svg").show()
                    }), t(".i-trigger-close").on("click", function (e) {
                        t(".i-trigger-open").addClass("active_clos"), e.preventDefault(), t(".chaty-widget-i.facebook").hasClass("active") || (n.removeClass("chaty-widget-show"), n.addClass("none-widget-show"))
                    });
                    var d = i("display_cta");
                    n.find(".i-trigger-open").mouseenter(function () {
                        a(), t(".chaty-widget-is").removeAttr("id"), t(this).hasClass("active_clos") || t(".chaty-widget-i.facebook").hasClass("active") || n.hasClass("one_widget") || (l(), t(n).hasClass("chaty-widget-show") || (n.addClass("chaty-widget-show"), n.removeClass("none-widget-show")))
                    }), t(".one_widget").on("click", function () {
                        t(".chaty-widget-i-title").hasClass("face_title") ? (t(".facebook_two_mess").detach(), t(".chaty-widget-i").addClass("bofore_del")) : (t(".chaty-widget-i-title").detach(), t(".chaty-widget-i").addClass("bofore_del"))
                    }), n.find(".i-trigger-open").on("click", function () {
                        "none" != d && (t(".chaty-widget").hasClass(".one_widget") || t(".i-trigger-open .chaty-widget-i-title").detach()), t(".i-trigger-open").addClass("no-tooltip"), t(this).hasClass("active_clos") || t(".chaty-widget-i.facebook").hasClass("active") || n.hasClass("one_widget") || (l(), t(n).hasClass("chaty-widget-show") || (n.addClass("chaty-widget-show"), n.removeClass("none-widget-show")))
                    }), n.find(".i-trigger-open").mouseenter(function () {
                        t(this).addClass("no-tooltip"), t(".i-trigger-open").removeClass("active_clos")
                    }), n.find(".chaty-widget-is").mouseleave(function () {
                        t(".i-trigger-open").removeClass("active_clos"), t(".chaty-widget-i.facebook").hasClass("active")
                    }), 1 === Object.keys(e.object_settings.social).length && n.find(".i-trigger-open").on("touchstart", function (e) {
                        "use strict";
                        t(this).find(".chaty-widget-i").toggleClass("hover")
                    });
                    var activeWidget = 0;
                    if(jQuery("body").hasClass("chaty-in-desktop")) {
                        activeWidget = jQuery(".chaty-widget-is .chaty-widget-i.is-in-desktop").length;
                    } else {
                        activeWidget = jQuery(".chaty-widget-is .chaty-widget-i.is-in-mobile").length;
                    }
                    if(activeWidget == 0) {
                        jQuery(".chaty-widget").addClass("hide-widget").removeClass("desktop_active").removeClass("mobile_active");
                    } else {
                        jQuery(".chaty-widget").removeClass("hide-widget").addClass("desktop_active").addClass("mobile_active");;
                        if(activeWidget == 1) {
                            jQuery(".i-trigger .chaty-widget-i").hide();
                            if(jQuery("body").hasClass("chaty-in-desktop")) {
                                htmlToAdd = jQuery(".chaty-widget-is .chaty-widget-i.is-in-desktop:first").clone();
                                jQuery(".i-trigger").html(htmlToAdd);
                            } else {
                                htmlToAdd = jQuery(".chaty-widget-is .chaty-widget-i.is-in-mobile:first").clone();
                                jQuery(".i-trigger").html(htmlToAdd);
                            }
                            jQuery(".chaty-widget-i-title p").text(chaty_settings.object_settings.cta);
                            jQuery(".chaty-widget").addClass("one_widget");
                        } else {
                            jQuery(".chaty-widget").removeClass("one_widget");
                            jQuery(".i-trigger .chaty-main-widget").remove();
                            jQuery(".i-trigger .chaty-widget-i").show();
                        }
                    }

                    if(activeWidget == 1) {
                        jQuery(".chaty-widget").addClass("chaty-widget-show");
                        jQuery(".chaty-widget-is").css("top", "auto");
                        jQuery(".chaty-widget-is").css("z-index", "10001");
                        jQuery(".chaty-widget-i.i-trigger-close, .i-trigger.chaty-widget-i").hide();
                        // jQuery(".chaty-widget .get a").css("top", "-10px");
                        jQuery(".chaty-widget").addClass("one_widget");
                        jQuery(".chaty-widget-i:first .chaty-widget-i-title:last").html("<p>"+e.object_settings.cta+"</p>");

                        jQuery(document).on("click", ".chaty-widget-i", function(){
                            jQuery(".chaty-widget-i:first .chaty-widget-i-title:last").hide();
                            jQuery("body").addClass("hide-cht-widget");
                        });
                        jQuery("body").append("<style>.chaty-widget-is{top:0!important;}</style>");

                        jQuery(".chaty-main-widget").addClass("i-trigger-open").addClass("single-button");

                        jQuery(".chaty-widget-show .i-trigger-open.single-button svg").css("transform","rotate(0deg)");
                    }

                    var widget_status = get_chaty_cookie("cta_widget_status");
                    if(widget_status == "yes") {
                        jQuery(".chaty-widget").removeClass("hide-widget");
                        show_chaty_widget();
                    } else {
                        /* set animation */
                        if (chaty_settings.object_settings.time_trigger == "no" && chaty_settings.object_settings.exit_intent == "no" && chaty_settings.object_settings.on_page_scroll == "no") {
                            jQuery(".chaty-widget").removeClass("hide-widget");
                            if(chaty_settings.object_settings.display_state == "open" && chaty_settings.object_settings.has_close_button == "no") {
                                chaty_settings.object_settings.has_close_button = "no";
                            } else {
                                chaty_settings.object_settings.display_state = "hover";
                                chaty_settings.object_settings.has_close_button = "yes";
                            }
                            show_chaty_widget();
                        } else {
                            jQuery(".chaty-widget").addClass("hide-widget");
                            if (chaty_settings.object_settings.time_trigger == "yes") {
                                setTimeout(function () {
                                    if (!isWidgetEnabled) {
                                        jQuery(".chaty-widget").removeClass("hide-widget");
                                        show_chaty_widget();
                                    }
                                }, parseInt(chaty_settings.object_settings.trigger_time) * 1000);
                            }
                            if (chaty_settings.object_settings.exit_intent == "yes") {
                                function addEvent(obj, evt, fn) {
                                    if (obj.addEventListener) {
                                        obj.addEventListener(evt, fn, false);
                                    }
                                    else if (obj.attachEvent) {
                                        obj.attachEvent("on" + evt, fn);
                                    }
                                }

                                addEvent(document, 'mouseout', function(evt) {
                                    if (evt.toElement == null && evt.relatedTarget == null ) {
                                        var widget_status = get_chaty_cookie("cta_exit_intent_shown");
                                        if (widget_status == null) {
                                            set_chaty_cookie("cta_exit_intent_shown","yes",1);
                                            isWidgetEnabled = true;
                                            jQuery(".chaty-widget").removeClass("hide-widget");
                                            jQuery(".chaty-widget").addClass("chaty-animation-widget");
                                            jQuery(".chaty-animation-widget").append("<div class='chaty-nav'></div>");
                                            if(chaty_settings.object_settings.display_state == "open" && chaty_settings.object_settings.has_close_button == "no") {
                                                chaty_settings.object_settings.has_close_button = "no";
                                            } else {
                                                chaty_settings.object_settings.display_state = "open";
                                                chaty_settings.object_settings.has_close_button = "yes";
                                            }
                                            show_chaty_widget();
                                            if (chaty_settings.object_settings.position == "left") {
                                                jQuery(".chaty-widget").addClass("left-position");
                                            } else if (chaty_settings.object_settings.position == "right") {
                                                jQuery(".chaty-widget").addClass("right-position");
                                            } else if (chaty_settings.object_settings.position == "custom") {
                                                if (e.object_settings.pos_side == "left") {
                                                    jQuery(".chaty-widget").addClass("left-position");
                                                } else {
                                                    jQuery(".chaty-widget").addClass("right-position");
                                                }
                                            }
                                            removeAnimation();
                                            setTimeout(function () {
                                                jQuery(".chaty-animation-widget").addClass("active");
                                            }, 100);
                                            setTimeout(function () {
                                                jQuery(".chaty-nav").remove();
                                            }, 2500);
                                        }
                                    }
                                });
                            }
                            if (chaty_settings.object_settings.on_page_scroll == "yes") {
                                if (parseInt(chaty_settings.object_settings.page_scroll) > 0) {
                                    jQuery(window).scroll(function () {
                                        if (!isWidgetEnabled) {
                                            var scrollHeight = jQuery(document).height() - jQuery(window).height();
                                            var scrollPos = jQuery(window).scrollTop();
                                            if (scrollPos != 0) {
                                                if (((scrollPos / scrollHeight) * 100) >= parseInt(chaty_settings.object_settings.page_scroll)) {
                                                    jQuery(".chaty-widget").removeClass("hide-widget");
                                                    show_chaty_widget();
                                                }
                                            }
                                        }
                                    });
                                }
                            }
                        }
                    }
                    jQuery(".chaty-widget.one_widget, .i-trigger, .chaty-widget-i").mouseenter(function () {
                        set_cta_status();
                        removeAnimation();
                        if(jQuery(".chaty-widget").hasClass("one_widget")) {
                            jQuery(".chaty-widget-i-title").remove();
                            jQuery(".chaty-widget").addClass("hide-cta-arrow");
                        }
                    });
                    if(jQuery(".chaty-widget").hasClass("one_widget")) {
                        if(get_chaty_cookie("display_cta") == "none") {
                            set_cta_status();
                            jQuery(".chaty-widget-i-title").remove();
                            jQuery(".chaty-widget").addClass("hide-cta-arrow");
                        }
                    }
                    jQuery(".chaty-widget-i-title").each(function(){
                        if(jQuery(this).text() == "") {
                            jQuery(this).closest(".chaty-widget-i").addClass("hide-chaty-arrow");
                            jQuery(this).remove();
                        }
                    });
                }(), t(document).ready(function () {
                    (1 !== Object.keys(e.object_settings.social).length || !e.object_settings.social.snapchat && !e.object_settings.social.wechat || e.object_settings.cta || (t(".chaty-widget-i-title").detach(), t(".chaty-widget-i").addClass("bofore_del")), t(".chaty-widget-i-title").hasClass("one_go")) && (t(".chaty-widget-i-title p").text(t(".chaty-widget-i-title.one_go").html()), "none" == i("display_cta") && (t(".chaty-widget-i-title").hasClass("face_title") ? (t(".facebook_two_mess").detach(), t(".chaty-widget-i").addClass("bofore_del")) : (t(".chaty-widget-i-title").detach(), t(".chaty-widget-i").addClass("bofore_del"))));
                    window.matchMedia("only screen and (max-width: 760px)").matches && t(".i-trigger-open").addClass("active_clos");
                    jQuery(".chaty-widget-i-title").each(function(){
                        if(jQuery(this).text() == "") {
                            jQuery(this).remove();
                        }
                    });
                });


            });
            function set_cta_status() {
                var n = new Date;
                setInterval(function () {
                    n.setTime(n.getTime() + 1e3), document.cookie = "display_cta=none; expires=" + n.toGMTString() + "; path=/"
                }, 500);
            }

            function set_chaty_cookie(name,value,days) {
                var expires = "";
                if (days) {
                    var date = new Date();
                    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                    expires = "; expires=" + date.toUTCString();
                }
                document.cookie = name + "=" + (value || "") + expires + "; path=/";
            }
            function get_chaty_cookie(name) {
                var nameEQ = name + "=";
                var ca = document.cookie.split(';');
                for(var i=0;i < ca.length;i++) {
                    var c = ca[i];
                    while (c.charAt(0)==' ') c = c.substring(1,c.length);
                    if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
                }
                return null;
            }

            function show_chaty_widget() {
                set_chaty_cookie("cta_widget_status", "yes", 1);
                isWidgetEnabled = 1;
                var activeWidget = 0;
                if(jQuery("body").hasClass("chaty-in-desktop")) {
                    activeWidget = jQuery(".chaty-widget-is .chaty-widget-i.is-in-desktop").length;
                } else {
                    activeWidget = jQuery(".chaty-widget-is .chaty-widget-i.is-in-mobile").length;
                }
                var chatyAnimation = get_chaty_cookie("chaty-animation");
                if(chatyAnimation != null) {
                    chaty_settings.object_settings.animation_class = "";
                }

                if(chaty_settings.object_settings.animation_class != "") {
                    if(chaty_settings.object_settings.animation_class != "sheen") {
                        jQuery(".i-trigger .chaty-widget-i svg").wrap(function() {
                            return "<div class='svg'></div>";
                        });
                        if (activeWidget > 1) {
                            jQuery(animationClass).removeClass("chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("start-now");
                            setTimeout(function () {
                                jQuery(animationClass).addClass("chaty-animation-" + chaty_settings.object_settings.animation_class).addClass("start-now");
                            }, 1000);
                            animationTimer = setInterval(function () {
                                jQuery(animationClass).removeClass("chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("start-now");
                                setTimeout(function () {
                                    jQuery(animationClass).addClass("chaty-animation-" + chaty_settings.object_settings.animation_class).addClass("start-now");
                                }, 1000);
                            }, 5000);
                        } else if (activeWidget == 1) {
                            animationClass = ".chaty-main-widget svg, .chaty-main-widget img, .chaty-main-widget .facustom-icon";
                            jQuery(animationClass).removeClass("chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("start-now");
                            setTimeout(function () {
                                jQuery(animationClass).addClass("chaty-animation-" + chaty_settings.object_settings.animation_class).addClass("start-now");
                            }, 1000);
                            animationTimer = setInterval(function () {
                                jQuery(animationClass).removeClass("chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("start-now");
                                setTimeout(function () {
                                    jQuery(animationClass).addClass("chaty-animation-" + chaty_settings.object_settings.animation_class).addClass("start-now");
                                }, 1000);
                            }, 5000);
                        }
                    } else {
                        animationClass = ".i-trigger .chaty-widget-i .wrap-svg";
                        if(!jQuery(".i-trigger .chaty-widget-i .wrap-svg").length) {
                            jQuery(".i-trigger .chaty-widget-i svg").wrap(function() {
                                return "<div class='wrap-svg'></div>";
                            });
                        }
                        jQuery(animationClass).removeClass("chaty-animation-sheen").removeClass("start-now");
                        setTimeout(function () {
                            jQuery(animationClass).addClass("chaty-animation-sheen").addClass("start-now");
                        }, 10);
                        animationTimer = setInterval(function () {
                            jQuery(animationClass).removeClass("chaty-animation-sheen").removeClass("start-now");
                            setTimeout(function () {
                                jQuery(animationClass).addClass("chaty-animation-sheen").addClass("start-now");
                            }, 10);
                        }, 5000);
                    }
                }

                if(chaty_settings.object_settings.display_state == "open") {
                    if(chaty_settings.object_settings.has_close_button == "no") {
                        if(activeWidget > 1) {
                            removeAnimation();
                            jQuery(".chaty-widget").find(".i-trigger-open").removeClass("active_clos");
                            jQuery(".chaty-widget").find(".i-trigger-open").trigger("click");
                            jQuery(".chaty-widget-is").addClass("has-no-close-btn");
                            jQuery(".i-trigger").remove();
                        }
                    } else {
                        if(activeWidget > 1) {
                            removeAnimation();
                            jQuery(".chaty-widget").find(".i-trigger-open").removeClass("active_clos");
                            jQuery(".chaty-widget").find(".i-trigger-open").trigger("click");
                        }
                    }
                }
            }

            function removeAnimation() {
                if(animationTimer) {
                    clearInterval(animationTimer);
                    animationTimer = 0;
                }
                set_chaty_cookie("chaty-animation","stop",1);
                jQuery(".chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("chaty-animation-" + chaty_settings.object_settings.animation_class).removeClass("start-now");
                jQuery(".start-now").removeClass("start-now");
                chaty_settings.object_settings.animation_class = "";
            }
        }(jQuery)
    }, 12: function (t, e) {
    }
});