
<div class="VAContainer">
    <div class="headerContainer">
        <span class="titleContainer" style="margin-left: 15px">Employees 201 File</span>
        <button class="btn btn-info btn-sm" style="float: right ; margin-right: 10px ; margin-top: 10px" ng-click="addDeduction()">Add Deduction</button>
    </div>
    <style>

        .content {
            position: sticky;top:0;background: #2A3F54; color:#fff;vertical-align: middle;
        }
    </style>
    <div class="input-select-container">
        <div class="row" style="padding: 0 20px">
            <div class="col-sm-6">
            <input type="text" ng-model="search" style="width: 50%" placeholder="Search here">
            </div>
            <div class="col-sm-6">
                <select ng-click="getall201file()" ng-model="filter201.type">
                    <option ng-repeat="a in filter201s">{{ a.type }}</option>
                </select>
            </div>
        </div>
    </div>
    <div class="bodyContainer" ng-init="getall201file()">

        <div style="height: calc(100% - 15px); border: 1px solid #ccc; overflow:auto">
            <table class="table table-hover table-striped table-bordered" style="position:relative;font-size: 12px;">
                <thead>
                    <th class="content" rowspan="2"> Employee </th>
                        <tr ng-if="filter201.type == 'Identification'">
                            <th class="content"> Employee # </th>
                            <th class="content"> Username </th>
                            <th class="content"> Password </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Contact Information'">
                            <th class="content"> Contact # </th>
                            <th class="content"> Work Email </th>
                            <th class="content"> Personal Email </th>
                            <th class="content"> Present Address </th>
                            <th class="content"> Permanent Address </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Personal Information'">
                            <th class="content"> Birth Date </th>
                            <th class="content"> Birth Place </th>
                            <th class="content"> Gender </th>
                            <th class="content"> Civil Status </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Employment Details'">
                            <th class="content"> Start Date 
                                <span ng-click="sortingButtons201file('startdate_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('startdate_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                            <th class="content"> Job Title </th>
                            <th class="content"> Job Type </th>
                            <th class="content"> Employment Status 
                                <span ng-click="sortingButtons201file('empstatus_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('empstatus_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                            <th class="content"> Regularization Date 
                                <span ng-click="sortingButtons201file('regulardate_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('regulardate_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                            <th class="content"> Status 
                                <span ng-click="sortingButtons201file('status_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('status_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Account Numbers'">
                            <th class="content"> SSS </th>
                            <th class="content"> HDMF </th>
                            <th class="content"> PHIC </th>
                            <th class="content"> Tax </th>
                            <th class="content"> Payroll </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Compensation & Benefits'">
                            <th class="content"> Salary 
                                <span ng-click="sortingButtons201file('salary_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('salary_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                            <th class="content"> Attendance Bonus 
                                <span ng-click="sortingButtons201file('attbonus_DESC')" style="font-size: 15px ; margin-left: 5px ; color:yellowgreen ; cursor: pointer" class="fas fa-arrow-alt-up"></span>
                                <span ng-click="sortingButtons201file('attbonus_ASC')" style="font-size: 15px ; color:#FF5050 ; cursor: pointer" class="fas fa-arrow-alt-down"></span>
                            </th>
                            <th class="content"> VB Rate </th>
                            <th class="content"> SSS Contribution </th>
                            <th class="content"> HDMF Contribution </th>
                            <th class="content"> PHIC Contribution </th>
                            <th class="content"> COOP Contribution </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Credit Balance'">
                            <th class="content" colspan="3"> Immediate Leave </th>
                            <th class="content" colspan="3"> Planned Leave </th>
                        </tr>
                        <tr ng-if="filter201.type == 'Credit Balance'">
                            <th class="content"> </th>
                            <th class="content"> Accrued </th>
                            <th class="content"> Used </th>
                            <th class="content"> Balance </th>
                            <th class="content"> Accrued </th>
                            <th class="content"> Used </th>
                            <th class="content"> Balance </th>
                        </tr>
                </thead>
                <tbody>
                    <tr ng-repeat="a in ga201 | filter: search | orderBy : file201">
                        <td style="font-weight: bold ; cursor: pointer" ng-click="passtoUpdate201(a)">{{$index+1}}. &nbsp;{{ a.lastname }}, {{ a.firstname }} {{ a.middlename }}</td>

                        <td ng-if="filter201.type == 'Identification'">{{ a.idnumber }}</td>
                        <td ng-if="filter201.type == 'Identification'">{{ a.username }}</td>
                        <td ng-if="filter201.type == 'Identification'">{{ a.password }}</td>

                        <td ng-if="filter201.type == 'Contact Information'">{{ a.contact }}</td>
                        <td ng-if="filter201.type == 'Contact Information'">{{ a.email }}</td>
                        <td ng-if="filter201.type == 'Contact Information'">{{ a.personalemail }}</td>
                        <td ng-if="filter201.type == 'Contact Information'">{{ a.presentaddress }}</td>
                        <td ng-if="filter201.type == 'Contact Information'">{{ a.permanentaddress }}</td>

                        <td ng-if="filter201.type == 'Personal Information'">{{ a.birthdate | date }}</td>
                        <td ng-if="filter201.type == 'Personal Information'">{{ a.birthplace }}</td>
                        <td ng-if="filter201.type == 'Personal Information'">{{ a.gender }}</td>
                        <td ng-if="filter201.type == 'Personal Information'">{{ a.civilstatus }}</td>

                        <td ng-if="filter201.type == 'Employment Details'">{{ a.startdate | date }}</td>
                        <td ng-if="filter201.type == 'Employment Details'">{{ a.jobtitle }}</td>
                        <td ng-if="filter201.type == 'Employment Details'">{{ a.jobtype }}</td>
                        <td ng-if="filter201.type == 'Employment Details'">{{ a.employmentstatus }}</td>
                        <td ng-if="filter201.type == 'Employment Details'">{{ a.regulardate | date }}</td>
                        <td ng-if="filter201.type == 'Employment Details'">
                            <i ng-if="a.status == '0'" style="color: green">Active</i><i ng-if="a.status == '1'" style="color: red">Inactive</i>
                        </td>

                        <td ng-if="filter201.type == 'Account Numbers'">{{ a.sss }}</td>
                        <td ng-if="filter201.type == 'Account Numbers'">{{ a.hdmf }}</td>
                        <td ng-if="filter201.type == 'Account Numbers'">{{ a.phic }}</td>
                        <td ng-if="filter201.type == 'Account Numbers'">{{ a.tax }}</td>
                        <td ng-if="filter201.type == 'Account Numbers'">{{ a.payroll }}</td>

                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.salary }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.attbonus }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.vbrate }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.sssrate }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.hdmfrate }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.phicrate }}</td>
                        <td ng-if="filter201.type == 'Compensation & Benefits'">{{ a.coop }}</td>

                        <td ng-if="filter201.type == 'Credit Balance'">{{a.sickCreditAccrued}}</td>
                        <td ng-if="filter201.type == 'Credit Balance'">{{a.sickCreditUsed}}</td>
                        <td ng-if="filter201.type == 'Credit Balance'">{{a.sickCreditBalance}}</td>
                        <td ng-if="filter201.type == 'Credit Balance'">{{a.vacationCreditAccrued}}</td>
                        <td ng-if="filter201.type == 'Credit Balance'">{{a.vacationCreditUsed}}</td>
                        <td ng-if="filter201.type == 'Credit Balance'">{{a.vacationCreditBalance}}</td>
                    
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <div class="modal fade" id="newemployee" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 55%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Add New Employee</span>&nbsp;<span style="font-size: 12px">(required *)</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="new-emp-main-container">
                        <div class="main-container-header"><span>IDENTIFICATION</span></div>
                        <div class="col-sm-12 row" style="margin-top: 10px">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">ID Number</label>
                                    <input type="text" class="form-control" ng-model="newidnumber" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">First Name *</label>
                                    <input type="text" class="form-control rf" ng-model="newfirstname" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Last Name *</label>
                                    <input type="text" class="form-control rf" ng-model="newlastname" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Middle Name</label>
                                    <input type="text" class="form-control" ng-model="newmiddlename" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Nick Name</label>
                                    <input type="text" class="form-control" ng-model="newnickname" style="font-size: 12px">
                                </div>
                            </div>
                        </div>
                        <div class="main-container-header"><span>CONTACT INFORMATION</span></div>
                        <div class="col-sm-12 row" style="margin-top: 10px">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Contact #</label>
                                    <input type="text" class="form-control" ng-model="newcontact" style="font-size: 12px" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Email *</label>
                                    <input type="email" class="form-control rf" ng-model="newemail" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Personal Email</label>
                                    <input type="text" class="form-control" ng-model="newpersonalemail" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Present Address</label>
                                    <input type="text" class="form-control" ng-model="newpresentaddress" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Permanent Address</label>
                                    <input type="text" class="form-control" ng-model="newpermanentaddress" style="font-size: 12px">
                                </div>
                            </div>
                        </div>
                        <div class="main-container-header"><span>PERSONAL INFORMATION</span></div>
                        <div class="col-sm-12 row" style="margin-top: 10px">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Birth Date</label>
                                    <input type="date" class="form-control" id="newbirthdate" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Birth Place</label>
                                    <input type="text" class="form-control" ng-model="newbirthplace" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Gender</label>
                                    <select class="form-control" style="font-size: 12px" id="newgender">
                                        <option>Male</option>
                                        <option>Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Civil Status</label>
                                    <select class="form-control" style="font-size: 12px" id="newcivilstatus">
                                        <option>Single</option>
                                        <option>Married</option>
                                        <option>Widowed</option>
                                        <option>Divorce</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="main-container-header"><span>EMPLOYMENT DETAILS</span></div>
                        <div class="col-sm-12 row" style="margin-top: 10px">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Start Date</label>
                                    <input type="date" class="form-control" id="newstartdate" style="font-size: 12px">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Job Title</label>
                                    <select class="form-control" style="font-size: 12px" id="newjobtitle">
                                        <!-- <option ng-repeat="a in gp">{{ a.positions }}</option> -->
                                        <option>CSR</option>
                                        <option>Graphic Artist</option>
                                        <option>Sales</option>
                                        <option>HR</option>
                                        <option>VA</option>
                                        <option>Social Media Manager</option>
                                        <option>Web Developer</option>
                                        <option>QA Nurse</option>
                                        <option>Assistant Project Manager</option>
                                        <option>Lead Generation</option>
                                        <option>Sales Director</option>
                                        <option>Teamlead</option>
                                        <option>Director of Operations</option>
                                        <option>Operations Manager</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Job Type</label>
                                    <select class="form-control" style="font-size: 12px" id="newjobtype">
                                        <option>Full time</option>
                                        <option>Part time</option>
                                        <option>Contractual</option>
                                        <option>Project-based</option>
                                        <option>OJT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label style="font-size: 15px">Employment Status</label>
                                    <select class="form-control" style="font-size: 12px" id="newemploymentstatus">
                                        <option>Probationary</option>
                                        <option>Regular</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                </div>
                <div class="modal-footer">
                    <button class="btn btn-info btn-sm" style="float: right" ng-click="newemployee()">Submit</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="update201employee" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Update {{firstname}} {{headerfiltertype}}</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <span id="identification-form">
                        <div class="form-group">
                            <label style="font-size: 15px">ID Number</label>
                            <input type="text" class="form-control if" ng-model="idnumber" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">First Name</label>
                            <input type="text" class="form-control if" ng-model="firstname" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Last Name</label>
                            <input type="text" class="form-control if" ng-model="lastname" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Middle Name</label>
                            <input type="text" class="form-control" ng-model="middlename" style="font-size: 12px">
                        </div>
                        <!-- <div class="form-group">
                            <label style="font-size: 15px">Nick Name</label>
                            <input type="text" class="form-control" ng-model="nickname" style="font-size: 12px">
                        </div> -->
                    </span>

                    <span id="contact-information-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">Contact #</label>
                            <input type="text" class="form-control cif" ng-model="contact" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Email</label>
                            <input type="text" class="form-control cif" ng-model="email" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Personal Email</label>
                            <input type="text" class="form-control cif" ng-model="personalemail" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Present Address</label>
                            <input type="text" class="form-control cif" ng-model="presentaddress" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Permanent Address</label>
                            <input type="text" class="form-control cif" ng-model="permanentaddress" style="font-size: 12px">
                        </div>
                    </span>

                    <span id="personal-information-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">Birth Date</label>
                            <input type="date" class="form-control" id="birthdate" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Birth Place</label>
                            <input type="text" class="form-control pif" ng-model="birthplace" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Gender</label>
                            <select class="form-control" style="font-size: 12px" id="gender">
                                <option ng-repeat="a in genderArr">{{a.type}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Civil Status</label>
                            <select class="form-control" style="font-size: 12px" id="civilstatus">
                                <option ng-repeat="a in civilstatusArr">{{a.type}}</option>
                            </select>
                        </div>
                        
                    </span>

                    <span id="employment-details-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">Start Date</label>
                            <input type="date" class="form-control" id="startdate" ng-click="startDateemployee()" style="font-size: 12px">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Job Title</label>
                            <select class="form-control" style="font-size: 12px" id="jobtitle">
                                <option ng-repeat="a in jobtitleArr">{{a.type}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Job Type</label>
                            <select class="form-control" style="font-size: 12px" id="jobtype">
                                <option ng-repeat="a in jobtypeArr">{{a.type}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Employement Status</label>
                            <select class="form-control" style="font-size: 12px" id="employmentstatus" ng-click="changeEmploymentStatus()">
                                <option ng-repeat="a in employmentstatArr">{{a.type}}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Regularization Date</label>
                            <input type="date" class="form-control" id="regulardate" style="font-size: 12px" disabled>
                        </div>
                        <div class="form-group" style="display: none" id="resignationfield">
                            <label style="font-size: 15px">Resignation Date</label>
                            <input type="date" class="form-control" id="resignationdate" style="font-size: 12px">
                        </div>
                    </span>

                    <span id="account-numbers-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">SSS Number</label>
                            <input type="text" class="form-control" ng-model="sss" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">HDMF Number</label>
                            <input type="text" class="form-control" ng-model="hdmf" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">PHIC Number</label>
                            <input type="text" class="form-control" ng-model="phic" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">TAX Number</label>
                            <input type="text" class="form-control" ng-model="tax" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Payroll Number</label>
                            <input type="text" class="form-control" ng-model="payroll" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                    </span>

                    <span id="compensation-benefits-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">Salary</label>
                            <input type="text" class="form-control" ng-model="salary" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Att Bonus</label>
                            <input type="text" class="form-control" ng-model="attbonus" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">VB Rate</label>
                            <input type="text" class="form-control" ng-model="vbrate" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">SSS Contribution</label>
                            <input type="text" class="form-control" ng-model="sssrate" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">HDMF Contribution</label>
                            <input type="text" class="form-control" ng-model="hdmfrate" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">PHIC Contribution</label>
                            <input type="text" class="form-control" ng-model="phicrate" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">COOP Contribution</label>
                            <input type="text" class="form-control" ng-model="coop" style="font-size: 12px" oninput="this.value = this.value.replace(/[^0-9]/,'').replace(/(\..*)\./g, '$1');">
                        </div>
                    </span>

                    <span id="credit-balance-form" style="display: none">
                        <div class="form-group">
                            <label style="font-size: 15px">Immediate Leave Accrued</label>
                            <input type="text" class="form-control" ng-model="imaccrued" style="font-size: 12px"">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Immediate Leave Used</label>
                            <input type="text" class="form-control" ng-model="imused" style="font-size: 12px"">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Plan Leave Accrued</label>
                            <input type="text" class="form-control" ng-model="placcrued" style="font-size: 12px"">
                        </div>
                        <div class="form-group">
                            <label style="font-size: 15px">Plan Leave Used</label>
                            <input type="text" class="form-control" ng-model="plused" style="font-size: 12px"">
                        </div>
                    </span>

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" ng-click="update201employee()" style="float: right">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>