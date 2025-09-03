<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Lead Management
                    </h2>
                    <div class="add-agent-category">
                        <a href="./add-lead.php">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M8 12H16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M12 16V8" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                          Add lead
                        </a>
                    </div>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Lead Type</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Lead Source</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name">
                                <label>Customer name</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Customer email</label>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Phone number</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Journey from date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Journey to date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Destination country</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Departure country</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Product</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Please enter 3 or more characters</option>
                                </select>
                                <label>Affiliate</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Package name</label>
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
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Amount from</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Amount to</label>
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
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Priority</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Status</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Lead closed reason</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Assigned to</label>
                            </div>
                        </div>                       
                        <div class="col-lg-12 mt-3">
                            <div class="an-flight-bokking-footer ">
                                <button class="an-primary-btn blue" type="button">Reset</button>
                                <button class="an-primary-btn orange" type="submit">Search</button>
                            </div>
                        </div>

                    </div>
                    <div class="an-table-wrapper flightTable">
                        <div class="an-table-card-head">
                            <div>
                                <div class="table-export-btn">
                                    <a href="#">
                                        CSV
                                    </a>
                                    <a href="#">
                                        Excel
                                    </a>
                                    <a href="#">
                                        PDF
                                    </a>
                                </div>
                            </div>
                            <div class="table-search-warapper">
                                <div class="an-seach-input">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M11.5 21C16.7467 21 21 16.7467 21 11.5C21 6.25329 16.7467 2 11.5 2C6.25329 2 2 6.25329 2 11.5C2 16.7467 6.25329 21 11.5 21Z"
                                            stroke="#8E8E93" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M22 22L20 20" stroke="#8E8E93" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    <input type="text" id="customSearch" placeholder="Search by booking ref. or customer" />
                                </div>

                            </div>
                        </div>

                        <table class="andatatables stripped lastcolum-fixed" id="bookingTable">
                            <thead>
                                <tr>
                                    <th>Lead ID</th>
                                    <th>Lead Type</th>
                                    <th>Lead Source</th>
                                    <th>Customer Name</th>
                                    <th>Customer Email</th>
                                    <th>Customer Mobile</th>
                                    <th>Journey from Date</th>
                                    <th>Journey to Date</th>
                                    <th>Departure Country</th>
                                    <th>Destination Country</th>
                                    <th>Product</th>
                                    <th>Package name</th>
                                    <th>Currency</th>
                                    <th>Amount</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Lead Closed Reason</th>
                                    <th>Assigned to</th>
                                    <th>Lead Generation On</th>
                                    <th>Updated On</th>
                                    <th>Updated By</th>
                                    <th>Action</th>


                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>
                                        <div class="dropdown">
                                            <a class="an-table-action-btn dropdown-toggle" href="#" role="button"
                                                data-toggle="dropdown" aria-expanded="false">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 19C10 20.1 10.9 21 12 21C13.1 21 14 20.1 14 19C14 17.9 13.1 17 12 17C10.9 17 10 17.9 10 19Z"
                                                        fill="#8E8E93" />
                                                    <path
                                                        d="M10 5C10 6.1 10.9 7 12 7C13.1 7 14 6.1 14 5C14 3.9 13.1 3 12 3C10.9 3 10 3.9 10 5Z"
                                                        fill="#8E8E93" />
                                                    <path
                                                        d="M10 12C10 13.1 10.9 14 12 14C13.1 14 14 13.1 14 12C14 10.9 13.1 10 12 10C10.9 10 10 10.9 10 12Z"
                                                        fill="#8E8E93" />
                                                </svg>
                                            </a>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="#">Edit</a>
                                                <a class="dropdown-item" href="#">Delete</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>


        </form>
    </div>

</div>
<?php include('includes/footer.php') ?>