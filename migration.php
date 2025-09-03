<?php include('includes/header.php') ?>
<title>Universal Express Admin</title>
<?php include('includes/menu.php') ?>
<?php include('includes/sidebar.php') ?>
<div class="an-main-content">

    <div class="an-card-main min-h-100">

        <div class="an-card content-card">
            <div class="an-card-head">
                <h2>
                    Migration Setting
                </h2>
            </div>
            <div class="an-card-body">
                <div class="an-square-radio mb-2">
                    <input type="checkbox" value="0">
                    <label>Migrate Flight Commercial Rule to V2</label>
                </div>
                <div class="an-square-radio mb-2">
                    <input type="checkbox" value="0">
                    <label>Enable Flight Commercial Rule to V2</label>
                </div>
                <p>Once the Flight Commercial Rule V2 is activated then the Flight Commercial Rule V1 can't be used unless this setting is deactivated</p>
                <div class="an-flight-bokking-footer justify-content-end">
                    <button class="an-primary-btn orange" type="submit">Save</button>
                </div>
            </div>
        </div>


    </div>
</div>

<?php include('includes/footer.php') ?>