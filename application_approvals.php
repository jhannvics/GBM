<div class="ManagerContainer" style="padding: 0 1%">
    <div class="headerContainer">
        <span id="applicationHeaderTitle" class="titleContainer"></span>
    </div>

    <script>
        document.querySelector('#applicationHeaderTitle').innerHTML = 'Leave Application'; // default rani para mao ni ang mu gawas sa header kay para dle ni mag null kung wala pa ka click
    </script>

    <div style="padding-top: 10px;width:100%;height:90%;">
        
        <button ng-click="getListLeaveApplication_ForApproval_manager() ; showLeaveListInView()" class="btn btn-warning btn-sm" style="height: 30px;position:relative"><small> <span ng-if="leaveApplicationNotification != 0" style="margin: -13px 0 0 -13px;min-width: 17px;text-align:center;height: 16px;position:absolute;border-radius:50%;color:#fff;background:red">{{ leaveApplicationNotification }}</span> Leave Application </small></button>
        <button ng-click="getListOvertimeApplication_ForApproval_manager() ; showOvertimeListInView()" class="btn btn-info btn-sm" style="height: 30px"><small> <span ng-if="overtimeApplicationNotification != 0" style="margin: -13px 0 0 -13px;min-width: 17px;text-align:center;height: 16px;position:absolute;border-radius:50%;color:#fff;background:red">{{ overtimeApplicationNotification }}</span> Overtime Application </small></button>
        <button ng-click="getListChangeScheduleApplication_ForApproval() ; showChangeScheduleListInView()" class="btn btn-success btn-sm" style="height: 30px"><small> <span ng-if="changeScheduleApplicationNotification != 0" style="margin: -13px 0 0 -13px;min-width: 17px;text-align:center;height: 16px;position:absolute;border-radius:50%;color:#fff;background:red">{{ changeScheduleApplicationNotification }}</span> Change Schedule Request </small></button>

        <div id="searhLeaveApplicationContainerID" style="float:right;padding: 3px;border-radius: 5px;border: 1px solid grey"> <!-- search for leave application -->
            <i class="fas fa-search" style="padding: 2.5px;color:grey"></i>
            <input ng-model="searchLeaveApplication" type="text" placeholder="search leave" style="float:right;padding: 0px 5px;color: grey; font-size: 14px;border:none;outline:none">
        </div>

        <div id="searhOvertimeApplicationContainerID" style="float:right;padding: 3px;border-radius: 5px;border: 1px solid grey; display:none"> <!-- search for Overtime application -->
            <i class="fas fa-search" style="padding: 2.5px;color:grey"></i>
            <input ng-model="searchOvertimeApplication" type="text" placeholder="search overtime" style="float:right;padding: 0px 5px;color: grey; font-size: 14px;border:none;outline:none">
        </div>

        <div id="searhchangeScheduleApplicationContainerID" style="float:right;padding: 3px;border-radius: 5px;border: 1px solid grey;display:none"> <!-- search for Change Schedule Request -->
            <i class="fas fa-search" style="padding: 2.5px;color:grey"></i>
            <input ng-model="searchchangeScheduleApplication" type="text" placeholder="search change schedule request" style="float:right;padding: 0px 5px;color: grey; font-size: 14px;border:none;outline:none">
        </div>

        <!-- Leaves Application List -->
        <div id="leavesApplicationTableID" style="margin-top:10px;height: calc(100% - 40px); border: 1px solid #ccc; overflow:auto">
            <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                <thead>
                    <tr>
                        <th style="width: 5%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> # </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> VA Name </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Leave Type </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 100px"> Date Submited </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 100px"> Start Date </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 100px"> End Date </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Reason </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Credit Used </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Request Credit </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Status </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Action </th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="i in listOfAllVAapplication | filter:searchLeaveApplication">
                        <td>{{ $index+1 }}</td>
                        <td>{{ i.va_name }}</td>
                        <td>{{ i.leave_type }}</td>
                        <td>{{ i.date_submitted }}</td>
                        <td>{{ i.started_date }}</td>
                        <td>{{ i.end_date }}</td>
                        <td>{{ i.reason }}</td>
                        <td>{{ i.credit }}</td>
                        <td>{{ i.request_credit }}</td>
                        <td>
                            <span ng-if="i.status == 'Pending'" style="color:orange">{{ i.status }}</span>
                            <span ng-if="i.status == 'Approved'" style="color:green">{{ i.status }}</span>
                            <span ng-if="i.status == 'Declined'" style="color:red">{{ i.status }}</span>
                        </td>
                        <td>
                            <center>
                                <button ng-click="showVAproof(i.id,i.va_id,i.va_name,i.proof,i.leave_type,i.credit,i.status,i.started_date,i.end_date,i.approvers,i.declined_reason) ; getListLeaveApplication_ForApproval_manager()" data-toggle="modal" data-target="#showProofModal" class="btn btn-default btn-sm" style="box-shadow:none"><i class="fa fa-eye"></i></button>
                            </center>
                        </td>
                    </tr>
                    <tr ng-if="listOfAllVAapplicationLenght < 1">
                        <td colspan="10"><center> No Record </center></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Overtime Application List -->
        <div id="overtimeApplicationTableID" style="margin-top:10px;height: calc(100% - 40px); border: 1px solid #ccc;overflow:auto; display:none">
            <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                <thead>
                    <tr>
                        <th style="width: 5%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> # </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> VA Name </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Shift Date </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Type </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Start Time </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> End Time </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Total Time </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Reason </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Status </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Action </th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="i in listOfOvertimeApplication | filter:searchOvertimeApplication">
                        <td>{{ $index+1 }}</td>
                        <td>{{ i.va_name }}</td>
                        <td>{{ i.shift_date }}</td>
                        <td>{{ i.type }}</td>
                        <td>{{ i.time_in }}</td>
                        <td>{{ i.time_out }}</td>
                        <td>{{ i.total_overtime }}</td>
                        <td>{{ i.reason }}</td>
                        <td>
                            <span ng-if="i.approval_status == 'Pending'" style="color: orange"> Pending </span>
                            <span ng-if="i.approval_status == 'Cancelled'"> Cancelled </span>
                            <span ng-if="i.approval_status == 'Declined'" style="color: red"> Declined </span>
                            <span ng-if="i.approval_status == 'Approved'" style="color: green"> Approved </span>
                        </td>
                        <td>
                            <center>
                                <button ng-click="showOvertimeProof(i)" data-toggle="modal" data-target="#showOvertimeProofModal" class="btn btn-default btn-sm"> <i class="fa fa-eye"></i> </button>
                            </center>
                        </td>
                    </tr>
                    <tr ng-if="listOfOvertimeApplication < 1">
                        <td colspan="10"><center> No Record </center></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Change Schedule Request List -->
        <div id="changeScheduleApplicationTableID" style="margin-top:10px;height: calc(100% - 40px); border: 1px solid #ccc;overflow:auto; display:none">
            <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                <thead>
                    <tr>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;width:5%;vertical-align: middle;" rowspan="2"> # </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> VA </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Type </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;text-align: center;border-bottom:none" colspan="2"> Shift Date </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;" rowspan="2"> Schedule </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 120px;" rowspan="2"> Day Off </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Reason </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Status </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 150px" rowspan="2"> Approvers </th>
                        <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Action </th>
                    </tr>
                    <tr>
                        <th style="position: sticky;top:39px;background: #2A3F54; color:#fff;vertical-align: middle;"> Start </th>
                        <th style="position: sticky;top:39px;background: #2A3F54; color:#fff;vertical-align: middle;"> End </th>
                    </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="i in listOfchangeScheduleRequest | filter:searchchangeScheduleApplication">
                        <td>{{ $index+1 }}</td>
                        <td>{{ i.va_name }}</td>
                        <td>{{ i.type }}</td>
                        <td>{{ i.shift_date_start }}</td>
                        <td>{{ i.shift_date_end }}</td>
                        <td>
                            <ul ng-if="i.type == 'Normal'" style="margin:0;padding:0">
                                <li ng-repeat="j in i.time_schedule"  style="list-style:none">
                                    <span> Schedule : {{j.Monday_sched}}</span>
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
                            <span ng-if="i.status == 'Waiting'" style="color:grey">{{ i.status }}</span>
                            <span ng-if="i.status == 'Approved'" style="color:green">{{ i.status }}</span>
                            <span ng-if="i.status == 'Declined'" style="color:red">{{ i.status }}</span>
                        </td>
                        <td>
                            <ul style="margin:0;padding:0">
                                <li ng-repeat="j in i.approvers" style="list-style:none">
                                    <span>{{j.status}} - {{j.name.split(' ')[0]}} <br></span>
                                </li>
                            </ul>
                        </td>
                        <td> 
                            <span ng-if="i.status == 'Declined'" style="color:grey"> {{ i.declined_reason }} </span>
                        </td>
                    </tr>
                    <tr ng-if="listOfchangeScheduleRequestLenght < 1">
                        <td colspan="10"><center> No Record </center></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

