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
                        Hotel Booking
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name">
                                <label>Trip ID</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Booking ID</label>
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Payment transaction ID</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Payment gateway order ID</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Company</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Branch</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Agency type</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Please enter 3 or more characters</option>
                                </select>
                                <label>Agency</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Hotel name</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Country</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>City</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Star Rating</label>
                            </div>
                        </div>
                        
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">All supplier</option>
                                </select>
                                <label>Suppliers</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Supplier Ref No.</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Guest name</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Contact number</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Email</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Booking status</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Invoice status</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Booking date</option>
                                </select>
                                <label>Date type</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>From date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>To date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Payment status</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Promo code</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Assign user</label>
                            </div>
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Under free cancellation</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Is promo code applied</label>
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
                                    <th>Agency User</th>
                                    <th>Trip ID</th>
                                    <th>Booking ID</th>
                                    <th>Payment Transaction</th>
                                    <th>Payment Gateway Order ID</th>
                                    <th>Hotel Name</th>
                                    <th>Country</th>
                                    <th>City</th>
                                    <th>Booking Date</th>
                                    <th>Check In Date</th>
                                    <th>Check Out Date</th>
                                    <th>No of Night</th>
                                    <th>No of Flight</th>
                                    <th>No of Rooms</th>
                                    <th>Room Name</th>
                                    <th>Lead Guest</th>
                                    <th>Lead Nationality</th>
                                    <th>Lead Mobile Number</th>
                                    <th>Lead Email Address</th>
                                    <th>Supplier</th>
                                    <th>Supplier Ref No.</th>
                                    <th>Agency</th>
                                    <th>Agency Type</th>
                                    <th>Booking By</th>
                                    <th>Quality Check</th>
                                    <th>Payment Status</th>
                                    <th>Promo Code</th>
                                    <th>Payment Mode</th>
                                    <th>Payment Gateway</th>
                                    <th>Total Booking Amount</th>
                                    <th>Booking Status</th>
                                    <th>GUID</th>
                                    <th>Accounting Invoice No.</th>
                                    <th>Accounting Invoice Status</th>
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
