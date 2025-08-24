<div class="SuperadminContainer" ng-init="getAllSchedules() ; getAllEmployee()">
	<div class="headerContainer">
		<span class="titleContainer" style="margin-left: 15px">DTR ADJUSTMENT</span>
	</div>
	<div class="profile-schedule-table-container">
		<table class="table table-striped table-bordered">
			<thead>
				<tr>
					<th colspan="3">
						<input ng-model="searchAttendanceEmployee" type="text" placeholder="search employee" style="width: 250px">

						<button data-toggle="modal" data-target="#exportAllEmployeeAttendanceExcelModal" class="btn btn-warning btn-sm right click-active"><i class="fa fa-file-export"></i> Export Excel</button>
					</th>
				</tr>
				<tr>
					<th style="width: 5%"> # </th>
					<th> Employee </th>
					<th style="width: 15%"> Action </th>
				</tr>
			</thead>
			<tbody>
				<tr ng-repeat="i in employeeList | filter: {name:searchAttendanceEmployee}">
					<td>{{$index+1}}</td>
					<td>{{i.name}}</td>
					<td><button ng-click="getEmployeeScheduleSet(i)" data-toggle="modal" data-target="#viewAttendanceModal" class="btn btn-success btn-sm">View Attendance</button></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<!-- Show Attendance Modal -->
<div class="modal fade" id="viewAttendanceModal" role="dialog">
	<div class="modal-dialog modal-xl" style="margin-top: 80px">
		<div class="modal-content">
			<div class="modal-header">
				<span style="font-weight: bolder">{{viewAttendanceHeaderName}}</span>
			</div>
			<div class="modal-body">
				<div class="profile-schedule-table-container" style="height: 700px;overflow-x: hidden">
					<table class="table table-striped table-bordered">
						<thead>
							<tr>
								<th colspan="11">
									<select ng-change="showOtherGeneratedSchedule()" ng-model="employeeAttendanceId" style="width: 300px">
										<option ng-repeat="i in employeeScheduleSet" value="{{i.id}}">{{i.optionFromToDate}}</option>
									</select>

									<button data-toggle="modal" data-target="#exportExcelModal" class="btn btn-success btn-sm right click-active"><i class="fa fa-file-export"></i> Export Excel</button>
								</th>
							</tr>
							<tr>
								<th rowspan="2" style="width: 5%">#</th>
								<th colspan="4" style="width: 180px">Schedule</th>
								<th colspan="2" style="width: 180px">Clock</th>
								<th rowspan="2">Tardiness</th>
								<th rowspan="2">Undertime</th>
								<th rowspan="2">Break</th>
								<th rowspan="2">Working Hours</th>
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
							<tr ng-repeat="i in viewEmployeeAttendance">
								<td>{{$index+1}}</td>
								<td>{{i.converted_schedule_day}}</td>
								<td ng-if="!i.rest_day">
									{{i.converted_schedule_in_date}} <br /> {{i.converted_schedule_in_time}}
								</td>
								<td ng-if="!i.rest_day">
									{{i.converted_schedule_out_date}} <br /> {{i.converted_schedule_out_time}}
								</td>
								<td ng-if="!i.rest_day">{{i.break_sched}}</td>

								<td ng-if="i.rest_day" style="text-align:center">
									<b>{{i.converted_schedule_in_date}} <br /> {{i.converted_schedule_in_time}}</b>
								</td>
								<td ng-if="i.rest_day" style="text-align:center">
									<b>{{i.converted_schedule_out_date}} <br /> {{i.converted_schedule_out_time}}</b>
								</td>
								<td ng-if="i.rest_day">
									<b>Rest Day</b> <br />
									<span ng-if="i.rest_day_status">( {{ i.rest_day_status }} )</span>
								</td>
								<td> {{i.time_in_date}} <br /> {{i.time_in_time}} </td>
								<td> {{i.time_out_date}} <br /> {{i.time_out_time}} </td>
								<td>{{i.tardiness}}</td>
								<td>{{i.undertime}}</td>
								<td>{{i.break}}</td>
								<td>{{i.total_hours}}</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<!-- <button type="submit" class="btn btn-default btn-sm" style="background: #00598E"><span style="color: white ; font-family: 'Poppins', sans-serif">Save</span></button> -->
			</div>
		</div>
	</div>
</div>

<!-- Export ALL Employrr Attendance Modal -->
<div class="modal fade" id="exportAllEmployeeAttendanceExcelModal" role="dialog">
	<div class="modal-dialog" style="margin-top: 80px">
		<div class="modal-content">
			<div class="modal-header">
				<span style="font-weight: bolder">Export to EXCEL</span>
			</div>
			<div class="modal-body">
				<div class="exportExcelContainer">
					<div>
						<small><b>Date From</b></small>
						<input ng-model="exportAllEmployeeAttendanceDateFrom" type="date" id="exportfrom">
					</div>
					<div>
						<small><b>Date To</b></small>
						<input ng-model="exportAllEmployeeAttendanceDateTo" type="date" id="exportto">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button ng-click="exportAllEmployeeDTRexcel()" class="btn btn-success btn-sm"> Export </button>
			</div>
		</div>
	</div>
</div>

<!-- Show Attendance Modal -->
<div class="modal fade" id="exportExcelModal" role="dialog">
	<div class="modal-dialog" style="margin-top: 80px">
		<div class="modal-content">
			<div class="modal-header">
				<span style="font-weight: bolder">Export to EXCEL</span>
			</div>
			<div class="modal-body">
				<div class="exportExcelContainer">
					<div>
						<small><b>Date From</b></small>
						<input ng-model="exportDateFrom" type="date" id="exportfrom">
					</div>
					<div>
						<small><b>Date To</b></small>
						<input ng-model="exportDateTo" type="date" id="exportto">
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button ng-click="exportDTRexcel()" class="btn btn-success btn-sm"> Export </button>
			</div>
		</div>
	</div>
</div>

<style>
	.right {
		float: right
	}

	.exportExcelContainer {
		width: 100%;
		display: flex;
		flex-direction: row;
		justify-content: space-between;
	}

	.exportExcelContainer div {
		width: 49%;
		display: flex;
		flex-direction: column;
		justify-content: center;
	}

	.exportExcelContainer div input {
		padding: 8px 5px;
		width: 100%;
		font-size: 13px;
		outline: none;
		border-radius: 4px;
		border: 1px solid #ccc
	}
</style>