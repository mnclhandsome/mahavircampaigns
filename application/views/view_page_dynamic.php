<!--Banner Start-->
<div class="banner-slider" style="background-image: url(<?php echo base_url(); ?>public/uploads/<?php echo $page_dynamic_detail['banner']; ?>)">
    <div class="bg"></div>
    <div class="bannder-table">
        <div class="banner-text">
            <h1><?php echo $page_dynamic_detail['name']; ?></h1>
        </div>
    </div>
</div>
<!--Banner End-->

<!--About Start-->
<div class="about-page pt_60 pb_30">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php echo $page_dynamic_detail['content']; ?>
            </div>
        </div>
    </div>
</div>
<!--About End-->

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