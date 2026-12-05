<?php
	include_once "scouts_guides_config_file/scouts_guides_constant.php";
	include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
	include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
	include_once "scouts_guides_library_file/scouts_guides_user.php";
	
    $internal_messages_id = $_REQUEST['internal_messages_id'];
	$member_details_id = $_SESSION['member_details_id'];
	$user_id = $_SESSION['user_id'];
	$fetchMessageObj = new User();
	$fetchInternalMessageById = $fetchMessageObj->fetchInternalMessageById($internal_messages_id);
	$chat_unique_id = $fetchInternalMessageById[0]['chat_unique_id'];
	$fetchChatByUniqueId = $fetchMessageObj->fetchUniqueChatByUniqueId($chat_unique_id);
	$readMessageByChatId = $fetchMessageObj->readMessageByChatId($chat_unique_id, $user_id); //to update read-status
	$fetchMsgOfUser = $fetchMessageObj->fetchMsgOfUserByUserId($user_id);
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
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/plugins/editors/summernote/summernote.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/styling/uniform.min.js"></script>

	<script type="text/javascript" src="assets/js/core/app.js"></script>
	<script type="text/javascript" src="assets/js/pages/mail_list_write.js"></script>

	<script type="text/javascript" src="assets/js/plugins/ui/ripple.min.js"></script>
	<!-- /theme JS files -->
	<!-- Theme JS files -->
	<script type="text/javascript" src="assets/js/core/libraries/jquery_ui/interactions.min.js"></script>
	<script type="text/javascript" src="assets/js/plugins/forms/selects/select2.min.js"></script>

	<script type="text/javascript" src="assets/js/pages/form_select2.js"></script>
	<script type="text/javascript" src="assets/js/pages/form_inputs.js"></script>
	<!-- /theme JS files -->
    <style>
        .sidebar-category {
            background-color: #fff;
            border: 1px solid #ddd;
            -webkit-box-shadow: 0 1px 1px rgb(0 0 0 / 5%);
            box-shadow: 0 1px 1px rgb(0 0 0 / 5%);
            border-radius: 3px;
            margin-bottom: 20px;
        }
        .chat-list .reversed .media-content:not([class*=bg-]) {
            background-color: #f5f5f5;
            border-color: #f5f5f5;
            color: black;
        }
        .note-insert, .note-view{
	        display:none !important;
	    }
	    .note-editing-area{
	        border: 1px solid #dbdbdb;
	    }
	    .note-editable{
	        height: 350px !important;
	    }
	    body, .subject {
            text-transform: none !important;
        }
    </style>
</head>

