<div class="ManagerContainer" style="padding: 1%;margin: 0;width:100%;height:100%">
    <div class="headerContainer">
        <span class="titleContainer">Change Schedule Requests</span>
    </div>

    <div class="HRISmainContainer" style="margin-top: 20px;height:calc(100% - 75px)">
        <div class="HRISmenuContainer">
            <div ng-click="pendingChangeScheduleDisplay()" id="pendingApplication" class="HRISbutton activeHRISmenu_admin"> <p> Pending </p> </div>
            <div ng-click="approvedChangeScheduleDisplay()" id="approvedApplication" class="HRISbutton"> <p> Approved </p> </div>
            <div ng-click="declinedChangeScheduleDisplay()" id="declinedApplication" class="HRISbutton"> <p> Declined </p> </div>

            <div class="seachContainer"> <p> <input ng-model="searchChangeSchedRequests" type="text"> </p> </div>
        </div>
        <div class="HRISbodyContainer" style="background:#2A3F54">
            <div style="margin-top:10px;height: 100%; border: 10px solid #fff; overflow:auto">
                <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                    <thead>
                        <tr>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;width:5%;vertical-align: middle;" rowspan="2"> # </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> VA </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;text-align: center;border-bottom:none" colspan="2"> Shift Date </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle; width: 250px;" rowspan="2"> Schedule </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Status </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" rowspan="2"> Action </th>
                        </tr>
                        <tr>
                            <th style="position: sticky;top:39px;background: #2A3F54; color:#fff;vertical-align: middle;"> Start </th>
                            <th style="position: sticky;top:39px;background: #2A3F54; color:#fff;vertical-align: middle;"> End </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="i in listOfchangeScheduleRequest | filter:{ va_name: searchChangeSchedRequests,status: showChangeSchedfilter }">
                            <td>{{ $index+1 }}</td>
                            <td>{{ i.va_name }}</td>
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
                                <span ng-if="i.status == 'Pending'" style="color:orange">{{ i.status }}</span>
                                <span ng-if="i.status == 'Waiting'" style="color:grey">{{ i.status }}</span>
                                <span ng-if="i.status == 'Approved'" style="color:green">{{ i.status }}</span>
                                <span ng-if="i.status == 'Declined'" style="color:red">{{ i.status }}</span>
                            </td>
                            <td> 
                                <center>
                                    <button ng-click="showVAChangeScheduleDetails(i)" data-toggle="modal" data-target="#showOvertimeProofModal" class="btn btn-default btn-sm underline_hover"> View Details </button>
                                </center>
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
</div>

