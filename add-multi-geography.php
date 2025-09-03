<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">
        <div class="an-search-tab-head">
            <div>
                <a href="./multi-geography.php" class="back-btn">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.57 5.92999L3.5 12L9.57 18.07" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M20.4999 12H3.66992" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div>
                        <h2>Back to Multi Geography</h2>
                    </div>
                </a>
            </div>

        </div>
        <form action="">
            <div class="an-card content-card">
                <div class="an-card-head">
                    <h2>
                        Multi Geography Details
                    </h2>
                </div>

                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="an-input-wrap">
                                <input type="text" name="name" required="">
                                <label>Rule name</label>
                            </div>
                        </div>
                        <div class="col-lg-12 ">
                            <div class="an-input-wrap">
                                <textarea></textarea>

                                <label>Disclaimer</label>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <div class="append-geagraphy">
              
            </div>
            <div class="d-flex justify-content-end mb-3">
                <button class="an-icon-simple-btn " type="button" id="addMoreGeography">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M8 12H16" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12 16V8" stroke="#292D32" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Add more
                </button>
            </div>
             <div class="an-card content-card">
                <div class="an-card-body">
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                           <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" required="">
                                        <option value="">Please enter 3 more characters</option>
                                    </select>
                                    <label>Agency*</label>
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
        var counter = 0
        $('#addMoreGeography').click(function() {
            counter++
            $('.append-geagraphy').append(`<div class="an-card content-card">
                    <div class="an-card-head">
                        <h2>
                            Geography (<span></span>)
                        </h2>
                    </div>
                    <div class="an-card-body">
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" required="">
                                        <option value="">Please enter 3 more characters</option>
                                    </select>
                                    <label>Agency*</label>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="an-input-wrap select2-wrapper">
                                    <select name="countryCode" class="select2" required="">
                                        <option value="">Please enter 3 more characters</option>
                                    </select>
                                    <label>Domain*</label>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="an-images-upload">
                                    <div class="upload-block">
                                        <div class="upload-block-input-wrapper">
                                            <label>Icon/Flag*</label>
                                            <span>Choose</span>
                                            <input type="file" class="image-upload" multiple>
                                        </div>
                                        <div class="preview-container"></div>
                                    </div>
                                    <p><b>Note:</b> Upload jpeg/png with max file size up to 5kb.
                                        Height 16px and width 18px.</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="an-input-wrap">
                                    <input type="text" name="name">
                                    <label>English*</label>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="multi-geo-footer">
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
            $('.select2').select2()
        })
        $(document).on('click', '.remove-remark-btn', function(){
             counter -= 1
            $(this).closest('.an-card.content-card').remove()
        })
    });
</script>