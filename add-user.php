<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./user-managment.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to User Management</h2>
                    </div>
                </a>
            </div>

        </div>
        <form>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Agency Staff
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Please enter 3 or more characters</option>
                                </select>
                                <label>Select Agency*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Operation person name</label>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Company</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Entity</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="+1">+1</option>
                                            <option value="+44">+44</option>
                                            <option value="+91">+91</option>
                                            <option value="+61">+61</option>
                                            <option value="+81">+81</option>
                                            <option value="+49">+49</option>
                                        </select>
                                        <label>Code*</label>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Phone number</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Staff name*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="country" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="US">United States</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="IN">India</option>
                                    <option value="CA">Canada</option>
                                    <option value="AU">Australia</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="JP">Japan</option>
                                    <option value="CN">China</option>

                                </select>
                                <label>Country*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="country" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="US">United States</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="IN">India</option>
                                    <option value="CA">Canada</option>
                                    <option value="AU">Australia</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="JP">Japan</option>
                                    <option value="CN">China</option>

                                </select>
                                <label>City</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="country" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="US">United States</option>
                                    <option value="GB">United Kingdom</option>
                                    <option value="IN">India</option>
                                    <option value="CA">Canada</option>
                                    <option value="AU">Australia</option>
                                    <option value="DE">Germany</option>
                                    <option value="FR">France</option>
                                    <option value="JP">Japan</option>
                                    <option value="CN">China</option>

                                </select>
                                <label>Time Zone*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Email ID</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Designation</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="country" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Agent">Agent</option>
                                </select>
                                <label>User role*</label>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap mb-0">
                                <input type="text" name="name" required="">
                                <label>Enter password*</label>
                            </div>
                            <ul class="password-requirment">
                                <li>One lowercase letter</li>
                                <li>One uppercase letter</li>
                                <li>8 characters minimum</li>
                                <li>One number</li>
                                <li>One special character</li>
                            </ul>
                        </div>
                        <div class="col-lg-12">
                            <div class="markup-wrapper">
                                <h3>Mark up</h3>
                                <div class="checkbox-wrapper  ">
                                    <div class="an-round-radio">
                                        <input type="radio" name="markup" value="0">
                                        <label>Nett</label>
                                    </div>
                                    <div class="an-round-radio">
                                        <input type="radio" class="disable-input-checkbox" name="markup" value="1">
                                        <label>Assign</label>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Flight markup (Per pax per ticket)</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6">
                                            <div class="an-input-wrap select2-wrapper">
                                                <select name="country" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>Markup type*</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6">
                                            <div class="an-input-wrap select2-wrapper">
                                                <input type="text" name="name">
                                                <label>Markup value</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Hotel markup</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6">
                                            <div class="an-input-wrap select2-wrapper">
                                                <select name="country" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>Markup type*</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6">
                                            <div class="an-input-wrap select2-wrapper">
                                                <select name="country" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>Apply on*</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-sm-6">
                                            <div class="an-input-wrap select2-wrapper">
                                                <input type="text" name="name">
                                                <label>Markup value</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Customize Permission
                    </h2>
                </div>
                <div class="an-card-body customize-permission">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>This staff account will have full permissions</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <h3>Edit permissions</h3>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>This staff account will have full permissions</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>View all hotel bookings</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>View all event bookings</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <h3>Payment mode permissions</h3>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>Pay at agency (Flight)</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>Wallet balance</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox">
                                <label>Payment gateway</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-flight-bokking-footer justify-content-end">
                <button class="an-primary-btn orange" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>

<?php include('includes/footer.php') ?>