<div class="modal fade" id="changeScheduleApplicationDeclinedReasonModalID" role="dialog">
    <div class="modal-dialog" style="margin-top: 120px" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: #2A3F54;color:#f5f5f5">
                <span> Reason to Decline Request </span>
                <button type="button" class="close" data-dismiss="modal" style="color:#f5f5f5; box-shadow:none">&times;</button>
            </div>
            <div class="modal-body">
                <small>
                    <textarea ng-model="declined_change_schedule_reason" style="width: 100%; height: 200px; color:grey; border: 1px solid #ccc; border-radius: 3px; resize:none; outline:none"></textarea>
                </small>
            </div>
            <div class="modal-footer">
                <button ng-click="declinedChangeScheduleRequest()" class="btn btn-info btn-sm"> Submit </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="showProofModal" role="dialog">
    <div class="modal-dialog modal-lg" style="margin-top: 70px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> {{vaNameProof}} - Leave Proof </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="margin-top: 30px;width:100%;height: 180px;overflow:auto;">
                    <div ng-repeat="x in vaImgProof" style="float:left;padding: 3px 10px;width:25%;height:50%;">
                        <div style="width:100%;height:100%;border: 1px solid #ccc;cursor:pointer">
                            <img ng-click="maxViewImgProff(x.proofImgName)" ng-src="../proofImages/{{x.proofImgName}}" data-toggle="modal" data-target="#showProofModalMaximizeProof" style="width:100%;height:100%;">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 25px;width:100%; height: 100px">
                    <div style="float:left;width: 50%; height: 100%">
                        <small style="margin-top: -21px;float:left"><b> Approvers </b></small>
                        <div style="width: 98%; height: 100%; overflow: auto">
                            <ul style="list-style:none;padding:0">
                                <li ng-repeat="i in leaveApproversList"><small><span style="width: 70px; display:inline-block"> {{i.status}} </span> - {{i.name}} </small></li>
                            </ul>
                        </div>
                    </div>
                    <div style="float:right;width: 50%; height: 100%">
                        <small style="margin-top: -21px;float:left"><b> Declined Reason </b></small>
                        <small> {{ declineReasonLeaveApplication }} </small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <small class="mr-auto" style="float:left;color:grey"> VA's proof </small>
            </div>
        </div>
    </div>
