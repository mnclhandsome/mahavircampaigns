    <?php
    $CI =& get_instance();
    $CI->load->model('Model_common');
    $footer_setting = $CI->Model_common->all_footer_setting();
    $footer_setting_lang_independent = $CI->Model_common->all_footer_setting_lang_independent();
    $all_setting = $CI->Model_common->all_setting();
    ?>
    <!--Call Start-->
    <!-- <div class="call-us" style="background-image: url(<?php echo base_url(); ?>public/uploads/<?php echo $footer_setting_lang_independent['cta_background']; ?>)">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-8 col-12">
                    <div class="call-text">
                        <h3><?php echo $footer_setting['cta_text']; ?></h3>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-12">
                    <div class="button">
                        <a href="<?php echo $footer_setting['cta_button_url']; ?>"><?php echo $footer_setting['cta_button_text']; ?> <i class="fa fa-chevron-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!--Call End-->

    <!--Footer-Area Start-->
    <div class="footer-bottom pt_50 pb_50">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - BOWENPALLY</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - JUBILEE HILLS</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - SANATH NAGAR</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - SECUNDERABAD</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - SOMAJIGUDA</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">HYDERABAD - WARANGAL</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - BHIMAVARAM</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - GUNTUR</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - NELLORE</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - RAJAHMENDRAVARAM</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - SRIKAKULAM</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - VISAKHAPATNAM</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - KAKINADA</h6>
                </div>
                <div class="col-12 col-md-3 col-sm-6 col-xs-6 location-card mb-5">
                    <h5>MAHAVIR ŠKODA</h5>
                    <h6 class="text-white">ANDHRA PRADESH - VIJAYAWADA</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="footer-menu">
                        <ul>
                            <li><a href="<?php echo base_url(); ?>"><?php echo HOME; ?></a></li>
                            <li><a href="<?php echo base_url(); ?>terms-and-conditions"><?php echo TERMS_AND_CONDITIONS; ?></a></li>
                            <li><a href="<?php echo base_url(); ?>privacy-policy"><?php echo PRIVACY_POLICY; ?></a></li>
                            <li><a href="#" class="mahavir-cookie-settings-link">Cookie settings</a></li>
                        </ul>
                    </div>
                    <div class="copy-text">
                        <p>
                            <?php echo $footer_setting['footer_copyright']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Footer-Area End-->

    <!--Scroll-Top-->
    <div class="scroll-top">
        <i class="fa fa-angle-up"></i>
    </div>
    <!--Scroll-Top-->

    <div class="modal fade" id="testDriveModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">

                <div class="modal-header border-0">
                    <h4 class="modal-title">Request a Test Drive</h4>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <form id="testDriveFormFaqPopUp">

                        <input type="hidden" name="model" value="">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <input type="text" name="full_name" class="form-control custom-field mt-4" placeholder="Full Name *">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control custom-field" placeholder="Email *">
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="mobile" class="form-control custom-field" placeholder="Mobile *">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <input type="text" name="city" class="form-control custom-field" placeholder="City *">
                            </div>
                            <div class="col-md-6">
                                <select name="city" class="form-control custom-field">
                                    <option value="- Select a Dealer -">- Select a Dealer -</option>
                                    <option value="Hyderabad-Bowenpally">Hyderabad-Bowenpally</option>
                                    <option value="Hyderabad-Jubilee Hills">Hyderabad-Jubilee Hills</option>
                                    <option value="Hyderabad-Sanath Nagar">Hyderabad-Sanath Nagar</option>
                                    <option value="Hyderabad-Secunderabad">Hyderabad-Secunderabad</option>
                                    <option value="Hyderabad-Somajiguda">Hyderabad-Somajiguda</option>
                                    <option value="Hyderabad-Warangal">Hyderabad-Warangal</option>
                                    <option value="Andhra Pradesh-Bhimavaram">Andhra Pradesh-Bhimavaram</option>
                                    <option value="Andhra Pradesh-Guntur">Andhra Pradesh-Guntur</option>
                                    <option value="Andhra Pradesh-Nellore">Andhra Pradesh-Nellore</option>
                                    <option value="Andhra Pradesh-Rajamahendravaram">Andhra Pradesh-Rajamahendravaram</option>
                                    <option value="Andhra Pradesh-Srikakulam">Andhra Pradesh-Srikakulam</option>
                                    <option value="Andhra Pradesh-Vishakapatnam">Andhra Pradesh-Vishakapatnam</option>
                                    <option value="Andhra Pradesh-Kakinada">Andhra Pradesh-Kakinada</option>
                                    <option value="Andhra Pradesh-Vijayawada">Andhra Pradesh-Vijayawada</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12 col-md-12">
                                <textarea name="message" class="form-control custom-field"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="mt-4">
                                    <label>
                                        <input type="checkbox" name="terms" value="1">
                                        I agree to Privacy Policy
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <button type="submit" id="submitBtnTopTest" class="btn btn-test-drive">
                                    Submit
                                </button>
                            </div>
                        </div>

                    </form>

                    <div id="responseMsg"></div>

                </div>

            </div>

        </div>
    </div>

    <div class="modal fade" id="brochureModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">

            <div class="modal-content">

                <div class="modal-header border-0">
                    <h4 class="modal-title">Download Brochure</h4>

                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Same form or separate brochure form -->
                    <form id="testDriveFormPopUp">

                        <input type="hidden" name="model" value="Kodiaq">
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <input type="text" name="full_name" class="form-control custom-field mt-4" placeholder="Full Name *">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control custom-field" placeholder="Email *">
                            </div>

                            <div class="col-md-6">
                                <input type="text" name="mobile" class="form-control custom-field" placeholder="Mobile *">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <input type="text" name="city" class="form-control custom-field" placeholder="City *">
                            </div>
                            <div class="col-md-6">
                                <select name="city" class="form-control custom-field">
                                    <option value="- Select a Dealer -">- Select a Dealer -</option>
                                    <option value="Hyderabad-Bowenpally">Hyderabad-Bowenpally</option>
                                    <option value="Hyderabad-Jubilee Hills">Hyderabad-Jubilee Hills</option>
                                    <option value="Hyderabad-Sanath Nagar">Hyderabad-Sanath Nagar</option>
                                    <option value="Hyderabad-Secunderabad">Hyderabad-Secunderabad</option>
                                    <option value="Hyderabad-Somajiguda">Hyderabad-Somajiguda</option>
                                    <option value="Hyderabad-Warangal">Hyderabad-Warangal</option>
                                    <option value="Andhra Pradesh-Bhimavaram">Andhra Pradesh-Bhimavaram</option>
                                    <option value="Andhra Pradesh-Guntur">Andhra Pradesh-Guntur</option>
                                    <option value="Andhra Pradesh-Nellore">Andhra Pradesh-Nellore</option>
                                    <option value="Andhra Pradesh-Rajamahendravaram">Andhra Pradesh-Rajamahendravaram</option>
                                    <option value="Andhra Pradesh-Srikakulam">Andhra Pradesh-Srikakulam</option>
                                    <option value="Andhra Pradesh-Vishakapatnam">Andhra Pradesh-Vishakapatnam</option>
                                    <option value="Andhra Pradesh-Kakinada">Andhra Pradesh-Kakinada</option>
                                    <option value="Andhra Pradesh-Vijayawada">Andhra Pradesh-Vijayawada</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12 col-md-12">
                                <textarea name="message" class="form-control custom-field"></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <div class="mt-4">
                                    <label>
                                        <input type="checkbox" name="terms" value="1">
                                        I agree to Privacy Policy
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 col-md-12">
                                <button type="submit" id="submitBtnTop" class="btn btn-test-drive">
                                    Submit
                                </button>
                            </div>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
    <script src="<?php echo base_url(); ?>public/js/custom.js"></script>
    <script src="<?php echo base_url(); ?>public/js/utm-source.js"></script>
    
    <?php if($_SESSION['sess_layout_direction'] == 'Left'): ?>
    <script src="<?php echo base_url(); ?>public/js/ltr.js"></script>
    <?php endif; ?>

    <?php if($_SESSION['sess_layout_direction'] == 'Right'): ?>
    <script src="<?php echo base_url(); ?>public/js/rtl.js"></script>
    <?php endif; ?>
    
    <script>
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": true,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "3000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
    </script>
    <?php
        if($this->session->flashdata('success')):
            echo '
            <script>
            toastr.success(\''.$this->session->flashdata('success').'\');
            </script>
            ';
        endif;
        if($this->session->flashdata('error')):
            echo '
            <script>
            toastr.error(\''.$this->session->flashdata('error').'\');
            </script>
            ';
        endif;
    ?>

    <?php
    if($all_setting['tawk_live_chat_status'] == 'On'):
        echo $all_setting['tawk_live_chat_code'];
    endif;
    ?>
    <script>
        $(document).ready(function(){

            $(document).on('submit', '#testDriveForm,#testDriveFormFaq,#testDriveFormFaqPopUp,#testDriveFormPopUp',function(e){

                e.preventDefault();

                let form = $(this);
                let full_name = form.find('[name="full_name"]').val();
                let city = form.find('[name="city"]').val();
                let dealer = form.find('[name="dealer"]').val();
                let email = form.find('[name="email"]').val();
                let mobile = form.find('[name="mobile"]').val();
                let model = $('#model').val();

                if(full_name == ''){
                    alert('Please enter full name');
                    return false;
                }

                if(city == ''){
                    alert('Please select city');
                    return false;
                }

                if(email == ''){
                    alert('Please enter email');
                    return false;
                }

                if(dealer == ''){
                    alert('Please Select the Dealer');
                    return false;
                }

                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if(!emailRegex.test(email)){
                    alert('Please enter valid email');
                    return false;
                }

                if(mobile == ''){
                    alert('Please enter mobile number');
                    return false;
                }

                if(!/^[0-9]{10}$/.test(mobile)){
                    alert('Please enter valid mobile number');
                    return false;
                }

                if(!form.find('[name="terms"]').is(':checked')){
                    alert('Please accept privacy policy');
                    return false;
                }

                $('#submitBtn')
                    .prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm"></span> Submitting...');
            
                $.ajax({
                    url : '<?php echo base_url("contact/save_test_drive"); ?>',
                    type : 'POST',
                    data : $(this).serialize() + '&model=' + encodeURIComponent(model) + '&utm_source=' + encodeURIComponent(window.mahavirUtmSource || ''),
                    dataType : 'json',

                    success : function(res){

                        if(res.status == 'success'){

                            var pdfUrl = $("#pdf_url").val();
                            if(model == 'Kodiaq'){
                                window.location.href = '<?php echo base_url()?>/page/kodiaq-thank-you';
                            }else if(model == 'Kushaq'){
                                window.location.href = '<?php echo base_url()?>/page/Kushaq-thank-you';
                            }else if(model == 'Kylaq'){
                                window.location.href = '<?php echo base_url()?>/page/kylaq-thank-you';
                            }else if(model == 'Slavia'){
                                window.location.href = '<?php echo base_url()?>/page/slavia-thank-you';
                            }
                        }else{

                            $('#responseMsg').html(
                                '<div class="alert alert-danger">'+res.message+'</div>'
                            );
                        }
                    },

                    error : function(){
                        $('#responseMsg').html(
                            '<div class="alert alert-danger">Something went wrong. Please try again.</div>'
                        );
                    },

                    complete : function(){

                        $('#submitBtn')
                            .prop('disabled', false)
                            .html('Submit');
                    }
                });
            });


            $('#instanly').submit(function(e){
                e.preventDefault();

                let full_name  = $('#instanly [name="full_name"]').val();
                let email      = $('#instanly [name="email"]').val();
                let mobile     = $('#instanly [name="mobile"]').val();


                if(full_name == ''){
                    alert('Please enter full name');
                    return false;
                }

                if(email == ''){
                    alert('Please enter email');
                    return false;
                }


                let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if(!emailRegex.test(email)){
                    alert('Please enter valid email');
                    return false;
                }

                if(mobile == ''){
                    alert('Please enter mobile number');
                    return false;
                }

                if(!/^[0-9]{10}$/.test(mobile)){
                    alert('Please enter valid mobile number');
                    return false;
                }

                $('#submitBtnTop')
                    .prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm"></span> Submitting...');

                $.ajax({
                    url : '<?php echo base_url("contact/save_instant_call_req"); ?>',
                    type : 'POST',
                    data : $(this).serialize() + '&utm_source=' + encodeURIComponent(window.mahavirUtmSource || ''),
                    dataType : 'json',

                    success : function(res){

                        if(res.status == 'success'){

                            var pdfUrl = $("#pdf_url").val();

                            window.location.href = '<?php echo base_url()?>thank-you';
                        }else{

                            $('#responseMsg').html(
                                '<div class="alert alert-danger">'+res.message+'</div>'
                            );
                        }
                    },

                    error : function(){
                        $('#responseMsg').html(
                            '<div class="alert alert-danger">Something went wrong. Please try again.</div>'
                        );
                    },

                    complete : function(){

                        $('#submitBtn')
                            .prop('disabled', false)
                            .html('Submit');
                    }
                });
            
            });

        });
    </script>
    <style>
        .location-card h5{
            margin: 0 0 5px 0;
            color: #7edb69;
            font-size: 18px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
    <?php $this->load->view('view_cookie_consent'); ?>
</body>
</html>