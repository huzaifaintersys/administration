<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./product-list.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Product List</h2>
                        <p>Manage transaction</p>
                    </div>
                </a>
            </div>
        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Organization Staff Translation
                    </h2>

                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Default Language</label>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">
                                        Select
                                    </option>
                                    <option value="English">English</option>
                                    <option value="Urdu">Urdu</option>
                                    <option value="Arabic">Arabic</option>
                                    <option value="French">French</option>
                                    <option value="Spanish">Spanish</option>
                                </select>
                                <label>Translate To*</label>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-3">
                            <div class="an-card">
                                <div class="an-card-head">
                                    <h2>Default Language Content</h2>
                                </div>
                                <div class="an-card-body">
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product name</label>
                                    </div>
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product type</label>
                                    </div>
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product category</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mt-3">
                            <div class="an-card">
                                <div class="an-card-head">
                                    <h2>Select Language Content</h2>
                                </div>
                                <div class="an-card-body">
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product name</label>
                                    </div>
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product type</label>
                                    </div>
                                    <div class="an-input-wrap">
                                        <input type="text">
                                        <label>Product category</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 ">
                            <div class="an-flight-bokking-footer justify-content-end">
                                <button class="an-primary-btn orange" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </form>
    </div>

</div>

<?php include('includes/footer.php') ?>
