<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./flight-commercial-rule-v2.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to commercial rules V2</h2>
                        <p>Flight commercial rules V2</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Flight Commercial Rules V2
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Rule Name</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-input-wrap ">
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
                        Criteria
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Airline Validating Carrier</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio1" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio1" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Airline Operating Carrier</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio2" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio2" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Check Airline Operating Carrier</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio3" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio3" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Journey Type</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio4" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio4" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4"></div>
                                    <div class="col-md-4">
                                        <div class="an-square-radio mb-2">
                                            <input type="checkbox" value="0">
                                            <label>International</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-square-radio mb-2">
                                            <input type="checkbox" value="1">
                                            <label>Domestic</label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Select Domestic Country</h4>
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Cabin</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio5" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio5" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Booking Class (RBD)</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio6" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio6" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>From Country</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio7" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio7" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>To Country</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>From Region</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio7" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio7" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>To Region</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>First Airport</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Last Airport</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Via Outbound Airport</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Via Inbound Airport</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Flight No (Example: EK501 for Emirates flight 501)</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Trip Type</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Source</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Supplier</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Deal Code</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Fare Type</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Time Zone</h4>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Fare Basic Code</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Select</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Booking Date</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="booking-date-wrapper">
                                    <div class="booking-date-item">
                                        <div class="an-input-wrap ">
                                            <input type="text" class="datepicker">
                                        </div>
                                        <button class="addItem" type="button">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Booking Search Days & Time</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="WeekDay-Wrapper">
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Mon</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Tue</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Wed</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Thu</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Fri</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sat</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sun</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Onward Departure Date</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="booking-date-wrapper">
                                    <div class="booking-date-item">
                                        <div class="an-input-wrap ">
                                            <input type="text" class="datepicker">
                                        </div>
                                        <button class="addItem" type="button">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Onward Departure Days & Time</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="WeekDay-Wrapper">
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Mon</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Tue</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Wed</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Thu</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Fri</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sat</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sun</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Return Departure Date</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="booking-date-wrapper">
                                    <div class="booking-date-item">
                                        <div class="an-input-wrap ">
                                            <input type="text" class="datepicker">
                                        </div>
                                        <button class="addItem" type="button">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="an-criteria-wrapper ">
                                <h4>Return Departure Days & Time</h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="0">
                                            <label>Include</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="an-round-radio mb-2">
                                            <input type="radio" name="radio8" value="1">
                                            <label>Exclude</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="WeekDay-Wrapper">
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Mon</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Tue</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Wed</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Thu</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Fri</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sat</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Sun</label>
                                            </div>
                                            <input type="time" class="timepicker">
                                            <div class="dashed"></div>
                                            <input type="time" class="timepicker">
                                            <button class="addTime" type="button">
                                                +
                                            </button>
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
                        Cost Configuration
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Select</option>
                                </select>
                                <label>Currency</label>
                            </div>
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2 selectcoditional">
                                    <option value="">Select</option>
                                    <option value="range">Range</option>
                                    <option value="upto">Upto</option>
                                    <option value="any">Any</option>
                                    <option value="above">Above</option>
                                </select>
                                <label>Applicable Amount</label>
                            </div>
                        </div>
                        <div class="col-lg-4 coditionalyShow" data-Select="range">
                            <input type="text" placeholder="From">
                            <input type="text" placeholder="To">
                        </div>
                        <div class="col-lg-4 coditionalyShow" data-Select="upto">
                            <input type="text" placeholder="To">
                        </div>
                        <div class="col-lg-4 coditionalyShow" data-Select="above">
                            <input type="text" placeholder="From">
                        </div>
                        <div class="col-lg-12"></div>
                        <div class="col-lg-6">
                            <div class="">
                                <h4>Fee Type</h4>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="conditionalCheck" value="all">
                                            <label>All</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="conditionalCheck" value="markup">
                                            <label>Markup</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="conditionalCheck" value="transactionfee">
                                            <label>Transaction Fee</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="an-square-radio">
                                            <input type="checkbox" class="conditionalCheck" value="discount">
                                            <label>Discount</label>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <div class="conditionCheckwrap" data-check="markup">
                                <div class="WeekDay-Wrapper">
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Adult</label>
                                            </div>
                                            <select class="select2">
                                                <option value="">Fee Type</option>
                                            </select>
                                            <input type="text" placeholder="Fee Value">
                                            <select class="select2">
                                                <option value="">Cost Rule Type</option>
                                            </select>
                                            <button class="addfeetypemarkup" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Child</label>
                                            </div>
                                            <select class="select2">
                                                <option value="">Fee Type</option>
                                            </select>
                                            <input type="text" placeholder="Fee Value">
                                            <select class="select2">
                                                <option value="">Cost Rule Type</option>
                                            </select>
                                            <button class="addfeetypemarkup" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dayItem">
                                        <div class="day-time">
                                            <div class="an-square-radio ">
                                                <input type="checkbox">
                                                <label>Infant</label>
                                            </div>
                                            <select class="select2">
                                                <option value="">Fee Type</option>
                                            </select>
                                            <input type="text" placeholder="Fee Value">
                                            <select class="select2">
                                                <option value="">Cost Rule Type</option>
                                            </select>
                                            <button class="addfeetypemarkup" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-4 mt-3">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Select</option>
                                </select>
                                <label>Rule Applicability </label>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-3">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Select</option>
                                </select>
                                <label>Priority</label>
                            </div>
                        </div>
                        <div class="col-lg-12"></div>
                        <div class="col-lg-4">
                            <div class="an-square-radio">
                                <input type="checkbox" value="1">
                                <label>Active Rule</label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-12">
                <div class="an-flight-bokking-footer justify-content-end">
                    <button class="an-primary-btn orange" type="submit">Save</button>
                </div>
            </div>

        </form>
    </div>
