<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./payment-gateway-setting.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Payment Gateway Details</h2>
                        <p>Add Payment Gateway</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Payment Gateway Details
                    </h2>

                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="an-input-wrap">
                                <input type="text">
                                <label>Payment Gateway (Details Name)</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap">
                                <input type="text">
                                <label>AR Code</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select payment source</option>
                                </select>
                                <label>Payment Source</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select Product</option>
                                </select>
                                <label>Product</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select Currency</option>
                                </select>
                                <label>Currency</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Is Sandbox</label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Payment Gateway Fee Details
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-12 mb-3">
                            <h3>HBL Pay</h3>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>Transaction Url</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>Encrypted Public Key</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>Encrypted Private Key</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>Merchant Identifier</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>API User Name</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>API User Password</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="password">
                                <label>Customer Redirect Url</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <small>
                                Note: Auth and Change is not support on ValU from of payment. ValU transactiobs will be captured directly as sale transactions
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Payment Gateway Fee Details
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2 selectcoditional" required="">
                                    <option value="">Select</option>
                                    <option value="pg level fee">PG Level Fee</option>
                                </select>
                                <label>Fee Type</label>
                            </div>
                        </div>
                        <div class="col-lg-8 "></div>
                        <div class="col-lg-4 col-md-6 coditionalyShow" data-Select="pg level fee">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2 " required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Fee Type</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 coditionalyShow" data-Select="pg level fee">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Fee Value</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 coditionalyShow" data-Select="pg level fee">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2 " required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Applicable On</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Add Exception</label>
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
<script>
     $(document).on("change", ".selectcoditional", function() {
        const value = $(this).val();

        // find the parent row/col (adjust selector to your grid container)
        const $row = $(this).closest(".row");

        // remove active from all coditionalyShow inside this row
        $row.find(".coditionalyShow").removeClass("active");

        // add active only to the matching one
        $row.find('.coditionalyShow[data-Select="' + value + '"]').addClass("active");
    });

    // run once on page load (so preselected option works)
    $(".selectcoditional").each(function() {
        $(this).trigger("change");
    });
</script>