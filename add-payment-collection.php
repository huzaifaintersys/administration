<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./payment-confirmation.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Payment Collection</h2>
                        <p>Add Payment Collection</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Payment Collection
                    </h2>

                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="Company 1">Company 1</option>
                                    <option value="Company 2">Company 2</option>
                                    <option value="Company 3">Company 3</option>
                                    <option value="Company 4">Company 4</option>
                                </select>
                                <label>Company</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Entity</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" multiple required="">
                                    <option value="">Please Enter 3 or more characters</option>
                                    <option value="Agency 1">Agency 1</option>
                                    <option value="Agency 2">Agency 2</option>
                                    <option value="Agency 3">Agency 3</option>
                                    <option value="Agency 4">Agency 4</option>
                                </select>
                                <label>Agency Name*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select agency name first</option>
                                    <option value="Agency 1">Agency 1</option>
                                    <option value="Agency 2">Agency 2</option>
                                    <option value="Agency 3">Agency 3</option>
                                    <option value="Agency 4">Agency 4</option>
                                </select>
                                <label>Agency Code*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Allocation Date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Allocation ID</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <input type="text" name="name" placeholder="From">
                                <label>Allocation Amount</label>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <input type="text" name="name" placeholder="To">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Payment Mode</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Refernce Number</label>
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