<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-1" data-toggle="tab" data-target="#tab1" type="button" role="tab" aria-controls="tab1" aria-selected="true">Supplier Details</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-2" data-toggle="tab" data-target="#tab2" type="button" role="tab" aria-controls="tab2" aria-selected="false">Contact Details</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-3" data-toggle="tab" data-target="#tab3" type="button" role="tab" aria-controls="tab3" aria-selected="false">Access Details</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link " id="tab-4" data-toggle="tab" data-target="#tab4" type="button" role="tab" aria-controls="tab4" aria-selected="false">Setting</button>
        </li>
    </ul>
    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-1">
            <div class="an-card-main min-h-100">
                <form action="">
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Supplier Details
                            </h2>
                        </div>

                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier AP Group Code</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Account Code (AP Code)</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Supplier Source</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Name</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Tax Number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier CR Number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Supplier Country</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Supplier City</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Supplier Timezone</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="an-input-wrap select2-wrapper">
                                        <textarea></textarea>
                                        <label>Supplier Address</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>P.O. Box</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Currency</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Supplier Tax Type</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Buffer ROE (%)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save & Continue</button>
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
                                Contact Details
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Account Phone Number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Account Mobile Number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Supplier Account Email ID</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Sales Person Name</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Sales Person Email ID</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Sales Phone Number</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Sales Mobile Number</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save & Continue</button>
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
                                Access Details
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name" required="">
                                        <label>API Name</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name" required="">
                                        <label>API Description</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name" required="">
                                        <label>Search API URL</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name" required="">
                                        <label>Other Processes API URL</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap ">
                                        <input type="text" name="name" required="">
                                        <label>API Username</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>API Password</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>IATA Code</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Service Availability Timeout (Seconds)</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Auto Ticketing</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>WSAP</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Search PCC</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Booking PCC</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Tracking PCC</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>Printer ID</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap">
                                        <input type="text" name="name" required="">
                                        <label>IATA Easy Pay (EX. CC-EP-XXXXXXXX8354-MMYY)</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">Select</option>
                                        </select>
                                        <label>Access Type</label>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="an-flight-bokking-footer justify-content-end">
                        <button class="an-primary-btn orange" type="submit">Save & Continue</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="tab-pane fade " id="tab4" role="tabpanel" aria-labelledby="tab-4">
            <div class="an-card-main min-h-100">
                <form action="">
                    <div class="an-card content-card">
                        <div class="an-card-head">
                            <h2>
                                Setting
                            </h2>
                        </div>
                        <div class="an-card-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p>Prohibited Carrier (in system response)</p>
                                    <div class="an-square-radio">
                                        <input type="checkbox" value="0">
                                        <label>Applicable for Import PNR</label>
                                    </div>
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="row mb-3">
                                        <div class="col-lg-6">
                                            <p>GDS Airline Capping</p>
                                            <div class="an-square-radio">
                                                <input type="checkbox" value="gdsairline" class="conditionalCheck">
                                                <label>Automatically update LAT Feild <br> Automatic update LAT feild daily at 12:00 AM GMT </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="conditionCheckwrap" data-check="gdsairline">
                                                <div class="input-with-button">
                                                    <div class="an-input-wrap ">
                                                        <input type="text">
                                                        <label>LAT Office Profile</label>
                                                    </div>
                                                    <button type="button">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M22 12C22 17.52 17.52 22 12 22C6.48 22 3.11 16.44 3.11 16.44M3.11 16.44H7.63M3.11 16.44V21.44M2 12C2 6.48 6.44 2 12 2C18.67 2 22 7.56 22 7.56M22 7.56V2.56M22 7.56H17.56" stroke="#898989" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="0">
                                                <label>Filter in system response</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="1">
                                                <label>Pass in supplier request</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <p>FOID Airlines</p>
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <p>E-Ticket Direct Airline</p>
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <p>GDS Commission Type</p>
                                    <p>
                                        If No matching setting found in your commission master then, <br>
                                        'FMO' will pass 0 in airline commission field. <br>
                                        'GDS commission Table' will pick commission setting form market level BSP commission table in GDS.
                                    </p>
                                    <div class="col-lg-4 p-0">
                                        <div class="an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2" required="">
                                                <option value="">FMO</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <p>Pay At Agency Airlines</p>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="0">
                                                <label>Include Applicable Airlines for Pay at Agency</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="1">
                                                <label>Exclude Applicable Airlines for Pay at Agency</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-12">
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <p>Instant Ticket Airlines-</p>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="0">
                                                <label>Include Airlines for Instant Ticket</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="an-round-radio mb-2">
                                                <input type="radio" name="radio1" value="1">
                                                <label>Exclude Airlines for Instant Ticket</label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-lg-6">
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">All Airlines</option>
                                        </select>
                                        <label>Airlines</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="an-input-wrap ">
                                        <textarea name="" id=""></textarea>
                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6">
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox" class="conditionalCheck" value="createpnr">
                                        <label>Create PNR After Payment</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="conditionCheckwrap" data-check="createpnr">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="an-round-radio mb-4">
                                                    <input type="radio" name="radio1" value="0">
                                                    <label>Include Airlines </label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="an-round-radio mb-4">
                                                    <input type="radio" name="radio1" value="1">
                                                    <label>Exclude Airlines </label>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="an-input-wrap select2-wrapper">
                                                    <select name="countryCode" class="select2 selectcoditional" required="">
                                                        <option value="all airlines">All Airlines</option>
                                                        <option value="specific airlines">Specific Airlines</option>
                                                    </select>
                                                    <label>Airlines</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="coditionalyShow" data-select="specific airlines">
                                                    <div class="an-input-wrap ">
                                                        <textarea name="" id=""></textarea>
                                                        <label>Please add comma seperated airline two letter codes, eg.EK, EY, AI,QR</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <p>GDS PNR Cencellation (Pay At Agency/On-Hold PNR's) <br> Time Calculated from PNR Creation Time</p>
                                    <div class="an-input-wrap select2-wrapper">
                                        <select name="countryCode" class="select2" required="">
                                            <option value="">TKXL</option>
                                        </select>
                                    </div>
                                    <div class="tkxlwarp">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="an-input-wrap ">
                                                    <input type="text" name="name" required="">
                                                    <label>Days</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="an-input-wrap ">
                                                    <input type="text" name="name" required="">
                                                    <label>Hours</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="an-input-wrap ">
                                                    <input type="text" name="name" required="">
                                                    <label>Minutes</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h3 class="mb-4">Queue Management</h3>
                                    <div class="booking-date-wrapper">
                                        <div class="booking-date-item">
                                            <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="an-input-wrap select2-wrapper">
                                                        <select name="countryCode" class="select2" required="">
                                                            <option value="">All Status</option>
                                                        </select>
                                                        <label>Status</label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="an-input-wrap ">
                                                        <input type="text">
                                                        <label>Queue PCC</label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="an-input-wrap ">
                                                        <input type="text">
                                                        <label>Queue Number</label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="an-input-wrap ">
                                                        <input type="text">
                                                        <label>Queue Category</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <button class="addItem" type="button">
                                                +
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h3 class="mb-3">Market Type</h3>
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox">
                                        <label>Is Non BSP Market</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h3 class="mb-3">Import PNR</h3>
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox">
                                        <label>Open for Import PNR</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h3 class="mb-3">Branded Fares</h3>
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox">
                                        <label>Branded Fares Supported</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <h3 class="mb-3">Activate Ancillary Services</h3>
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox" class="conditionalCheck" value="display ancillary">
                                        <label>Display Ancillary on Traveller Page</label>
                                    </div>
                                    <div class="conditionCheckwrap" data-check="display ancillary">
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="an-square-radio mb-2">
                                                    <input type="checkbox">
                                                    <label>Seat</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="an-square-radio mb-2">
                                                    <input type="checkbox">
                                                    <label>Meal</label>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="an-square-radio mb-2">
                                                    <input type="checkbox">
                                                    <label>Baggage</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="an-square-radio mb-2">
                                        <input type="checkbox">
                                        <label>Enable Passive PNR</label>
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

    $(document).on("click", ".addItem", function() {
        const item = `
    <div class="booking-date-item">
      <div class="row">
                                                <div class="col-lg-4">
                                                    <div class="an-input-wrap select2-wrapper">
                                                        <select name="countryCode" class="select2" required="">
                                                            <option value="">All Status</option>
                                                        </select>
                                                        <label>Status</label>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="an-input-wrap ">
                                                       <input type="text">
                                                        <label>Queue PCC</label>
                                                    </div>
                                                </div>
                                                 <div class="col-lg-3">
                                                    <div class="an-input-wrap ">
                                                       <input type="text">
                                                        <label>Queue Number</label>
                                                    </div>
                                                </div>
                                                 <div class="col-lg-2">
                                                    <div class="an-input-wrap ">
                                                       <input type="text">
                                                        <label>Queue Category</label>
                                                    </div>
                                                </div>
                                            </div>
      <button class="removeItem" type="button">-</button>
    </div>
  `;

        // Find the nearest booking-date-wrapper related to this button
        $(this).closest(".booking-date-wrapper").append(item);

        // Re-init datepicker for new input
        $(".select2").select2();
    });

    // Remove item
    $(document).on("click", ".removeItem", function() {
        $(this).closest(".booking-date-item").remove();
    });
</script>