<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">
    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./region-setting.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5"
                            stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10"
                            stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Region Setting</h2>
                        <!-- <p>Add Payment Collection</p> -->
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Region
                    </h2>

                </div>
                <div class="an-card-body">
                    <div class="row">

                        <div class="col-md-4 col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <input type="text" name="name" required="">
                                <label>Region Name</label>

                            </div>
                        </div>
                        <div class="col-md-4 col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <input type="text" name="name" required="">
                                <label>Region Code</label>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-table-wrapper flightTable">
                <div class="an-table-card-head float-right">
                    <div class="table-search-warapper">
                        <div class="an-seach-input ">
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
                            <th> <input type="checkbox" name="" id="">
                            </th>
                            <th>country Code</th>
                            <th>country Name</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <input type="checkbox" name="" id="">
                            </td>
                            <td>Airsal</td>
                            <td>
                                Pakistan
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="an-flight-bokking-footer justify-content-end mt-2">
                <div class="">
                    <input type="checkbox" name="Activerule" id="">
                    <label for="activerule">Active Rule</label>
                </div>
                <button class="an-primary-btn orange" type="submit">Save </button>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>