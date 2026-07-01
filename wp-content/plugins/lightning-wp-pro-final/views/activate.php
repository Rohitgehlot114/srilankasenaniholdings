<div class="outer-wrapper lightning-wp">
    <div class="header">
        <img src="<?php echo LIGHTNING_SETUP__PLUGIN_URL . 'images/logo.png' ?>" />
    </div>
    <div class="row">
        <div class="col s4 offset-s2">
            <p>Enter Activation Details:</p>
            <form data-parsley-validate>
                <input required="" placeholder="Enter activation email" 
                       name="activation_email" id="activation_email" 
                       data-parsley-required-message="Please enter activation email"
                       type="email" class="validate">
                <input required="" placeholder="Enter activation key" 
                       name="activation_key" id="activation_key" 
                       data-parsley-required-message="Please enter activation key"
                       type="text" class="validate">
                
                <button type="button" class="waves-effect waves-light btn lactivate-plugin">Activate</button>
            </form>
        </div>
    </div>
</div>