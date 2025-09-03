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
                        Pending Payment
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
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
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="Product 1">Product 1</option>
                                    <option value="Product 2">Product 2</option>
                                    <option value="Product 3">Product 3</option>
                                    <option value="Product 4">Product 4</option>
                                </select>
                                <label>Product</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Pax Name</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                    <option value="City 1">City 1</option>
                                    <option value="City 2">City 2</option>
                                    <option value="City 3">City 3</option>
                                    <option value="City 4">City 4</option>
                                </select>
                                <label>Destination City</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Booking Date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Trip Date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Invoice No</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Invoice Date</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Invoice Status</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap active">
                                <input type="text" class="datepicker" placeholder="Select">
                                <label>Due Date</label>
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
                <table class="andatatables stripped " id="bookingTable1">
                    <thead>
                        <tr>
                            <th>Agency Name</th>
                            <th>Account Code</th>
                            <th>Agency Code</th>
                            <th>Company</th>
                            <th>Entity</th>
                            <th>Wallet Balance</th>
                            <th>Outstanding Dues</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Amadeus Pakistan</td>
                            <td>EH/LPE/1292</td>
                            <td>A0000001772</td>
                            <td>Pakistan Demo Travel Company</td>
                            <td>Pakistan Demo Travel Branch 1</td>
                            <td>PKR 58,523.00</td>
                            <td>PKR 0.00</td>
                        </tr>
                    </tbody>
                </table>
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
                            <th>Booking Id</th>
                            <th>Product</th>
                            <th>Pax Name</th>
                            <th>Destination City</th>
                            <th>Booking Date</th>
                            <th>Trip Date</th>
                            <th>Invoice No.</th>
                            <th>Invoice Date</th>
                            <th>Invoice Status</th>
                            <th>Due Date</th>
                            <th>Booking Amount</th>
                            <th>Pending Amount</th>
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
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>
<?php include('includes/footer.php') ?>
<script>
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
                  <button class="remove-btn" type="button">&times;</button>
                </div>
              `);
                    previewContainer.append(previewItem);
                    $('.pimage-fancybox').fancybox()
                };
                reader.readAsDataURL(file);
            }
        });
        this.value = '';
    });
    $(document).on('click', '.remove-btn', function() {
        $(this).closest('.preview-item').remove();
    });
    var counter = 0
    $('#addMoreGeography').click(function() {
        counter++
        $('.api-type-wrapper').append(`<div class="api-type-item">
                                    <div class="row">
                                        <div class="col-lg-4">
                                              <select class="select2" >
                                                    <option value="">Select</option>
                                              </select>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="an-input-wrap ">
                                                <input type="text" name="name">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <a href="javascript:;" class="remove-remark-btn an-icon-simple-btn">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11.9199 22C17.4199 22 21.9199 17.5 21.9199 12C21.9199 6.5 17.4199 2 11.9199 2C6.41992 2 1.91992 6.5 1.91992 12C1.91992 17.5 6.41992 22 11.9199 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M7.91992 12H15.9199" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                Remove remarks
                                            </a>
                                        </div>
                                    </div>
                                </div>`)

        $('.an-input-wrap input, .an-input-wrap textarea').on('focus', function() {
            // $(this).closest('.an-input-wrap').removeClass('error');
            $(this).closest('.an-input-wrap').addClass('active');
        });

        // On blur, check if the input is empty
        $('.an-input-wrap input, .an-input-wrap textarea').on('blur', function() {
            const $wrap = $(this).closest('.an-input-wrap');
            if ($(this).val().trim() === '') {
                $wrap.removeClass('active');
            } else {
                $wrap.addClass('active');
            }
        });
        $('.select2').select2()
    })
    $(document).on('click', '.remove-remark-btn', function() {
        counter -= 1
        $(this).closest('.api-type-item').remove()
    })
</script>