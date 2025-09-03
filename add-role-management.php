<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./role-management.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Role Management</h2>
                        <p>Add Role Management</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Role Management
                    </h2>

                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="an-input-wrap ">
                                <input type="text">
                                <label>Role Name</label>
                            </div>
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-12">
                            <div class="an-input-wrap ">
                                <textarea></textarea>
                                <label>Role Description</label>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="Role 1">Role 1</option>
                                    <option value="Role 2">Role 2</option>
                                    <option value="Role 3">Role 3</option>
                                    <option value="Role 4">Role 4</option>
                                </select>
                                <label>Role Type</label>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Please Enter 3 or more characters</option>
                                </select>
                                <label>Role Reporting To</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-role-collape-wrapper">
                <div class="an-role-collape-head">
                    <div>Name</div>
                    <div>View</div>
                    <div>Add</div>
                    <div>Edit</div>
                </div>
                <div class="an-role-collape-row">
                    <div class="an-role-collape-item ">
                        <div class="an-role-collape-item-head">
                            <div>
                                <button type="button" class="an-role-collapse-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.94995 4.08001L15.47 10.6C16.24 11.37 16.24 12.63 15.47 13.4L8.94995 19.92" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagement" value="0" class="roleManagementCheckbox1">
                                    <label>Agency Management</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementView" value="0" class="roleManagementCheckbox" data-check="view">
                                    <label>View</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementAdd" value="0" class="roleManagementCheckbox" data-check="add">
                                    <label>Add</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementEdit" value="0" class="roleManagementCheckbox" data-check="edit">
                                    <label>Edit</label>
                                </div>
                            </div>
                        </div>
                        <div class="an-role-collape-item-body">
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Add Agency</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>View Agency</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Agency Category</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>User Management</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Agency Credit Limit Period</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Module Profile</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Multi Geography Configuration</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Api Out Access</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-role-collape-item ">
                        <div class="an-role-collape-item-head">
                            <div>
                                <button type="button" class="an-role-collapse-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.94995 4.08001L15.47 10.6C16.24 11.37 16.24 12.63 15.47 13.4L8.94995 19.92" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagement" value="0" class="roleManagementCheckbox1">
                                    <label>CRM</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementView" value="0" class="roleManagementCheckbox" data-check="view">
                                    <label>View</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementAdd" value="0" class="roleManagementCheckbox" data-check="add">
                                    <label>Add</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementEdit" value="0" class="roleManagementCheckbox" data-check="edit">
                                    <label>Edit</label>
                                </div>
                            </div>
                        </div>
                        <div class="an-role-collape-item-body">
                            <div class="role-row has-sub-collapes">
                                <div>
                                    <button type="button" class="an-sub-collapes-btn">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.94995 4.08001L15.47 10.6C16.24 11.37 16.24 12.63 15.47 13.4L8.94995 19.92" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </button>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" class="roleManagementCheckbox2">
                                        <label>Booking</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" class="roleManagementCheckbox3" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" class="roleManagementCheckbox3" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" class="roleManagementCheckbox3" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                                <div class="sub-collapes-item">
                                    <div class="role-row">
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0">
                                                <label>Flight Bookings</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                                <label>View</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0" data-check="add">
                                                <label>Add</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                                <label>Edit</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="role-row">
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0">
                                                <label>Hotel Bookings</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                                <label>View</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0" data-check="add">
                                                <label>Add</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                                <label>Edit</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="role-row">
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0">
                                                <label>Service From Booking</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                                <label>View</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0" data-check="add">
                                                <label>Add</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                                <label>Edit</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="role-row">
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0">
                                                <label>Package Bookings</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                                <label>View</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="addAgency" value="0" data-check="add">
                                                <label>Add</label>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="an-square-radio">
                                                <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                                <label>Edit</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Lead Management</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Case Management</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>B2C Onboarding</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="an-role-collape-item ">
                        <div class="an-role-collape-item-head">
                            <div>
                                <button type="button" class="an-role-collapse-btn">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.94995 4.08001L15.47 10.6C16.24 11.37 16.24 12.63 15.47 13.4L8.94995 19.92" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagement" value="0" class="roleManagementCheckbox1">
                                    <label>Agency Management</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementView" value="0" class="roleManagementCheckbox" data-check="view">
                                    <label>View</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementAdd" value="0" class="roleManagementCheckbox" data-check="add">
                                    <label>Add</label>
                                </div>
                            </div>
                            <div>
                                <div class="an-square-radio">
                                    <input type="checkbox" name="agenvyManagementEdit" value="0" class="roleManagementCheckbox" data-check="edit">
                                    <label>Edit</label>
                                </div>
                            </div>
                        </div>
                        <div class="an-role-collape-item-body">
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Add Agency</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>View Agency</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Agency Category</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>User Management</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Agency Credit Limit Period</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Module Profile</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Multi Geography Configuration</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                            <div class="role-row">
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0">
                                        <label>Api Out Access</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="viewAgency" value="0" data-check="view">
                                        <label>View</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="addAgency" value="0" data-check="add">
                                        <label>Add</label>
                                    </div>
                                </div>
                                <div>
                                    <div class="an-square-radio">
                                        <input type="checkbox" name="editAgency" value="0" data-check="edit">
                                        <label>Edit</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-square-radio mt-3">
                <input type="checkbox" value="0">
                <label>Active</label>
            </div>
            <div class="an-flight-bokking-footer justify-content-end">
                <button class="an-primary-btn orange" type="submit">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>
<script>
    $('.an-role-collapse-btn').click(function() {
        $(this).parents('.an-role-collape-item').toggleClass('active')
    })
    $('.an-sub-collapes-btn').click(function() {
        $(this).parents('.has-sub-collapes').toggleClass('active')
    })
    $(document).on('change', '.roleManagementCheckbox1', function() {
        let isChecked = $(this).prop('checked');
        $(this).parents('.an-role-collape-item').find('input[type="checkbox"]').prop('checked', isChecked);
    });
    $(document).on('change', '.roleManagementCheckbox2', function() {
        let isChecked = $(this).prop('checked');
        $(this).parents('.has-sub-collapes').find('input[type="checkbox"]').prop('checked', isChecked);
    });
    $(document).on('change', '.roleManagementCheckbox', function() {
        let isChecked = $(this).prop('checked');
        let dataCheck = $(this).data('check'); // e.g. "all" or "view"

        $(this)
            .parents('.an-role-collape-item')
            .find('input[type="checkbox"][data-check="' + dataCheck + '"]')
            .prop('checked', isChecked);
    });
    $(document).on('change', '.roleManagementCheckbox3', function() {
        let isChecked = $(this).prop('checked');
        let dataCheck = $(this).data('check'); // e.g. "all" or "view"

        $(this)
            .parents('.has-sub-collapes')
            .find('input[type="checkbox"][data-check="' + dataCheck + '"]')
            .prop('checked', isChecked);
    });
</script>