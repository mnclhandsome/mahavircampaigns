<section class="hero-section">
    
    <!-- Car PNG -->
    <div class="car-image">
        <img src="<?php echo base_url();?>public/uploads/file-6.webp" alt="Car">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 hero-content">

                <span class="hero-tag">
                    NOW WITH ADAS
                </span>

                <h1 class="hero-title">
                    Kodiaq
                </h1>

                <p class="hero-subtitle">
                    Luxury, as it should be.
                </p>

                <div class="hero-buttons">

                    <a href="javascript:void(0)"
                    class="btn btn-test-drive"
                    data-toggle="modal"
                    data-target="#testDriveModal">
                        Request a Test Drive
                    </a>

                    <a href="javascript:void(0)"
                    class="btn btn-brochure"
                    data-toggle="modal"
                    data-target="#brochureModal">
                        Download Brochure
                    </a>
                    <h2 class="text-white mt-30">From: ₹36.99L</h2>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="bg-skoda pt_30 pb_30" >
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mt_30">
                <div class="about-content">
                    <div class="headline-left">
                        <h2>Why Skoda Kodiaq</h2>
                    </div>
                    <p>Built on a bolder, longer stance, the all-new Kodiaq redefines what a three-row SUV should feel like. With more room across all three rows, Ergo seats designed to support the longest drives, and a digital cockpit that puts everything within reach, the Kodiaq turns every commute into a sanctuary and every road trip into an escape.</p>
                    <ul>
                        <li>Powered by a 2.0 TSI engine with 4x4 drive and a 7-speed automatic DSG </li>
                        <li>Equipped with a digital cockpit, ambient lighting, and two-phone wireless charging With 9 airbags and a full suite of Advanced Driver Assistance Systems, the Kodiaq isn't just built to impress, it's engineered to protect.</li>
                    </ul>
                    <p> Explore the Kodiaq and discover what it means to drive with purpose.</p>
                </div>
            </div>
            <div class="col-lg-6 mt_30">
                <div class="about-content">
                    <div class="headline-left">
                        <h4>Schedule a Test Drive Today</h4>
                    </div>
                    <div class="form-wrapper">
                        <form id="testDriveForm">

                            <input type="hidden" id="model" name="model" value="Kodiaq">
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
                                    <select name="dealer" class="form-control custom-field">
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
                                    <textarea name="message" class="form-control"></textarea>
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
    </div>
</section>

<section class="bg-area pt_30 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="adas-section">
                    <div class="adas-content">
                        <h2>
                            Now enhanced with ADAS features<br>
                            and more
                        </h2>
                        <p>
                            Meet the kind of luxury, that stays with you. In the way your seat
                            offers a gentle massage when you need it. The way a simple touch
                            opens the roof to a slice of sky. In how the Canton speakers make
                            the world outside fade. In the quiet assurance of being looked after,
                            with lane assist, proximity alert, 9 airbags and more. Because
                            luxury was never meant to be loud. It was always meant to feel right.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-skoda pt_30 pb_30" >
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <!-- Logo slider -->
                 <h2>Get In Touch Instanly</h2>
                 <p>Enter your details and we’ll get back to you shortly. Quick, easy, and hassle-free!</p>
            </div>
            <div class="col-12 mt-30 text-center align-self-center">
                <div class="form-wrapper">
                    <form id="instanly">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="text" name="full_name" class="form-control custom-field" placeholder="Full Name *">
                            </div>
                            <div class="col-md-3">
                                <input type="email" name="email" class="form-control custom-field" placeholder="Email *">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="mobile" class="form-control custom-field" placeholder="Mobile *">
                            </div>
                            <div class="col-md-3">
                                 <button type="submit" id="submitBtnTop" class="btn btn-test-drive">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="portfolio-area pt_30 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <!-- Logo slider -->
                 <h2>Škoda Super Care</h2>
            </div>
            <div class="col-4 col-xs-4 text-center">
                <img src="<?php echo base_url();?>public/uploads/file-30.webp" alt="Škoda Super Care is a comprehensive service package that offers peace of mind with extended warranty, roadside assistance, and regular maintenance for your Škoda vehicle.">
                <h6 class="mt-3">4 years or 100,000 km of standard warranty coverage.</h6>
            </div>
            <div class="col-4 col-xs-4 text-center">
                <img src="<?php echo base_url();?>public/uploads/file-31.webp" alt="Škoda Super Care is a comprehensive service package that offers peace of mind with extended warranty, roadside assistance, and regular maintenance for your Škoda vehicle.">
                <h6 class="mt-3">4 labour-free services in the first two years.</h6>
            </div>
            <div class="col-4 col-xs-4 text-center">
                <img src="<?php echo base_url();?>public/uploads/file-32.webp" alt="Škoda Super Care is a comprehensive service package that offers peace of mind with extended warranty, roadside assistance, and regular maintenance for your Škoda vehicle.">
                <h6 class="mt-3">4 years of 24×7 Pan-India roadside assistance.</h6>
            </div>
        </div>
    </div>
