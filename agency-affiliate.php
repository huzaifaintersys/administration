<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-1" data-toggle="tab" data-target="#tab1" type="button" role="tab" aria-controls="tab1" aria-selected="true">Affiliate Details & Documnets</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-2" data-toggle="tab" data-target="#tab2" type="button" role="tab" aria-controls="tab2" aria-selected="false">Operations & Accounts Details</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-3" data-toggle="tab" data-target="#tab3" type="button" role="tab" aria-controls="tab3" aria-selected="false">Commercials & Rights</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-1">
            <div class="an-card-main min-h-100">
                <form action="">
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Information
                            </h2>
                        </div>

                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Affiliate name*</label>
                                        <img src="img/info-circle.svg">
                                        <div class="an-error-msg">Please enter the Affiliate name*</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Person name</label>
                                        <img src="img/info-circle.svg">
                                        <div class="an-error-msg">Please enter the Person name</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Designation</label>
                                        <img src="img/info-circle.svg">
                                        <div class="an-error-msg">Please enter the Designation</div>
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
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="country" class="select2" required="">
                                            <option value="">Start typing to search</option>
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
                                            <option value="">Start typing to search</option>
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
                                        <label>City*</label>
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
                                        <label>Default Currency</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="country" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="U">United States</option>
                                            <option value="GB">United Kingdom</option>
                                            <option value="IN">India</option>
                                            <option value="CA">Canada</option>
                                            <option value="AU">Australia</option>
                                            <option value="DE">Germany</option>
                                            <option value="FR">France</option>
                                            <option value="JP">Japan</option>
                                            <option value="CN">China</option>

                                        </select>
                                        <label>Currency*</label>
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
                                        <label>Default language*</label>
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
                                        <label>Sales channel</label>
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
                                        <label>PO box number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="country" class="select2" required="">
                                            <option value="B2C">B2C</option>
                                        </select>
                                        <label>Affiliate type</label>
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
                                        <label>B2B profile*</label>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>AR code</label>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Group AR code</label>

                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Address</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="checkbox-disabled-box disabled">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="disable-input-checkbox" data-disablecheck="content-business" name="contentBusiness" value="0">
                                            <label>Content business</label>
                                        </div>
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="country" class="select2" required="" disabled data-disable="content-business">
                                                <option value="">Select</option>
                                                <option value="US">United States</option>
                                                <option value="GB">United Kingdom</option>
                                            </select>
                                            <label>Office ID*</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Affiliate Documents
                            </h2>
                        </div>

                        <div class="an-card-body">
                            <ul class="list-dot">
                                <li>
                                    Note: Image specs: 50Kb, jpg/png, (Height: 70px, Width: 220px).
                                </li>
                            </ul>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="an-images-upload">
                                        <div class="upload-block">
                                            <div class="upload-block-input-wrapper">
                                                <label>Upload file*</label>
                                                <span>Upload file</span>
                                                <input type="file" class="image-upload" multiple>
                                            </div>
                                            <div class="preview-container"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Email & Fare Configration
                            </h2>
                        </div>

                        <div class="an-card-body">
                            <div class="row mb-2">
                                <div class="col-lg-4">
                                    <div class="checkbox-disabled-box disabled">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="disable-input-checkbox" data-disablecheck="flight-ticket1" value="0">
                                            <label>Flight ticket to Pax</label>
                                        </div>
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="country" class="select2" required="" disabled data-disable="flight-ticket1">
                                                <option value="">Select</option>
                                                <option value="Ticket with fare">Ticket with fare</option>
                                                <option value="GB">Ticket without fare</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="checkbox-disabled-box disabled">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="disable-input-checkbox" data-disablecheck="specific-email1" value="0">
                                            <label>Add specific email ids</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="country" class="select2" required="" disabled data-disable="specific-email1">
                                                        <option value="">Select</option>
                                                        <option value="Ticket with fare">Ticket with fare</option>
                                                        <option value="GB">Ticket without fare</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="country" class="select2" required="" disabled data-disable="specific-email1">
                                                        <option value="">Select</option>
                                                        <option value="Ticket with fare">Ticket with fare</option>
                                                        <option value="GB">Ticket without fare</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="checkbox-disabled-box disabled">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="disable-input-checkbox" data-disablecheck="flight-ticket2" value="0">
                                            <label>Flight ticket to Pax</label>
                                        </div>
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="country" class="select2" required="" disabled data-disable="flight-ticket2">
                                                <option value="">Select</option>
                                                <option value="Ticket with fare">Ticket with fare</option>
                                                <option value="GB">Ticket without fare</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="checkbox-disabled-box disabled">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="disable-input-checkbox" data-disablecheck="specific-email2" value="0">
                                            <label>Add specific email ids</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="country" class="select2" required="" disabled data-disable="specific-email2">
                                                        <option value="">Select</option>
                                                        <option value="Ticket with fare">Ticket with fare</option>
                                                        <option value="GB">Ticket without fare</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="country" class="select2" required="" disabled data-disable="specific-email2">
                                                        <option value="">Select</option>
                                                        <option value="Ticket with fare">Ticket with fare</option>
                                                        <option value="GB">Ticket without fare</option>
                                                    </select>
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
                                Affiliate Admin
                            </h2>
                        </div>

                        <div class="an-card-body">
                            <div class="row mb-2">
                                <div class="col-lg-4">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="Affiliate Admin">Affiliate Admin</option>
                                        </select>
                                        <label>User role*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Email ID*</label>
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
                            </div>

                        </div>
                    </div>
                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab-2">
            <div class="an-card-main min-h-100">
                <form action="">
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Operations Details
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Operation person name</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Designation</label>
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
                                        <label>Email id*</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Account Details
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Account person name</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Designation</label>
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
                                        <label>Email id*</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="tab-pane fade " id="tab3" role="tabpanel" aria-labelledby="tab-3">
            <div class="an-card-main min-h-100">
                <form action="">
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Commercials & Rights
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cards">Cards</option>
                                        </select>
                                        <label>Commercial type</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>International AR code*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <a href="javascript:;" class="an-primary-btn orange mt-2">Generate AR Code</a>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap active">
                                        <input type="text" name="name" disabled value="PKR">
                                        <label>Affiliate currency</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap active">
                                        <input type="text" name="name" disabled value="0">
                                        <label>Wallet balance</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6"></div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>

                                        </select>
                                        <label>Category*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name">
                                        <label>Company*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Entity*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cards">Cards</option>
                                        </select>
                                        <label>Sales manager*</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cards">Cards</option>
                                        </select>
                                        <label>Commercial plan*</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Product Access
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="checkbox-disabled-box disabled mb-3">
                                <div class="an-square-radio">
                                    <input type="checkbox" class="disable-input-checkbox" data-disablecheck="flight" name="contentBusiness" value="0">
                                    <label>Content business</label>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="country" class="select2" required="" disabled data-disable="flight">
                                                <option value="">Select</option>
                                            </select>
                                            <label>Flight supplier profile</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="an-square-radio">
                                            <input type="checkbox" data-disable="flight" disabled>
                                            <label>Flight on-hold booking (Pay at Agency)</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4"></div>
                                    <div class="col-lg-4">
                                        <div class="an-square-radio">
                                            <input type="checkbox" data-disable="flight" disabled>
                                            <label>Read ticket time limit from SSR/OPC</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="an-input-wrap ">
                                            <input type="text" name="name" data-disable="flight" disabled>
                                            <label>Email id*</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 ">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="countryCode" class="select2" data-disable="flight" disabled>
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
                                                    <input type="text" disabled data-disable="flight">
                                                    <label>Phone number</label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-lg-12 ">
                                        <div class="an-input-wrap ">
                                            <textarea name="" data-disable="flight" disabled></textarea>
                                            <label>Disclaimer</label>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="checkbox-disabled-box disabled mb-3">
                                <div class="an-square-radio">
                                    <input type="checkbox" class="disable-input-checkbox" data-disablecheck="Hotel" name="contentBusiness" value="0">
                                    <label>Hotel</label>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="country" class="select2" required="" disabled data-disable="Hotel">
                                                <option value="">Select</option>
                                            </select>
                                            <label>Hotel supplier profile</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="checkbox-disabled-box disabled">
                                <div class="an-square-radio">
                                    <input type="checkbox" class="disable-input-checkbox" name="contentBusiness" value="0">
                                    <label>Hybrid package</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Payment Gateway Mapping
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" multiple>
                                            <option value="1">HBL</option>
                                            <option value="2">HBLPay</option>
                                            <option value="3">PayPro</option>
                                        </select>
                                        <label>Payment gateway</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                General Settings
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Flight search form
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>3 segment multicity</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>6 segment multicity</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Baggage filter in advanced search</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>+/- 3 day pricing calendar</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Custom search for domestic return</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Block search days</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Umrah fare</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-input-wrap">
                                                <input type="text">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Umrah fare for round trip only</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Flight listing
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Display RBD</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Display available seat count</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Modify search collapsed view</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable NDC icon</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Custom search for domestic return</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Block search days</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Filter type</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select class="select2">
                                                    <option value="">Day</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select class="select2">
                                                    <option value="">Hours</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select class="select2">
                                                    <option value="">Miniute</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Flight traveler page
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable pax middle name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable ancillary</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Hotel listing/details page
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable google location/Map support</label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Payment page
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable payment terms</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Create PNR after payment (Flight)</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Force payment terms</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        B2B booking engine
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable TPIN</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Whatsapp notification
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable notification</label>
                                            </div>
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>Select supplier</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Passive PNR
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable flight passive PNR</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable hotel passive PNR</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        Select content
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Connect SELCO</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        General settings
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Enable installment marketing</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Flight promo code</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Send agency contact details supplier</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Disable hotel cancellation policy</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Display flight transaction fee and VAT</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Show whatsapp support</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4"></div>
                                        <div class="col-lg-4">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-1">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>Code*</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3">
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Phone number</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="an-card">
                                <div class="an-card-body">
                                    <h3>
                                        External login settings
                                    </h3>
                                    <hr>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>External login enabled</label>
                                            </div>
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Select</option>
                                                </select>
                                                <label>External login supplier</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-square-radio">
                                                <input type="checkbox">
                                                <label>Redirection sign-in url</label>
                                            </div>
                                            <div class="an-input-wrap select2-wrapper mt-3">
                                                <select name="countryCode" class="select2">
                                                    <option value="">Select</option>
                                                </select>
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
                                Command Builder
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="an-input-wrap active">
                                        <input type="text">
                                        <label>Account number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <button class="an-icon-simple-btn mt-3" type="button" id="addMoreGeography">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M8 12H16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M12 16V8" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        Add remarks
                                    </button>
                                </div>
                            </div>
                            <div class="api-type-wrapper"></div>
                        </div>
                    </div>
                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
