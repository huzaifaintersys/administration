<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./module-profile.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Module Profile</h2>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        B2B Profile
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Profile name*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap select2-wrapper">
                                <select class="select2" required="">
                                    <option value="">Select</option>
                                </select>
                                <label>Profile type*</label>
                            </div>
                        </div>
                        <div class="col-lg-4"></div>
                         <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Booking engine domain*</label>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Agency admin domain*</label>
                            </div>
                        </div>
                         <div class="col-lg-4"></div>
                        <div class="col-lg-4 col-md-6">
                            <div class="an-images-upload">
                                        <div class="upload-block">
                                            <div class="upload-block-input-wrapper">
                                                <label>Profile logo</label>
                                                <span>Choose</span>
                                                <input type="file" class="image-upload" >
                                            </div>
                                            <div class="preview-container"></div>
                                        </div>
                                    </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col-lg-12">
                <div class="an-flight-bokking-footer justify-content-end">
                    <button class="an-primary-btn orange" type="submit">Save</button>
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