</div>

<div class="portfolio-area pt_30 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Advanced driver-assistance systems</h2>
                <ul class="nav nav-tabs justify-content-center mb-4" id="adasTabs" role="tablist">

                    <li class="nav-item">
                        <a class="nav-link active"
                        id="sideassist-tab"
                        data-toggle="tab"
                        href="#sideassist"
                        role="tab">
                            Side Assist
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        id="frontassist-tab"
                        data-toggle="tab"
                        href="#frontassist"
                        role="tab">
                            Front Assist
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        id="exitwarning-tab"
                        data-toggle="tab"
                        href="#exitwarning"
                        role="tab">
                            Exit Warning
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        id="ledlights-tab"
                        data-toggle="tab"
                        href="#ledlights"
                        role="tab">
                            LED Lights
                        </a>
                    </li>

                </ul>
                <div class="tab-content" id="adasTabContent">

                    <!-- Side Assist -->
                    <div class="tab-pane fade show active" id="sideassist">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <img src="<?php echo base_url();?>public/uploads/file-9.webp" alt="Side Assist monitors your blind spots and approaching vehicles from behind, alerting you through LED indicators on the mirrors so lane changes feel more informed and confident.">
                                <h6 class="mt-4">Side Assist monitors your blind spots and approaching vehicles from behind, alerting you through LED indicators on the mirrors so lane changes feel more informed and confident.</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Front Assist -->
                    <div class="tab-pane fade" id="frontassist">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <img src="<?php echo base_url();?>public/uploads/file-10.webp" alt="Side Assist monitors your blind spots and approaching vehicles from behind, alerting you through LED indicators on the mirrors so lane changes feel more informed and confident.">
                                <h6 class="mt-4">Front Assist constantly monitors the road ahead, warning you of potential collisions with vehicles, pedestrians or cyclists. If needed, it intervenes with automatic braking and steering support to help avoid or reduce impact.</h6>
                            </div>
                        </div>
                    </div>

                    <!-- Exit Warning -->
                    <div class="tab-pane fade" id="exitwarning">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <img src="<?php echo base_url();?>public/uploads/file-11.webp" alt="Side Assist monitors your blind spots and approaching vehicles from behind, alerting you through LED indicators on the mirrors so lane changes feel more informed and confident.">
                                <h6 class="mt-4">Exit Warning alerts you and your passengers of approaching traffic before opening doors, helping prevent collisions in urban environments.</h6>
                            </div>
                        </div>
                    </div>

                    <!-- LED Lights -->
                    <div class="tab-pane fade" id="ledlights">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <img src="<?php echo base_url();?>public/uploads/file-12.webp" alt="Side Assist monitors your blind spots and approaching vehicles from behind, alerting you through LED indicators on the mirrors so lane changes feel more informed and confident.">
                                <h6 class="mt-4">Matrix LED headlights provide enhanced visibility by intelligently adjusting the light beam while also helping reduce glare for others on the road.</h6>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<div class="portfolio-area pt_30 pb_30" style="background: #f3f3f3;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Grandeur In Every Dimension</h2>
            </div>
            <div class="col-md-12 text-center">
                <!-- Slider -->
                <div id="kodiaqSlider1" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="<?php echo base_url();?>public/uploads/file-14.webp" alt="Lounge 2.0 TSI AT">
                            <h6 class="mt-3">Lounge 2.0 TSI AT</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-15.webp" alt="Sportline 2.0 TSI AT">
                            <h6 class="mt-3">Sportline 2.0 TSI AT</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-16.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">Selection L&K 2.0 TSI AT</h6>
                        </div>


                    </div>
                    <a class="carousel-control-prev" href="#kodiaqSlider1" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#kodiaqSlider1" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>    
                </div>
            </div>
        </div>
    </div>
