<style>
    .parsley-errors-list{
        margin-top: -10px;
        color: red;
    }
</style>
<div class="outer-wrapper lightning-wp">
    <div class="header">
        <img src="<?php echo LIGHTNING_SETUP__PLUGIN_URL . 'images/logo.png' ?>" />
    </div>
    <form>
        <div class="row">
            <div class="col s8 offset-s2">
                <blockquote class="lightning-warning"><b>Please note: If you are using this plugin on an existing website, 
                    it will clear out your current settings and content </b></blockquote>

                <section>
                    <h4>Quick setup:</h4>
                    <div>
                        <input id="select-all" class="select-all" type="checkbox" />
                        <label for="select-all">Select All</label>
                    </div>
                    <hr>
                    <div>
                        <input id="permalinks" name="settings" value="change_permalink" type="checkbox">
                        <label for="permalinks">Change the permalink structure to /%postname%/</label>
                    </div>
                    <div>
                        <input id="hellodolly" name="settings" value="delete_hello_dolly" type="checkbox">
                        <label for="hellodolly">Delete the "Hello Dolly" plugin<br></label>
                    </div>
                    <div>
                        <input id="akismet" name="settings" value="activate_akismet"  type="checkbox">
                        <label for="akismet">Activate the Akismet plugin<br></label>
                    </div>
                    <div>
                        <input id="delpost_page" name="settings" value="delete_sample" type="checkbox">
                        <label for="delpost_page">Delete sample post, sample page and sample comment (dummy content)<br></label>
                    </div>
                    <div>
                        <input id="registration" name="settings" value="disable_user_registration" type="checkbox">
                        <label for="registration">Disable user registration<br></label>
                    </div>
                    <div>
                        <input type="checkbox" name="settings" value="empty_trash" id="empty-trash">
                        <label for="empty-trash">Empty the trash for the deleted dummy content: plugin, page, post and comment</label>
                    </div>
                    <div>
                        <input type="checkbox" name="settings" value="delete_default_theme" id="delete-default-theme">
                        <label for="delete-default-theme">Delete standard themes, except for the one that is used</label>
                    </div>
                </section>
                <br>
                <hr class="section-divider">
                <section class="choose-pages">
                    <h4>Choose Pages:</h4>
                    <div>
                        <input id="select-all-pages" class="select-all" type="checkbox" />
                        <label for="select-all-pages">Select All</label>
                    </div>
                    <hr>
                    <div>
                        <input id="page-about" name="pages" type="checkbox" value="About">
                        <label for="page-about">About</label>
                    </div>
                    <div>
                        <input id="page-privacy-policy" name="pages"  type="checkbox" value="Privacy Policy">
                        <label for="page-privacy-policy">Privacy Policy</label>
                    </div>
                    <div>
                        <input id="page-about" name="pages" type="checkbox" value="Contact">
                        <label for="page-contact">Contact</label>
                    </div>
                    <div>
                        <input id="page-terms-of-use" name="pages" type="checkbox" value="Terms of Use">
                        <label for="page-terms-of-use">Terms of Use</label>
                    </div>
                    <div>
                        <input id="page-earnings-disclaimer" name="pages" type="checkbox" value="Earnings Disclaimer">
                        <label for="page-earnings-disclaimer">Earnings Disclaimer</label>
                    </div>
                    <div>
                        <input id="page-amazon-associate-disclosure" name="pages" type="checkbox" 
                               value="Amazon Associate Disclosure">
                        <label for="page-amazon-associate-disclosure">Amazon Associate Disclosure</label>
                    </div>
                    <div>
                        <input id="page-ftc-affiliate-disclosure" name="pages" type="checkbox" 
                               value="FTC Affiliate Disclosure">
                        <label for="page-ftc-affiliate-disclosure">FTC Affiliate Disclosure</label>
                    </div>
                    <div>
                        <input id="page-copyright-dmca" name="pages" type="checkbox" value="Copyright Notice">
                        <label for="page-copyright-dmca">Copyright Notice</label>
                    </div>
                    <div>
                        <input id="page-anti-spam" name="pages" type="checkbox" value="Anti Spam Policy">
                        <label for="page-anti-spam">Anti Spam Policy</label>
                    </div>
                    <div>
                        <input id="page-medical-disclaimer" name="pages" type="checkbox" value="Medical Disclaimer">
                        <label for="page-medical-disclaimer">Medical Disclaimer</label>
                    </div>
                </section>
                <br>
                <hr class="section-divider">
                <section>
                    <h4>Install and activate extra plugins:</h4>
                    <div>
                        <input id="select-all-2" class="select-all" type="checkbox">
                        <label for="select-all-2">Select All</label>
                    </div>
                    <hr>
                    <div>
                        <input id="plugin-seo" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/all-in-one-seo-pack/">
                        <label for="plugin-seo">All in one SEO</label>
                    </div>
                    <div>
                        <input id="plugin-wp-seo" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/wordpress-seo/">
                        <label for="plugin-wp-seo">WordPress SEO</label>
                    </div>
                    <div>
                        <input id="plugin-google-xml-sitemap" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/google-sitemap-generator/">
                        <label for="plugin-google-xml-sitemap">Google XML Sitemap</label>
                    </div>
                    <div>
                        <input id="plugin-contact-form-7" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/contact-form-7/">
                        <label for="plugin-contact-form-7">Contact Form 7</label>
                    </div>
                    <div>
                        <input id="plugin-google-xml-video" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/xml-sitemaps-for-videos/">
                        <label for="plugin-google-xml-video">Google XML Video</label>
                    </div>
                    <div>
                        <input id="plugin-disable-comments" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/disable-comments/">
                        <label for="plugin-disable-comments">Disable Comments</label>
                    </div>
                    <div>
                        <input id="plugin-social-likes" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/wp-social-likes/">
                        <label for="plugin-social-likes">Social Likes</label>
                    </div>                
                    <div>
                        <input id="plugin-wp-date-remover" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/wp-social-likes/">
                        <label for="plugin-wp-date-remover">WP Date Remover</label>
                    </div>
                    <div>
                        <input id="plugin-404-to-start" name="plugins" type="checkbox" 
                               value="https://wordpress.org/plugins/404-to-start/">
                        <label for="plugin-404-to-start">404 to Start</label>
                    </div>
                </section>
                <br>
                <hr class="section-divider">
                <section class="choose-pages">
                    <h4>Create Content:</h4>
                    <div class="row">
                        <form class="col s12">
                            <div class="row">
                                <div class="input-field col s4">
                                    <textarea id="content-keywords" class="materialize-textarea" name="content-keywords"></textarea>
                                    <label for="content-keywords">Enter Your Keywords (comma separated)</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input-field col s4">
                                    <select name=""content-post_type>
                                        <option value="Post">Post</option>
                                        <option value="Page">Page</option>
                                    </select>
                                    <label>Post Type</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input-field col s4">
                                    <select name="content-yt_video">
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                    <label>Add relevant youtube video</label>
                                </div>
                            </div>
                        </form>
                    </div>        
                </section>
                <br>
                <hr class="section-divider">
                <section>
                    <h4>Install plugins/themes from url:</h4>
                    <div class="control-group">  
                        <div id="multiple-plugin">
                            <div class="row">
                                <div class="input-field col s9">
                                    <label for="install-plugins-checkbox">Install Multiple Plugins at once. Enter comma separated urls</label>
                                    <textarea id="install-plugins-checkbox" 
                                              class="materialize-textarea" name="urls-plugin_urls" cols="100" rows="3" 
                                              placeholder="Enter comma separated  plugin urls ( *.zip )"></textarea>
                                    <!--<button type="button" class="waves-effect waves-light btn install-plugin-from-url">Install</button>-->
                                </div>
                            </div>    
                        </div>
                    </div>
                    <div class="control-group">  
                        <div id="multiple-themes">
                            <div class="row">
                                <div class="input-field col s9">
                                    <label for="install-themes-checkbox">Install Multiple Themes at once,  Enter comma separated urls</label>
                                    <textarea id="install-themes-checkbox" 
                                              class="materialize-textarea" name="urls-theme_urls" cols="100" rows="3" 
                                              placeholder="Enter comma separated  theme urls ( *.zip )"></textarea>
                                    <!--<button type="button" class="waves-effect waves-light btn install-theme-from-url">Install</button>-->
                                </div>
                            </div>    
                        </div>
                    </div>
                </section>
                <br>
                <hr class="section-divider">
                <section>
                    <h4>Create Blank Pages / Categories:</h4>
                    <div class="control-group">     
                        <div id="create-categories">
                            <div class="row">
                                <div class="input-field col s6">
                                    <input placeholder="Enter comma separated  categories names." 
                                           name="cpc-category_names" id="category_names" type="text" class="validate">
                                    <label for="category_names">Category names</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="control-group">  
                        <div id="create-blank-pages">
                            <div class="row">
                                <div class="input-field col s6">
                                    <input placeholder="Enter comma separated  page names." 
                                           name="cpc-blank_page_names" id="blank_page_names" type="text" class="validate">
                                    <label for="blank_page_names">Page names</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <br />
                <button type="button" class="waves-effect waves-light btn process-all">Process All</button>
                <button type="reset" style="display: none"></button>
            </div>
        </div>
    </form>
</div>