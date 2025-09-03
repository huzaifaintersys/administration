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
                        View Agency
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Agency type</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Affiliate name*</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Code</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Person name</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Agency name</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Designation</div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Contact person</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Designation</div>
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
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Status</label>
                                <img src="img/info-circle.svg">
                                <div class="an-error-msg">Please enter the Designation</div>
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
                                <label>Account manager</label>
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
                                <label>Agency category</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Registration date</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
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
                                    <th>Agency Name</th>
                                    <th>Available Limit</th>
                                    <th>Status</th>
                                    <th>Currency</th>
                                    <th>Commercial Type</th>
                                    <th>Agency Type</th>
                                    <th>AR Code</th>
                                    <th>Commercial Plan Name</th>
                                    <th>Agency Category</th>
                                    <th>Account Manager</th>
                                    <th>Country</th>
                                    <th>Contact Person</th>
                                    <th>Agency ID</th>
                                    <th>Role Name</th>
                                    <th>Code</th>
                                    <th>Entity</th>
                                    <th>Updated By</th>
                                    <th>Updated On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status red">Inactive</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status green">Active</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status red">Inactive</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status green">Active</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status red">Inactive</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status green">Active</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status red">Inactive</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
                                <tr>
                                    <td>Agent name</td>
                                    <td>0</td>
                                    <td>
                                        <span class="status green">Active</span>
                                    </td>
                                    <td>PKR</td>
                                    <td></td>
                                    <td>B2B</td>
                                    <td></td>
                                    <td>Pakistan demo travel B2C site</td>
                                    <td>Silver</td>
                                    <td>Name</td>
                                    <td>PK</td>
                                    <td>Name</td>
                                    <td>353214687910236</td>
                                    <td>Affiliate admin</td>
                                    <td>A000001354</td>
                                    <td>Pakistan Travel Tour 1</td>
                                    <td>lorem@gmail.com</td>
                                    <td>12 May 2025, 15:31:19</td>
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
<script>
    $(document).ready(function() {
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
                  <button class="remove-btn">&times;</button>
                </div>
              `);
                        previewContainer.append(previewItem);
                        $('.pimage-fancybox').fancybox()
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Reset file input so selecting same file again works
            this.value = '';
        });

        // Remove preview item
        $(document).on('click', '.remove-btn', function() {
            $(this).closest('.preview-item').remove();
        });
    });
</script>