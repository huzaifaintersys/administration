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
                        Payment Collection
                    </h2>
                    <div class="add-agent-category">
                        <a href="./add-payment-collection.php">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 12H16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12 16V8" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Add Payment Collection
                        </a>
                    </div>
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
                            <div class="an-flight-bokking-footer ">
                                <button class="an-primary-btn blue" type="button">Reset</button>
                                <button class="an-primary-btn orange" type="submit">Search</button>
                            </div>
                        </div>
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
                <table class="andatatables stripped " id="bookingTable">
                      <thead>
                        <tr>
                            <th>Allocation ID</th>
                            <th>Allocation Date</th>
                            <th>Agency ID</th>
                            <th>Agency Name</th>
                            <th>Company Name</th>
                            <th>Entity Name</th>
                            <th>Allocated Amount</th>
                            <th>Payment Mode</th>
                            <th>Refernce Number</th>
                            <th>View</th>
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
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>
