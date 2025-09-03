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
                        <h2>Back to Destination Configuration</h2>
                        <!-- <p>Add Payment Collection</p> -->
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Destination Details
                    </h2>

                </div>
                <div class="an-card-body">
                    <div class="row">

                        <div class="col-md-8 col-lg-8">
                            <div class="an-input-wrap select2-wrapper">
                                <input type="text" name="name" required="">
                                <label>Rule Name</label>

                            </div>
                        </div>
                        <div class="col-md-8 col-lg-8">
                            <div class="an-input-wrap select2-wrapper">
                                <Textarea type="text" name="name" required=""></Textarea>
                                <label>Rule Description</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Search Form
                    </h4>
                    <div class="an-card-body">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">

                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select>
                                    <label>Mandatory Countries</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">

                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select>
                                    <label>Type</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">

                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select>
                                    <label>Prohibited Countries</label>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">

                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select>
                                    <label>Type</label>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Prohibited Via Points
                    </h4>

                    <div class="an-card-body">
                        <div class="row">

                            <div class="col-md-8 col-lg-8">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select> <label>Countries</label>

                                </div>
                            </div>
                            <div class="col-md-8 col-lg-8">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2">
                                        <option value="">
                                            Search
                                        </option>
                                    </select> <label>Airports</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Search Form - Top Flight Destination
                    </h4>
                    <div class="an-card-body">
                        <label>From Airport</label>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div id="fromAirportContainer">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>From Airport</label>
                                        </div>
                                        <div class="col-lg-4 col-md-4 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>Airport Sequence</label>
                                        </div>
                                        <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper">
                                            <button class="addItem2" type="button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <label>To Airport</label>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div id="toAirportContainer">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>From Airport</label>
                                        </div>
                                        <div class="col-lg-4 col-md-4 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>Airport Sequence</label>
                                        </div>
                                        <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper">
                                            <button class="addItem2" type="button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Hotel Search Form
                    </h4>
                    <div class="an-card-body">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Search</option>
                                </select>
                                <label>Search From Type </label>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div id="hotelfromAirportContainer">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>From Airport</label>
                                        </div>
                                        <div class="col-lg-4 col-md-4 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>Airport Sequence</label>
                                        </div>
                                        <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper align-center">
                                            <a href="#">Select All City</a>
                                        </div>
                                        <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper">
                                            <button class="addItem2" type="button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Search Form - Top Package Form
                    </h4>
                    <div class="an-card-body">
                        <label>From Airport</label>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div id="fromtopAirportContainer">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>From Airport</label>
                                        </div>
                                        <div class="col-lg-4 col-md-4 an-input-wrap select2-wrapper">
                                            <select name="countryCode" class="select2">
                                                <option value="">Search</option>
                                            </select>
                                            <label>Airport Sequence</label>
                                        </div>
                                        <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper">
                                            <button class="addItem2" type="button">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="an-table-wrapper flightTable">
                <div class="">
                    <h4>
                        Customer Mapping
                    </h4>
                  <div class="an-card-body">
    <div class="row">
        <div class="col-lg-6 col-md-6 radio-btn">
            <div class="radio-btn">
                <input type="radio" name="customerType" id="allCustomer" value="all">
                <label for="allCustomer">All Customer</label>
            </div>
            <div class="radio-btn">
                <input type="radio" name="customerType" id="specificCustomer" value="specific">
                <label for="specificCustomer">Specific Customer</label>
            </div>
        </div>
    </div>

    <!-- All Customer Section -->
    <div class="row" id="all-customer">
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Priority</label>
        </div>
    </div>

    <!-- Specific Customer Section -->
    <div class="row" id="Specific-customer" style="display: none;">
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Company</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Entity</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Affiliate Category</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Module Profile</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Affiliate Type</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Affiliate Name</label>
        </div>
        <div class="col-lg-6 col-md-6 an-input-wrap select2-wrapper">
            <select name="countryCode" class="select2">
                <option value="">Search</option>
            </select>
            <label>Priority</label>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <input type="checkbox" name="" id=""> Active
        </div>
    </div>
</div>

                </div>

            </div>
            <div class="an-flight-bokking-footer justify-content-end mt-2">
                <button class="an-primary-btn orange" type="submit">Save </button>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>

<script>
$(document).on("click", ".addItem2", function() {
    const newRow = `
        <div class="row">
            <div class="col-lg-4 col-md-6 an-input-wrap select2-wrapper">
                <select name="countryCode" class="select2">
                    <option value="">Search</option>
                </select>
                <label>From Airport</label>
            </div>
            <div class="col-lg-4 col-md-4 an-input-wrap select2-wrapper">
                <select name="countryCode" class="select2">
                    <option value="">Search</option>
                </select>
                <label>Airport Sequence</label>
            </div>
            <div class="col-lg-2 col-md-2 an-input-wrap select2-wrapper">
                <button class="removeItem" type="button">-</button>
            </div>
        </div>
    `;

    // Find the closest container and append the row
    $(this).closest(
            "#fromAirportContainer, #fromtopAirportContainer, #toAirportContainer , #hotelfromAirportContainer")
        .append(newRow);

    // Re-init select2 if you're using it
    $(".select2").select2();
});

// Remove row
$(document).on("click", ".removeItem", function() {
    $(this).closest(".row").remove();
});

$(document).ready(function () {
    // Default view
    $('#all-customer').show();
    $('#Specific-customer').hide();

    $('input[name="customerType"]').on('change', function () {
        const selectedValue = $(this).val();

        if (selectedValue === 'all') {
            $('#all-customer').show();
            $('#Specific-customer').hide();
        } else if (selectedValue === 'specific') {
            $('#all-customer').hide();
            $('#Specific-customer').show();
        }
    });
});

</script>