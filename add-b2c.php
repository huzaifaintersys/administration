<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./b2c-managment.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to B2C Onboarding</h2>
                        <p>Add rule</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Add B2C Onboarding
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Rule name*</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-input-wrap">
                                <textarea></textarea>
                                <label>Rule description</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Fetch PNR
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Office ID*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Queue number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Category number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Email ID*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Mobile number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                        <div class="an-input-wrap select2-wrapper">
                            <select name="countryCode" class="select2">
                                <option value="">Select</option>
                            </select>
                            <label>Language code*</label>
                        </div>
                         </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Move PNR (After Processing)
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Success Office ID*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Success Queue number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Success category number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Failed office ID*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Failed queue number*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Failed category number*</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                        <div class="an-input-wrap select2-wrapper">
                            <select name="countryCode" class="select2">
                                <option value="">Select</option>
                            </select>
                            <label>Customer already exists*</label>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Sessions Creation
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" disabled>
                                    <option value="">Universal express</option>
                                </select>
                                <label>Source</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" >
                                    <option value="">Select</option>
                                </select>
                                <label>Supplier*</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Configuration
                    </h2>
                </div>
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" >
                                    <option value="">Select</option>
                                </select>
                                <label>Onboarding trigger*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2" >
                                    <option value="">Please enter 3 more characters</option>
                                </select>
                                <label>Online affiliate</label>
                            </div>
                        </div>
                         <div class="col-lg-4 col-md-6">
                           <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Online affiliate URL</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mt-3">
                <div class="an-flight-bokking-footer justify-content-end">
                    <button class="an-primary-btn orange" type="submit">Save</button>
                </div>
            </div>

        </form>
    </div>

</div>
<div class="modal fade an-custom-modal" id="assignUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">User Selectoin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12.7275 21.2427L21.2128 12.7574" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M21.2128 21.2426L12.7275 12.7573" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="selected-user-wrapper">
                    <div class="selected-user">
                        <h3>Selected user</h3>
                        <button class="an-primary-btn blue">Clear</button>
                    </div>
                    <div class="selected-content-wrapper">
                        <div class="selected-item">
                            <div class="item">
                                <p>User ID</p>
                                <p>1321689934621564924569</p>
                            </div>
                            <div class="item">
                                <p>User Email</p>
                                <p>lorem@loremipsum.com</p>
                            </div>
                        </div>
                        <div class="selected-item">
                            <div class="item">
                                <p>User name</p>
                                <p>Test person</p>
                            </div>
                            <div class="item">
                                <p>User contact</p>
                                <p>923156499746319933</p>
                            </div>
                        </div>
                        <div class="selected-item">
                            <div class="item">
                                <p>Affiliate ID</p>
                                <p>5236689934621564924569</p>
                            </div>
                            <div class="item">
                                <p>Affiliate type</p>
                                <p>B2B</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 p-0">
                    <div class="an-input-wrap">
                        <input type="text" name="name">
                        <label>Search here</label>
                    </div>
                </div>
                <div class="an-table-wrapper flightTable">
                    <table class="andatatables stripped " id="bookingTable">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>User Email</th>
                                <th>User Name</th>
                                <th>User Contact</th>
                                <th>Affiliate ID</th>
                                <th>Affiliate Type</th>

                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                            <tr>
                                <td>353214687910236</td>
                                <td>lorem@gmial.com</td>
                                <td>Test Person</td>
                                <td>0321 1234567</td>
                                <td>131467879013148793146</td>
                                <td>B2B</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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
    $('#assignUser').click(function() {
        $('#assignUserModal').modal('show')
    })
</script>