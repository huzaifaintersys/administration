<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./wallet-adjustment.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Wallet Adjustment</h2>
                        <p>Add Wallet Adjustment</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Wallet Adjustment
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" >
                                    <option value="">Please Enter 3 or more characters</option>
                                    <option value="Agency 1">Agency 1</option>
                                    <option value="Agency 2">Agency 2</option>
                                    <option value="Agency 3">Agency 3</option>
                                    <option value="Agency 4">Agency 4</option>
                                </select>
                                <label>Agency Name*</label>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Account Code</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="account-code-content-wrapper">
                                <div>
                                    <b>Agency Name</b>
                                    <span>Zeeshan test</span>
                                </div>
                                <div>
                                    <b>Agency Code</b>
                                    <span>A00000001307</span>
                                </div>
                                <div>
                                    <b>Company</b>
                                    <span>Pakistan Demo TravelCompany</span>
                                </div>
                                <div>
                                    <b>Entity</b>
                                    <span>Pakistan Demo TravelBranch 1</span>
                                </div>
                                <div>
                                    <b>Currency</b>
                                    <span>PKR</span>
                                </div>
                                <div>
                                    <b>Wallet Balance</b>
                                    <span>PKR 499877</span>
                                </div>
                                <div>
                                    <b>Outstanding Dues</b>
                                    <span>PKR 0</span>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-input-wrap active">
                                <input type="text">
                                <label>Reference No.*</label>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Adjustment Type*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Transaction Amount*</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-input-wrap ">
                                <textarea name=""></textarea>
                                <label>Notes</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-flight-bokking-footer justify-content-end">
                                <button class="an-primary-btn orange" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>