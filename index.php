<html id="iFrame-main-container" lang="en" ng-app="app" ng-controller="controller">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />

	<title>Task House</title>
	<link rel="icon" type="image/gif" href="../images/vbnTabIcon.png" />
	<link rel="stylesheet" type="text/css" href="../assets/css/globalCSS.css">
	<link rel="stylesheet" type="text/css" href="../assets/css/chat.css">
	<link rel="stylesheet" type="text/css" href="../assets/css/responsive.css">
	<link rel="stylesheet" type="text/css" href="../assets/scss/style.css">
	<script type="text/javascript" src="../assets/js/slider.js"></script>
	<script src="/socket.io/socket.io.js"></script>
	<script type="text/javascript" src="../assets/moment/moment.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.43/moment-timezone-with-data.min.js"></script>
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment.js" integrity="sha512-3CuraBvy05nIgcoXjVN33mACRyI89ydVHg7y/HMN9wcTVbHeur0SeBzweSd/rxySapO7Tmfu68+JlKkLTnDFNg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
	<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script> -->

	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.0.4/popper.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.0/jquery.min.js"></script>
	<script type="text/javascript" src="https://task-virtualbiznest.com/MyAlert/myAlert.js"></script>
	<script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

	<link rel="stylesheet" type="text/css" href="../assets/css/index.css">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-xVVam1KS4+Qt2OrFa+VdRUoXygyKIuNWUUUBZYv+n27STsJ7oDOHJgfF0bNKLMJF" crossorigin="anonymous">
	<script type="text/javascript" src="../assets/PLUGINS/angular/angular.min.js"></script>
	<script type="text/javascript" src="../assets/PLUGINS/angular/angular-route.min.js"></script>
	<script type="text/javascript" src="../assets/controller/accountant.js"></script>
	<script type="text/javascript" src="../assets/js/index.js"></script>


	<!-- <link rel="stylesheet" type="text/css" href="vaview.css"> -->
	<link href="https://fonts.googleapis.com/css?family=Karla|Karla:Bold|Poppins|Poppins:600&amp;display=swap" rel="stylesheet">

	<link rel="stylesheet" type="text/css" href="https://task-virtualbiznest.com/MyAlert/myAlert.css">




	<style>
		title {
			text-transform: uppercase;
		}

		.table-responsive table thead th {
			background: white;
			color: black;
		}

		.table-responsive table tbody td {
			font-size: 12px;
		}

		body {
			font-family: Karla, sans-serif;
		}

		.AdminContainer {
			position: absolute;
			z-index: -1;
			top: 0;
			left: 0;
			width: 100%;
		}

		@keyframes popupAnimation {
			from {
				margin-top: 0px;
			}

			to {
				margin-top: 40px;
			}
		}

		.popup-main-container {
			width: 100%;
			z-index: 2;
			padding-top: 130px;
			height: 100vh;
			background: rgba(0, 0, 0, .5);
			position: fixed;
			display: none;
		}

		.popup-panel {
			width: 36%;
			height: 400px;
			background: #fff;
			box-shadow: 2px 2px 5px rgba(0, 0, 0, .1);
			margin: 40px auto;
			border: 1px solid rgba(0, 0, 0, .2);
			animation: popupAnimation .5s;
			border-radius: 5px;
		}

		.va-newtasks-header {
			width: 90%;
			height: 50px;
			border-bottom: 2px solid #9999ff;
		}

		.divtasks-Container {
			width: 90%;
			height: 80px;
			border-bottom: 2px solid #9999ff;
			margin-top: 10px;
		}

		.data-container {
			float: left;
			margin-left: 10px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
			font-size: 13px;
		}

		.newtaskclass::-webkit-scrollbar {
			display: none;
		}

		.hideScrollbars::-webkit-scrollbar {
			display: none;
		}

		/* width */
		::-webkit-scrollbar {
			width: 7px;
		}

		/* Track */
		::-webkit-scrollbar-track {
			background: #f1f1f1;
		}

		/* Handle */
		::-webkit-scrollbar-thumb {
			background: #888;
		}

		/* Handle on hover */
		::-webkit-scrollbar-thumb:hover {
			background: #555;
		}

		.popup-main-container2 {
			width: 100%;
			z-index: 9999;
			padding-top: 130px;
			height: 100vh;
			background: rgba(0, 0, 0, .5);
			position: fixed;
			display: none;
		}

		.breakTimeModalNewBody {
			width: 350px;
			height: 240px;
			background: #fff;
			position: relative;
			top: 40%;
			left: 50%;
			transform: translate(-50%, -50%);
			border-radius: 7px;
			animation-name: expand;
			animation-duration: .5s;
		}

		@keyframes expand {
			from {
				margin: 20%
			}

			to {
				margin: 0%
			}
		}

		.textAreaPlaceholderDesign {
			width: 100%;
			height: 200px;
			outline: none;
			resize: none;
			padding: 3px;
			border: 1px solid #ccc;
			font-size: 13px;
		}

		.textAreaPlaceholderDesign::placeholder {
			color: grey;
			font-size: 13px;
		}

		#mydiv {
			margin: 0 auto;
			position: absolute;
			z-index: 9;
			background-color: #fff;
			text-align: center;
			top: 60%;
			left: 50%;
			transform: translate(-50%, -50%);
			border: 1px solid grey;
			width: 800px;
			height: 600px;
			border-radius: 3px;
			box-shadow: 1px 1px 7px grey;
			display: none;
		}

		#mydiv #searchDateForAttendanceId {
			margin: 10px 0 10px 15px;
			float: left;
			outline: none;
			font-size: 13px;
			padding: 3px;
			border: 1px solid #ccc;
			color: grey;
			border-radius: 3px;
		}

		#mydiv .tableContainer {
			width: 100%;
			overflow: auto;
			margin: 0;
			height: auto;
		}

		#mydiv .tableContainer::-webkit-scrollbar {
			display: none;
		}

		#mydiv table {
			width: 100%;
			text-align: center
		}

		#mydiv table thead tr th {
			border: 1px solid #ccc;
			font-size: 13px;
		}

		#mydiv table tbody tr {
			color: grey;
		}

		#mydiv table tbody tr td {
			/*border-bottom: 1px solid #ccc;font-size: 13px;*/
			border-bottom: 1px solid #ccc;
			font-size: 13px;
		}

		#mydiv table tbody tr:hover {
			background: grey;
			color: white;
		}

		#mydivheader {
			padding: 10px;
			cursor: move;
			z-index: 10;
			background: #00598e;
			color: #fff;
			border-top-left-radius: 3px;
			border-top-right-radius: 3px;
		}

		.popup-main-container-requestedtime {
			width: 100%;
			z-index: 2;
			padding-top: 130px;
			height: 100vh;
			background: rgba(0, 0, 0, .5);
			position: fixed;
			display: none;
		}

		.popup-panel-requestedtime {
			width: 36%;
			height: 400px;
			background: #fff;
			box-shadow: 2px 2px 5px rgba(0, 0, 0, .1);
			margin: 40px auto;
			border: 1px solid rgba(0, 0, 0, .2);
			animation: popupAnimation .5s;
			border-radius: 5px;
		}

		.popup-main-container-newaccount {
			width: 100%;
			z-index: 2;
			padding-top: 130px;
			height: 100vh;
			background: rgba(0, 0, 0, .5);
			position: fixed;
			display: none;
		}

		.popup-panel-newaccount {
			width: 20%;
			height: 250px;
			background: #fff;
			box-shadow: 2px 2px 5px rgba(0, 0, 0, .1);
			margin: 40px auto;
			margin-top: 150px;
			border: 1px solid rgba(0, 0, 0, .2);
			animation: popupAnimation .5s;
			border-radius: 5px;
		}
	</style>

	<script>
		$(document).ready(function() {
			$('[data-toggle="tooltip"]').tooltip();

			$('[data-toggle="tooltip"]').on('click', function() {
				$(this).tooltip('hide');
			});
		});
	</script>

</head>

