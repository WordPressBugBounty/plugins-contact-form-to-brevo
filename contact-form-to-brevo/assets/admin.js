jQuery(document).ready(function($) {
    'use strict';
    //main tabs
    $(".cfb-psd-settings-tab .tab-wrap li").click(function(e) {
        e.preventDefault();
        var self = $(this);
        var dispstyle = self.attr("data-id");

        $(".tab-pane").hide();
        $(".cfb-psd-settings-tab .tab-wrap li").removeClass('active');
        self.closest('li').addClass('active');
        $("." + dispstyle + "").fadeIn();
    });

    function cfbDismissNotice() {
        $("#cfb-psd-pro-notice").fadeOut(300);
        $.post(ajaxurl, {
            action: "cfb_psd_dismiss_pro_notice",
            nonce: "' . wp_create_nonce( 'cfb_psd_dismiss_nonce' ) . '"
        });
    }
    $(document).on("click", "#cfb-psd-pro-notice .cfb-notice-close, #cfb-psd-pro-notice .cfb-notice-dismiss-text", function(){
        cfbDismissNotice();
    });

});