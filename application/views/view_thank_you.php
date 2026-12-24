<div class="container my-5">
    <?php 
        if($model == "Kodiaq"){
            $banner = 'public/uploads/file-109.jpeg';
        }else if($model == "Kylaq"){
            $banner = 'public/uploads/file-108.jpeg';
        }else if($model == "Kushaq"){
            $banner = 'public/uploads/file-110.jpeg';
        }else if($model == "Slavia"){
            $banner = 'public/uploads/file-105.jpeg';
        }
    ?>
    <img src="<?php echo base_url();?>/<?php echo $banner;?>">
</div>
<div class="thank-you-section">    
    <div class="container">
        <div class="thank-you-box">
<!-- 
            <div class="success-icon">
                ✓
            </div> -->

            <h1>Thank You!</h1>

            <p>
                Your request has been submitted successfully.
                Our team will contact you shortly.
            </p>

            <?php if(!empty($pdf)): ?>
                <a href="<?php echo $pdf; ?>"
                   class="btn-download"
                   download>
                    Download Brochure
                </a>
            <?php endif; ?>

            <a href="<?php echo base_url(); ?>"
               class="btn-home">
                Back to Home
            </a>

        </div>
    </div>
</div>

<style>
    .thank-you-section {
        background: #f5f5f5;
        min-height: 80vh;
        display: flex;
        align-items: center;
        padding: 80px 0;
    }

    .thank-you-box {
        max-width: 700px;
        margin: auto;
        background: #fff;
        padding: 60px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }

    .success-icon {
        width: 90px;
        height: 90px;
        line-height: 90px;
        margin: 0 auto 25px;
        border-radius: 50%;
        background: #78FAAE;
        font-size: 40px;
        font-weight: bold;
        color: #000;
    }

    .thank-you-box h1 {
        font-size: 42px;
        margin-bottom: 20px;
    }

    .thank-you-box p {
        font-size: 18px;
        color: #666;
        margin-bottom: 35px;
    }

    .btn-download,
    .btn-home {
        display: inline-block;
        padding: 14px 35px;
        border-radius: 50px;
        text-decoration: none;
        margin: 10px;
        font-weight: 600;
    }

    .btn-download {
        background: #78FAAE;
        color: #000;
    }

    .btn-home {
        background: #000;
        color: #fff;
    }

    .btn-download:hover,
    .btn-home:hover {
        text-decoration: none;
    }

    @media(max-width:767px){

        .thank-you-box {
            padding: 35px 20px;
        }

        .thank-you-box h1 {
            font-size: 30px;
        }

        .btn-download,
        .btn-home {
            display: block;
            width: 100%;
        }
    }
</style>