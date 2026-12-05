<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- Title and Meta Tags with Favicon Icon -->
	<?php include_once "scouts_guides_includes_file/title.php"; ?>
	<!-- Title and Meta Tags with Favicon Icon -->
	
	<!-- Global stylesheets -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
	<link href="assets/css/icons/icomoon/styles.css" rel="stylesheet" type="text/css">
	<link href="assets/css/bootstrap.css" rel="stylesheet" type="text/css">
	<link href="assets/css/core.css" rel="stylesheet" type="text/css">
	<link href="assets/css/components.css" rel="stylesheet" type="text/css">
	<link href="assets/css/colors.css" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
	<script type="text/javascript" src="assets/js/plugins/loaders/pace.min.js"></script>
	<script type="text/javascript" src="assets/js/core/libraries/jquery.min.js"></script>
	<script type="text/javascript" src="assets/js/core/libraries/bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/loaders/blockui.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/nicescroll.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/drilldown.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/formatter.min.js"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>
		<script type="text/javascript" src="assets/js/core/libraries/jasny_bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/autosize.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/formatter.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/typeahead.bundle.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/typeahead/handlebars.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/passy.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/inputs/maxlength.min.js"></script>

	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_layouts.js"></script>
	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
</head>

<body>

    <?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
    
	<!-- Page container -->
	<div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<!-- Main content -->
			<div class="content-wrapper">
                
				<!-- Dashboard content -->
				<div class="row">
					<div class="col-lg-12">
						<!-- Basic layout-->
						
							<div class="panel panel-flat">
							<center>
								<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
									<div style="color:red; text-align:center; font-weight:500;">Oops there was an error in adding Publication. Please contact technical support
									</div>
								<?php } elseif($_REQUEST['auth']=='s'){ ?>
									<div style="color:green; text-align:center; font-weight:500;">Publication added successfully.
									</div>
								<?php } } ?></center>
							    
								<form action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addPublication" method="POST" enctype="multipart/form-data">
								<div class="panel-body">
								    <div class="well well-sm">
					                    <div class="tooltip top in" style="display: block; position: relative; margin: 0; padding: 0; z-index: 100;">
											<div class="tooltip-inner" style="max-width: none;">
												ADD PUBLICATION
											</div>
											<div class="tooltip-arrow" style="bottom: -4px;"></div>
										</div>
									</div><br>
									<table class="table table-bordered" id="documents">
                                        <thead>
                                            <tr>
                                                <th>Year</th>
                                                <th>
                                                    Image
                                                    (Accepted formats: .png, .jpg, .jpeg)
                                                </th>
                                                <th>Document (Only PDF)</th>
                                                <th>Description</th>
                                                <th>Date</th>
                                                <th width="80">Action</th>
                                            </tr>
                                        </thead>
                                    
                                        <tbody>
                                            <tr>
                                    
                                                <!-- Year -->
                                                <td>
                                                    <select class="form-control year_select"
                                                            name="year[]"
                                                            required>
                                                        <option value="">Select Year</option>
                                                    </select>
                                                </td>
                                    
                                                <!-- Image -->
                                                <td>
                                                    <input type="file"
                                                           class="form-control image_path"
                                                           name="image_path[]"
                                                           accept=".png,.jpg,.jpeg,image/*"
                                                           required>
                                    
                                                    <p class="fileInfo"
                                                       style="margin-top:8px; font-size:14px;"></p>
                                                </td>
                                    
                                                <!-- PDF -->
                                                <td>
                                                    <input type="file"
                                                           class="form-control"
                                                           name="document_path[]"
                                                           accept=".pdf"
                                                           required>
                                                </td>
                                    
                                                <!-- Description -->
                                                <td>
                                                    <textarea class="form-control"
                                                              name="description[]"
                                                              placeholder="Enter Description"></textarea>
                                                </td>
                                                <td>
                                                    <input type="date"
                                                           class="form-control"
                                                           name="date[]"
                                                           required>
                                                </td>
                                    
                                                <!-- Action -->
                                                <td>
                                                    <button type="button"
                                                            class="btn btn-primary addrow">
                                                        +
                                                    </button>
                                                </td>
                                    
                                            </tr>
                                        </tbody>
                                    </table>
									<div class="clearfix"></div>
									<p>&nbsp;</p>
									<div class="text-right">
										<input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>" required>
										<input type="submit" class="btn btn-primary"  value="Submit">
									</div>
								</div>
							</div>
						</form>
						<!-- /basic layout -->
					</div>
				</div>
				<!-- /dashboard content -->
				
			</div>
			<!-- /main content -->

		</div>
		<!-- /page content -->

	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html>