</div>

<?php include('includes/footer.php') ?>
<script>
    $(document).on("change", ".conditionalCheck", function() {
        const value = $(this).val();

        if ($(this).is(":checked")) {
            $('.conditionCheckwrap[data-check="' + value + '"]').show();
        } else {
            $('.conditionCheckwrap[data-check="' + value + '"]').hide();
        }
    });

    // Run once on page load (so pre-checked checkboxes show correctly)
    $(".conditionalCheck").each(function() {
        $(this).trigger("change");
    });

    // Add item
    $(document).on("click", ".addfeetypemarkup", function() {
        const item = `
    <div class="day-time">
                                            <div class="an-square-radio ">
                                                
                                            </div>
                                             <select class="select2">
                                                <option value="">Fee Type</option>
                                            </select>
                                            <input type="text" placeholder="Fee Value">
                                            <select class="select2">
                                                <option value="">Cost Rule Type</option>
                                            </select>
                                            <button class="removefeetypemarkup" type="button">
                                                -
                                            </button>
                                        </div>
  `;

        // Find the nearest booking-date-wrapper related to this button
        $(this).closest(".dayItem").append(item);

        // Re-init datepicker for new input
        $(".select2").select2();
    });

    // Remove item
    $(document).on("click", ".removefeetypemarkup", function() {
        $(this).closest(".day-time").remove();
    });
    // Add item
    $(document).on("click", ".addItem", function() {
        const item = `
    <div class="booking-date-item">
      <div class="an-input-wrap">
        <input type="text" class="datepicker">
      </div>
      <button class="removeItem" type="button">-</button>
    </div>
  `;

        // Find the nearest booking-date-wrapper related to this button
        $(this).closest(".booking-date-wrapper").append(item);

        // Re-init datepicker for new input
        $(".datepicker").datepicker();
    });

    // Remove item
    $(document).on("click", ".removeItem", function() {
        $(this).closest(".booking-date-item").remove();
    });
    $(document).on("click", ".addTime", function() {
        const timeBlock = `
    <div class="day-time">
      <div class="an-square-radio">
       
      </div>
      <input type="time" class="timepicker">
      <div class="dashed"></div>
      <input type="time" class="timepicker">
      <button class="minusTime" type="button">-</button>
    </div>
  `;

        // Append inside the closest .dayItem
        $(this).closest(".dayItem").append(timeBlock);
    });

    // Remove time block
    $(document).on("click", ".minusTime", function() {
        $(this).closest(".day-time").remove();
    });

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