<?php include('includes/footer.php') ?>
<script>
    $('.image-upload').on('change', function() {
        const previewContainer = $(this).closest('.upload-block').find('.preview-container');
        previewContainer.empty(); // clear old previews

        const files = Array.from(this.files);

        files.forEach((file) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewItem = $(`
                <div class="preview-item">
                  <a href="${e.target.result}" class="pimage-fancybox"><img src="${e.target.result}" alt="Image Preview"></a>
                  <button class="remove-btn" type="button">&times;</button>
                </div>
              `);
                    previewContainer.append(previewItem);
                    $('.pimage-fancybox').fancybox()
                };
                reader.readAsDataURL(file);
            }
        });
        this.value = '';
    });
    $(document).on('click', '.remove-btn', function() {
        $(this).closest('.preview-item').remove();
    });
    var counter = 0
    $('#addMoreGeography').click(function() {
        counter++
        $('.api-type-wrapper').append(`<div class="api-type-item">
                                    <div class="row">
                                        <div class="col-lg-4">
                                              <select class="select2" >
                                                    <option value="">Select</option>
                                              </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-input-wrap ">
                                                <input type="text" name="name">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <a href="javascript:;" class="remove-remark-btn an-icon-simple-btn">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11.9199 22C17.4199 22 21.9199 17.5 21.9199 12C21.9199 6.5 17.4199 2 11.9199 2C6.41992 2 1.91992 6.5 1.91992 12C1.91992 17.5 6.41992 22 11.9199 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M7.91992 12H15.9199" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                Remove remarks
                                            </a>
                                        </div>
                                    </div>
                                </div>`)

        $('.an-input-wrap input, .an-input-wrap textarea').on('focus', function() {
            // $(this).closest('.an-input-wrap').removeClass('error');
            $(this).closest('.an-input-wrap').addClass('active');
        });

        // On blur, check if the input is empty
        $('.an-input-wrap input, .an-input-wrap textarea').on('blur', function() {
            const $wrap = $(this).closest('.an-input-wrap');
            if ($(this).val().trim() === '') {
                $wrap.removeClass('active');
            } else {
                $wrap.addClass('active');
            }
        });
        $('.select2').select2()
    })
    $(document).on('click', '.remove-remark-btn', function() {
        counter -= 1
        $(this).closest('.api-type-item').remove()
    })
</script>