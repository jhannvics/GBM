<div class="header-main-container-201">
    <img src="../images/201File_Header.png">
</div>
<center>
    <div class="main-container-201 hideScrollbars" ng-init="get201file()">
        <div class="employee-name-container">
            <div class="left-container-201">
                <div class="image-container-201">
                    <img src="../images/{{ image201 }}">
                </div>
            </div>
            <div class="right-container-201">
                <div class="name-container-201">
                    <div class="top">
                        <button class="btn btn-info btn-sm" style="float: right ; margin-top: 20px" ng-click="update201()" id="updateBTN"><span class="fa fa-pencil" style="font-size: 12px"></span>&nbsp;Update</button>
                        <button class="btn btn-info btn-sm" style="float: right ; margin-top: 20px ; display: none" ng-click="save201()" id="saveBTN"><span class="fa fa-save" style="font-size: 12px"></span>&nbsp;Save</button>
                    </div>
                    <div class="middle">
                        <span>{{ fullname201 }}</span>
                    </div>
                    <div class="bottom">
                        <span>X - {{ idNumber }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="details-container">
            <center>
                <div class="details-container-label">
                    <span>CONTACT INFORMATION</span>
                </div>
                <div class="content-container-201">
                    <div class="divider">
                        <label>Work Email : &nbsp;&nbsp;<span class="value201">{{ workemail }}</span></label><input type="text" class="input201" ng-model="workemail">
                    </div>
                    <div class="divider">
                        <label>Contact Number : &nbsp;&nbsp;<span class="value201">{{ contact }}</label></span><input type="text" class="input201" ng-model="contact">
                    </div>
                </div>
                <div class="content-container-201" style="margin-bottom: 20px">
                    <div class="divider">
                        <label>Personal Email : &nbsp;&nbsp;<span class="value201">{{ personalemail }}</label></span><input type="text" class="input201" ng-model="personalemail">
                    </div>
                    <div class="divider">
                    </div>
                </div>
            </center>
        </div>
        <div class="details-container">
            <center>
                <div class="details-container-label">
                    <span>PERSONAL INFORMATION</span>
                </div>
                <div class="content-container-201">
                    <div class="divider">
                        <label>Birth Place : &nbsp;&nbsp;<span class="value201">{{ birthplace }}</span></label><input type="text" class="input201" ng-model="birthplace">
                    </div>
                    <div class="divider">
                        <label>Birth Date : &nbsp;&nbsp;<span class="value201">{{ birthdate | date }}</span></label><input type="date" class="input201" id="birthdate">
                    </div>
                </div>
                <div class="content-container-201">
                    <div class="divider">
                        <label>Present Address : &nbsp;&nbsp;<span class="value201">{{ presentaddress }}</span></label><input type="text" class="input201" ng-model="presentaddress">
                    </div>
                    <div class="divider">
                        <label>Gender : &nbsp;&nbsp;<span class="value201">{{ gender }}</span></label><input type="text" class="input201" ng-model="gender" disabled style="background: rgba(0,0,0,.1)">
                    </div>
                </div>
                <div class="content-container-201" style="margin-bottom: 20px">
                    <div class="divider">
                        <label>Permanent Address : &nbsp;&nbsp;<span class="value201">{{ permanentaddress }}</span></label><input type="text" class="input201" ng-model="permanentaddress">
                    </div>
                    <div class="divider">
                        <label>Civil Status : &nbsp;&nbsp;<span class="value201">{{ civilstatus }}</span></label><input type="text" class="input201" ng-model="civilstatus" disabled style="background: rgba(0,0,0,.1)">
                    </div>
                </div>
            </center>
        </div>
        <div class="details-container">
            <center>
                <div class="details-container-label">
                    <span>EMPLOYMENT INFORMATION</span>
                </div>
                <div class="content-container-201">
                    <div class="divider">
                        <label>Department : &nbsp;&nbsp;<span>{{ position }} Department</span></label>
                    </div>
                    <div class="divider">
                        <label>Start Date : &nbsp;&nbsp;<span>{{ startdate | date }}</span></label>
                    </div>
                </div>
                <div class="content-container-201">
                    <div class="divider">
                        <label>Job Title : &nbsp;&nbsp;<span>{{ position }}</span></label>
                    </div>
                    <div class="divider">
                        <label>Work Schedule : &nbsp;&nbsp;<span>11:00 PM - 2:00 AM</span></label>
                    </div>
                </div>
                <div style="height: 200px ; width: 95% ; margin-bottom : 20px">
                    <div style="height: 50px ; width: 50% ; float: left">
                        <label style="float: left ; margin-top: 20px ; ">Manager : {{ manager }}&nbsp;&nbsp;<span></span></label>
                    </div>
                    <!-- <div style="height: 200px ; width: 50% ; float: left">
                        <div style="width: 25% ; float: left ; height: 50px"><span style="float: left ; margin-top: 20px">Direct Reports :</span></div>
                        <div style="width : 75% ; height: 200px ; float: left">
                            <span ng-repeat="a in mypocs" style="margin-top: 20px ; float: left">&nbsp; {{ a.names }} ,</span>
                        </div>
                    </div> -->
                </div>
            </center>
        </div>
    </div>
</center>

    <div class="modal fade" id="activitylogs" role="dialog">
        <div class="modal-dialog" style="margin-top: 100px ; max-width: 40%">
            <div class="modal-content">
                <div class="modal-header">
                    <span style="font-weight: bolder">{{ todayShiftDate | date }}</span>
                    <button type="button" class="close" data-dismiss="modal" style="outline:none">&times;</button>
                </div>
                <div class="modal-body" style="height: 550px ; overflow: auto">
                    <table class="table" style="border-collapse: collapse">
                        <tbody>
                            <tr ng-repeat="a in gal">
                                <td style="text-align: center ; color: #00598E ; font-size: 12px ; width: 15% ; font-weight: bold">{{ a.time }}</td>
                                <td style="font-size: 12px ; width: 85%">{{ a.description }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>