</div>



<div class="portfolio-area pt_30 pb_30" style="background: #f3f3f3;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Engine & Transmission</h2>
            </div>
            <div class="col-md-12 text-center" style="background: #FFF; padding: 30px; border-radius: 10px;box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <img src="<?php echo base_url();?>public/uploads/file-17.webp" alt="Škoda Kodiaq is powered by a 2.0L TSI petrol engine that delivers 190 PS of power and 320 Nm of torque, paired with a 7-speed DSG automatic transmission for a smooth and responsive driving experience.">
                    </div>
                    <div class="col-md-7">
                        <div class="content-wrapper"><div class="row"><div class="col-8 offset-2 col-md-12 offset-md-0"><div class="paragraph-wrapper"><div class="text-paragraph"><h3 data-item-headline="true">2.0 TSI 150 kW Automatic 7-Speed DSG</h3><div data-component="module-headline" class="row" data-testid="component-module-headline"><div class="col-12 "><div class="module-headline"><h4 class="h5" data-module-headline="true">Sportline, Selection L&amp;K, Lounge</h4></div></div></div></div></div></div></div><div class="properties"><div data-component="technology-slide-property"><div class="icon"><div class="icon-wrapper"><span class="sf-transmission"></span></div></div><div class="text"><div class="title">Transmission</div><div class="flex-wrapper "><span class="value"><div data-component="energy-efficiency-component" data-testid="component-energy-efficiency-component" class="">Automatic 7-Speed DSG</div></span></div></div></div><div data-component="technology-slide-property"><div class="icon"><div class="icon-wrapper"><span class="sf-fuel-type"></span></div></div><div class="text"><div class="title">Fuel type</div><div class="flex-wrapper "><span class="value"><div data-component="energy-efficiency-component" data-testid="component-energy-efficiency-component" class="">Petrol</div></span></div></div></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="portfolio-area pt_30 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Explore the Škoda Kodiaq Range</h2>
            </div>
            <div class="col-md-12 text-center">
                <!-- Slider -->
                <div id="kodiaqSlider2" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="<?php echo base_url();?>public/uploads/file-18.webp" alt="Lounge 2.0 TSI AT">
                            <h6 class="mt-3">Crystalline headlights and horizontal light strip in the grille give the all-new Kodiaq a bold, unmistakable presence.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-19.webp" alt="Sportline 2.0 TSI AT">
                            <h6 class="mt-3">A longer, sleeker profile enhanced by a Dark Chrome finished D pillar gives the Kodiaq a distinct, refined edge.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-20.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">The unmistakable C-shaped LED rear lights with animated indicators are connected by a full-width decorative strip.</h6>
                        </div>

                         <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-21.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">The 7 seater is designed to accommodate without compromise, it offers generous space across three luxurious rows.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-22.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">With flexible split-folding rows, the Kodiaq offers a spacious boot that adapts to your lifestyle and every journey.</h6>
                        </div>


                    </div>
                    <a class="carousel-control-prev" href="#kodiaqSlider2" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#kodiaqSlider2" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>    
                </div>
            </div>
        </div>
    </div>
</div>

