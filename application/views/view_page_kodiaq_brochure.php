<section class="hero-section">

    <div class="container">
        <div class="row">
            <div class="col-lg-5 hero-content">

                <span class="hero-tag">
                    Download Brochure
                </span>

                <h1 class="hero-title">
                    Škoda <?php echo $heading; ?>
                </h1>

            </div>
        </div>
    </div>
</section>

<section class="bg-grey pt_30 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>Download the Brochure</h2>
                <p class="my-4"><?php echo $description; ?></p>
            </div>
        </div>
    </div>
</section>
<input type="hidden" id="pdf_url" value="<?php echo $pdf_url;?>">

<section class="enquiry-section py-5">
    <div class="container">

        <div class="form-wrapper">

            <form id="testDriveForm">

                <select name="model" class="form-control custom-field">
                    <option value="">Model *</option>
                    <option value="Kodiaq">Kodiaq</option>
                    <option value="Slavia">Slavia</option>
                </select>

                <input type="text" name="full_name" class="form-control custom-field mt-4" placeholder="Full Name *">

                <select name="city" class="form-control custom-field mt-4">
                    <option value="">City *</option>
                    <option value="Hyderabad">Hyderabad</option>
                    <option value="Bangalore">Bangalore</option>
                </select>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control custom-field" placeholder="Email *">
                    </div>

                    <div class="col-md-6">
                        <input type="text" name="mobile" class="form-control custom-field" placeholder="Mobile *">
                    </div>
                </div>

                <div class="mt-4">
                    <label>
                        <input type="checkbox" name="terms" value="1">
                        I agree to Privacy Policy
                    </label>
                </div>

                <button type="submit" class="btn submit-btn mt-4">
                    Submit
                </button>

            </form>

            <div id="responseMsg"></div>

        </div>

    </div>
</section>


<style>
     /* Hero Section */
    .hero-section {
        position: relative;
        min-height: 100vh;
        overflow: hidden;
        display: flex;
        align-items: center;
        background: url('<?php echo base_url(); ?>public/uploads/<?php echo $bg; ?>') center center no-repeat;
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

    .enquiry-section {
        background: #f5f5f5;
    }

    .form-wrapper {
        max-width: 720px;
        margin: auto;
    }

    .custom-field {
        background: #ececec;
        border: 0;
        border-bottom: 1px solid #8a8a8a;
        border-radius: 0;
        height: 58px;
        font-size: 18px;
        color: #555;
        box-shadow: none !important;
    }

    .custom-field:focus {
        background: #ececec;
        border-bottom: 2px solid #000;
    }

    .custom-field::placeholder {
        color: #555;
    }

    .mandatory-text {
        font-size: 42px;
        font-weight: 700;
        color: #000;
        line-height: 1.2;
    }

    .privacy-check {
        margin-top: 40px;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 12px;
        cursor: pointer;
        margin-bottom: 0;
    }

    .checkbox-container input {
        width: 20px;
        height: 20px;
    }

    .privacy-text {
        font-size: 14px;
        color: #222;
    }

    .privacy-text a {
        color: #2c5d50;
        font-weight: 600;
        text-decoration: underline;
    }

    .submit-btn {
        background: #72efb0;
        color: #000;
        border-radius: 50px;
        min-width: 320px;
        height: 52px;
        font-size: 24px;
        font-weight: 700;
        border: 0;
    }

    .submit-btn:hover {
        background: #5fe19f;
        color: #000;
    }

    .custom-field option {
        background: #fff;
    }
    /* Mobile */
    @media (max-width: 767px) {

        .hero-section {
            background: url('<?php echo base_url(); ?>public/uploads/<?php echo $mobile_bg; ?>') center center no-repeat;
            background-size: cover;
            min-height: 600px;
            text-align: center;
            align-items: flex-end;
            padding-bottom: 10px;
        }

    }
</style>