<div style="padding: 0 10px; position: relative">
    <div style="width: 100% ; height: 55px ; padding: 0 ; border-bottom: 2px solid #00958E ;">
        <label style="font-size: 18px; font-weight: 700;padding: 15px 0; user-select: none"> Attendance </label>

        <div class="btn-group dropleft" style="float: right; margin-top: 15px; margin-left: 10px;position: static !important;z-index: 999 !important">
            <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fa fa-cog" style="margin-top: 5px;font-size: 20px;color:#2A3F54;cursor:pointer"></i> </span>
            <div class="dropdown-menu" style="width:250px !important; background: #fff; border: 1px solid grey">
                <button data-toggle="modal" data-target="#exportAllVAsAttendanceModal" class="btn btn-outline-secondary btn-sm"> EXPORT TO EXCEL </button>
                <button ng-click="getAttendanceHistory()" data-toggle="modal" data-target="#showAttendanceHistoryModal" class="btn btn-outline-secondary btn-sm"> VIEW HISTORY </button>
            </div>
        </div>
        <div style="float: right; margin-top: 15px; margin-left: 10px;padding-right: 7px;width: 200px; height: 55%;border: 1px solid #ccc;border-radius: 6px">
            <input ng-model="searchVAs" type="search" placeholder="search" style="outline:none; padding: 3px 5px; border: 1px solid #ccc; border-radius: 5px;color: grey;width:calc(100% - 20px); height: 100%;font-size: 13px;border:none"> <i class="fas fa-search" style="padding-top: 6px; float: right; color:grey"></i>
        </div>
    </div>
    <div style="width:100% ; height: calc(100% - 55px)">

        <div style="height: calc(100% - 120px); border: 1px solid #ccc; overflow:auto">
            <table class="table table-hover table-striped table-bordered" style="position:relative;font-size: 12px;">
                <thead>
                    <tr>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;width:3%; font-size:17px"> <i class="far fa-sort"></i> </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Employee ID </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Employee </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Schedule </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Time In </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Time Out </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Action </th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="i in listOfVA_dtr | filter: {name:searchVAs}">
                        <td> 
                            <i ng-if="i.time_in != null && i.time_in != '' && i.time_in != 'RestDay' && i.time_in != 'changeSched' && i.time_in != 'leave'" class="fas fa-square" style="color:#1ECD6E;font-size: 20px"></i> 
                            <i ng-if="i.time_in == null || i.time_in == ''" class="fas fa-square" style="color:#EA4C37;font-size: 20px"></i> 
                            <i ng-if="i.time_in == 'RestDay'" class="fas fa-square" style="color:#7A7A7A;font-size: 20px"></i> 
                            <i ng-if="i.time_in == 'changeSched'" class="fas fa-square" style="color:#17A2B8;font-size: 20px"></i> 
                            <i ng-if="i.time_in == 'leave'" class="fas fa-square" style="color:#9E54B8;font-size: 20px"></i> 
                        </td>
                        <td>{{ i.vaID_number }}</td>
                        <td>{{ i.name }}</td>
                        <td>{{ i.schedule_time }}</td>
                        <td> <span ng-if="i.time_in != 'RestDay' && i.time_in != 'changeSched' && i.time_in != 'leave'">{{ i.time_in }}</span> </td>
                        <td>{{ i.time_out }}</td>
                        <td> <button ng-click="showVAattendance(i)" data-toggle="modal" data-target="#showDetails" class="btn btn-default btn-sm underlineHover" style="box-shadow:none"> View Details </button> </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 10px; padding: 35px 0; width:100%; height: 100px; text-align:center ; background: #f5f5f5">
            <i class="fas fa-square" style="color: #1ECD6E;font-size: 25px"></i><b> Present </b> &emsp;&emsp;
            <i class="fas fa-square" style="color: #EA4C37;font-size: 25px"></i><b> Absent </b> &emsp;&emsp;
            <i class="fas fa-square" style="color: #7A7A7A;font-size: 25px"></i><b> Rest Day </b> &emsp;&emsp;
            <i class="fas fa-square" style="color: #17A2B8;font-size: 25px"></i><b> Vacant </b> &emsp;&emsp;
            <i class="fas fa-square" style="color: #9E54B8;font-size: 25px"></i><b> Leave </b>
        </div>

    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="showDetails" role="dialog">
    <div class="modal-dialog modal-xl" style="margin-top: 50px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> Daily Time Record </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="float:left;margin-bottom: 10px;font-size:13px;width:100%;height: 80px;">
                    <div style="float:left;width: 70%;height:100%">
                        <p style="float:left;padding: 0 0 5px 0;margin:0;width: 100%">
                            <span style="float:left;font-weight:700;width: 120px;">Employee ID</span>: {{ details_employee_id }}
                        </p>
                        <p style="float:left;padding: 0 0 5px 0;margin:0;width: 100%">
                            <span style="float:left;font-weight:700;width: 120px;">Employee Name</span>: {{ details_employee_name }} &emsp;&emsp;
                            <span style="display:inline-block;;font-weight:700;width: 75px;">Date Hired</span>: {{ details_employee_date_hired }}
                        </p>
                        <p style="float:left;padding: 0 0 5px 0;margin:0;width: 100%">
                            <span style="display:inline-block;font-weight:700;width: 120px;">Time Shift</span>: {{ details_employee_schedule }} &emsp;&emsp;
                            <span style="display:inline-block;;font-weight:700;width: 35px;">Date</span>: {{ details_employee_attendance_filter_month_selected }} {{ details_employee_attendance_filter_year }}
                        </p>
                    </div>
                    <div style="float:right;padding-top:46px;width: 30%;height:100%">
                        <div class="btn-group dropleft" style="float:right;">
                            <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="fa fa-cog" style="padding-top:3px;font-size: 19px;color:#2A3F54;cursor:pointer"></i> </span>
                            <div class="dropdown-menu" style="width: 200px !important;background: #fff">
                                <button data-toggle="modal" data-target="#exportVAattendanceModal" class="btn btn-outline-secondary btn-sm"> Export </button>
                            </div>
                        </div>

                        <select ng-model="details_employee_attendance_filter_year" style="float:right;margin-right: 10px;padding: 2px 5px;cursor:pointer;outline:none">
                            <option value='2021'> 2021 </option>
                            <option value='2022'> 2022 </option>
                            <option value='2023'> 2023 </option>
                            <option value='2024'> 2024 </option>
                            <option value='2025'> 2025 </option>
                        </select>
                        <select ng-model="details_employee_attendance_filter_month" ng-change="searchChangeFilter()" style="float:right;margin-right: 10px;padding: 2px 5px;cursor:pointer;outline:none">
                            <option value='01'> January </option> <option value='02'> February </option> <option value='03'> March </option> <option value='04'> April </option> <option value='05'> May </option> <option value='06'> June </option>
                            <option value='07'> July </option> <option value='08'> August </option> <option value='09'> September </option> <option value='10'> October </option> <option value='11'> November </option> <option value='12'> December </option>
                        </select>
                    </div>
                </div>
                <div style="float:right; width: 100%;height: 500px; border: 10px solid #fff; border: 1px solid #ccc; overflow:auto">
                    <table class="table  table-hover table-striped table-bordered" style="position:relative;font-size: 12px;">
                        <thead>
                            <tr>
                                <th style="width: 3%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> <i class="far fa-paint-roller"></i> </th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> Shift </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> Schedule </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> Shift In </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> Shift Out </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"><center> Total Hours </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"><center> Tardiness </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"><center> Break </center></th>
                                <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"><center> Invalid </center></th>
                            </tr>
                            <tr>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Day </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Date </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> From </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> To </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Date </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Time </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Date </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> Time </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="i in details_employee_attendance | filter:{ month:details_employee_attendance_filter_month, year:details_employee_attendance_filter_year }">
                                <td><i ng-if="i.log_in != null && i.log_in != '' && i.log_in != 'RestDay' && i.log_in != 'changeSched' && i.log_in != 'leave'" class="fas fa-square" style="color:#1ECD6E;font-size: 20px"></i> 
                                    <i ng-if="i.log_in == null || i.log_in == ''" class="fas fa-square" style="color:#EA4C37;font-size: 20px"></i> 
                                    <i ng-if="i.log_in == 'RestDay'" class="fas fa-square" style="color:#7A7A7A;font-size: 20px"></i> 
                                    <i ng-if="i.log_in == 'changeSched'" class="fas fa-square" style="color:#17A2B8;font-size: 20px"></i> 
                                    <i ng-if="i.log_in == 'leave'" class="fas fa-square" style="color:#9E54B8;font-size: 20px"></i> 
                                </td>
                                <td>
                                    <span ng-if="i.day == 'Monday'"> MON </span>
                                    <span ng-if="i.day == 'Tuesday'"> TUE </span>
                                    <span ng-if="i.day == 'Wednesday'"> WED </span>
                                    <span ng-if="i.day == 'Thursday'"> THU </span>
                                    <span ng-if="i.day == 'Friday'"> FRI </span>
                                    <span ng-if="i.day == 'Saturday'"><b> SAT </b></span>
                                    <span ng-if="i.day == 'Sunday'"><b> SUN </b></span>
                                </td>
                                <td> <span ng-if="i.day == 'Saturday' || i.day == 'Sunday'"><b>{{ i.date }}</b></span> <span ng-if="i.day != 'Saturday' && i.day != 'Sunday'">{{ i.date }}</span> </td>
                                
    <!-- if dili leave -->      <td ng-if="i.log_in != 'RestDay' && i.log_in != 'changeSched' && i.log_in != 'leave'"> {{ i.time_from }} </td>
    <!-- if dili leave -->      <td ng-if="i.log_in != 'RestDay' && i.log_in != 'changeSched' && i.log_in != 'leave'"> {{ i.time_to }} </td>
    <!-- if dili leave -->      <td ng-if="i.log_in == 'RestDay' || i.log_in == 'changeSched'" colspan="2"><center><b> -- </b></center></td>
                                
    <!-- if naka leave -->      <td ng-if="i.log_in == 'leave'" colspan="2"><center><b> {{ i.leave_type }} </b></center></td>

                                <td>{{ i.date_log_in }}</td>
                                <td> <span ng-if="i.log_in != 'RestDay' && i.log_in != 'changeSched' && i.log_in != 'leave'">{{ i.log_in }}</span> </td>
                                <td>{{ i.date_log_out }}</td>
                                <td>{{ i.log_out }}</td>
                                <td>{{ i.total_hour }}</td>
                                <td>{{ i.tardiness }}</td>
                                <td>{{ i.break_time }}</td>
                                <td>{{ i.noLogOutDate }} {{ i.noLogOutTime }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
            </div>
            <div class="modal-footer">
                <div style="padding: 20px 0; width:100%; text-align:center; background:#f5f5f5">
                    <i class="fas fa-square" style="color: #1ECD6E;font-size: 25px"></i><b> Present </b> &emsp;&emsp;
                    <i class="fas fa-square" style="color: #EA4C37;font-size: 25px"></i><b> Absent </b> &emsp;&emsp;
                    <i class="fas fa-square" style="color: #7A7A7A;font-size: 25px"></i><b> Rest Day </b> &emsp;&emsp;
                    <i class="fas fa-square" style="color: #17A2B8;font-size: 25px"></i><b> Vacant </b> &emsp;&emsp;
                    <i class="fas fa-square" style="color: #9E54B8;font-size: 25px"></i><b> Leave </b>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Export Attendance Modal -->
<div class="modal fade" id="exportVAattendanceModal" role="dialog">
    <div class="modal-dialog" style="margin-top: 30px; font-size: 12px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-size: 13px; font-weight: bolder ; color: black"> Export Attendance </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="float:left; width: 100%">
                    <table class="table table-bordered" style="font-size: 12px">
                        <thead>
                            <tr> <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> SELECT FROM DATE TO DATE </center></th> </tr>
                            <tr>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> From </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> To </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td> <input ng-model="exportFromIndividualVA" type="date" style="padding: 5px;width:100%;border: 1px solid #ccc;outline:none"> </td>
                                <td> <input ng-model="exportToIndividualVA" type="date" style="padding: 5px;width:100%;border: 1px solid #ccc;outline:none"> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button ng-click="exportIndividualAttendance()" class="btn btn-info btn-sm"> Export </button>
            </div>
        </div>
    </div>
</div>

<!-- Export All VA's Attendance Modal -->
<div class="modal fade" id="exportAllVAsAttendanceModal" role="dialog">
    <div class="modal-dialog" style="margin-top: 30px; font-size: 12px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-size: 13px; font-weight: bolder ; color: black"> Export All Attendance Of VA's </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="float:left; width: 100%">
                    <table class="table table-bordered" style="font-size: 12px">
                        <thead>
                            <tr> <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"><center> SELECT FROM DATE TO DATE </center></th> </tr>
                            <tr>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> From </th>
                                <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;"> To </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td> <input ng-model="exportFromAllVAsAttendance" type="date" style="padding: 5px;width:100%;border: 1px solid #ccc;outline:none"> </td>
                                <td> <input ng-model="exportToAllVAsAttendance" type="date" style="padding: 5px;width:100%;border: 1px solid #ccc;outline:none"> </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button ng-click="exportAllAttendance()" class="btn btn-info btn-sm"> Export </button>
            </div>
        </div>
    </div>
</div>

<!-- Show Attendance History Modal -->
<div class="modal fade" id="showAttendanceHistoryModal" role="dialog">
    <div class="modal-dialog modal-xl" style="margin-top: 30px; font-size: 12px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-size: 13px; font-weight: bolder ; color: black"> Export All Attendance Of VA's </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="float:left; width: 100% ;">
                
                    <div style="float:right;padding: 4px 7px 4px 3px;margin-bottom: 5px;width: 200px; height: 55%;border: 1px solid #ccc;border-radius: 6px">
                        <input ng-model="searchAttendanceHistory" type="search" style="width:calc(100% - 20px); height: 100%;font-size: 13px;border:none;border-radius: 6px;outline:none"> <i class="fas fa-search" style="padding-top: 4px; font-size: 15px; float: right; color:grey"></i>
                    </div>

                    <div style="width:100%; height: 500px; overflow: auto;border: 1px solid #ccc">
                        <table class="table table-bordered" style="font-size: 12px">
                            <thead>
                                <tr> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> # </th> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;width: 150px" rowspan="2"> Updated By </th> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;width: 150px" rowspan="2"> VA </th> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"> Shift </th> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Action </th> 
                                    <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" colspan="2"> Updated </th> 
                                </tr>
                                <tr>
                                    <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;width: 100px"> From </th>
                                    <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;width: 100px"> To </th>
                                    <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;width: 100px"> Date </th>
                                    <th style="position: sticky;top:40px;background: #285172; color:#fff;vertical-align: middle;width: 90px"> Time </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="i in listOfHistory | filter : searchAttendanceHistory">
                                    <td> {{$index+1}} </td>
                                    <td> {{i.user_name}} </td>
                                    <td> {{i.va_name}} </td>
                                    <td> 
                                        <span ng-if="i.shift_date_from == i.shift_date_to"> {{i.shift_date_from}} </span>
                                        <span ng-if="i.shift_date_from != i.shift_date_to"><b> {{i.shift_date_from}} </b></span>
                                    </td>
                                    <td>
                                        <span ng-if="i.shift_date_from == i.shift_date_to"> {{i.shift_date_to}} </span>
                                        <span ng-if="i.shift_date_from != i.shift_date_to"><b> {{i.shift_date_to}} </b></span>
                                    </td>
                                    <td> {{i.action}} </td>
                                    <td> {{i.date}} </td>
                                    <td> {{i.time}} </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button data-dismiss="modal" class="btn btn-secondary btn-sm"> Close </button>
            </div>
        </div>
    </div>
</div>

<style>
    .underlineHover:hover {
        text-decoration: underline;
    }
    .btn-outline-secondary:hover {
        background: #2A3F54;
    }
    .table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
        background: #D3F0FF;
    }
    .fa-trash:active {
        transform: scale(0.9);
    }
</style>