<div class="booking-area pt_60 pb_30" id="downloadBroucher">
    <div class="bg-booking"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="booking-gallery">
                    <div class="headline hl-white hl-left">
                        <h2>BOOKING FORM</h2>
                    </div>
                    <div class="booking-form pt_30">

                        <div class="form-wrapper">
                            <form id="testDriveFormFaq">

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
                                        <select name="dealer" class="form-control custom-field">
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
                                        <textarea name="message" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-md-12">
                                        <div class="mt-4">
                                            <label class="text-white">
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
                        <div id="responseMsg"></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="faq-area faq-home mt_30">
                    <div class="headline hl-white hl-left">
                        <h2>FREEQUENTLY ASKED QUESTIONS</h2>
                    </div>
                    <div class="faq-group pt-30">
                        <div id="accordion">
                                                            <div class="faq-item card">
                                    <div class="faq-header" id="heading1">
                                        <button class="faq-button collapsed" data-toggle="collapse" data-target="#collapse1" aria-expanded="false" aria-controls="collapse1"><i class="fa fa-caret-right"></i>1. Is the Škoda Kodiaq good for long drives and highways?</button>
                                    </div>

                                    <div id="collapse1" class="collapse" aria-labelledby="heading1" data-parent="#accordion" style="">
                                        <div class="faq-body">
                                            <p>Absolutely! The Kodiaq is known for its solid build, stability, and ride comfort, making it an excellent choice for long-distance travel and highway cruising.</p>                                        </div>
                                    </div>
                                </div>
                                                                <div class="faq-item card">
                                    <div class="faq-header" id="heading2">
                                        <button class="faq-button collapsed" data-toggle="collapse" data-target="#collapse2" aria-expanded="true" aria-controls="collapse2"><i class="fa fa-caret-right"></i>2. What are the safety features available in the Škoda Kodiaq?</button>
                                    </div>

                                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordion">
                                        <div class="faq-body">
                                            <p>The Kodiaq is equipped with top-tier safety features like 6 airbags, ESC, Hill Hold Control, TPMS, ABS with EBD, and ISOFIX child seat mounts, depending on the variant.</p>                                        </div>
                                    </div>
                                </div>
                                                                <div class="faq-item card">
                                    <div class="faq-header" id="heading3">
                                        <button class="faq-button collapsed" data-toggle="collapse" data-target="#collapse3" aria-expanded="true" aria-controls="collapse3"><i class="fa fa-caret-right"></i>3. Are EMI options or low down payment plans available for the Škoda Kodiaq?</button>
                                    </div>

                                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordion">
                                        <div class="faq-body">
                                            <p>Absolutely! Mahavir Škoda offers flexible finance schemes, including low EMI and minimal down payment options, to make ownership easier.</p>                                        </div>
                                    </div>
                                </div>
                                                                <div class="faq-item card">
                                    <div class="faq-header" id="heading4">
                                        <button class="faq-button collapsed" data-toggle="collapse" data-target="#collapse4" aria-expanded="true" aria-controls="collapse4"><i class="fa fa-caret-right"></i>4. Can I schedule a home test drive for the Kodiaq through Mahavir Škoda?</button>
                                    </div>

                                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordion">
                                        <div class="faq-body">
                                            <p>Yes, selected Mahavir Škoda locations offer home test drive services. You can request it through the online form or by calling the dealership directly.</p>                                        </div>
                                    </div>
                                </div>

                                <div class="faq-item card">
                                    <div class="faq-header" id="heading4">
                                        <button class="faq-button collapsed" data-toggle="collapse" data-target="#collapse4" aria-expanded="true" aria-controls="collapse4"><i class="fa fa-caret-right"></i> Does the Kodiaq come with both manual and automatic transmissions?</button>
                                    </div>

                                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordion">
                                        <div class="faq-body">
                                            <p>Yes, the Kodiaq offers both manual and automatic transmission options, depending on the engine variant you choose.</div>
                                    </div>
                                </div>
                                                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <div class="portfolio-area pt_30 pb_30" style="background: #f3f3f3;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2>Driven by Safety</h2>
            </div>
            <div class="col-md-12 text-center">
                <div id="kodiaqSlider3" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="<?php echo base_url();?>public/uploads/file-23.webp" alt="Lounge 2.0 TSI AT">
                            <h6 class="mt-3">Engineered for confidence, the all-new Kodiaq combines advanced safety systems designed to support you on every drive.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-24.webp" alt="Sportline 2.0 TSI AT">
                            <h6 class="mt-3">Up to 9 airbags offer comprehensive protection for all occupants, giving you and your loved ones peace of mind.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-25.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">In the Kodiaq, ESC, ABS and Multi-Collision Brake help maintain stability and control in challenging conditions.</h6>
                        </div>

                         <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-26.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">The Kodiaq’s Driver Attention Alert monitors steering behaviour and suggests a break if signs of fatigue are detected.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-27.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">Intelligent Park Assist identifies suitable spaces and steers the Kodiaq into them automatically.</h6>
                        </div>

                        <div class="carousel-item">
                            <img src="<?php echo base_url();?>public/uploads/file-28.webp" alt="Selection L&K 2.0 TSI AT">
                            <h6 class="mt-3">Hill Descent Control in the Kodiaq maintains a steady speed on steep slopes, keeping every drive controlled and smooth.</h6>
                        </div>


                    </div>
                    <a class="carousel-control-prev" href="#kodiaqSlider3" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#kodiaqSlider3" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>    
                </div>
            </div>
        </div>
    </div>