</div>
<!-- Maximize Proof of Leave Modal -->
<div class="modal fade" id="showProofModalMaximizeProof" role="dialog">
    <div class="modal-dialog" style="margin-top: 50px; max-width: 90%" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> Proof </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <center>
                    <img ng-src="../proofImages/{{maximizeImgProff}}" style="max-width: 100%">
                </center>
            </div>
            <div class="modal-footer">
                <span class="mr-auto" style="color: grey"> Proof Maximize </span>
            </div>
        </div>
    </div>
</div>

<!-- Overtime Show Proof Modal -->
<div class="modal fade" id="showOvertimeProofModal" role="dialog">
    <div class="modal-dialog" style="margin-top: 70px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> {{vaNameProof}} - Overtime Proof </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- <div style="width:100%;height: 300px;background:#f3f3f3;">
                    <center>
                        <img ng-if="maximizeOvertimeImgProff != undefined" ng-src="../proofImages/{{maximizeOvertimeImgProff}}" style="max-width:100%;height:100%;">
                        <i ng-if="maximizeOvertimeImgProff == undefined" class="far fa-image" style="padding-top: 100px;font-size: 80px;color:grey"></i>
                    </center>
                </div>
                <hr> -->
                <div style="margin-top: 30px;width:100%;height: 180px;overflow:auto;">
                    <div ng-repeat="x in vaOvertimeImgProof" style="float:left;padding: 3px 10px;width:25%;height:50%;">
                        <div style="width:100%;height:100%;border: 1px solid #ccc;cursor:pointer">
                            <img ng-click="maxViewOvertimeImgProff(x.proofImgName)" ng-src="../proofImages/{{x.proofImgName}}" data-toggle="modal" data-target="#showProofModalMaximizeProofOvertime" style="width:100%;height:100%;">
                        </div>
                    </div>
                </div>
                <small>Approver : <i>{{ vaOvertimeApprover }}</i></small>
                <div ng-if="declinedOvertimeReason != undefined && declinedOvertimeReason != null && declinedOvertimeReason != ''" style="padding-top: 5px;width:100%; height: 80px; overflow: auto">
                    <small>Reason : <i>{{ declinedOvertimeReason }}</i> </small>
                </div>
            </div>
            <div class="modal-footer">
                <small class="mr-auto" style="float:left;color:grey"> VA's proof </small>
            </div>
        </div>
    </div>
</div>
<!-- Maximize Proof of Overtime Modal -->
<div class="modal fade" id="showProofModalMaximizeProofOvertime" role="dialog">
    <div class="modal-dialog" style="margin-top: 50px; max-width: 90%" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> Proof </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <center>
                    <img ng-src="../proofImages/{{maximizeOvertimeImgProff}}" style="max-width: 100%">
                </center>
            </div>
            <div class="modal-footer">
                <span class="mr-auto" style="color: grey"> Proof Maximize </span>
            </div>
        </div>
    </div>
</div>