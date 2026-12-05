<?php 
    $role = $_SESSION['role'];
    $user_id = $_SESSION['user_id'];
    $fetchMemberDetailsObj = new User();
    $fetchUserBYID = $fetchMemberDetailsObj->fetchUserBYID($user_id);
?>
<div class="navbar navbar-default" id="navbar-second" style="border-bottom: 1px solid #ccc;">
	<ul class="nav navbar-nav no-border visible-xs-block">
		<li style="float:left;"><a class="text-center collapsed" data-toggle="collapse" data-target="#navbar-second-toggle"><i class="icon-menu7">&nbsp;&nbsp;&nbsp;&nbsp;FORT KNOX WMS</i></a></li>
	</ul>
	<div class="navbar-collapse collapse" id="navbar-second-toggle">
        <ul class="nav navbar-nav navbar-nav-material navbar-left">
			<li>
				<img src="assets/images/logo_dashboard.png" />
			</li>
		</ul>
        <?php if($role == 'super_admin'){ ?>
	    <ul class="nav navbar-nav navbar-nav-material" style="margin-top:6px;">
			<li><a href="dashboard.php"><i class="icon-home4 position-left"></i>Dashboard</a></li>
			
			<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-copy position-left"></i>Masters  <span class="caret"></span>
				</a>
				<ul class="dropdown-menu width-200">
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-city"></i>State Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_state.php"><i class="icon-add"></i>Add State Master</a></li>
							<li><a href="view_state.php"><i class="icon-eye"></i>View State Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-office"></i>District Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_district.php"><i class="icon-add"></i>Add District Master</a></li>
							<li><a href="view_district.php"><i class="icon-eye"></i>View District Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-user-tie"></i>Designation Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_designation.php"><i class="icon-add"></i>Add Designation Master</a></li>
							<li><a href="view_designation.php"><i class="icon-eye"></i>View Designation Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-graduation2"></i>Education Type Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_education_type_master.php"><i class="icon-add"></i>Add Education Type Master</a></li>
							<li><a href="view_education_type_master.php"><i class="icon-eye"></i>View Education Type Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-home5"></i>District Association Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_district_association_master.php"><i class="icon-add"></i>Add District Association Master</a></li>
							<li><a href="view_district_association.php"><i class="icon-eye"></i>View District Association Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-library2"></i>Local Association Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_local_association.php"><i class="icon-add"></i>Add Local Association Master</a></li>
							<li><a href="view_local_association.php"><i class="icon-eye"></i>View Local Association  Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-trophy3"></i>School/College Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_school.php"><i class="icon-add"></i>Add School/College Master</a></li>
							<li><a href="view_school.php"><i class="icon-eye"></i>View School/College Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="add_student_master.php"><i class="icon-user"></i>Student Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_student_master.php"><i class="icon-add"></i>Add Student Master</a></li>
							<li><a href="view_student.php"><i class="icon-eye"></i>View Student Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-gallery"></i>Gallery</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_gallery.php"><i class="icon-add"></i>Add Gallery</a></li>
							<li><a href="view_gallery.php"><i class="icon-eye"></i>View Gallery</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-bookmark"></i>Publication</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_publication.php"><i class="icon-add"></i>Add Publication</a></li>
							<li><a href="view_publication.php"><i class="icon-eye"></i>View Publication</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class=" icon-grid2"></i>Category</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_category.php"><i class="icon-add"></i>Add Category</a></li>
							<li><a href="view_category.php"><i class="icon-eye"></i>View Category</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-users4"></i>Committees</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_member_list.php"><i class="icon-add"></i>Add Committees</a></li>
							<li><a href="view_member_list.php"><i class="icon-eye"></i>View Committees</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-newspaper2"></i>Scrolling Heading</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_scrolling_heading.php"><i class="icon-add"></i>Add Scrolling Heading</a></li>
							<li><a href="view_scrolling_heading.php"><i class="icon-eye"></i>View Scrolling Heading</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-user-tie"></i>Unit Leader Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_unit_leader.php"><i class="icon-add"></i>Add Unit Leader Master</a></li>
							<li><a href="view_unit_leader.php"><i class="icon-eye"></i>View Unit Leader Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-bookmark3"></i> Badge Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_badge.php"><i class="icon-add"></i> Add Badge Master</a></li>
							<li><a href="view_badge.php"><i class="icon-eye"></i> View Badge Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-trophy4"></i>Achievement Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_achievement.php"><i class="icon-add"></i>Add Achievement Master</a></li>
							<li><a href="view_achievement.php"><i class="icon-eye"></i>View Achievement Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-popout"></i>Subject Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_subject.php"><i class="icon-add"></i>Add Subject Master</a></li>
							<li><a href="view_subject.php"><i class="icon-eye"></i>View Subject Master</a></li>
						</ul>
					</li>
				</ul>
			</li>		
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-checkmark4"></i>&nbsp;Authorization <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
					<li>
						<a href="approval_local_association.php"><i class="icon-library2"></i>Approve Local Association</a>
					</li>
					<li>
						<a href="approval_school.php"><i class="icon-trophy3"></i>Approve School</a>
					</li>
					<li>
						<a href="approval_member.php"><i class="icon-users4"></i>Approve Members</a>
					</li>
					<li>
						<a href="approval_member_exam.php"><i class="icon-medal"></i>Approve Members Exams</a>
					</li>
					<li>
						<a href="approval_member_badges.php"><i class="icon-bookmark3"></i>Approve Members Badges</a>
					</li>
                </ul>
            </li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-cube"></i>&nbsp;Event <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_event.php"><i class="icon-add"></i></i>Add Event</a></li>
					<li><a href="view_event.php"><i class="icon-eye"></i></i>View Event</a></li>
                </ul>
            </li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-users4"></i>&nbsp;Census <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_census.php"><i class="icon-add"></i></i>Add Census</a></li>
					<li><a href="view_census.php"><i class="icon-eye"></i></i>View Census</a></li>
                </ul>
            </li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-bubbles2"></i>&nbsp;Circular <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_circular.php"><i class="icon-add"></i></i>Add Circular</a></li>
					<li><a href="view_circular.php"><i class="icon-eye"></i></i>View Circular</a></li>
                </ul>
            </li>	
			<li>
				<a href="report.php">
					<i class="icon-graph"></i> Reports
				</a>
			</li>
			<li>
				<a href="change_password.php" class="legitRipple"><i class="icon-spell-check"></i> <span>Change Password</span></a>
			</li>
			<li>
				<a href="scouts_guides_logout/index.php" class="legitRipple"><i class="icon-switch2"></i> <span>Logout</span></a>
			</li>
		</ul>
		<?php } elseif($role == 'district_association') { ?>
	     <ul class="nav navbar-nav navbar-nav-material" style="margin-top:6px;">
			<li><a href="dashboard.php"><i class="icon-home4 position-left"></i>Dashboard</a></li>
			
			<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-copy position-left"></i>Masters  <span class="caret"></span>
				</a>
				<ul class="dropdown-menu width-200">
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-graduation2"></i>Education Type Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_education_type_master.php"><i class="icon-add"></i>Add Education Type Master</a></li>
							<li><a href="view_education_type_master.php"><i class="icon-eye"></i>View Education Type Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-library2"></i>Local Association Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_local_association.php"><i class="icon-add"></i>Add Local Association Master</a></li>
							<li><a href="view_local_association.php"><i class="icon-eye"></i>View Local Association  Master</a></li>
						</ul>
					</li>
				</ul>
			</li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-checkmark4"></i>&nbsp;Authorization <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
					<li>
						<a href="approval_school.php"><i class="icon-trophy3"></i>&nbsp;Approve School</a>
					</li>
					<li>
						<a href="approval_member.php"><i class="icon-users4"></i>&nbsp;Approve Members</a>
					</li>
					<li>
						<a href="approval_member_exam.php"><i class="icon-medal"></i>&nbsp;Approve Members Exams</a>
					</li>
					<li>
						<a href="approval_member_badges.php"><i class="icon-bookmark3"></i>&nbsp;Approve Members Badges</a>
					</li>
                </ul>
            </li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-cube"></i> &nbsp;Event <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_event.php"><i class="icon-add"></i></i>Add Event</a></li>
					<li><a href="view_event.php"><i class="icon-eye"></i></i>View Event</a></li>
                </ul>
            </li>
			<li>
				<a href="report.php">
					<i class="icon-graph"></i> Reports
				</a>
			</li>
			<li>
				<a href="change_password.php" class="legitRipple"><i class="icon-spell-check"></i> <span>Change Password</span></a>
			</li>
			<li>
				<a href="scouts_guides_logout/index.php" class="legitRipple"><i class="icon-switch2"></i> <span>Logout</span></a>
			</li>
		</ul>  
		<?php }	elseif($role == 'local_association'){ ?>
	     <ul class="nav navbar-nav navbar-nav-material" style="margin-top:6px;">
			<li><a href="dashboard.php"><i class="icon-home4 position-left"></i>Dashboard</a></li>
			
			<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-copy position-left"></i>Masters <span class="caret"></span>
				</a>
				<ul class="dropdown-menu width-200">
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-graduation2"></i>Education Type Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_education_type_master.php"><i class="icon-add"></i>Add Education Type Master</a></li>
							<li><a href="view_education_type_master.php"><i class="icon-eye"></i>View Education Type Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-trophy3"></i>School/College Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_school.php"><i class="icon-add"></i>Add School/College Master</a></li>
							<li><a href="view_school.php"><i class="icon-eye"></i>View School/College Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-user-tie"></i>Unit Leader Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_unit_leader.php"><i class="icon-add"></i>Add Unit Leader Master</a></li>
							<li><a href="view_unit_leader.php"><i class="icon-eye"></i>View Unit Leader Master</a></li>
						</ul>
					</li>
				</ul>
			</li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-checkmark4"></i>&nbsp;Authorization <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
					<li>
						<a href="approval_member.php"><i class="icon-users4"></i>&nbsp;Approve Members</a>
					</li>
					<li>
						<a href="approval_member_exam.php"><i class="icon-medal"></i>&nbsp;Approve Members Exams</a>
					</li>
					<li>
						<a href="approval_member_badges.php"><i class="icon-bookmark3"></i>&nbsp;Approve Members Badges</a>
					</li>
                </ul>
            </li>		
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-cube"></i> &nbsp;Event <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_event.php"><i class="icon-add"></i></i>Add Event</a></li>
					<li><a href="view_event.php"><i class="icon-eye"></i></i>View Event</a></li>
                </ul>
            </li>
			<!--<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-cube"></i> Event<span class="caret"></span>
				</a>
				<ul class="dropdown-menu width-200">
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-clipboard2"></i>Exams & Camps</a>
						<ul class="dropdown-menu width-200" style="left: auto; right: 100%; top: 0;">
							<li><a href="#"><i class="icon-add"></i> Add Schedule Exam/Camp</a></li>
							<li><a href="#"><i class="icon-eye"></i> View Exam/Camp</a></li>
						</ul>
					</li>	
				</ul>
			</li>-->	
			<li>
				<a href="report.php">
					<i class="icon-graph"></i> Reports
				</a>
			</li>
			<li>
				<a href="change_password.php" class="legitRipple"><i class="icon-spell-check"></i> <span>Change Password</span></a>
			</li>
			<li>
				<a href="scouts_guides_logout/index.php" class="legitRipple"><i class="icon-switch2"></i> <span>Logout</span></a>
			</li>
		</ul>
		<?php }	elseif($role == 'school') { ?>
	     <ul class="nav navbar-nav navbar-nav-material" style="margin-top:6px;">
			<li><a href="dashboard.php"><i class="icon-home4 position-left"></i>Dashboard</a></li>
			
			<li class="dropdown">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<i class="icon-copy position-left"></i>Masters  <span class="caret"></span>
				</a>
				<ul class="dropdown-menu width-200">
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-graduation2"></i>Education Type Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_education_type_master.php"><i class="icon-add"></i>Add Education Type Master</a></li>
							<li><a href="view_education_type_master.php"><i class="icon-eye"></i>View Education Type Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="add_student_master.php"><i class="icon-user"></i>Student Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_student_master.php"><i class="icon-add"></i>Add Student Master</a></li>
							<li><a href="view_student.php"><i class="icon-eye"></i>View Student Master</a></li>
						</ul>
					</li>
					<li class="dropdown-submenu">
						<a href="#"><i class="icon-user-tie"></i>Unit Leader Master</a>
						<ul class="dropdown-menu width-200">
							<li><a href="add_unit_leader.php"><i class="icon-add"></i>Add Unit Leader Master</a></li>
							<li><a href="view_unit_leader.php"><i class="icon-eye"></i>View Unit Leader Master</a></li>
						</ul>
					</li>
					
				</ul>
			</li>
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-cube"></i> &nbsp;Event <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_event.php"><i class="icon-add"></i></i>Add Event</a></li>
					<li><a href="view_event.php"><i class="icon-eye"></i></i>View Event</a></li>
                </ul>
            </li>
			<li>
				<a href="report.php">
					<i class="icon-graph"></i> Reports
				</a>
			</li>
			<li>
				<a href="change_password.php" class="legitRipple"><i class="icon-spell-check"></i> <span>Change Password</span></a>
			</li>
            <li>
               <a href="scouts_guides_logout/index.php" class="legitRipple"><i class="icon-switch2"></i> <span>Logout</span></a>
            </li>
		</ul>
		<?php } elseif($role == 'member'){ ?>
	    <ul class="nav navbar-nav navbar-nav-material">
			<!-- Main -->
			<li><a href="member_dashboard.php"><i class="icon-home4 position-left"></i> Dashboard</a></li>	
			<li>
				<a href="add_badge_member.php"><i class="icon-bookmark3"></i> Badge Master</a>
			</li>
			<li>
				<a href="view_member_achievements.php"><i class="icon-medal-star"></i> Achievements Master</a>
			</li><!--	
			<li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="icon-bubble-dots4"></i> &nbsp;Ticketing Portal <span class="caret"></span></a>
                <ul class="dropdown-menu width-200">
                    <li><a href="add_mail.php"><i class="icon-add"></i></i>Create New Ticket</a></li>
					<li><a href="view_message.php"><i class="icon-eye"></i></i>View All Ticket</a></li>
                </ul>
            </li>-->
			<li>
				<a href="print_member_details.php?member_details_id=<?php echo $_SESSION['member_details_id'];?>">
					<i class="icon-graph"></i> <span>Progress Card</span>
				</a>
			</li>
			<li>
				<a href="change_password.php" class="legitRipple"><i class="icon-spell-check"></i> <span>Change Password</span></a>
			</li>
			<li>
				<a href="scouts_guides_logout/index.php" class="legitRipple"><i class="icon-switch2"></i> <span>Logout</span></a>
			</li>
		</ul>
		<?php } ?>
	</div>
</div>
<span class="user_name" style="float:right;padding-right:15px;background:#fff;font-weight:600;padding-top:5px;">LOGGED-IN USER : <?php echo strtoupper($fetchUserBYID[0]['user_name']); ?> | ROLE: <?php echo strtoupper(str_replace('_', ' ', $role)); ?>

</span>
