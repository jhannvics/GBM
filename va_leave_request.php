<div class="ManagerContainer" style="padding: 1%;margin: 0;width:100%;height:100%">
    <div class="headerContainer">
        <span class="titleContainer">Leave Application</span>
    </div>

    <div class="HRISmainContainer" style="margin-top: 20px;height:calc(100% - 75px)" ng-init="getNewLeaves()">
        <div class="HRISmenuContainer">
            <div ng-click="pendingLeaveDisplay()" id="pendingApplication" class="HRISbutton activeHRISmenu_admin"> <p> Pending </p> </div>
            <div ng-click="approvedLeaveDisplay()" id="approvedApplication" class="HRISbutton"> <p> Approved </p> </div>
            <div ng-click="declinedLeaveDisplay()" id="declinedApplication" class="HRISbutton"> <p> Declined </p> </div>

            <div class="seachContainer"> <p> <input ng-model="searchLeaveRequests" type="text" placeholder="Search employee here.."> </p> </div>
        </div>
        <div class="HRISbodyContainer" style="background:#2A3F54">
            <div style="margin-top:10px;height: 100%; border: 10px solid #fff; overflow:auto">
                <table class="table table-striped table-bordered" style="position:relative;font-size: 12px;">
                    <thead>
                        <tr>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Employee Name </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Leave Type </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Date Submitted </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Shift Date </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Reason </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> Proof </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> <center>Leave Status</center> </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;"> <center>Approver Status</center> </th>
                            <th style="position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;" ng-if="showLeavefilter == 'Declined'">Declined Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="i in gnl | filter:{ name: searchLeaveRequests }" ng-if="showLeavefilter == 'Pending' && i.approverStatus == 'Pending'" title="Present Leaves">
                            <td>{{i.name}}</td>
                            <td>{{i.type}}</td>
                            <td>{{i.submitted}}</td>
                            <td>{{i.shift}}</td>
                            <td>{{i.reason}}</td>
                            <td>
                                <span ng-click="maxViewImgProff(i.proof[0].name)" data-toggle="modal" data-target="#showProofModalMaximizeProof" style="cursor:pointer ; color: blue">
                                    <u>{{i.proof[0].name}}</u>&emsp;
                                </span>
                            </td>

                            <td ng-if="i.leaveStatus == 'Unpaid'"><span style="color: red"><center>{{i.leaveStatus}}</center></span></td>
                            <td ng-if="i.leaveStatus == 'Paid'"><span style="color: lightgreen"><center>{{i.leaveStatus}}</center></span></td>

                            <td ng-if="i.approverStatus == 'Pending'"><span style="color: #ebdf0a"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Approved'"><span style="color: lightgreen"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Declined'"><span style="color: red"><center>{{i.approverStatus}}</center></span></td>

                        </tr>
                        <tr ng-repeat="i in gnl | filter:{ name: searchLeaveRequests }" ng-if="showLeavefilter == 'Approved' && i.approverStatus == 'Approved'" title="Future Leaves">
                            <td>{{i.name}}</td>
                            <td>{{i.type}}</td>
                            <td>{{i.submitted}}</td>
                            <td>{{i.shift}}</td>
                            <td>{{i.reason}}</td>
                            <td>
                                <span ng-click="maxViewImgProff(i.proof[0].name)" data-toggle="modal" data-target="#showProofModalMaximizeProof" style="cursor:pointer ; color: blue">
                                    <u>{{i.proof[0].name}}</u>&emsp;
                                </span>
                            </td>

                            <td ng-if="i.leaveStatus == 'Unpaid'"><span style="color: red"><center>{{i.leaveStatus}}</center></span></td>
                            <td ng-if="i.leaveStatus == 'Paid'"><span style="color: lightgreen"><center>{{i.leaveStatus}}</center></span></td>

                            <td ng-if="i.approverStatus == 'Pending'"><span style="color: #ebdf0a"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Approved'"><span style="color: lightgreen"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Declined'"><span style="color: red"><center>{{i.approverStatus}}</center></span></td>
                        </tr>
                        <tr ng-repeat="i in gnl | filter:{ name: searchLeaveRequests }" ng-if="showLeavefilter == 'Declined' && i.approverStatus == 'Declined'" title="Past Leaves">
                            <td>{{i.name}}</td>
                            <td>{{i.type}}</td>
                            <td>{{i.submitted}}</td>
                            <td>{{i.shift}}</td>
                            <td>{{i.reason}}</td>
                            <td>
                                <span ng-click="maxViewImgProff(i.proof[0].name)" data-toggle="modal" data-target="#showProofModalMaximizeProof" style="cursor:pointer ; color: blue">
                                    <u>{{i.proof[0].name}}</u>&emsp;
                                </span>
                            </td>

                            <td ng-if="i.leaveStatus == 'Unpaid'"><span style="color: red"><center>{{i.leaveStatus}}</center></span></td>
                            <td ng-if="i.leaveStatus == 'Paid'"><span style="color: lightgreen"><center>{{i.leaveStatus}}</center></span></td>

                            <td ng-if="i.approverStatus == 'Pending'"><span style="color: #ebdf0a"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Approved'"><span style="color: lightgreen"><center>{{i.approverStatus}}</center></span></td>
                            <td ng-if="i.approverStatus == 'Declined'"><span style="color: red"><center>{{i.approverStatus}}</center></span></td>
                            <td>{{i.declinedReason}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style type="text/css">
    .underline_hover:hover {
        text-decoration: underline;
    }
</style>