<!-- Modals -->
<div class="modal fade" id="showOvertimeProofModal" role="dialog">
    <div class="modal-dialog modal-xl" style="margin-top: 70px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> Details </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div style="float:left;padding: 0 50px;width:100%;height: calc(100% - 70px)">
                    <div style="width:100%;height:calc(100% - 400px)">
                        <table style="width:100%">
                            <tr style="font-size:14px;"><td style="width:25%"><b> Applicant ID </b></td> <td>{{ applicantID_changesched }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Applicant Name </b></td> <td>{{ applicantName_changesched }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Purpose </b></td> <td>{{ applicantPurpose_changesched }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Type </b></td> <td>{{ applicantType_changesched }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Reason </b></td> <td>{{ applicantReason_changesched }}</td></tr>
                        </table>
                        <hr>
                        <table style="width:100%;text-align:center">
                            <thead>
                                <tr style="font-size:14px;">
                                    <th style="position: sticky;top:0;background: #ccc;vertical-align: middle;padding:5px;border: 1px solid grey" colspan="2"> Shift Date </th>
                                    <th style="position: sticky;top:0;background: #ccc;vertical-align: middle;padding:5px;border: 1px solid grey" rowspan="2"> Schedule </th>
                                    <th style="position: sticky;top:0;background: #ccc;vertical-align: middle;padding:5px;border: 1px solid grey" rowspan="2"> Day Off </th>
                                </tr>
                                <tr style="font-size:14px;">
                                    <th style="position: sticky;top:43px;background: #ccc;vertical-align: middle;padding:5px;border: 1px solid grey"> Start </th>
                                    <th style="position: sticky;top:43px;background: #ccc;vertical-align: middle;padding:5px;border: 1px solid grey"> End </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="font-size:14px;">
                                    <td>{{ applicantShiftDateStart_changesched }}</td>
                                    <td>{{ applicantShiftDateEnd_changesched }}</td>
                                    <td>
                                        <ul ng-if="applicantType_changesched == 'Normal'" style="margin:0;padding:0">
                                            <li ng-repeat="j in applicantSchedule_changesched"  style="list-style:none">
                                                <span> Schedule : {{j.Monday_sched}}</span>
                                            </li>
                                        </ul>
                                        <ul ng-if="applicantType_changesched == 'Customize'" style="margin:0;padding:0">
                                            <li ng-repeat="j in applicantSchedule_changesched" style="list-style:none">
                                                <span ng-if="j.Monday_sched.split(':')[0] != 'undefined'"><span> Monday </span>:&ensp; {{j.Monday_sched}} <br></span>
                                                <span ng-if="j.Tuesday_sched.split(':')[0] != 'undefined'"><span> Tuesday </span>:&ensp; {{j.Tuesday_sched}} <br></span>
                                                <span ng-if="j.Wednesday_sched.split(':')[0] != 'undefined'"><span> Wednesday </span>:&ensp; {{j.Wednesday_sched}} <br></span>
                                                <span ng-if="j.Thursday_sched.split(':')[0] != 'undefined'"><span> Thursday </span>:&ensp; {{j.Thursday_sched}} <br></span>
                                                <span ng-if="j.Friday_sched.split(':')[0] != 'undefined'"><span> Friday </span>:&ensp; {{j.Friday_sched}} <br></span>
                                                <span ng-if="j.Saturday_sched.split(':')[0] != 'undefined'"><span> Saturday </span>:&ensp; {{j.Saturday_sched}} <br></span> 
                                                <span ng-if="j.Sunday_sched.split(':')[0] != 'undefined'"><span> Sunday </span>:&ensp; {{j.Sunday_sched}} </span>
                                            </li>
                                        </ul>
                                    </td>
                                    <td>
                                        <ul style="margin:0;padding:0">
                                            <li ng-repeat="j in applicantDayOff_changesched" style="list-style:none">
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
                                </tr>
                            </tbody>
                        </table>
                        <hr>
                    </div>

                    <div style="float:left;width:100%; height: 400px">
                        <div style="float:left;width: 50%; height:calc(100% - 80px); overflow:auto">
                            <span ng-repeat="i in applicantApproverList_changesched" style="float:left;width:100%;padding:5px;border-radius:3px">
                                <i ng-if="i.status == 'Declined'" class="fa fa-circle" style="color:#FF605C"></i> 
                                <i ng-if="i.status == 'Pending'" class="fa fa-circle" style="color:#FFBD44"></i> 
                                <i ng-if="i.status == 'Approved'" class="fa fa-circle" style="color:#00CA4E"></i> 
                                {{ i.name }}
                            </span>
                        </div>

                        <div ng-if="applicantDeclinedReason_changesched != ''" style="float:right;width: 50%; height:calc(100% - 80px);overflow:auto">
                            <b style="font-size:14px;width:100%;background red"> Declined Reason </b>
                            <p style="padding-left: 20px;font-size:14px;width:100%;background red">{{ applicantDeclinedReason_changesched }}</p>
                        </div>
                        <div style="float:left;padding-top: 30px;width: 100%; height: 80px;background:#f5f5f5; user-select: none">
                            <center>
                                <span><i class="fa fa-circle" style="font-size: 22px;color: #FF605C"></i><b> Decline </b></span> &emsp;
                                <span><i class="fa fa-circle" style="font-size: 22px;color: #FFBD44"></i><b> Pending </b></span> &emsp;
                                <span><i class="fa fa-circle" style="font-size: 22px;color: #00CA4E"></i><b> Approved </b></span>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button ng-if="showChangeSchedfilter == 'Pending'" ng-click="approveApplicantChangeScheduleRequest()" class="btn btn-info btn-sm notPendingApprovedBtn"> Approve </button>
                <button ng-if="showChangeSchedfilter == 'Pending'" data-toggle="modal" data-target="#declineModal" class="btn btn-danger btn-sm notPendingDeclinedBtn"> Decline </button>
            </div>
        </div>
    </div>
</div>
<!-- Decline Modal ( Sa pag decline ni sa request leave ) -->
<div class="modal fade" id="declineModal" role="dialog">
    <div class="modal-dialog modal-lg" style="margin-top: 110px" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span style="font-weight: bolder ; color: black"> Reason </span>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <textarea ng-model="declinedApplicantReasonChangeSchedule" style="padding:5px;width:100%;height: 200px;border: 1px solid #ccc; color:grey;resize:none;outline:none"></textarea>
            </div>
            <div class="modal-footer">
                <button ng-click="declineApplicantChangeScheduleRequest()" class="btn btn-info btn-sm notPendingDeclinedBtn"> Submit </button>
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    .underline_hover:hover {
        text-decoration: underline;
    }
</style>