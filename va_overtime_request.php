<div class="ManagerContainer" style="padding: 1%;margin: 0;width:100%;height:100%">
    <div class="headerContainer">
        <span class="titleContainer">Overtime Application</span>
    </div>

    <div class="HRISmainContainer" style="margin-top: 20px;height:calc(100% - 75px)">
        <div class="HRISmenuContainer">
            <div ng-click="pendingOvertimeDisplay()" id="pendingApplication" class="HRISbutton activeHRISmenu_admin"> <p> Pending </p> </div>
            <div ng-click="approvedOvertimeDisplay()" id="approvedApplication" class="HRISbutton"> <p> Approved </p> </div>
            <div ng-click="declinedOvertimeDisplay()" id="declinedApplication" class="HRISbutton"> <p> Declined </p> </div>

            <div class="seachContainer"> <p> <input ng-model="searchOvertimeRequests" type="text"> </p> </div>
        </div>
        <div class="HRISbodyContainer" style="background:#2A3F54">
            <div style="margin-top:10px;height: 100%; border: 10px solid #fff; overflow:auto">
                <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                    <thead>
                        <tr>
                        <th style="width: 5%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;;text-align:center"> # </th>
                            <th style="width: 10%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> VA Name </th>
                            <th style="width: 10%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> Shift Date </th>
                            <th style="width: 10%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> Excess Hours </th>
                            <th style="width: 10%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> Total Overtime </th>
                            <th style="width: 10%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> Type </th>
                            <th style="width: 30%;position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;text-align:center"> Reason/Notes </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="i in listOfOvertimeApplication | filter:{ va_name: searchOvertimeRequests,approval_status: showOvertimefilter }">
                            <td style="text-align: center">{{ $index+1 }}</td>
                            <td style="text-align: center">{{ i.fullname }}</td>
                            <td style="text-align: center">{{ i.shiftdate }}</td>
                            <td style="text-align: center">{{ i.excess_hours }}</td>
                            <td style="text-align: center">{{ i.total_ot }}</td>
                            <td style="text-align: center">{{ i.type }}</td>
                            <td style="float: left ; word-break: break-all; text-align: left">
                                <span ng-bind-html="i.reason_notes | multiline"></span>
                            </td>
                        </tr>
                        <tr ng-if="listOfOvertimeApplication < 1">
                            <td colspan="7"><center> No record available </center></td>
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
                            <tr style="font-size:14px;"><td style="width:25%"><b> Applicant ID </b></td> <td>{{ applicantID_overtime }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Applicant Name </b></td> <td>{{ applicantName_overtime }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Purpose </b></td> <td>{{ applicantPurpose_overtime }}</td></tr>
                            <tr style="font-size:14px;"><td style="width:25%"><b> Reason </b></td> <td>{{ applicantReason_overtime }}</td></tr>
                            <tr style="font-size:14px;">
                                <td style="width:25%"><b> Document Attached </b></td>
                                <td>
                                    <span ng-repeat="i in applicantProof_overtime" ng-click="maxViewImgProff(i.proofImgName)" data-toggle="modal" data-target="#showProofModalMaximizeProof" style="cursor:pointer">
                                        <i class="fas fa-file"></i> {{i.proofImgName}}&emsp;
                                    </span>
                                </td>
                            </tr>
                        </table>
                        <hr>
                        <table style="width:100%">
                            <tr style="font-size:14px;"><td style="width:25%"><b> Shift Date </b></td> <td>{{ applicantShiftDate_overtime }}</td></tr>
                            <tr style="font-size:14px;">
                                <td style="width:25%"><b> Details </b></td>
                                <td>
                                    <table style="width:100%;text-align:center">
                                        <thead>
                                            <tr>
                                                <th style="padding: 10px;font-size:14px;background:#ccc"> Start Time </th>
                                                <th style="padding: 10px;font-size:14px;background:#ccc"> End Time </th>
                                                <th style="padding: 10px;font-size:14px;background:#ccc"> Total Time </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="font-size:14px;">
                                                <td>{{ applicantStartTime_overtime }}</td>
                                                <td>{{ applicantEndTime_overtime }}</td>
                                                <td>{{ applicantTotalTime_overtime }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        <hr>
                    </div>

                    <div style="float:left;width:100%; height: 400px">
                        <div style="float:left;width: 50%; height:calc(100% - 80px); overflow:auto">
                            <span style="float:left;width:100%;padding:5px;border-radius:3px">
                                <i ng-if="applicantApprover_overtime_id != '0' && applicantStatus_overtime == 'Declined'" class="fa fa-circle" style="color:#FF605C"></i> 
                                <i ng-if="applicantApprover_overtime_id != '0' && applicantStatus_overtime == 'Pending'" class="fa fa-circle" style="color:#FFBD44"></i> 
                                <i ng-if="applicantApprover_overtime_id != '0' && applicantStatus_overtime == 'Approved'" class="fa fa-circle" style="color:#00CA4E"></i> 
                                {{ applicantApprover_overtime_name }}
                            </span>
                        </div>

                        <div ng-if="applicantApprover_overtime_declined_reason != ''" style="float:right;width: 50%; height:calc(100% - 80px);overflow:auto">
                            <b style="font-size:14px;width:100%;background red"> Declined Reason </b>
                            <p style="padding-left: 20px;font-size:14px;width:100%;background red">{{ applicantApprover_overtime_declined_reason }}</p>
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

<style type="text/css">
    .underline_hover:hover {
        text-decoration: underline;
    }
</style>