<body>
	<!-- Main navbar -->
	<?php include_once "scouts_guides_includes_file/main_menu.php"; ?>
	<!-- /main navbar -->
	
	<!-- Page container -->
	<div class="page-container">
		<!-- Page content -->
		<div class="page-content">
			<div class="timeline timeline-left">
				<div class="timeline-container">
					<!-- Messages -->
					<div class="col-md-3">
					    <div class="sidebar-category">
    						<div class="category-title">
    							<span>Chat</span>
    						</div>
                            <?php $user_array = [];
                            foreach($fetchMsgOfUser as $record){
                                $chat_unique_id = $record['chat_unique_id'];
                                if (!in_array($chat_unique_id, $user_array)) {
                                $fetchMsg = $fetchMessageObj->fetchChatByUniqueId($chat_unique_id);
                                $read_status = 'yes';
                                foreach($fetchMsg as $fetchMsg){
                                    if($fetchMsg['read_status'] == 'no' && ($fetchMsg['to_user_id'] == $user_id || $fetchMsg['from_user_id'] == $user_id)){
                                        $read_status = 'no';
                                        break;
                                    }
                                } 
                                array_push($user_array, $chat_unique_id); ?>
    						<div class="category-content no-padding">
    							<ul class="media-list media-list-linked">
    								<li class="media">
    									<a href="add_read_mail.php?internal_messages_id=<?php echo $record['internal_messages_id']; ?>" class="media-link">
    										<div class="media-left"><img src="assets/images/bsg_logo.png" class="img-circle img-md" alt=""></div>
    										<div class="media-body">
    											<span class="media-heading text-semibold"><?php echo $record['subject']; ?></span>
    											<span class="text-size-small text-muted display-block">Chat ID: <?php echo $record['chat_unique_id']; ?></span>
    										</div>
    									
    										<div class="media-right media-middle">
    										    <?php if($read_status == 'yes'){ ?>
    										    <span class="status-mark bg-success"></span>
    										    <?php } else { ?>
    										    <span class="status-mark bg-danger"></span>
    										    <?php } ?>
    										</div>
    									</a>
    								</li>
    							</ul>
    						</div>
    						<?php } } ?>
    					</div>
					</div>
					<div class="col-md-9">
						<div class="timeline-row">

							<div class="panel panel-flat timeline-content">
								<div class="panel-heading">
									<h6 class="panel-title"><?php echo $fetchChatByUniqueId[0]['subject']; ?></h6>
                						<?php if(isset($_REQUEST['auth'])){ if($_REQUEST['auth']=='f'){ ?>
                							<div style="color:red; text-align:center; font-weight:500;">Could not send message. Please try again.</div> <br />
                						<?php } elseif($_REQUEST['auth']=='s'){ ?>
                							<div style="color:green; text-align:center; font-weight:500;">Message sent successfully.</div> <br />
                						<?php }  elseif($_REQUEST['auth']=='closeTicketF'){ ?>
                							<div style="color:red; text-align:center; font-weight:500;">Could not close ticket. Please try again.</div> <br />
                						<?php }  elseif($_REQUEST['auth']=='closeTicketS'){ ?>
                							<div style="color:green; text-align:center; font-weight:500;">Ticket closed for this chat successfully.</div> <br />
                						<?php } } ?>
                					</div>
								<div class="panel-body">
									<ul class="media-list chat-list content-group">
                                        
                                <?php foreach($fetchChatByUniqueId as $record){
                                        $fetchMsgDocumentByChatId = $fetchMessageObj->fetchMsgDocumentByChatId($record['internal_messages_id']);
                                        $created_date = $record['created_date'];
                                        $date = new DateTime($created_date);
                                        // Format the date to display day and time
                                        $formattedDate = $date->format('D, g:i A');
                                        $from_id = $record['from_user_id'];
                                        $fetchMemberDetailsBYID = $fetchMessageObj->fetchMemberDetailsBYID($from_id);
                                        if($user_id == $record['from_user_id']){ ?>
										<li class="media reversed">
											<div class="media-body">
												<div class="media-content"><?php echo $record['message'];?></div>
												<?php if($fetchMsgDocumentByChatId != ''){
												        foreach($fetchMsgDocumentByChatId as $fetchMsgDocumentByChatId){ ?>
												    <a href="attachment_file/<?php echo $fetchMsgDocumentByChatId['attachment_file'];?>" target="_blank"><span class="media-annotation display-block mt-10"><i class="icon-attachment position-left"></i><?php echo $fetchMsgDocumentByChatId['attachment_file'];?></span></a>
												<?php } } ?>
												<span class="media-annotation display-block mt-10"><?php echo $formattedDate;?></span>
											</div>

											<div class="media-right">
											    <?php if($fetchMemberDetailsBYID[0]['passport_photo'] != ''){ ?>
                    						        <img src="../document/passport_photo/<?php echo $fetchMemberDetailsBYID[0]['passport_photo']; ?>" class="img-circle img-md" alt="" style="width: 110px; height: 110px;">
                    						    <?php } else { ?>
                    						        <img src="assets/images/profile2.png" class="img-circle img-md" alt="" style="width: 110px; height: 110px;">
                    						    <?php } ?>
											</div>
										</li>
                                        <?php } else { ?>
										<li class="media">
											<div class="media-left">
												<?php if($fetchMemberDetailsBYID[0]['passport_photo'] != ''){ ?>
                    						        <img src="../document/passport_photo/<?php echo $fetchMemberDetailsBYID[0]['passport_photo']; ?>" class="img-circle img-md" alt="" style="width: 110px; height: 110px;">
                    						    <?php } else { ?>
                    						        <img src="assets/images/profile2.png" class="img-circle img-md" alt="" style="width: 110px; height: 110px;">
                    						    <?php } ?>
											</div>

											<div class="media-body">
												<div class="media-content"><?php echo $record['message'];?></div>
												<?php if($fetchMsgDocumentByChatId != ''){
												        foreach($fetchMsgDocumentByChatId as $fetchMsgDocumentByChatId){ ?>
												    <a href="attachment_file/<?php echo $fetchMsgDocumentByChatId['attachment_file'];?>" target="_blank"><span class="media-annotation display-block mt-10"><i class="icon-attachment position-left"></i><?php echo $fetchMsgDocumentByChatId['attachment_file'];?></span></a>
												<?php } } ?>
												<span class="media-annotation display-block mt-10"><?php echo $formattedDate;?></span>
											</div>
										</li>
                                <?php } } ?>
									</ul>
                                <?php if($fetchChatByUniqueId[0]['chat_status'] != 'deactive'){ ?>
					            <form id="mailForm" action="scouts_guides_actions_file/scouts_guides_user_action.php?f=addReplyMessage" method="POST" enctype="multipart/form-data">
                					<div>
			                    	    <input type="hidden" id="message" name="message">
			                    	    <div class="mail-container-write">
                    						<div class="summernote"></div>
                    						<table>
                        						<tr>
                        						    <td colspan="2">
                										<input type="file" id="fileInput" name="attachment_file[]" class="file-styled" multiple />
                									</td>
                									<td class="text-right"></td>
                        						</tr>
                    						</table>
        									
                    					</div>
                                        <input type="hidden" name="chat_unique_id" value="<?php echo $fetchChatByUniqueId[0]['chat_unique_id']; ?>">
                                        <input type="hidden" name="subject" value="<?php echo $fetchChatByUniqueId[0]['subject']; ?>">
                                        <?php if($fetchChatByUniqueId[0]['from_user_id'] == $user_id){ ?>
                                        <input type="hidden" name="to_user_id" value="<?php echo $fetchChatByUniqueId[0]['to_user_id']; ?>">
                                        <?php } else { ?>
                                        <input type="hidden" name="to_user_id" value="<?php echo $fetchChatByUniqueId[0]['from_user_id']; ?>">
                                        <?php } ?><br><br>
                                        <?php if($fetchChatByUniqueId[0]['from_user_id'] == $user_id){ ?>
    			                    	<a href="scouts_guides_actions_file/scouts_guides_user_action.php?f=closeTicket&chat_unique_id=<?php echo $fetchChatByUniqueId[0]['chat_unique_id']; ?>&internal_messages_id=<?php echo $fetchChatByUniqueId[0]['internal_messages_id']; ?>"><button type="button" class="btn btn-default" style="float:left;"><b><i class="icon-close2"></i>&nbsp;</b>Close Ticket</button></a>
    			                    	<?php } ?>
    			                    	<button type="submit" class="btn btn-default" style="float:right;"><b><i class="icon-circle-right2 position-left"></i></b>Send</button>
					                </div>
					            </form>
					            <?php } else { ?>
					            <h3>Ticket has been closed for this chat.</h3>
					            <?php } ?>
							</div>
						</div>
					</div>
				</div>
				<!-- /messages -->
				</div>
		    </div>
		    <!-- /timeline -->
		</div>
		<!-- /page content -->
	</div>
	<!-- /page container -->
<?php include_once "scouts_guides_includes_file/footer.php"; ?>
</body>
</html><script>
    $(document).ready(function() {
        const editingArea = document.querySelector('.note-editing-area');
        if (editingArea) {
            editingArea.focus();
        }
        $('.summernote').summernote({
            height: 200
        });
    
        $('#mailForm').on('submit', function() {
            var message = $('.summernote').summernote('code');
            if (message === '' || message === '<p><br></p>') {
                alert('Message cannot be empty!');
                event.preventDefault();
                return false;
            }
            $('#message').val(message);
            $('#submitBtn').prop('disabled', true);
            return true;
        });
    });
</script>