<body data-ng-init="getUserID('<?php echo $_GET['id'] ?>') ; getvaID('<?php echo $_GET['id'] ?>') || get_IP_address()" style="background: #73BFE5">

	<div class="popup-main-container2" id="myLoader">
		<center>
			<img ng-src="../images/senderLoader.gif" style="margin: 250px auto; height: 100px">
		</center>
	</div>

	<div>
		<!-- Naa Dre Ang Custom Alert Ambot Nganung Dre Naku ni Gi Butang. -->
		<div id="successAlert" class="alert alert-success" style="position:fixed;right:15px;bottom: 20px;padding: 10px 30px;display:none;z-index:1100">
			<small><i class="fa fa-check-circle" aria-hidden="true"></i> {{alertMessage}}</small>
		</div>
		<div id="infoAlert" class="alert alert-info" style="position:fixed;right:15px;bottom: 20px;padding: 10px 30px;display:none;z-index:1100">
			<small><i class="fa fa-info-circle" aria-hidden="true"></i> {{alertMessage}}</small>
		</div>
		<div id="warningAlert" class="alert alert-warning" style="position:fixed;right:15px;bottom: 20px;padding: 10px 30px;display:none;z-index:1100">
			<small><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{alertMessage}}</small>
		</div>
		<div id="dangerAlert" class="alert alert-danger" style="position:fixed;right:15px;bottom: 20px;padding: 10px 30px;display:none;z-index:1100">
			<small><i class="fa fa-times-circle" aria-hidden="true"></i> {{alertMessage}}</small>
		</div>

		<div class="mainContainer">
			<!--#9999ff-->
			<div class="topNavigation" style="background: url('../images/headerVA.png');background-size: cover;">
				<div class="logoContainer">
					<img src="../images/userHeaderVA.png">
				</div>

				<!-- marquee -->
				<div class="marqueeContainer" ng-init="getquotes()">
					<marquee>
						<span>{{ disquotes }}</span>
					</marquee>
				</div>

				<!--Top Right Navigation -->
				<div class="main-top_right_navigation_container">
					<div id="hidden_toggle_button" class="top_right_navigation_container hide">
						<p style="color:#fff;font-size: 25px"> <i class="fa fa-align-justify"></i> </p>
					</div>

					<div class="top_right_navigation_container" ng-init="getImage()">
						<p><i>
								<div><img ng-src="../images/{{salesImage}}" style="width: 40px ; height: 35px ; background: white ; border-radius: 50% ; cursor: pointer" id="profileId"></div>
							</i></p>
					</div>
					<div id="profileDropdown" class="topRightNavigationDropdownContainer" style="right: 13px;display:none ; width: 100px">
						<!--<a href="#profile" ng-click="getupdatedImage()">
                                <div class="topRightNavigationDropdownContent">
                                        <center><b>Profile</b></center>
                                </div>
                            </a>-->
						<a>
							<div class="topRightNavigationDropdownContent" ng-click="logout()">
								<center><b>Logout</b></center>
							</div>
						</a>

						<a href="#journal">
							<div class="topRightNavigationDropdownContent">
								<center><b>Journal</b></center>
							</div>
						</a>
					</div>
					<div class="top_right_navigation_container" style="padding-top: 25px;padding-right: 0px;">
						<button ng-init="getAllSchedules()" data-toggle="tooltip" title="New Attendance" class="btn btn-default btn-sm" style="color: #fff;font-size: 20px;box-shadow: none;"> <i ng-click="getLastInsertedSetSchedule()" data-toggle="modal" data-target="#revampAttendanceModal" class="fa fa-clock"></i> </button>
					</div>
					<!-- <div class="top_right_navigation_container" style="padding-top: 25px;padding-right: 0px;">
                        <button ng-click="getdtr()" data-toggle="tooltip" title="Attendance" class="btn btn-default btn-sm" style="color: #fff;font-size: 20px;box-shadow: none;"> <i data-toggle="modal" data-target="#clockinModal" class="fa fa-calendar"></i> </button>
                    </div> -->
				</div>
			</div>

			<!--Side Bar Navigation -->
			<div class="sidebar_navigation_container" style=" height:94vh; top:63px; background: #00598E; color: #fff; padding-left: 15px;">
				<!-- <div style="border-bottom: 2px solid #00958E ; height: 70px">
                    <div style="width: 20% ; height: 70px ; float: left">
                        <div style="width: 100% ; height: 13px"></div>

                        <img style="width: 100% ; height: 44px ; border-radius: 100%" ng-src="../images/{{salesImage}}">

                        <div style="width: 100% ; height: 13px"></div>
                    </div>

                    <div style="width: 80% ; height: 70px ; float: left">
                        <div style="width: 100% ; height: 35px ">
                            <div style="height: 13px"></div>
                            <span style="margin-left: 10px ; font-size: 12px">
                                {{fullname}}
                            </span>
                        </div>
                        <div style="width: 100% ; height: 35px">
                            <span style="margin-left: 10px ; font-size: 12px">
                                Accountant
                            </span>

                        </div>
                    </div>
                </div> -->

				<div class="navigationProfileContainer">
					<img ng-src="../images/{{salesImage}}">
					<div class="nameContainer" title="{{fullname}}">
						<span> {{fullname}} </span>
					</div>
					<div class="positionContainer">
						<span> ACCOUNTANT </span>
					</div>
				</div>

				<a href="#welcome">
					<div id="welcome_sidebar_button" class="sidebar_button active">
						<p> <i class="fa fa-handshake"></i> Welcome </p>
					</div>
				</a>

				<a href="#dtr_view">
					<div id="dtr_sidebar_button" class="sidebar_button active">
						<p> <i class="fa fa-calendar"></i> DTR </p>
					</div>
				</a>

				<!-- Human Resources -->
				<script>
					$(document).ready(function() {
						$('#humanResourcesSideBarDropDownContainer').hide();

						$("#humanResourcesButtonID").click(function() {
							$('#humanResourcesSideBarDropDownContainer').slideToggle();
						});
					});
				</script>
				<a>
					<div id="humanResourcesButtonID" ng-click="humanResources_rotate_function('humanResourcesArrowIcon',humanResources_rotate_val == 0 ? 90 : 0)" class="sidebar_button">
						<p>
							<i class="fas fa-folders"></i>
							&nbsp; Human Resources
							<i id="humanResourcesArrowIcon" class="fas fa-chevron-right" style="float:right;margin-right: 20px"></i>
						</p>
					</div>
				</a>
				<div id="humanResourcesSideBarDropDownContainer" class="dropDownReportsContainerVA">
					<a href="#memos" ng-init="memoCounter()">
						<div>
							<p id="memoHumanResources" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; Memos
							</p>
						</div>
					</a>
					<a href="#file201">
						<div>
							<p id="file201HumanResources" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; 201 File
							</p>
						</div>
					</a>
					<!-- <a href="#attendance_dtr" ng-init="getlistOfVA_dtr()" ng-click="getlistOfVA_dtr()">
                            <div> <p id="attendanceHumanResources" class="sidebar_dropdown_button">
                                <i class="fa fa-circle"></i>
                                &nbsp; Attendance
                            </p> </div>
                        </a> -->
					<a href="#timesheet">
						<div>
							<p id="payrollHumanResources" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; Payroll
							</p>
						</div>
					</a>
					<a href="#payslips">
						<div>
							<p id="payrollHumanResources" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; My Payslips
							</p>
						</div>
					</a>
					<!--   <a href="#holidays">
                            <div> <p id="holidaysHumanResources" class="sidebar_dropdown_button">
                                <i class="fa fa-circle"></i>
                                &nbsp; Holidays
                            </p> </div>
                        </a> -->

				</div>

				<!-- HRIS -->
				<script>
					$(document).ready(function() {
						$('#hrisSideBarDropDownContainer').hide();

						$("#hrisButtonID").click(function() {
							$('#hrisSideBarDropDownContainer').slideToggle();
						});
					});
				</script>
				<a>
					<div id="hrisButtonID" ng-click="hris_rotate_function('hrisArrowIcon',hris_rotate_val == 0 ? 90 : 0)" class="sidebar_button">
						<p>
							<i class="fas fa-folders"></i>
							&nbsp; HRIS
							<i id="hrisArrowIcon" class="fas fa-chevron-right" style="float:right;margin-right: 20px"></i>
						</p>
					</div>
				</a>
				<div id="hrisSideBarDropDownContainer" ng-init="getListOvertimeApplication_ForApproval_manager() ; getListChangeScheduleApplication_ForApproval()" class="dropDownReportsContainerVA">
					<a href="#va_leave_request">
						<div>
							<p id="vaLeaveRequest" class="sidebar_dropdown_button">
								<i ng-if="leaveApplicationNotification == 0" class="fa fa-circle"></i> <span ng-if="leaveApplicationNotification != 0">{{leaveApplicationNotification}}</span>
								&nbsp; Leaves
							</p>
						</div>
					</a>
					<a href="#va_overtime_request">
						<div ng-click="getListOvertimeApplication_ForApproval_manager()">
							<p id="vaOvertimeRequest" class="sidebar_dropdown_button">
								<i ng-if="overtimeApplicationNotification == 0" class="fa fa-circle"></i> <span ng-if="overtimeApplicationNotification != 0">{{overtimeApplicationNotification}}</span>
								&nbsp; Overtime
							</p>
						</div>
					</a>
					<a href="#va_changeschedule_request">
						<div ng-click="getListChangeScheduleApplication_ForApproval()">
							<p id="vaChangeScheduleRequest" class="sidebar_dropdown_button">
								<i ng-if="changeScheduleApplicationNotification == 0" class="fa fa-circle"></i> <span ng-if="changeScheduleApplicationNotification != 0">{{changeScheduleApplicationNotification}}</span>
								&nbsp; Change Schedule
							</p>
						</div>
					</a>
				</div>


				<!-- Operation -->
				<script>
					$(document).ready(function() {
						$('#operationSideBarDropDownContainer').hide();

						$("#operationButtonID").click(function() {
							$('#operationSideBarDropDownContainer').slideToggle();
						});
					});
				</script>
				<a>
					<div id="operationButtonID" ng-click="operation_rotate_function('operationArrowIcon',operation_rotate_val == 0 ? 90 : 0)" class="sidebar_button">
						<p>
							<i class="far fa-chalkboard-teacher"></i>
							&nbsp; Operation
							<i id="operationArrowIcon" class="fas fa-chevron-right" style="float:right;margin-right: 20px"></i>
						</p>
					</div>
				</a>
				<div id="operationSideBarDropDownContainer" class="dropDownReportsContainerVA">
					<a href="#vautilization">
						<div>
							<p id="vaUtilizationOperation" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; VA Utilization
							</p>
						</div>
					</a>
					<a href="#coc">
						<div>
							<p id="cocOperation" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; Code of Conduct
							</p>
						</div>
					</a>
					<a href="#eh">
						<div>
							<p id="ehOperation" class="sidebar_dropdown_button">
								<i class="fa fa-circle"></i>
								&nbsp; Employee Handbook
							</p>
						</div>
					</a>
				</div>


				<!-- <a href="#file201">
                   <div id="file201_sidebar_button" class="sidebar_button active">
                       <p> <i class="fa fa-bars"></i> 201 file </p>
                   </div>
                </a>
                <a href="#memos" ng-init="memoCounter()">
                    <div id="memo_sidebar_button" class="sidebar_button">
                        <p style="font-size: 15px">
                            <i class="fa fa-calendar" ng-if="myMemo == 0"></i>
                            <span style="min-width: 17px ; text-align: center ; float : left ; background: red; border-radius: 2px; color: white; font-size: 15px;" ng-if="myMemo > 0">{{ myMemo }}</span>
                            &nbsp; Memos
                        </p>
                    </div>
                </a>
                <a href="https://task-virtualbiznest.com/attendanceDTR/?id=<?php echo $_GET['id'] ?>&position=accountant&access=noAccess">
                   <div id="welcome_sidebar_button" class="sidebar_button active">
                       <p> <i class="fa fa-calendar"></i> VA's Attendance </p>
                   </div>
                </a>


                <a href="#timesheet">
                   <div id="timesheet_sidebar_button" class="sidebar_button active">
                       <p> <i class="fa fa-bars"></i> Payroll </p>
                   </div>
                </a>
                
                <a href="#holidays">
                   <div id="holiday_button" class="sidebar_button active">
                       <p> <i class="fa fa-calendar"></i> Holidays </p>
                   </div>
                </a>
				<a href="#vautilization">
                   <div id="vautilization_sidebar_button" class="sidebar_button active">
                       <p> <i class="fa fa-user"></i> VA Utilization </p>
                   </div>
                </a>

                <a href="#coc">
                   <div id="coc_sidebar_button" class="sidebar_button"> 
                       <p> <i class="fa fa-bars"></i> Code of Conduct </p>
                   </div>
                </a>
                <a href="#eh">
                   <div id="eh_sidebar_button" class="sidebar_button">
                       <p> <i class="fa fa-bars"></i> Employee Handbook </p>
                   </div>
                </a> -->

			</div>

			<div style="width: 250px;height: 25px; position: fixed; bottom: 25px; left: 0;z-index: 2;padding-right: 8px">
				<img ng-src="../images/xignexLogo.png" style="height: 100%;float: right;">
			</div>

			<!--Content -->
			<div class="content_container" style="padding: 100px 30px 30px 30px" ng-init="getChromeTabID()">
				<div class="ng_view" style="border:1px solid #ccc;border-radius: 7px;background:#fff ; height: 86vh">
					<ng-view></ng-view>
				</div>
			</div>

		</div>

		<div ng-init="getLastInsertedSetSchedule()" class="modal fade" id="revampAttendanceModal" role="dialog">
			<div class="modal-dialog modal-xl">
				<div class="modal-content">
					<div class="modal-header" style="height: 95px;background: #1E95C4">
						<img ng-src="../images/attendanceHeaderVA.png" style="margin: 15px 0;height: 50%">
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="profile-schedule-table-container" id="scrollContainer" style="margin:0; height: 600px;">
							<table class="table table-striped table-bordered">
								<thead>
									<tr>
										<th colspan="13">
											DATE: {{date_from_set_schedule}} - {{date_to_set_schedule}}
										</th>
									</tr>
									<tr>
										<th rowspan="2" style="width: 5%">#</th>
										<th colspan="4" style="width: 180px">Schedule</th>
										<th colspan="2" style="width: 180px">Clock</th>
										<th rowspan="2">Tardiness</th>
										<th rowspan="2">Undertime</th>
										<th rowspan="2">Break</th>
										<th rowspan="2">Shift Hours</th>
										<th rowspan="2">Overtime</th>
										<th rowspan="3">Action</th>
									</tr>
									<tr>
										<th>Day</th>
										<th>In</th>
										<th>Out</th>
										<th>Break</th>
										<th>In</th>
										<th>Out</th>
									</tr>
								</thead>
								<tbody>
									<!--  ng-style="i.requested_leave_status == 'Approved' ? {'background-color':'#343a40', 'color':'#f3f3f3'} : {'background-color':'#fff'}" -->
									<tr ng-repeat="i in shift_set_schedule_view" ng-attr-id="{{'row-' + $index}}" ng-style="{'background-color':i.background_status, 'color': i.text_color}">
										<td>
											<span ng-if="!i.requested_schedule_status && !i.requested_leave_status">{{$index+1}}</span>

											<!-- Leave -->
											<div class="dropDownContainer dropleft">
												<span data-toggle="dropdown">
													<i ng-if="i.requested_leave_status" class="fa fa-square" style="color: #f003fc;font-size: 20px"></i>
												</span>
												<div class="dropdown-menu">
													<span>
														<small><b>DECLINED REASON:</b></small>
														<span>{{i.requested_leave_declined_reason}}</span>
													</span>
												</div>
											</div>

											<!-- Change Schedule -->
											<div class="dropDownContainer dropleft">
												<span data-toggle="dropdown">
													<i ng-if="i.requested_schedule_status" ng-click="viewRequestedToChangeSchedule(i)" class="fa fa-square text-warning" style="font-size: 20px"></i>
												</span>
												<div class="dropdown-menu">
													<span>
														Requested Schedule <br>
														<span style="font-weight: 400">{{requested_schedule_in}}</span>
														<span style="font-weight: 400">{{requested_schedule_out}}</span>
														Break: {{i.requested_schedule_break}}
													</span>
												</div>
											</div>
										</td>
										<td>{{i.converted_schedule_day}}</td>
										<td ng-if="!i.rest_day">
											{{i.converted_schedule_in_date}} <br /> {{i.converted_schedule_in_time}}
										</td>
										<td ng-if="!i.rest_day">
											{{i.converted_schedule_out_date}} <br /> {{i.converted_schedule_out_time}}
										</td>
										<td ng-if="!i.rest_day">{{i.break_sched}}</td>

										<td ng-if="i.rest_day">
											<b>{{i.converted_schedule_in_date}} <br /> {{i.converted_schedule_in_time}}</b>
										</td>
										<td ng-if="i.rest_day">
											<b>{{i.converted_schedule_out_date}} <br /> {{i.converted_schedule_out_time}}</b>
										</td>
										<td ng-if="i.rest_day"><b>REST DAY</b></td>

										<td> {{i.time_in_date}} <br /> {{i.time_in_time}} </td>
										<td> {{i.time_out_date}} <br /> {{i.time_out_time}} </td>
										<td>{{i.tardiness}}</td>
										<td>{{i.undertime}}</td>
										<td>{{i.break}}</td>
										<td>{{i.work_hours}}</td>
										<td>
											<span ng-if="i.requested_overtime_status == 'Approved'">
												{{i.requested_overtime}}
											</span>
										</td>
										<td>
											<div class="dropDownContainer dropleft">
												<span data-toggle="dropdown">
													<i ng-click="attendanceRequestButtonsTrapping(i,$index)" class="fa fa-cog"></i>
												</span>
												<div class="dropdown-menu">
													<span>{{attendanceRequestDate}}</span>
													<button ng-click="passNewOvertimeProcess(i,$index)" data-toggle="modal" data-target="#newOTmodal" ng-style="attendanceRequestOvertimeBTN" class="btn btn-default btn-sm">OverTime</button>
													<button ng-if="!i.requested_leave_status ; LeaveBTN == 'show'" ng-click="showLeaveFormModal(i)" data-toggle="modal" data-target="#revampRequestLeaveModal" ng-style="attendanceRequestLeaveBTN" class="btn btn-default btn-sm">Leave</button>
													<button ng-if="changeSchedBTN == 'show'" data-target="#changeScheduleModal" data-toggle="modal" ng-style="attendanceRequestChangeSchedBTN" class="btn btn-default btn-sm">Change Schedule</button>
													<button data-target="#addShiftModal" data-toggle="modal" class="btn btn-default btn-sm">Add Shift</button>
													<button ng-click="removeShiftSchedule($index)" ng-if="i.added_shift" class="btn btn-default btn-sm">Remove Shift</button>
												</div>
											</div>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="modal-footer">
						<div class="container">
							<div class="row">
								<div class="col-7">
									<ul style="padding:0; list-style:none">
										<li><i class="fa fa-square text-dark"></i> Leave</li>
										<li><i class="fa fa-square text-primary"></i> Overtime</li>
										<li><i class="fa fa-square text-warning"></i> Change Schedule</li>
									</ul>
								</div>
								<div class="col-5">
									<button ng-click="viewOTs()" data-target="#viewOTs" data-toggle="modal" class="btn btn-info btn-sm">
										<i class="fa fa-eye"></i> View OT
									</button>

									<button data-target="#createsched" data-toggle="modal" class="btn btn-warning btn-sm">
										<i class="fa fa-plus"></i> Add Time Shift
									</button>

									<!-- ng-if="generateButtonStatus == 'show'" -->
									<button ng-click="getAllSchedules()" data-target="#setScheduleModal" data-toggle="modal" class="btn btn-info btn-sm">
										<i class="fa fa-calendar"></i> Set Schedule
									</button>

									<button ng-click="submitTimeRecord()" class="btn btn-success btn-sm">
										<i class="fa fa-clock"></i> Clock {{timeRecordButton}}
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="viewOTs" role="dialog">
			<div class="modal-dialog" style="margin-top: 50px; max-width:90%;" role="document">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body" style="height: 620px;background: #fff">
						<div style="width:100%;height: 100%;border:1px solid #ccc;overflow: auto">
							<table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
								<thead>
									<tr>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;width:5%;vertical-align: middle;"> # </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Applied Date </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Shift Date </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Total Overtime </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Reason </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Status </th>
									</tr>
								</thead>
								<tbody>
									<tr ng-repeat="i in gOTs">
										<td> {{$index+1}} </td>
										<td> {{i.applieddate | date}} </td>
										<td> {{i.shiftdate | date}} </td>
										<td> {{i.total_ot}} </td>
										<td> {{i.reason}} </td>
										<td>
											<i ng-if="i.status == 'Pending'" style="color: orange">{{i.status}}</i>
											<i ng-if="i.status == 'Approved'" style="color: green">{{i.status}}</i>
											<i ng-if="i.status == 'Declined'" style="color: red">{{i.status}}</i>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Revamp Break Modal -->
		<div class="modal fade" id="revampBreakModal" role="dialog">
			<div class="modal-dialog" style="margin-top:20vh">
				<div class="modal-content">
					<div class="modal-header" style="background: linear-gradient(135deg, #004B5D, #00598E)">
						<b style="display:block;width:100%;color:#fff;font-size:20px">
							<center>{{ revamBreakType }}</center>
						</b>
					</div>
					<div class="modal-body">
						<b style="display:block;width:100%;font-size:30px">
							<center>{{currentBreakTime}}</center>
						</b>
					</div>
					<div class="modal-footer">
						<button ng-click="revampBreakBackToWork()" type="submit" class="btn btn-success btn-sm">Back To Work</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Add Schedule Modal -->
		<div class="modal fade" id="createsched" role="dialog">
			<div class="modal-dialog" style="margin-top: 70px">
				<div class="modal-content">
					<div class="modal-header">
						<span>Add Time Shift</span>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>
					<div class="modal-body">
						<div class="add-schedule-container">
							<div>
								<div>
									<small>Time In</small>
									<input ng-change="calculateTotalWorkingHours()" ng-model="createTimeIn" type="time">
								</div>
								<div>
									<small>Break</small>
									<div style="margin: 0; width: 100%; display: flex; justify-content: space-between">
										<input ng-change="calculateTotalWorkingHours()" ng-model="createBreakTimeHR" maxlength="2" type="text" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');" style="width: 49%" placeholder="hours">
										<input ng-change="calculateTotalWorkingHours()" ng-model="createBreakTimeMIN" maxlength="2" type="text" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');" style="width: 49%" placeholder="minutes">
									</div>
								</div>
							</div>
							<div>
								<div>
									<small>Time Out</small>
									<input ng-change="calculateTotalWorkingHours()" ng-model="createTimeOut" type="time">
								</div>
								<div>
									<small>Total Hours</small>
									<input ng-model="createTotalWorkingHours" type="text" disabled placeholder="auto compute">
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="createSchedule()" class="btn btn-info btn-sm" style="float: right">Create schedule</button>
					</div>
				</div>
			</div>
		</div>

		<!-- ADD SHIFT -->
		<div class="modal fade" id="addShiftModal" role="dialog">
			<div class="modal-dialog" style="margin-top:150px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">ADD SHIFT</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="requestChangeScheduleContainer">
							<select ng-model="addScheduleShiftTime" class="form-select">
								<option ng-repeat="i in listOfSchedules" value="{{i}}">
									{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}
								</option>
							</select>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="addShiftSchedule()" type="submit" class="btn btn-success btn-sm">Submit</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Revamp Leave -->
		<div class="modal fade" id="revampRequestLeaveModal" role="dialog">
			<div class="modal-dialog" style="margin-top:150px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">LEAVE</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Shift Date</label>
							<input ng-model="applyLeaveShiftDate" type="text" class="form-control" style="font-size: 12px" disabled>
						</div>

						<div style="margin: 10px 0; display:flex; flex-direction: row; justify-content: space-between">
							<!-- <center><div style="margin-top: 20px">Select Leave Type</div></center> -->
							<small>
								<div id="sickDiv" ng-click="LeaveTypeSelected('sick')">
									<b>SICK LEAVE</b><br>
									<span>Balance: {{mySickLeaveCreditBalance}}</span><br>
									<span>Used: {{mySickLeaveCreditUsed}}</span><br>
								</div>
							</small>
							<small>
								<div id="vacationDiv" ng-click="LeaveTypeSelected('vacation')">
									<b>VACATION LEAVE</b><br>
									<span>Balance: {{myVacationLeaveCreditBalance}}</span><br>
									<span>Used: {{myVacationLeaveCreditUsed}}</span><br>
								</div>
							</small>
							<small>
								<div id="cplDiv" style="padding: 20px ; cursor: pointer" ng-click="LeaveTypeSelected('cpl')">
									<b>CLIENT PAID LEAVE</b><br>
								</div>
							</small>
						</div>

						<div class="form-group">
							<textarea class="form-control" ng-model="newreasonLeave" placeholder="Reason of leave." style="height: 150px ; font-size: 12px !important; resize: none"></textarea>
						</div>


						<!-- <span style="font-size:11px;color:#15968F;font-weight:400"><b>Note : </b>Please use .jpeg or .png file extension only.</span> -->

					</div>
					<div class="modal-footer">
						<button type="button" ng-click="SubmitNewLeaveProcess()" class="btn btn-success btn-sm">Submit</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Select Schedule for Work on Rest Day modal -->
		<div class="modal fade" id="selectScheduleForWorkOnRestDayModal" role="dialog">
			<div class="modal-dialog" style="margin-top:150px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">Select schedule for Work On Rest Day</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<select ng-model="scheduleForWorkOnDayOff" class="form-control">
							<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Break:{{i.schedule.break}}</option>
						</select>

						<div style="padding: 10px 0; width: 100%; display: flex; justify-content: space-between">
							<span><input type="radio" ng-model="workOnRestdayStatus" value="Work on RestDay"> Work on RestDay</span>
							<span><input type="radio" ng-model="workOnRestdayStatus" value="Swap Schedule"> Swap Schedule</span>
							<span><input type="radio" ng-model="workOnRestdayStatus" value="Normal Schedule"> Normal Schedule</span>
						</div>

						<button ng-click="submitTimeRecordWorkOnDayOff()" type="button" class="btn btn-success" style="margin-top: 20px; padding: 10px; width: 100%"><i class="fa fa-clock"></i> Continue to clock In</button>
					</div>
				</div>
			</div>
		</div>

		<!-- CHANGE schedule modal -->
		<div class="modal fade" id="changeScheduleModal" role="dialog">
			<div class="modal-dialog" style="margin-top:150px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">REQUEST CHANGE SCHEDULE</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="requestChangeScheduleContainer">
							<!-- <label><b>DATE:</b> 2024-05-31</label> -->
							<select ng-model="changeScheduleRequestTime">
								<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Break:{{i.schedule.break}}</option>
							</select>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="changeSetScheduleRequest()" type="submit" class="btn btn-success btn-sm">Submit</button>
					</div>
				</div>
			</div>
		</div>

		<!-- SET schedule modal -->
		<div class="modal fade" id="setScheduleModal" role="dialog">
			<div class="modal-dialog" style="margin-top:50px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">SCHEDULE SETTINGS</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<form name="selectedSchedule" ng-submit="VAsetSchedule()">
						<div class="modal-body">
							<div class="setScheduleDateRangeContainer">
								<label>DATE RANGE</label>
								<div>
									<input ng-model="setDateRangeFrom" id="generatedFromDate" type="date" disabled>
									<input ng-model="setDateRangeTo" type="date" disabled>
								</div>
							</div>
							<div class="va-set-schedule-container">
								<ul>
									<li><span>Sunday : </span><select ng-model="setSundaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Monday : </span><select ng-model="setMondaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Tuesday : </span><select ng-model="setTuesdaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Wednesday : </span><select ng-model="setWednesdaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Thursday : </span><select ng-model="setThursdaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Friday : </span><select ng-model="setFridaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
									<li><span>Saturday : </span><select ng-model="setSaturdaySched" required>
											<option ng-repeat="i in listOfSchedules" value="{{i}}">{{i.schedule.time_in12}}-{{i.schedule.time_out12}} Hours:{{i.schedule.work_hours}} Break:{{i.schedule.break}}</option>
											<option value="RestDay">Rest Day</option>
										</select></li>
								</ul>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-success btn-sm">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- Clock in modal clockInShowAndHide-->
		<div class="modal fade" id="clockinModal" ng-init="getdtr()" role="dialog">
			<div class="modal-dialog modal-xl" style="margin-top: 80px">

				<!-- Modal content-->
				<div class="modal-content">
					<div class="modal-header" style="height: 95px;background: #1E95C4">
						<img ng-src="../images/attendanceHeaderVA.png" style="margin: 15px 0;height: 50%">
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div style="width:50%;height: 70px;float:left;">
							<small style="width:100%;float:left;color:#1E95C4">Date : {{ splittedDate }} </small>
							<small style="width:100%;float:left;color:#1E95C4;">Time : {{ phpTime }} </small>
							<small style="width:100%;float:left;margin-bottom:10px;color:#1E95C4;"><b> Time Shift : {{ scheduleDisplay }} </b></small>
						</div>
						<div style="width:50%;height: 70px;float:right;">
							<!-- <input id="searchDateForAttendanceId" ng-model="dateAttendanceSearch" ng-change="searchAttendanceByDate()" type="date" style="float:right; margin: 0 10px 10px 0; cursor:text; outline:none; padding: 5px 15px; font-size: 13px"> -->
							<button class="btn btn-default btn-sm" style="float:right;box-shadow:none;position: relative;">
								<img class="globalActiveButton" ng-src="../images/searchAttendanceVA.png">
								<p class="searchAttendance">
									<small>
										<input ng-change="searchYourAttendanceDate()" ng-model="searchY" type="text" maxlength='4' placeholder="yyyy" style="width: 41px;" oninput="this.value = this.value.replace(/[^0-9']/g, '').replace(/(\..*)\./g, '$1');">-<input ng-change="searchYourAttendanceDate()" ng-model="searchM" type="text" placeholder="mm" style="width: 28px;" oninput="this.value = this.value.replace(/[^0-9']/g, '').replace(/(\..*)\./g, '$1');">-<input ng-change="searchYourAttendanceDate()" ng-model="searchD" type="text" placeholder="dd" style="width: 28px;" oninput="this.value = this.value.replace(/[^0-9']/g, '').replace(/(\..*)\./g, '$1');">
									</small>
								</p>
							</button>
							<button ng-click="getdtr()" class="btn btn-default btn-sm" style="float:right;box-shadow:none;"> <img class="globalActiveButton" ng-src="../images/viewLogsVA.png"> </button>
						</div>
						<!-- <button ng-click="getAllAttendance2()" class="btn btn-secondary" style="float:left;margin: 0 0 0 10px;box-shadow:none;padding: 10px 15px"><i class="fa fa-calendar-check" aria-hidden="true"></i></button> -->
						<div class="clockInTableContainer">
							<table style="background:#f2f2f2">
								<thead>
									<tr>
										<th style="width: 5%"><small><b> # </b></small></th>
										<th style="width: 15%"><small><b> Date </b></small></th>
										<th style="width: 15%"><small><b> Schedule </b></small></th>
										<th style="width: 10%"><small><b> Time In </b></small></th>
										<th style="width: 10%"><small><b> Time Out </b></small> </th>
										<th style="width: 10%"><small><b> Total Shift </b></small></th>
										<th style="width: 10%"><small><b> Tardiness </b></small></th>
										<th style="width: 10%"><small><b> Remark </b></small> </th>
										<th style="width: 8%"><small><b> Total Break </b></small> </th>
										<th style="width: 7%"><small><b> Action </b></small> </th>
									</tr>
								</thead>
							</table>
						</div>
						<div class="clockInTableContainer" id="attendanceScrollID" style="height: 500px;border: 1px solid grey;border-top:none;overflow:auto">
							<table>
								<tbody>
									<tr ng-repeat="i in dateresponse | filter:searchMyAttendance">
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 5%"><small> {{ $index+1 }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 15%;color:grey"><small><b> {{ i.date_out }} </b></small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 15%;color:grey"><small><b> {{ i.time_from }} - {{ i.time_to }} </b></small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 10%"><small> {{ i.log_in }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 10%"><small> {{ i.log_out }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 10%"><small> {{ i.total_hour }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 10%"><small> {{ i.tardiness }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 10%"><small> {{ i.remarks }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '0'" style="width: 8%"><small ng-if="i.break_time != '0:0 mins'"> {{ i.break_time }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.log_in != '' && i.log_out == '' && i.approval_status == '0'" style="width: 7%">
											<button ng-click='removeAttendanceLog(i.date)' title="Remove" class="btn btn-default btn-sm" style="box-shadow: none;"> <i class="fa fa-trash" style="font-size: 13px"></i> </button>
										</td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.log_in != '' && i.log_out != '' && i.approval_status == '0'" style="width: 7%">
											<!-- <button ng-click='changeAttendanceLogGetDate(i.date)' data-toggle="modal" data-target="#changeTimeOutModal" title="Change" class="btn btn-default btn-sm" style="box-shadow: none;"> <i class="fa fa-pencil" style="font-size: 13px"></i> </button> -->
										</td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.log_in == '' && i.log_out == '' && i.approval_status == '0'" style="width: 7%">

										</td>
										<!-- attendance for approval -->
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 5%;background: #F9E79F"><small> {{ $index+1 }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 15%;background: #F9E79F;color:grey"><small><b> {{ i.date_out }} </b></small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 15%;background: #F9E79F;color:grey"><small><b> {{ i.time_from }} - {{ i.time_to }} </b></small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 10%;background: #F9E79F"><small> {{ i.log_in }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 10%;background: #F9E79F"><small> {{ i.log_out }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 10%;background: #F9E79F"><small> {{ i.total_hour }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 10%;background: #F9E79F"><small> {{ i.tardiness }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 10%;background: #F9E79F"><small> {{ i.remarks }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 8%;background: #F9E79F"><small ng-if="i.break_time != '0:0 mins'"> {{ i.break_time }} </small></td>
										<td ng-if="i.log_in != 'leave' && i.log_in != 'changeSched' && i.log_in != 'RestDay' && i.approval_status == '1'" style="width: 7%;background: #F9E79F"><small> Pending </small></td>
										<!-- rest day attendance -->
										<td ng-if="i.log_in == 'RestDay'" style="width: 5%;background: #7A7A7A; color: #fff"><small> {{ $index+1 }} </small></td>
										<td ng-if="i.log_in == 'RestDay'" style="width: 15%;background: #7A7A7A; color: #fff"><small> {{ i.date_out }} </small></td>
										<td ng-if="i.log_in == 'RestDay'" style="width: 15%;background: #7A7A7A; color: #fff" colspan="8"><small> -------( REST DAY )------- </small></td>
										<!-- change schedule attendance -->
										<td ng-if="i.log_in == 'changeSched'" style="width: 5%;background: #AED6F1;"><small> {{ $index+1 }} </small></td>
										<td ng-if="i.log_in == 'changeSched'" style="width: 15%;background: #AED6F1;"><small> {{ i.date_out }} </small></td>
										<td ng-if="i.log_in == 'changeSched'" style="width: 15%;background: #AED6F1;" colspan="8"><small> -------( VACANT SCHEDULE )------- </small></td>
										<!-- leave attendance -->
										<td ng-if="i.log_in == 'leave'" style="width: 5%;background: #FFA642; color: rgba(0,0,0,.7)"><small> {{ $index+1 }} </small></td>
										<td ng-if="i.log_in == 'leave'" style="width: 15%;background: #FFA642; color: rgba(0,0,0,.7)"><small> {{ i.date_out }} </small></td>
										<td ng-if="i.log_in == 'leave'" style="width: 15%;background: #FFA642; color: rgba(0,0,0,.7)"><small> {{ i.time_from }} - {{ i.time_to }} </small></td>
										<td ng-if="i.log_in == 'leave'" style="width: 10%;background: #FFA642; color: rgba(0,0,0,.7)" colspan="7"><small> -------( ON LEAVE )------- </small></td>
									</tr>
								</tbody>
							</table>
						</div>

						<!-- <div class="clockInTableContainer">
                                <table style="background:#82E0AA">
                                    <thead>
                                        <tr>
                                            <th style="width: 8%" rowspan="2"><small><b> # </b></small></th>
                                            <th colspan="3"><small><b> In </b></small></th>
                                            <th colspan="3"><small><b> Out </b></small></th>
                                        </tr>
                                        <tr>
                                            <th style="width: 16%"><small><b> Date </b></small></th>
                                            <th style="width: 14%"><small><b> Time </b></small></th>
                                            <th style="width: 16%"><small><b> Action </b></small> </th>
                                            <th style="width: 16%"><small><b> Date </b></small></th>
                                            <th style="width: 14%"><small><b> Time </b></small></th>
                                            <th style="width: 16%"><small><b> Action </b></small> </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="clockInTableContainer" style="height: 500px;border: 1px solid grey;border-top:none;overflow:auto">
                                <table>
                                    <tbody>
                                        <tr ng-if="listOfAttendance2.length > 0" ng-repeat="i in listOfAttendance2 | orderBy:'id':true">
                                            <td style="width: 8%"><small> {{ $index+1 }} </small></td>
                                            Date In gi tang2x naku ang open ani kay mu pink -->
						<!-- <td style="width: 16%"><small> {{ i.date }} </small></td> -->
						<!-- Time In -->
						<!-- <td style="width: 14%" ng-if='!i.time_in'><small style="color:grey"> <i class="fa fa-times" aria-hidden="true"></i> </small></td>
                                            <td style="width: 14%" ng-if="i.time_in && i.lateRecord === '0 : 0'"><small> {{ i.time_in }} </small></td>
                                            <td style="width: 14%;color:red" ng-if="i.time_in && i.lateRecord !== '0 : 0'"><small> {{ i.time_in }} </small></td> -->

						<!-- button In -->
						<!-- <td style="width: 16%" ng-if="i.time_in"><small style="color:#5cb85c;font-weight:bold"> <i class="fa fa-check" aria-hidden="true"></i> </small></td>
                                            <td style="width: 16%" ng-if="!i.time_in"> <button ng-click="clockIn()" class="btn btn-info btn-sm" style="box-shadow:none"><small> <i class="fa fa-clock" aria-hidden="true"></i> Clock In </small></button> </td> -->

						<!-- Date Out -->
						<!-- <td style="width: 16%"><small> {{ i.date_out }} </small></td> -->
						<!-- Time Out -->
						<!-- <td style="width: 14%" ng-if='!i.time_out'><small style="color:grey"> <i class="fa fa-times" aria-hidden="true"></i> </small></td>
                                            <td style="width: 14%" ng-if='i.time_out && !i.lateClockOutReason'><small> {{ i.time_out }} </small></td>
                                            <td style="width: 14%;color:red" ng-if='i.time_out && i.lateClockOutReason'><small> {{ i.time_out }} </small></td> -->

						<!-- button Out -->
						<!-- <td style="width: 16%" ng-if="(!i.time_in)"><small style="color:#d9534f;font-weight:bold"> <i class="fa fa-ban" aria-hidden="true"></i> </small></td>
                                            <td style="width: 16%" ng-if="(i.time_in) && (i.time_out)"><small style="color:#5cb85c;font-weight:bold"> <i class="fa fa-check" aria-hidden="true"></i> </small></td>
                                            <td style="width: 16%" ng-if="(i.time_in) && (!i.time_out)"> <button ng-click="clockOut(i.id,i.time_in,i.date)" class="btn btn-info btn-sm" style="box-shadow:none"><small> <i class="fa fa-clock" aria-hidden="true"></i> Clock Out </small></button> </td>
                                        </tr>
                                        <tr ng-if="listOfAttendance2.length < 1">
                                            <td style="width: 8%"><small> {{ $index+1 }} </small></td>
                                            <td style="width: 16%"><small> 0000-00-00 </small></td>
                                            <td style="width: 14%"><small style="color:grey"> <i class="fa fa-times" aria-hidden="true"></i> </small></td>
                                            <td style="width: 16%"> <button ng-click="clockIn()" class="btn btn-info btn-sm" style="box-shadow:none"><small> <i class="fa fa-clock" aria-hidden="true"></i> Clock In </small></button> </td>
                                            <td style="width: 16%"><small> 0000-00-00 </small></td>
                                            <td style="width: 14%"><small style="color:grey"> <i class="fa fa-times" aria-hidden="true"></i> </small></td>
                                            <td style="width: 16%"><small style="color:#d9534f;font-weight:bold"> <i class="fa fa-ban" aria-hidden="true"></i> </small></td>
                                        </tr>
                                        <tr id="noAttendanceRecordId" style="display:none">
                                            <td colspan="7" style="color:grey; padding: 150px 0;border-bottom: none"><center> No attendance record. </center></td>
                                        </tr>
                                    </tbody>
                                </table> -->
						<!-- </div> -->
					</div>
					<div class="modal-footer">
						<!-- Change Sched --> <button ng-click="getListOfMyChangeScheduleRequest()" type="button" class="btn btn-default btn-sm" data-toggle="modal" data-target="#changeScheduleApplicationModal" style="box-shadow:none"> <img class="click-active" ng-src="../images/changeScheduleVA.png"> </button>
						<!-- Overtime --> <button ng-click="removedAllProofOfImage() ; getListOfOvertimeApplication() ; getPOCsOfVA() ; getdtr()" type="button" class="btn btn-default btn-sm click-active" data-toggle="modal" data-target="#applyForOvertimeModal" style="position:relative;background:#0D5A8F;color:#fff;font-size: 10px;padding: 9px 15px 9px 53px;border-radius: 19px;box-shadow:none"> <span style="padding: 5px 0;position:absolute;top: -5px;left: -5px;width:46px;height:44px;border-radius: 50%;background:#fff;border: 3px solid #0D5A8F;color: #343636;font-size: 25px"> <i class="far fa-folders"></i> </span> Appy Overtime </button>
						<!-- Leave --> <button ng-click="getListOfLeaveApplication() ; getvaID('<?php echo $_GET['id'] ?>') ; removedAllProofOfImage()" type="button" class="btn btn-default btn-sm click-active mr-auto" data-toggle="modal" data-target="#listOfLeaveApplicationModal" style="position:relative;margin-left: 15px;background:#0D5A8F;color:#fff;font-size: 10px;padding: 9px 15px 9px 53px;border-radius: 19px;box-shadow:none"> <span style="padding: 5px 0;position:absolute;top: -5px;left: -5px;width:46px;height:44px;border-radius: 50%;background:#fff;border: 3px solid #0D5A8F;color: #343636;font-size: 25px"> <i class="far fa-folders"></i> </span> Appy Leave </button>

						<button id="clockIn" type="button" class="btn btn-default btn-sm click-active" ng-click="clock_IN_new()" style="position:relative;margin-left: 15px;background:#FEC110;font-size: 13px;padding: 10px 15px 10px 53px;border-radius: 19px;border:1px solid #ccc;box-shadow:none"> <span style="padding: 5px 0;position:absolute;top: -5px;left: -5px;width:50px;height:50px;border-radius: 50%;background:#fff;border: 3px solid #FEC110;box-shadow: 0px 0px 3px #000;color: #343636;font-size: 33px"> <i class="far fa-clock"></i> </span><b> Clock In </b></button>
						<button id="clockOut" type="button" class="btn btn-default btn-sm" ng-click="clock_OUT()" style="display: none;box-shadow:none"> <img class="click-active" ng-src="../images/clockOut.png"> </button> <img id="clockInLoader" ng-src="../images/senderLoader.gif" style="display: none;">
					</div>
				</div>

			</div>
		</div>

		<!-- Leave Application -->
		<div class="modal fade" id="listOfLeaveApplicationModal" role="dialog">
			<div class="modal-dialog modal-xl" style="margin-top: 110px">
				<div class="modal-content">
					<div class="modal-header" style="height: 60px;background: #1E95C4 ">
						<h5 class="modal-title" style="font-family:arial black;color:#fff"><b> LEAVE APPLICATION </b></h5>
						<button type="button" class="close" data-dismiss="modal" style="outline:none">&times;</button>
					</div>
					<div class="modal-body" style="height: 600px;padding: 0">
						<div style="padding: 0 10px 0 10px;width:100%;height:100%;">
							<div style="padding-top: 20px; width:100%;height:70px;">
								<small class="ml-3" style="float:left">
									Employee Status &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp; : <b>{{vaRegularization}}</b> <br>
									Sick Leave Credit Balance &emsp;&emsp;&ensp; : <b>{{sick_credit_balance}}</b> <br>
									Vacation Leave Credit Balance &ensp; : <b>{{vacation_credit_balance}}</b>
								</small>

								<button ng-click="getPOCsOfVA()" data-toggle="modal" data-target="#leaveApplicationModal" class="btn btn-success btn-sm mr-3" style="float:right"> <i class="fas fa-file-signature"></i> Apply For Leave </button>
							</div>

							<div style="padding: 0;width:100%;height:calc(100% - 90px);border: 1px solid #ccc;overflow:auto;">
								<table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
									<thead>
										<tr>
											<th style="width: 5%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> # </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Leave Type </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Date Submited </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Started Date </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> End Date </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Reason </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Credit </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Request Credit </th>
											<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Status </th>
										</tr>
									</thead>
									<tbody>
										<tr ng-repeat="i in listOfMyLeaveApplication">
											<td>{{ $index+1 }}</td>
											<td>{{ i.leave_type }}</td>
											<td>{{ i.date_submitted }}</td>
											<td>{{ i.started_date }}</td>
											<td>{{ i.end_date }}</td>
											<td>{{ i.reason }}</td>
											<td>{{ i.credit }}</td>
											<td>{{ i.request_credit }}</td>
											<td>
												<span ng-if="i.status == 'Pending'" style="color: orange"> Pending </span>
												<span ng-if="i.status == 'Declined'" style="color: red"> Declined </span>
												<span ng-if="i.status == 'Approved'" style="color: green"> Approved </span>
											</td>
										</tr>
										<tr ng-if="listOfMyLeaveApplication.length == 0">
											<td colspan="8">
												<center> No record. </center>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<small style="padding:5px 7px;border: 2px solid #ccc;border-radius:7px;user-select:none">
							<span>
								Sick Leave Credit <br>
								Accrued : <b>{{sick_credit_accrued}}</b> - Used : <b>{{sick_credit_used}}</b> - Borrowed : <b>{{sick_credit_borrowed}}</b>
							</span>
						</small>
						<small class="mr-auto" style="padding:5px 7px;border: 2px solid #ccc;border-radius:7px;user-select:none">
							<span>
								Vacation Leave Credits <br>
								Accrued : <b>{{vacation_credit_accrued}}</b> - Used : <b>{{vacation_credit_used}}</b> - Borrowed : <b>{{vacation_credit_borrowed}}</b>
							</span>
						</small>

						<button type="button" data-dismiss="modal" class="btn btn-secondary btn-sm"> <i class="fa fa-times"></i> Close </button>
					</div>
				</div>
			</div>
		</div>
		<!-- Leave Application Modal (dtr table) -->
		<div class="modal fade" id="leaveApplicationModal" role="dialog">
			<div class="modal-dialog" style="margin-top: 90px">
				<div class="modal-content">
					<div class="modal-header">
						<h6 class="modal-title"><b> Leave Application </b></h6>
						<button type="button" class="close" data-dismiss="modal" style="outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="p-3" style="cursor:default;">
							<p style="margin:0 0 8px 0;padding:0;width:100%;border-bottom:1px solid grey"><small><b> *TYPE OF LEAVE </b></small></p>
							<ul style="padding:0;list-style:none">
								<li><small><input ng-click="computeNumberOfDaysToLeave()" type="radio" ng-model="leaveType" value="Paid Sick Leave" name="leaveType" style="cursor:pointer"> Paid Sick Leave</small></li>
								<li id="unpaidTimeOffID"><small><input ng-click="computeNumberOfDaysToLeave()" type="radio" ng-model="leaveType" value="Paid Time Off" name="leaveType" style="cursor:pointer"> Paid Time Off</small></li>
								<li><small><input ng-click="computeNumberOfDaysToLeave()" type="radio" ng-model="leaveType" value="Unpaid Time Off" name="leaveType" style="cursor:pointer"> Unpaid Time Off</small></li>
								<li><small><input ng-click="computeNumberOfDaysToLeave()" type="radio" ng-model="leaveType" value="Holiday Leave" name="leaveType" style="cursor:pointer"> Holiday Leave</small></li>
								<!-- ( ng-if="vaRegularization == 'Regular' && vacation_credit_balance > -2" ) <li><small><input type="radio" ng-model="leaveType" value="Other" name="leaveType" style="cursor:pointer"> Other : <input ng-model="leaveTypeOther" type="text" style="border:none;border-bottom:1px solid #ccc;outline:none;color:grey"></small></li> -->
							</ul>
							<br>
							<p style="margin:0 0 8px 0;padding:0;width:100%;border-bottom:1px solid grey"><small><b> *DOCUMENT </b></small></p>

							<small> Upload Files </small>
							<div style="margin-top:8px;width:100%;max-height: 200px;overflow: auto;border:1px solid grey">
								<div ng-repeat="proof in listOfProof" style="float:left;padding:8px;width:20%;height:100px;"> <!-- Kani nga DIV ang eh ng-repeat -->
									<i ng-click="removedImageFromListOfProof($index)" class="far fa-times-circle" style="float:right;margin:-4px -4px -12px 0;height:16px;position:relative;cursor:pointer;background:#fff;border-radius:50%"></i>
									<img ng-src="../proofImages/{{proof.proofImgName}}" style="width:100%;height:100%;border:1px solid #ccc">
								</div>

								<div style="float:left;padding:8px;width:20%;height:100px">
									<div onclick="document.getElementById('proof-upload').click()" style="width:100%;height:100%;cursor:pointer;background:#f3f3f3">
										<center><i class="fas fa-plus-circle" style="padding: 35% 0;color:grey;font-size: 30px"></i></center>
									</div>
									<input id="proof-upload" type="file" ng-model="file" file-model="file" file-input="files" onchange="angular.element(this).scope().uploadProofImage(this)" style="display:none">
								</div>
							</div>
							<br>
							<p style="margin:0 0 14px 0;padding:0;width:100%;border-bottom:1px solid grey"><small><b> *Others </b></small></p>

							<div style="margin-bottom:15px;width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>Reason &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input ng-model="leaveReason" type="text" oninput="this.value = this.value.replace(/[^0-9 A-Za-z!?()@*/+-.]/g, '').replace(/(\..*)\./g, '$1');" placeholder="Text here..." style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<div style="margin-bottom:15px;width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>No. Of Days &emsp;&emsp;&emsp;&emsp;&ensp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input ng-model="leaveNumberOfDays" type="text" placeholder="Auto calculate" disabled oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<div style="margin-bottom:15px;width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>Start Date &emsp;&emsp;&emsp;&emsp;&emsp;&nbsp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input id="leave_started_date" ng-change="computeNumberOfDaysToLeave()" ng-model="leave_started_date" type="date" placeholder="Text here..." style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<div style="margin-bottom:15px;width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>End Date &emsp;&emsp;&emsp;&emsp;&emsp;&ensp;&nbsp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input id="leave_end_date" ng-change="computeNumberOfDaysToLeave()" ng-model="leave_end_date" type="date" placeholder="Text here..." style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<div style="margin-bottom:15px;width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>Total Credits &emsp;&emsp;&emsp;&emsp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input ng-model="leaveCredit" type="text" placeholder="Auto calculate" disabled oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<div style="width:100%;height: 30px;padding-left:150px;border-bottom: 1px solid #ccc;">
								<div style="float:left;padding-top:1px;margin-left:-150px;width:150px;height:100%;text-align:left"><small>Request Credit &emsp;&emsp;&ensp;&ensp; : </small></div>
								<div style="float:left;width:100%;height:100%"><small>
										<input ng-model="requestLeaveCredit" type="text" disabled style="width:100%;border:none;outline:none;color:grey">
									</small></div>
							</div>
							<small>
								<p style="padding:0;margin:0"><small>Sick Leave Credit Balance &emsp;&emsp;&emsp; : <b>{{sick_credit_balance}}</b> </small></p>
								<p style="padding:0;margin:0"><small>Vacation Leave Credit Balance &ensp; : <b>{{vacation_credit_balance}}</b> </small></p>
							</small>

							<p id="leassthan2weeksNoteID" style="display:none"><small>
									<b>Note : </b> Requesting leave for less than 2 weeks can affect your attendance bunos, Attendance bunos may lost.
								</small></p>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="submitLeaveApplication()" type="button" class="btn btn-info btn-sm"> Submit leave request </button>
					</div>
				</div>
			</div>
		</div>

		<!-- Apply Change Schedule -->
		<div class="modal fade" id="changeScheduleApplicationModal" role="dialog">
			<div class="modal-dialog modal-xl" style="margin-top: 110px">
				<div class="modal-content">
					<div class="modal-header" style="height: 70px;background: #1E95C4;color:#fff">
						<h5 class="modal-title"><b> Change Schedule </b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color:#ccc;outline:none">&times;</button>
					</div>
					<div class="modal-body" style="height: 620px;background: #fff">
						<div style="width:100%;height: 100%;border:1px solid #ccc;overflow: auto">
							<table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
								<thead>
									<tr>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;width:5%;vertical-align: middle;" rowspan="2"> # </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Type </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;text-align: center;border-bottom:none" colspan="2"> Shift Date </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;" rowspan="2"> Schedule </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 120px;" rowspan="2"> Day Off </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Reason </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Status </th>
									</tr>
									<tr>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Start </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> End </th>
									</tr>
								</thead>
								<tbody>
									<tr ng-repeat="i in listOfMyRequestedChangeSchedule">
										<td>{{ $index+1 }}</td>
										<td>{{ i.type }}</td>
										<td>{{ i.shift_date_start }}</td>
										<td>{{ i.shift_date_end }}</td>
										<td>
											<ul ng-if="i.type == 'Normal'" style="margin:0;padding:0">
												<li ng-repeat="j in i.time_schedule" style="list-style:none">
													<span> Schedule : {{j.Monday_sched}} </span>
												</li>
											</ul>
											<ul ng-if="i.type == 'Customize'" style="margin:0;padding:0">
												<li ng-repeat="j in i.time_schedule" style="list-style:none">
													<span ng-if="j.Monday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Monday </span>:&ensp; {{j.Monday_sched}} <br></span>
													<span ng-if="j.Tuesday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Tuesday </span>:&ensp; {{j.Tuesday_sched}} <br></span>
													<span ng-if="j.Wednesday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Wednesday </span>:&ensp; {{j.Wednesday_sched}} <br></span>
													<span ng-if="j.Thursday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Thursday </span>:&ensp; {{j.Thursday_sched}} <br></span>
													<span ng-if="j.Friday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Friday </span>:&ensp; {{j.Friday_sched}} <br></span>
													<span ng-if="j.Saturday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Saturday </span>:&ensp; {{j.Saturday_sched}} <br></span>
													<span ng-if="j.Sunday_sched.split(':')[0] != 'undefined'"><span style="width:78px;float:left"> Sunday </span>:&ensp; {{j.Sunday_sched}} </span>
												</li>
											</ul>
										</td>
										<td>
											<ul style="margin:0;padding:0">
												<li ng-repeat="j in i.day_off" style="list-style:none">
													<span ng-if="j.Monday"> ☾ Monday <br></span>
													<span ng-if="j.Tuesday"> ☾ Tuesday <br></span>
													<span ng-if="j.Wednesday"> ☾ Wednesday <br></span>
													<span ng-if="j.Thursday"> ☾ Thursday <br></span>
													<span ng-if="j.Friday"> ☾ Friday <br></span>
													<span ng-if="j.Saturday"> ☾ Saturday <br></span>
													<span ng-if="j.Sunday"> ☾ Sunday </span>
												</li>
											</ul>
										</td>
										<td>{{ i.reason }}</td>
										<td>
											<span ng-if="i.status == 'Pending'" style="color:orange">{{ i.status }}</span>
											<span ng-if="i.status == 'Approved'" style="color:green">{{ i.status }}</span>
											<span ng-if="i.status == 'Declined'" style="color:red">{{ i.status }}</span>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" data-toggle="modal" data-target="#requestToChangeScheduleFormModal" class="btn btn-info btn-sm"> Request Change Schedule </button>
					</div>
				</div>
			</div>
		</div>

		<!-- Apply Change Schedule Form -->
		<script>
			function showNormalShiftFormChangeSched() {
				document.querySelector('#normalSchedFormContainer').style = 'padding: 5px;margin-top: 5px;user-select:none;display:block';
				document.querySelector('#customizeSchedFormContainer').style = 'display:none';

				document.querySelector('#submitNormalSchedBTNid').style = 'display:block';
				document.querySelector('#submitCustomizeSchedBTNid').style = 'display:none';
			}

			function showCustomizeShiftFormChangeSched() {
				document.querySelector('#normalSchedFormContainer').style = 'display:none';
				document.querySelector('#customizeSchedFormContainer').style = 'padding: 5px;margin-top: 5px;user-select:none;display:block';

				document.querySelector('#submitNormalSchedBTNid').style = 'display:none';
				document.querySelector('#submitCustomizeSchedBTNid').style = 'display:block';
			}
		</script>
		<div class="modal fade" id="requestToChangeScheduleFormModal" role="dialog">
			<div class="modal-dialog modal-lg" style="margin-top: 60px">
				<div class="modal-content">
					<div class="modal-header" style="height: 70px;background: #1E95C4;color:#fff">
						<h5 class="modal-title"><b> Change Schedule </b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color:#ccc;outline:none">&times;</button>
					</div>
					<div class="modal-body" style="max-height: 700px;overflow:auto">
						<div style="width:100%; height: 100%;">
							<button onclick="showNormalShiftFormChangeSched()" class="btn btn-outline-info btn-sm"> Normal </button>
							<button onclick="showCustomizeShiftFormChangeSched()" class="btn btn-outline-info btn-sm"> Customize </button>
							<hr style="margin: 10px 0 0 0;">
							<div style="padding: 5px;margin-top: 5px;width:100%; height: calc(100% - 40px);user-select:none"> <small>
									<b> Shift Date </b> <br>
									&emsp;Start : <input id="ShiftDateStart" type="date" style="cursor: pointer; outline:none"> &emsp;
									End : <input id="ShiftDateEnd" type="date" style="cursor: pointer; outline:none">
									<br><br>

									<b> Day Off </b> - ( Select Rest Day's ) <br>
									<div style="padding: 10px;margin-top:10px;width: 100%;border: 1px solid #ccc">
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Monday_shift" type="checkbox" style="cursor: pointer; outline:none"> Monday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Tuesday_shift" type="checkbox" style="cursor: pointer; outline:none"> Tuesday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Wednesday_shift" type="checkbox" style="cursor: pointer; outline:none"> Wednesday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Thursday_shift" type="checkbox" style="cursor: pointer; outline:none"> Thursday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Friday_shift" type="checkbox" style="cursor: pointer; outline:none"> Friday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Saturday_shift" type="checkbox" style="cursor: pointer; outline:none"> Saturday &emsp;
										<input ng-click="toHideAndShowTheCustomizeSchedules()" id="Sunday_shift" type="checkbox" style="cursor: pointer; outline:none"> Sunday
									</div>
									<br>

									<b> Time Schedule </b><br>
									<div id="normalSchedFormContainer"> <!-- Normal Shift -->
										&emsp; Time In &ensp; <input ng-model="normal_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="normal_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
										<select ng-model="normal_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
											<option value="AM">AM</option>
											<option value="PM">PM</option>
										</select> <br>
										&emsp; Time Out <input ng-model="normal_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="normal_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
										<select ng-model="normal_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
											<option value="AM">AM</option>
											<option value="PM">PM</option>
										</select>
									</div>

									<div id="customizeSchedFormContainer" style="display:none"> <!-- Customize Shift -->
										<!-- Monday -->
										<div id="mondayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Monday</b> <br>
											Time In &ensp; <input ng-model="customize_monday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_monday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_monday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_monday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_monday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_monday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Tuesday -->
										<div id="tuesdayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Tuesday</b> <br>
											Time In &ensp; <input ng-model="customize_tuesday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_tuesday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_tuesday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_tuesday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_tuesday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_tuesday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Wednesday -->
										<div id="wednesdayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Wednesday</b> <br>
											Time In &ensp; <input ng-model="customize_wednesday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_wednesday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_wednesday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_wednesday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_wednesday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_wednesday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Thursday -->
										<div id="thursdayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Thursday</b> <br>
											Time In &ensp; <input ng-model="customize_thursday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_thursday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_thursday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_thursday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_thursday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_thursday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Friday -->
										<div id="fridayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Friday</b> <br>
											Time In &ensp; <input ng-model="customize_friday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_friday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_friday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_friday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_friday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_friday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Saturday -->
										<div id="saturdayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Saturday</b> <br>
											Time In &ensp; <input ng-model="customize_saturday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_saturday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_saturday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_saturday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_saturday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_saturday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
										<!-- Sunday -->
										<div id="sundayContainer" style="padding: 7px 10px 0 10px;float:left;width:50%">
											<b>Sunday</b> <br>
											Time In &ensp; <input ng-model="customize_sunday_timeIn_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_sunday_timeIn_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_sunday_timeIn_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select> <br>
											Time Out <input ng-model="customize_sunday_timeOut_hr" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : <input ng-model="customize_sunday_timeOut_min" type="text" maxlength="2" style="width: 50px;text-align:center;border: none;border-bottom: 1px solid #ccc;outline: none" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
											<select ng-model="customize_sunday_timeOut_ampm" style="padding: 0 10px;border:none;cursor: pointer;outline:none">
												<option value="AM">AM</option>
												<option value="PM">PM</option>
											</select>
										</div>
									</div>

									<b style="float:left;padding-top: 10px;width:100%"> Reason </b> <br>
									<textarea ng-model="request_change_schedule_reason" style="width: 100%;height: 100px;outline:none;resize:none" oninput="this.value = this.value.replace(/[^0-9 A-Za-z!?()@*/+-.]/g, '').replace(/(\..*)\./g, '$1');"></textarea>
								</small> </div>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="submitRequestToChangeSchedule('Normal')" id="submitNormalSchedBTNid" type="button" class="btn btn-info btn-sm float-right"> Submit Normal Schedule </button>
						<button ng-click="submitRequestToChangeSchedule('Customize')" id="submitCustomizeSchedBTNid" type="button" class="btn btn-info btn-sm float-right" style="display:none"> Submit Customize Schedule </button>
					</div>
				</div>
			</div>
		</div>

		<!-- New OT -->
		<div class="modal fade" id="newOTmodal" role="dialog">
			<div class="modal-dialog" style="margin-top:150px">
				<div class="modal-content">
					<div class="modal-header" style="background: #1E95C4">
						<h5><b style="color:#fff">OVERTIME</b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color: #fff;text-shadow:none;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label>Shift Date</label>
							<input type="text" ng-model="OTshiftdate" class="form-control" style="font-size: 12px" disabled>
						</div>
						<div class="form-group">
							<label>Excess Hours</label>
							<input type="text" ng-model="OTExcessHours" class="form-control" style="font-size: 12px" disabled>
						</div>
						<div class="form-group">
							<label>OT time</label>
							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label style="font-size: 15px">Hours</label>
										<input type="text" ng-model="OTtimehours" class="form-control" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label style="font-size: 15px">Minutes</label>
										<input type="text" ng-keyup="validatemins()" ng-model="OTtimeminutes" class="form-control" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
									</div>
								</div>
							</div>
						</div>
						<div class="form-group">
							<textarea class="form-control" ng-model="newOTreason" placeholder="Please type the reason/notes of your OT here." style="height: 150px ; font-size: 12px !important"></textarea>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" ng-click="newOvertimeProcess()" class="btn btn-success btn-sm">Submit</button>
					</div>
				</div>
			</div>
		</div>

		<!-- Apply Overtime -->
		<div class="modal fade" id="applyForOvertimeModal" role="dialog">
			<div class="modal-dialog modal-xl" style="margin-top: 110px">
				<div class="modal-content">
					<div class="modal-header" style="height: 70px;background: #1E95C4;color:#fff">
						<h5 class="modal-title"><b> OVERTIME </b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color:#ccc;outline:none">&times;</button>
					</div>
					<div class="modal-body" style="height: 620px;background: #fff">
						<div style="width:100%;height: 100%;border:1px solid #ccc;overflow: auto">
							<table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
								<thead>
									<tr>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;width:5%;vertical-align: middle;"> # </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Approver </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Type </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Shift Date </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Start time </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> End time </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Status </th>
										<th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Action </th>
									</tr>
								</thead>
								<tbody>
									<tr ng-repeat="i in gettedListOfApplication">
										<td> {{$index+1}} </td>
										<td> {{ i.approver_name }} </td>
										<td> {{ i.type }} </td>
										<td> {{ i.shift_date }} </td>
										<td> {{ i.time_in }} </td>
										<td> {{ i.time_out }} </td>
										<td ng-if="i.approval_status != 'Pending'" colspan="2">
											<span ng-if="i.approval_status == 'Cancelled'"> Cancelled </span>
											<span ng-if="i.approval_status == 'Declined'" style="color: red"> Declined </span>
											<span ng-if="i.approval_status == 'Approved'" style="color: green"> Approved </span>
										</td>
										<td ng-if="i.approval_status == 'Pending'"> <span ng-if="i.approval_status == 'Pending'" style="color: orange"> Pending </span> </td>
										<td ng-if="i.approval_status == 'Pending'">
											<button ng-if="i.approval_status == 'Pending'" ng-click="updateOvertimeApplication(i) ; overtimeTypeOfAction(i.id,'Update')" data-toggle="modal" data-target="#applyForOvertimeFormModal" class="btn btn-outline-default btn-sm"> <i class="fa fa-edit"></i> </button>
											<button ng-if="i.approval_status == 'Pending'" ng-click="cancelOvertimeApplication(i)" class="btn btn-outline-default btn-sm"> <i class="fa fa-times"></i> </button>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-click="getPOCsOfVA() ; overtimeTypeOfAction(0,'Apply')" type="button" data-toggle="modal" data-target="#applyForOvertimeFormModal" class="btn btn-info btn-sm"><i class="fal fa-clock"></i> Apply Overtime </button>
					</div>
				</div>
			</div>
		</div>

		<!-- Apply From Overtime -->
		<div class="modal fade" id="applyForOvertimeFormModal" role="dialog">
			<div class="modal-dialog" style="margin-top: 30px">
				<div class="modal-content">
					<div class="modal-header" style="height: 70px;background: #1E95C4;color:#fff">
						<h5 class="modal-title"><b> OVERTIME FORM </b></h5>
						<button type="button" class="close" data-dismiss="modal" style="color:#ccc;outline:none">&times;</button>
					</div>
					<div class="modal-body">
						<p style="padding: 15px 15px 0 15px"><small> Shift Date : <input id="shiftDateOvertimeAppliedID" ng-model="shiftDateOvertimeApplied" ng-change="determineOvertimeType() ; overtimeComputeTotal('started')" id="shiftDateOvertimeAppliedID" type="date" style="padding: 2px 10px;outline:none;border: 1px solid #ccc;border-radius: 2px;"> </small></p>
						<p style="padding: 10px 15px 0 15px"><small> Work Type :
								<b ng-if="overtimeWorkType != undefined">{{overtimeWorkType}}</b>
								<b ng-if="overtimeWorkType == undefined" style="color:grey"> --------- </b>
							</small></p>

						<p style="padding: 10px 15px 0 15px"><small> Time Start :
								<!-- <input ng-model="overtimeStart" id="overtimeStart" ng-change="trapLimit12(overtimeStart,'overtimeStart') ; computeTotalOverTime()" type="text" maxlength="2" style="padding: 2px 0;outline:none;width:40px;text-align:center;border: 0;border-bottom: 1px solid #ccc;border-radius: 2px;"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : 
                                <input ng-model="overtimeStartmin" id="overtimeStartmin" ng-change="trapLimit59(overtimeStartmin,'overtimeStartmin') ; computeTotalOverTime()" type="text" maxlength="2" style="padding: 2px 0;outline:none;width:40px;text-align:center;border: 0;border-bottom: 1px solid #ccc;border-radius: 2px;"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
                                &ensp;<input ng-model="overtimeTimeStartAmPm" ng-click="computeTotalOverTime()" name="overtimeTimeStartAmPm" value="AM" type="radio" style="cursor:pointer"> AM
                                &nbsp;<input ng-model="overtimeTimeStartAmPm" ng-click="computeTotalOverTime()" name="overtimeTimeStartAmPm" value="PM" type="radio" style="cursor:pointer"> PM
                                <br> -->
								<input id="started_overtimeID" ng-model="started_overtime" ng-change="overtimeComputeTotal('started')" type="time" style="width: 120px; border: 1px solid #ccc; outline:none">
							</small></p>
						<p style="padding: 10px 15px 0 15px"><small> Time End &ensp;:
								<!-- <input ng-model="overtimeEnd" id="overtimeEnd" ng-change="trapLimit12(overtimeEnd,'overtimeEnd') ; computeTotalOverTime()" type="text" maxlength="2" style="padding: 2px 0;outline:none;width:40px;text-align:center;border: 0;border-bottom: 1px solid #ccc;border-radius: 2px;"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"> : 
                                <input ng-model="overtimeEndmin" id="overtimeEndmin" ng-change="trapLimit59(overtimeEndmin,'overtimeEndmin') ; computeTotalOverTime()" type="text" maxlength="2" style="padding: 2px 0;outline:none;width:40px;text-align:center;border: 0;border-bottom: 1px solid #ccc;border-radius: 2px;"  oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');">
                                &ensp;<input ng-model="overtimeTimeEndAmPm" ng-click="computeTotalOverTime()" name="overtimeTimeEndAmPm" value="AM" type="radio" style="cursor:pointer"> AM
                                &nbsp;<input ng-model="overtimeTimeEndAmPm" ng-click="computeTotalOverTime()" name="overtimeTimeEndAmPm" value="PM" type="radio" style="cursor:pointer"> PM
                                <br> -->
								<input id="ended_overtimeID" ng-model="ended_overtime" ng-change="overtimeComputeTotal('end')" type="time" style="width: 120px; border: 1px solid #ccc; outline:none">
							</small></p>
						<p id="alertForInvalidTime" style="padding: 0 15px;display:none"><small style="color: red">
								The end time should not be greater than the start time.
							</small></p>
						<p style="padding: 10px 15px 0 15px"><small> Total Time :
								<span ng-if="totalOverTime.split(':')[0] > 0 || (totalOverTime.split(':')[0] == 0 && totalOverTime.split(':')[1] > 0)">{{ totalOverTime }}</span>
								<span ng-if="totalOverTime.split(':')[0] < 0 || (totalOverTime.split(':')[0] == 0 && totalOverTime.split(':')[1] <= 0)" style="color:red">{{ totalOverTime }}</span>
								<span ng-if="totalOverTime == undefined">--:--</span>
							</small></p>

						<p style="padding: 10px 15px 0 15px"><small> Reason :
								<textarea ng-model="overtimeReason" oninput="this.value = this.value.replace(/[^0-9 A-Za-z!?()@*/+-.]/g, '').replace(/(\..*)\./g, '$1');" style="width: 100%;height: 130px;border: 1px solid #ccc;outline:none;resize:none" placeholder="Reason here..."></textarea>
							</small></p>

						<p style="padding: 10px 15px 0 15px;margin:0"><small> Upload Files
								<div style="width:100%;max-height: 200px;overflow: auto;border:1px solid #ccc">
									<div ng-repeat="proof in listOfProof" style="float:left;padding:8px;width:20%;height:100px;"> <!-- Kani nga DIV ang eh ng-repeat -->
										<i ng-click="removedImageFromListOfProof($index)" class="far fa-times-circle" style="float:right;margin:-4px -4px -12px 0;height:16px;position:relative;cursor:pointer;background:#fff;border-radius:50%"></i>
										<img ng-src="../proofImages/{{proof.proofImgName}}" style="width:100%;height:100%;border:1px solid #ccc">
									</div>

									<div style="float:left;padding:8px;width:20%;height:100px">
										<div onclick="document.getElementById('proof-upload').click()" style="width:100%;height:100%;cursor:pointer;background:#f3f3f3">
											<center><i class="fas fa-plus-circle" style="padding: 35% 0;color:grey;font-size: 30px"></i></center>
										</div>
										<input id="proof-upload" type="file" ng-model="file" file-model="file" file-input="files" onchange="angular.element(this).scope().uploadProofImage(this)" style="display:none">
									</div>
								</div>
							</small></p>

						<p style="padding: 10px 15px 0 15px"><small> Approver :
								<select ng-model='overtimeApprover_id' style="padding: 2px 0;outline:none;width:180px;text-align:center;border: 0;border-bottom: 1px solid #ccc;border-radius: 2px;cursor:pointer">
									<option value="" hidden> --- Select --- </option>
									<option ng-repeat="i in listOfPOCs" value="{{i.approver_id}}">{{ i.name }}</option>
								</select>
							</small></p>
					</div>
					<div class="modal-footer">
						<button ng-click="submitOvertime()" id="submitOvertimeButtonID" type="button" class="btn btn-success btn-sm"> Submit </button>

						<small id="invalidShiftDateNoteID" style="display:none"> YOU HAVE ALREADY APPLIED BY THE DATE OF THIS SHIFT </small>
					</div>
				</div>
			</div>
		</div>
</body>

</html>