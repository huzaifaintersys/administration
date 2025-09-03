<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./analytic-configuration.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Analytics Configuration</h2>
                        <p>Add Analytics Configuration</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Analytics Configuration
                    </h2>

                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6 ">
                            <div class="an-input-wrap">
                                <input type="text" >
                                <label>Rule Name</label>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-12 ">
                            <div class="an-input-wrap select2-wrapper">
                               <textarea name="" id=""></textarea>
                                <label>Rule Description</label>
                            </div>
                        </div>
                      
                    </div>

                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Analytics Code
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Google Analytics 4 Id</label>
                                <small><b>Note:</b> Track the visitors to your site and generate reports that will help you with your marketing campaigns</small>
                            </div>
                        </div>
                         <div class="col-lg-6">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Enable Custom Events</label>
                            </div>
                         </div>
                        <div class="col-lg-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Google Tag Manager (Head)</label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Google Tag Manager (Body)</label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Microsoft Clarity</label>
                            </div>
                        </div>
                         <div class="col-lg-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Facebook Pixel Id</label>
                                <small><b>Note: </b>Create ad campaign to find new traveller that are most likely to purchase from your site</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Customer Mapping 
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" multiple required="">
                                    <option value="">Please enter 3 or more characters</option>
                                </select>
                                <label>Affiliate</label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="an-flight-bokking-footer justify-content-end mt-3">
                <button class="an-primary-btn orange" type="submit">Save</button>
            </div>
        </form>
    </div>

</div>
<?php include('includes/footer.php') ?>