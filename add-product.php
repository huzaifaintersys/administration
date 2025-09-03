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
                        <p>Add product master</p>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Add Product Master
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
                            <div class="an-input-wrap ">
                                <textarea></textarea>
                                <label>Rule description</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Select</option>
                                </select>
                                <label>Default language*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="Product type 1">Product type 1</option>
                                    <option value="Product type 2">Product type 2</option>
                                    <option value="Product type 3">Product type 3</option>
                                </select>
                                <label>Product type</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="Product category 1">Product category 1</option>
                                    <option value="Product category 2">Product category 2</option>
                                    <option value="Product category 3">Product category 3</option>
                                </select>
                                <label>Product category</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option>Select</option>
                                </select>
                                <label>Service from*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-images-upload">
                                <div class="upload-block">
                                    <div class="upload-block-input-wrapper">
                                        <label>Upload file*</label>
                                        <span>Upload file</span>
                                        <input type="file" class="image-upload" multiple>
                                    </div>
                                    <small>Note: Upload jpeg/png/SVG with max file size upto 100KB.
                                        Height 850px and Width 500px.</small>
                                    <div class="preview-container"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="">Select</option>
                                </select>
                                <label>Sequence*</label>
                            </div>
                        </div>


                    </div>

                </div>
            </div>
            <div class="an-card content-card">
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-round-radio">
                                <input type="radio" name="radio" value="allcustomers" class="conditionalCheck">
                                <label>All Customers</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-round-radio">
                                <input type="radio" name="radio" value="specificcustomers" class="conditionalCheck">
                                <label>Specific customers</label>
                            </div>
                        </div>
                        <div class="col-lg-12 ">
                            <div class="conditionCheckwrap" data-check="specificcustomers">
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" multiple>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                    </select>
                                    <label>Company</label>
                                </div>
                            </div>
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" >
                                        <option value="">Select</option>
                                        
                                    </select>
                                    <label>Entity</label>
                                </div>
                            </div>
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" >
                                        <option value="">Select</option>
                                    </select>
                                    <label>Affiliate category</label>
                                </div>
                            </div>
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" >
                                         <option value="">Select</option>
                                    </select>
                                    <label>Module profile</label>
                                </div>
                            </div>
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" >
                                        <option value="">Select</option>
                                    </select>
                                    <label>Affiliate type</label>
                                </div>
                            </div>
                            <div class="col-lg-4 p-0">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" >
                                        <option value="">Please enter 3 more characters</option>
                                    </select>
                                    <label>Affiliate name</label>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mt-4">
                            <div class="an-input-wrap select2-wrapper">
                                <select name="countryCode" class="select2">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                </select>
                                <label>Priority*</label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="an-square-radio">
                                <input type="checkbox" value="0">
                                <label>Active</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="an-flight-bokking-footer justify-content-end">
                <button class="an-primary-btn orange" type="submit">Save</button>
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
    $(document).on("change", ".conditionalCheck", function () {
  const value = $(this).val();
  const isRadio = $(this).attr("type") === "radio";

  if (isRadio) {
    // hide all with same name first
    const name = $(this).attr("name");
    $('.conditionalCheck[name="' + name + '"]').each(function () {
      const v = $(this).val();
      $('.conditionCheckwrap[data-check="' + v + '"]').hide();
    });

    // show the one for the checked radio
    if ($(this).is(":checked")) {
      $('.conditionCheckwrap[data-check="' + value + '"]').show();
    }
  } else {
    // checkbox behavior (toggle individually)
    if ($(this).is(":checked")) {
      $('.conditionCheckwrap[data-check="' + value + '"]').show();
    } else {
      $('.conditionCheckwrap[data-check="' + value + '"]').hide();
    }
  }
});

// Run once on page load (so preselected radios/checkboxes show correctly)
$(".conditionalCheck").each(function () {
  $(this).trigger("change");
});

</script>