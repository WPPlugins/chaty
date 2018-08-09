<style>
    #positionPro {
        <?php if (get_option('cht_position') === 'custom') : ?>
            display: inline-block;
        <?php else : ?>
            display: none;
        <?php endif; ?>
    }

  .update-nag{
  	display: none;
  }
  #setting-error-settings_updated{
  	margin: 0 auto;
    background: #51F2B8;
    left: 37px;
    border-left-color: #51F2B8;
  }
  .none_pro #upgrade-modal{
    display: block !important;
    position: fixed !important;
    z-index: 1000013 !important;
    left: 50% !important;
    top: 150px !important;
    margin-left: -257.5px !important;
    margin-top: 0px !important;
  }
 .none_pro .easy-modal-close{
  display: none;
 }
  <?php if(!$this->is_pro() && get_option('cht_token')!=''){ ?>
    .lean-overlay{
      display: block !important;
    position: fixed !important;
    z-index: 1000012 !important;
    top: 0px !important;
    left: 0px !important;
    height: 100% !important;
    width: 100% !important;
    background: rgb(0, 0, 0) !important;
    opacity: 0.5 !important;
    overflow: auto !important;
    margin-left: 160px;
    margin-top: 32px;
    }
    html[dir="rtl"]  .lean-overlay{
    display: block !important;
    position: fixed !important;
    z-index: 1000012 !important;
    top: 0px !important;
    left: 0px !important;
    height: 100% !important;
    width: 100% !important;
    background: rgb(0, 0, 0) !important;
    opacity: 0.5 !important;
    overflow: auto !important;    
    margin-left: -160px;
    margin-top: 32px;    
    }
 <?php }?>
</style>