</div> -->
<input type="hidden" id="pdf_url" value="<?php echo $pdf_url;?>">


<style>
    .text-white{
        color:#FFF;
    }
    .bg-skoda{
        background-color: transparent;
        background-image: linear-gradient(180deg, #61CE703D 0%, #0E3A2F61 100%);
    }
     /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        background: url('<?php echo base_url(); ?>public/uploads/<?php echo $page_dynamic_detail['banner']; ?>') center center no-repeat;
        background-size: cover;
    }

    /* Dark overlay */
    .hero-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.25);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: #fff;
    }

    .hero-tag {
        display: inline-block;
        background: rgba(0,0,0,0.75);
        padding: 8px 15px;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #FFF;
    }

    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 30px;
        color: #e9e9e9;
    }

    .btn-test-drive {
        background: rgb(120, 250, 174);
        color: #000;
        font-weight: 600;
        border-radius: 30px;
        padding: 14px 30px;
        border: none;
    }

    .btn-brochure {
        border: 2px solid #fff;
        color: #fff;
        border-radius: 30px;
        padding: 12px 30px;
        margin-left: 15px;
    }

    .btn-brochure:hover {
        background: #fff;
        color: #000;
    }

    /* Car Image */
    .car-image {
        position: absolute;
        right: 0%;
        width: 65%;
        max-width: 1150px;
        z-index: 2;
    }

    .car-image img {
        width: 100%;
        height: auto;
    }

    .adas-section {
        position: relative;
        min-height: 550px;
        background: url('<?php echo base_url();?>public/uploads/file-8.webp') center center no-repeat;
        background-size: cover;
        overflow: hidden;
    }

    /* Dark gradient from bottom */
    .adas-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to top,
            rgba(38, 38, 38, 0.98) 0%,
            rgba(38, 38, 38, 0.95) 35%,
            rgba(38, 38, 38, 0.50) 55%,
            rgba(38, 38, 38, 0) 75%
        );
    }

    .adas-content {
        position: absolute;
        bottom: 80px;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 900px;
        text-align: center;
        z-index: 2;
        color: #fff;
        padding: 0 20px;
    }

    .adas-content h2 {
        font-size: 30px;
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 35px;
        color: #fff;
    }

    .adas-content p {
        font-size: 16px;
        line-height: 1.7;
        color: rgba(255,255,255,0.9);
        max-width: 900px;
        margin: 0 auto;
    }

    .nav-tabs {
        border-bottom: 0;
    }

    .nav-tabs .nav-link {
        border: 0;
        color: #666;
        font-weight: 600;
        padding: 12px 25px;
        transition: all .3s;
    }

    .nav-tabs .nav-link:hover {
        color: #000;
    }

    .nav-tabs .nav-link.active {
        color: #000;
        background: transparent;
        border-bottom: 3px solid #7CF0B4;
    }

    .tab-content {
        margin-top: 40px;
    }

    .tab-pane img {
        border-radius: 10px;
    }

    /* Tablet */
    @media (max-width: 991px) {
        .hero-title {
            font-size: 3rem;
        }

        .car-image {
            width: 65%;
            right: -5%;
        }

        .adas-section {
            min-height: 550px;
        }

        .adas-content {
            bottom: 50px;
        }

        .adas-content h2 {
            font-size: 36px;
        }

        .adas-content p {
            font-size: 18px;
            line-height: 1.6;
        }

    }

    /* Mobile */
    @media (max-width: 767px) {

        .hero-section {
            background: url('<?php echo base_url();?>public/uploads/file-7.webp') center center no-repeat;
            background-size: cover;
            min-height: 700px;
            text-align: center;
            align-items: flex-end;
            padding-bottom: 10px;
        }

        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .car-image {
            width: 95%;
            right: 50%;
            transform: translateX(50%);
            top: 160px;
            bottom: auto;
        }

        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-brochure {
            margin-left: 0;
        }

        .adas-section {
            min-height: 500px;
        }

        .adas-content {
            bottom: 30px;
        }

        .adas-content h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .adas-content p {
            font-size: 15px;
            line-height: 1.5;
        }
    }
</style>