<script>

// ==============================
// Load Years Dropdown
// ==============================
function loadYears(selectElement) {

    let currentYear = new Date().getFullYear();

    $(selectElement).html(
        '<option value="">Select Year</option>'
    );

    // Last 6 years
    for (let i = 0; i < 6; i++) {

        let year = currentYear - i;

        $(selectElement).append(
            '<option value="' + year + '">' +
            year +
            '</option>'
        );
    }
}

// Initial load
loadYears('.year_select');



// ==============================
// Image Compression
// ==============================
$(document).on('change', '.image_path', function () {

    const input = this;
    const file = input.files[0];

    if (!file) return;

    const fileInfo =
        $(input).closest('td').find('.fileInfo');

    // Validate image
    if (!file.type.startsWith('image/')) {

        alert('Please select an image file');

        input.value = '';

        fileInfo.html('');

        return;
    }

    // Original size
    let sizeKB = (file.size / 1024).toFixed(2);

    fileInfo.html(
        "Original Size: " + sizeKB + " KB"
    );

    const reader = new FileReader();

    reader.onload = function (event) {

        const img = new Image();

        img.src = event.target.result;

        img.onload = function () {

            const canvas =
                document.createElement('canvas');

            const ctx =
                canvas.getContext('2d');

            let maxWidth = 800;

            let width = img.width;
            let height = img.height;

            // Resize image
            if (width > maxWidth) {

                let scale = maxWidth / width;

                width = maxWidth;
                height = height * scale;
            }

            canvas.width = width;
            canvas.height = height;

            ctx.drawImage(
                img,
                0,
                0,
                width,
                height
            );

            // Compress image
            canvas.toBlob(function (blob) {

                let compressedSize =
                    (blob.size / 1024).toFixed(2);

                fileInfo.html(
                    "Original Size: " +
                    sizeKB +
                    " KB<br>Compressed Size: " +
                    compressedSize +
                    " KB"
                );

                // Create compressed file
                let newFile = new File(
                    [blob],
                    file.name.replace(
                        /\.[^/.]+$/,
                        ""
                    ) + ".jpg",
                    {
                        type: 'image/jpeg'
                    }
                );

                // Replace original file
                let dataTransfer =
                    new DataTransfer();

                dataTransfer.items.add(newFile);

                input.files =
                    dataTransfer.files;

            }, 'image/jpeg', 0.7);

        };
    };

    reader.readAsDataURL(file);

});



// ==============================
// Add Row
// ==============================
$(document).on('click', '.addrow', function () {

    let cloned_row =
        $(this).closest('tr').clone();

    // Clear fields
    cloned_row.find('input').val('');

    cloned_row.find('textarea').val('');

    cloned_row.find('select').val('');

    cloned_row.find('.fileInfo').html('');

    // Change + button to -
    cloned_row.find('.addrow')
        .removeClass('addrow btn-primary')
        .addClass('remove btn-danger')
        .text('-');

    // Append row
    $('#documents tbody').append(cloned_row);

    // Reload year dropdown in new row
    loadYears(
        $('#documents tbody tr:last')
        .find('.year_select')
    );

});



// ==============================
// Remove Row
// ==============================
$(document).on('click', '.remove', function () {

    $(this).closest('tr').remove();

});

</script>