<style type="text/css">
    .miscellaneous-wrapper .row{
        width: 98%;
        margin-left: 1%;
        margin-right: 1%;
        border-top: 1px solid #ccc;
        padding-top: 10px;
        overflow: hidden;
    }
    .miscellaneous-wrapper  .row .col-sm-6 .row{
        border:none;
    }
    .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-6{
        margin-top: 15px;
    }
    .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-12{
        margin-top: 15px;
    }

    .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-12 button{
        margin-top: 25px;
        float: right;
    }
    .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-6 fieldset{
        border:1px solid #ddd;
        padding: 5px;border-radius: 10px;
        background: rgba(0,0,0,.2);
    }
    .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-6 fieldset legend{
        border:1px solid #ddd;
        width: auto;
        margin-left: 3px;
        border-radius: 50px;
        padding : 5px;
        font-size: 13px;
        background: rgba(0,0,0,.2);
        color: #fff;
        text-shadow: 1px 1px 3px #000;

    }
     .miscellaneous-wrapper  .row .col-sm-6 .row .col-sm-12 fieldset legend{
        border-radius: 50px;
        width: auto;
        padding : 5px;
        font-size: 13px;
        background: rgba(0,0,0,.3);
        color: #fff;
        text-shadow: 1px 1px 3px #000;

    }
    .deductionContainer{
        margin-top: -10px;
        padding: 10px;
        height: 100%;
        border-left: 1px solid #ccc;
    }
   .payslip-container{
    padding: 20px;
    overflow: auto;
   }
   .ts-body{
    overflow: auto;
   }

    .payslip-container  span img{
       
        float: right;
        height: 70px;
        width: 25%;
    }

    .payslip-container  .paydetails span{
        width: 100%;
    }
    .payslip-container  .paydetails span i{
        float: right;
    }
    .table-striped{
        margin-top: 10px;
        height: 100%
       
    }

   
</style>
<div class="payroll-container"  ng-init="getall201file()">
    <input type="hidden" ng-model="selectedVaId" >
    <div class="payroll-header">
        <div class="p-title">
            Employees Payroll | 
            <button ng-click="viewDeductions()">Deductions</button>
            <button data-toggle="modal" data-target="#payrecords" style="background:#61adbf" ng-click="getallpayslip('firstClick')">Payroll Records</button>
            <!-- <button data-toggle="modal" data-target="#payrecords"  style="background:#19b276">Generate 13TH Month Pay</button> -->
        </div>
        <input type="text" ng-model="search" placeholder="Search VA here..." />
    </div>

    <div class="payroll-body">
        <ul class="pb-table-head">
            <li>Virtual Assistant</li>
            <li>ID Number</li>
        </ul>

        <ul class="pb-table-body">
            <li ng-repeat="va in ga201 | filter: search | orderBy: 'employmentstatus'"   ng-show="va.idnumber !== '000000' && va.skills !== 'Operations Manager' && va.vaID !='51' ">
                <div class="user-info">
                    <img ng-src="../images/{{ va.image }}">
                    <div >
                        {{ va.firstname }} {{  va.lastname }}
                    </div>
                </div>

                <div class="others">
                    <span>{{ va.idnumber }}</span>
                    <button  ng-if = " va.employmentstatus !== 'Resign' ||  va.employmentstatus !== 'Terminated' "   style="background: #19b276" ng-click="getbimonthlyrecord(va.vaID)">13TH Month Pay</button>
                    <button  ng-if = " va.employmentstatus !== 'Resign' ||  va.employmentstatus !== 'Terminated' "   style="background: #37745bff" ng-click="addAdjustment(va.vaID)" >Adjustment</button>
                    <!-- <button ng-if = "va.payslip !== 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'nopayslip' " ng-click="viewTimesheet(va)" >View Timesheet</button> -->
                    <button ng-if = "va.payslip !== 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'nopayslip' " ng-click="getEmployeeData(va)" >View DTR</button>
                    <!-- <button  ng-if = "va.payslip === 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'new' " style="background: lightgreen" ng-click="viewTimesheet(va)">View Timesheet</button> -->
                    <button  ng-if = "va.payslip === 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'new' " style="background: lightgreen" ng-click="getEmployeeData(va)">View DTR</button>

                    <!-- <button  ng-if = "va.payslip === 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'returned' " title="Returned" style="background: orange" ng-click="viewTimesheet(va)">View Timesheet</button> -->
                    <button  ng-if = "va.payslip === 'existed' && va.employmentstatus !== 'Resign' && va.paystatus == 'returned' " title="Returned" style="background: orange" ng-click="getEmployeeData(va)">View DTR</button>

                    <!-- <button ng-if = "va.payslip !== 'existed' && va.employmentstatus === 'Resign' && va.paystatus == 'nopayslip' " title="Resigned"  ng-click="viewTimesheet(va)" >View Timesheet</button> -->
                    <!-- <button ng-if = "va.payslip !== 'existed' && va.employmentstatus === 'Resign' && va.paystatus == 'nopayslip' " title="Resigned"  ng-click="viewTimesheet(va)" >View Timesheet</button> -->
                    <button  ng-if = " va.employmentstatus === 'Resign' ||  va.employmentstatus === 'Terminated' " style="background: red" ng-click="viewlastpay(va)">Generate Last Pay</button>
                </div>
            </li>

          
        </ul>
    </div>

    <div class="timesheet-container">
        <div class="wrapper">
            <button class="close-timesheet" ng-click="closeTimesheet()">
                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
            </button>
 
            <div class="ts-head">
                <div class="ts-user-info">
                    <div class="tsui-panel">
                        Name<br/> <b>{{ viewAttendanceHeaderName }}</b>
                    </div>
                    <!-- <div class="tsui-panel">
                        Schedule<br/> <b>{{ ts_va.schedule }}</b>
                    </div> -->
                   <!--  <div class="tsui-panel">
                        Daily Rate<br/> <b>&#8369;&nbsp;{{ ts_va.dailyrate }}</b>
                    </div>
                    <div class="tsui-panel">
                        Hourly Rate<br/> <b>&#8369;&nbsp;{{ ts_va.hourrate }}</b>
                    </div> -->
                </div>
                <div class="filter-wrapper">
                    <select id="timesheet_filter_date"></select>
                    <select id="timesheet_filter_year"> </select>
                    <button ng-click="viewTimesheetViaFilter()"><i class="fa fa-filter"></i>Filter</button>
                </div>
            </div>

            <!-- <div class="ts-user-info-others">
                <div class="tsui-panel">
                    SSS Contribution<br/> <b>&#8369;&nbsp;{{ ts_va.sss }}</b>
                </div>
                <div class="tsui-panel">
                    HDMF Contribution<br/> <b>&#8369;&nbsp;{{ ts_va.hdmf }}</b>
                </div>
                <div class="tsui-panel">
                    PHIC Contribution<br/> <b>&#8369;&nbsp;{{ ts_va.phic }}</b>
                </div>
                <div class="tsui-panel">
                    COOP Contribution<br/> <b>&#8369;&nbsp;{{ ts_va.coop }}</b>
                </div>
            </div> -->

            <div class="tab-indicator-container">
                <div class="tab-indicator"></div>
                <div class="tab active-tab">Time sheet</div>
                <!-- <div class="tab">Payroll Records</div> -->
                <div class="tab" ng-click = "checkifpayExisted()">Pay</div>
                
            </div>
            <!-- <button class="export2ecxelBTN" ng-if="employ_status != 'Resign' " ng-click="initCSV()">Export Timesheet to Excel</button> -->
            <span class="export2ecxelBTN" ng-if="employ_status == 'Resign' "  style="background: #fff; color: red;border:1px solid red; padding: 10px;">This employee has resigned</span>
           

            <div class="ts-body">
                <div class="tsb-table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>
                                    <table class="nested shift">
                                        <tr>
                                            <th colspan="3">Shift</th>
                                        </tr>
                                        <tr>
                                            <td width="50%">Date In</td>
                                            <td width="25%">Time In</td>
                                            <td width="25%">Time Out</td>
                                        </tr>
                                    </table>
                                </th>
                                <th>
                                    <table class="nested hours">
                                        <tr>
                                            <th colspan="5">Hours</th>
                                        </tr>
                                        <tr>
                                            <td width="20%">Tardiness</td>
                                            <td width="20%">Undertime</td>
                                            <td width="20%">Overtime</td>
                                            <td width="20%">Night Diff.</td>
                                            <td width="20%">Leave</td>
                                        </tr>
                                    </table>
                                </th>
                                <th>
                                    <table class="nested pay">
                                        <tr>
                                            <th colspan="6">Pay</th>
                                        </tr>
                                        <tr>
                                            <td width="20%">Attendance Deduction</td>
                                            <td width="15%">Night Diff.</td>
                                            <td width="15%">Overtime</td>
                                            <td width="20%">Holiday Premium</td>
                                            <td width="15%">Paid Leaves</td>
                                            <!-- <td width="15%">Base Pay</td> -->
                                        </tr>
                                    </table>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat = "item in scheduleDate" ng-show="scheduleDate.length > 0">
                                <!-- <td colspan="3" class="full restday" ng-show="item.restday"><span>{{ (item.shift.date | date).split(',')[0] }}</span>Rest day</td>
                                <td colspan="3" class="full onleave" ng-show="item.leave"><span>{{ (item.shift.date | date).split(',')[0] }}</span>On Leave</td> -->
                                <td class="{{item.dayStatus}}">
                                    <table>
                                        <tr  ng-if="item.restDay == false && item.timeIn == 'Invalid date' " style="background-color:red;color:white">
                                            <td width="50%" class="ts_date">{{ item.date_in }}</td> <!-- | {{item.date_out }} -->
                                            <td width="25%" >Absent</td>
                                            <td width="25%" >''</td>
                                         
                                        </tr>
                                        <tr  ng-if="item.restDay == false && item.timeIn != 'Invalid date' ">
                                            <td width="50%" class="ts_date"  ng-if=" item.holiday == 'Yes' " style="background:#FFE7DE;" title="Holiday">{{ item.date_in }}</td>
                                            <td width="50%" class="ts_date"  ng-if=" item.holiday == '' " >{{ item.date_in }}</td>
                                            <td width="25%" ng-if = "item.timeIn !== 'Invalid date'">{{item.timeIn}}</td>
                                            <td width="25%" ng-if = "item.timeIn == 'Invalid date'">''</td>
                                            <td width="25%" ng-if = "item.timeOut !== 'Invalid date'">{{item.timeOut}}</td>
                                            <td width="25%" ng-if = "item.timeOut == 'Invalid date'">''</td>
                                        </tr>
                                          <tr  ng-if="item.restDay == true && item.timeIn != 'Invalid date' "  style="background-color:#FFD39E;color:red"  title="Rest Day Duty">
                                            <td width="50%" class="ts_date">{{ item.date_in }}</td>
                                            <td width="25%" ng-if = "item.timeIn !== 'Invalid date'">{{item.timeIn}}</td>
                                            <td width="25%" ng-if = "item.timeIn == 'Invalid date'">''</td>
                                            <td width="25%" ng-if = "item.timeOut !== 'Invalid date'">{{item.timeOut}}</td>
                                            <td width="25%" ng-if = "item.timeOut == 'Invalid date'">''</td>
                                        </tr>
                                        <tr  ng-if="item.restDay == true  && item.timeIn == 'Invalid date' " style="background-color:orange;color:red">
                                            <td width="50%" class="ts_date">{{ item.date_in }} </td>
                                            <td width="25%" >RD</td>
                                            <td width="25%" >''</td>
                                        </tr>
                                    </table>
                                </td>
                                <td class="{{item.dayStatus}}">
                                    <table>
                                        <tr  ng-if="item.restDay == false && item.timeIn != 'Invalid date' ">
                                            <td width="20%">{{item.tardiness }}</td>
                                            <td width="20%">{{item.undertime}}</td>
                                            <td width="20%">{{item.overtime_hours}}</td>
                                            <td width="20%">{{item.nightdiff}}</td>
                                            <td width="20%"  ng-if = "item.leave === true">Onleave</td>
                                            <td width="20%"  ng-if = "item.leave === false">''</td>
                                        </tr>
                                        <tr  ng-if="item.restDay == false && item.timeIn == 'Invalid date' " style="background-color:red;color:white">
                                            <td width="20%">{{item.tardiness }}</td>
                                            <td width="20%">{{item.undertime}}</td>
                                            <td width="20%">{{item.overtime_hours}}</td>
                                            <td width="20%">{{item.nightdiff}}</td>
                                             <td width="20%"  ng-if = "item.leave === true">Onleave</td>
                                            <td width="20%"  ng-if = "item.leave === false">''</td>
                                        </tr>
                                        <tr  ng-if="item.restDay == true  && item.timeIn == 'Invalid date' " style="background-color:orange;color:red">
                                            <td width="20%">{{item.tardiness }}</td>
                                            <td width="20%">{{item.undertime}}</td>
                                            <td width="20%">{{item.overtime_hours}}</td>
                                            <td width="20%">{{item.nightdiff}}</td>
                                             <td width="20%"  ng-if = "item.leave === true">Onleave</td>
                                            <td width="20%"  ng-if = "item.leave === false">''</td>
                                        </tr>
                                        <tr  ng-if="item.restDay == true  && item.timeIn != 'Invalid date' " style="background-color:#FFD39E;color:red"  title="Rest Day Duty">
                                            <td width="20%">{{item.tardiness }}</td>
                                            <td width="20%">{{item.undertime}}</td>
                                            <td width="20%">{{item.overtime_hours}}</td>
                                            <td width="20%">{{item.nightdiff}}</td>
                                            <td width="20%"  ng-if = "item.leave === true">Onleave</td>
                                            <td width="20%"  ng-if = "item.leave === false">''</td>
                                        </tr>
                                    </table>
                                </td>
                             
                                <td class="{{item.dayStatus}}">
                                    <table>
                                        <tr  ng-if="item.restDay == false && item.timeIn != 'Invalid date' ">
                                            <td width="20%">{{item.totalTardiness}}</td>
                                            <td width="15%">{{item.nightdiffPay}}</td>
                                            <td width="15%">{{item.overtime_pay}}</td>
                                            <td width="20%">{{item.holiday_pay}}</td>
                                            <td width="15%">{{item.leave_pay}}</td>
                                            <!-- <td width="15%">{{ item.pay.basePay === '-' ? '-' : ('&#8369;&nbsp;' + item.pay.basePay) }}</td> -->
                                        </tr>
                                        <tr  ng-if="item.restDay == true && item.timeIn != 'Invalid date' "  style="background-color:#FFD39E;color:red"  title="Rest Day Duty">
                                            <td width="20%">{{item.totalTardiness}}</td>
                                            <td width="15%">{{item.nightdiffPay}}</td>
                                            <td width="15%">{{item.overtime_pay}}</td>
                                            <td width="20%">{{item.holiday_pay}}</td>
                                            <td width="15%">{{item.leave_pay}}</td>
                                            <!-- <td width="15%">{{ item.pay.basePay === '-' ? '-' : ('&#8369;&nbsp;' + item.pay.basePay) }}</td> -->
                                        </tr>
                                        <tr  ng-if="item.restDay == false && item.timeIn == 'Invalid date' " style="background-color:red;color:white">
                                           <td width="20%">{{item.totalTardiness}}</td>
                                            <td width="15%">{{item.nightdiffPay}}</td>
                                            <td width="15%">{{item.overtime_pay}}</td>
                                            <td width="20%">{{item.holiday_pay}}</td>
                                            <td width="15%">{{item.leave_pay}}</td>
                                            <!-- <td width="15%">{{ item.pay.basePay === '-' ? '-' : ('&#8369;&nbsp;' + item.pay.basePay) }}</td> -->
                                        </tr>
                                        <tr  ng-if="item.restDay == true  && item.timeIn == 'Invalid date' " style="background-color:orange;color:red">
                                           <td width="20%">{{item.totalTardiness}}</td>
                                            <td width="15%">{{item.nightdiffPay}}</td>
                                            <td width="15%">{{item.overtime_pay}}</td>
                                            <td width="20%">{{item.holiday_pay}}</td>
                                            <td width="15%">{{item.leave_pay}}</td>
                                            <!-- <td width="15%">{{ item.pay.basePay === '-' ? '-' : ('&#8369;&nbsp;' + item.pay.basePay) }}</td> -->
                                        </tr>
                                    </table>
                                </td>
                            </tr>

                            <tr ng-show="timeSheetAttendance.length === 0">
                                <td colspan="3" class="full">No Data</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="miscellaneous-wrapper" >
                  <center>Content for payroll records</center>
                  
                </div>

                <div class="pay-wrapper">
                    <div class="payslip-container">
                            <span><img src="../images/xignexLogo.png"></span>
                            <div class="paydetails">
                                <span>
                                <h2>{{viewAttendanceHeaderName}}</h2>
                                <i>Payslip for pay period </i>
                                </span>
                            </div>
                            <table class="table-striped"> 
                                <tr>
                                    <td width="20%">Bi-Monthly rate</td>
                                    <td width="15%"></td>
                                    <td width="25%"></td>
                                    <td width="25%">{{biMonthly}}</td>
                                    <td width="15%"></td>
                                </tr>
                               <!--  <tr>
                                    <td></td>
                                    <td >Workdays</td>
                                    <td>{{empalldata.workdays}}</td>
                                    <td></td>
                                    <td></td>
                                </tr> -->
                                 
                                <tr>
                                    <td></td>
                                    <td >Unworked days</td>
                                    <td>{{empalldata.absences}}</td>
                                    <td>{{empalldata.unworkdeduction}}</td>
                                    <td></td>
                                </tr>
                               
                                 <tr>
                                    <td></td>
                                    <td >Tardi / Undertime</td>
                                    <td>{{total_tardi_undertime_decimal}}</td>
                                    <td>{{total_tardi_undertime}}</td>
                                    <td></td>
                                </tr>
                                <!--  <tr>
                                    <td>Unwork deduction</td>
                                    <td ></td>
                                    <td></td>
                                    <td>{{empalldata.dailyTotaldeduction}}</td>
                                    <td></td>
                                </tr> -->
                                
                                <tr>
                                    <td></td>
                                    <td>Base Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.basepay}}</td>
                                </tr>
                                <tr>
                                    <td>SSS</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{sssPremium}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Philhealth</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{phPremium}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>HDMF</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.hdmf}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Less benefits</td>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{empalldata.benifitless}}</strong></td>
                                </tr>
                                <tr>
                                    <td>Night Diff</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{totalNightDiffPay.toFixed(2)}}</td>
                                </tr>
                                <tr>
                                    <td>Paid leaves</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{totalleave_pay.toFixed(2)}}</td>
                                </tr>
                                <tr>
                                    <td>Holiday</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{totalholidayfPay}}</td>
                                </tr>
                                <tr>
                                    <td>Overtime Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{totalOvertimePay.toFixed(2)}}</td>
                                </tr>
                                <tr>
                                    <td>Rest Day Duty</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{totalrestDayPay}}</td>
                                </tr>
                                <tr  ng-repeat = "a in adjustmentResponse" ng-if = "a.type == 'Adjustment' ">
                                    <td>{{a.type}}</td>
                                    <td>{{a.description}}  <i class="fa fa-times" style="color: red;cursor: pointer" title="Remove" ng-click="removedAdjustment(a.id,pdate)"></i></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{a.amount}}</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Taxable pay</td>
                                    <td></td>
                                    <td>{{taxablePay}}</td>
                                    <td>{{salaryTax}}</td>
                                    
                                </tr>
                                <tr ng-repeat = "d in deductionResponse">
                                    <td ng-if="d.type == 'Loan' ">Coop Loan payment</td>
                                    <td ng-if="d.type == 'Contribution' ">Coop Contribution</td>
                                    <td ng-if="d.type == 'Cash Advance' ">Cash Advance Deduction</td>
                                    <td  ng-if="d.type == 'Loan' ">{{d.description}}</td>
                                    <td  ng-if="d.type != 'Loan' "></td>
                                    <td></td>
                                    <td>{{d.amount_deduct}}</td>
                                    <td></td>
                                </tr>
                                 <tr  ng-repeat = "a in adjustmentResponse" ng-if = "a.type == 'Deduction' ">
                                    <td>{{a.type}}</td>
                                    <td>{{a.description}}   <i class="fa fa-times" style="color: red;cursor: pointer" title="Remove" ng-click="removedAdjustment(a.id,pdate)"></i></td>
                                    <td></td>
                                    <td>{{a.amount}}</td>
                                    <td></td>
                                    
                                </tr>
                                 <tr  ng-repeat = "a in adjustmentResponse" ng-if = "a.type == 'Tax' ">
                                    <td></td>
                                    <td>{{a.description}}  <i class="fa fa-times" style="color: red;cursor: pointer" title="Remove" ng-click="removedAdjustment(a.id,pdate)"></i></td>
                                    <td></td>
                                    <td>{{a.amount}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Attendance bonus</td>
                                    <td></td>
                                    <td></td>
                                    <td></td> 
                                    <td>{{empalldata.attbonus}}</td>
                                </tr>
                               
                                <tr style="border-top: 1px solid #ccc">
                                    <td><strong>Net Take Home Pay</strong></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{empalldata.netTakehome}}</strong></td>
                                </tr>
                            </table>
                      
                       <!--  <input id="tax" type="text" name="" ng-model = 'tax' ng-change= "entertax()"> -->

                    </div>
                   <!-- <button ng-if="employ_status != 'Resign' "  class="btn btn-secondary btn-sm" style="margin-left: 20px" data-toggle= "modal" data-target="#adjusmentdeduction">Adjustment and Tax</button> -->
                   <button ng-if="employ_status != 'Resign' "  class="btn btn-primary btn-sm" id="paybutton" style="margin-left: 20px" ng-click="savePayslip()">Generate Payslip</button>

                   <span ng-if="employ_status == 'Resign' "  style="background: #fff; color: red;border:1px solid red; padding: 10px;">This employee has resigned</span>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="deductions-container">
        <div class="wrapper">
            <button class="close-deductions" ng-click="closeDeductions()">
                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
            </button>

            <div class="row">
                <div class="col-sm-4 ">
                    <center>Add Deduction</center><hr>

                   <div class="row">
                       <div class="col-sm-6">
                        <div class="form-group">
                            <label>Category</label>
                            <select class="form-control" ng-click="categoryChanges()" id="categoryChangesSelected">
                                <option ng-repeat="a in categorys">{{ a.type }}</option>
                            </select>
                        </div>
                   </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Type</label>
                            <select class="form-control" ng-blur="typeChanges()" id="typeChangesSelected">
                                <option ng-repeat="a in deductions">{{ a.type }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" class="form-control" id="description" ng-model="description">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Value</label>
                            <input type="number" class="form-control" ng-model="value">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Deduction</label>
                            <input type="number" class="form-control" ng-model="deduction">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Employee</label>
                            <select class="form-control" id="employee">
                                <option ng-repeat="a in ga201">{{ a.lastname }}, {{ a.firstname }}</option>    
                            <select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Occurrence  (<i style="color: red">Type number of Pay</i>) </label>
                            <input type="number" class="form-control" ng-model="term" id='term'>
                        </div>
                    </div>
                    <div class="col-sm-6">
                         <div class="form-group">
                            <label>Start Date</label>
                            <input type="date" class="form-control" id="dstartdate">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" class="form-control" id="denddate">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="addDeductionProcess()">Submit deduction</button>
                    </div>
                    </div>
                   </div>
                </div>
                <div class="col-sm-8 bordered" ng-init="displayDeduction()">
                    <center>List of employee hes deduction</center> 
                    <input type="text" name="" ng-model="searchloan" placeholder="Search employee here.." style="outline: none;">
                    <button class="btn btn-primary btn-sm">export to Excel</button>
                    <hr>
                   <div  style="height: 65vh; overflow: auto;">
                        <table class="table table-bordered" style="font-size: 12px;">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Deduction</th>
                                <th>Date</th>
                                <th>Occurrence</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat = "d in listdeduction | filter: searchloan " ng-if="d.occurrence > 0">
                                <td>{{d.fullname}}</td>
                                <td>{{d.type}}</td>
                                <td>{{d.description}}</td>
                                <td>{{d.value}}</td>
                                <td>{{d.deduction}}</td>
                                <td style="font-size: 11px">{{d.startdate}} - {{d.enddate}}</td>
                                <td ng-if ="d.type =='Contribution' "><i>Every Pay Day</i></td>
                                <td ng-if ="d.type !='Contribution' " ng-click="showoccurrence(d.id,d.occurrence)" data-toggle="modal" data-target="#occurrenceModal">{{d.occurrence}} <i class="fa fa-edit" title="Update" style="float: right;cursor: pointer;"  ng-click="updateOccurrence(d.id)"></i></td>
                                <td><button class="btn btn-sm btn-danger"  ng-click="removeddeduction(d.id)">Remove</button></td>
                            </tr>
                           
                        </tbody>
                    </table>
                   </div>
                </div>
            </div>
        </div>
    </div>
</div> -->



     <div class="modal fade" id="lastpayModal" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 80%">
            <div class="modal-content">
                <div class="modal-header">
                    <span><h3>Last Pay</h3></span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                   <div class="payslip-container">
                            <span><img src="../images/xignexLogo.png"></span><br>
                            <div class="paydetails">
                                <span>
                                <h2>{{empalldata.fullname}}</h2>
                                <i>Payslip for pay period  {{pdate}}</i>
                                </span>
                            </div>
                            <table class="table-striped" style="width: 100%"> 
                                <tr>
                                    <td width="20%">Bi-Monthly rate</td>
                                    <td width="15%"></td>
                                    <td width="25%"></td>
                                    <td width="25%">{{empalldata.biMonthly}}</td>
                                    <td width="15%"></td>
                                </tr>
                               <!--  <tr>
                                    <td></td>
                                    <td >Workdays</td>
                                    <td>{{empalldata.workdays}}</td>
                                    <td></td>
                                    <td></td>
                                </tr> -->
                                 <tr>
                                    <td></td>
                                    <td >Unworked days</td>
                                    <td>{{empalldata.absences}}</td>
                                    <td>{{empalldata.unworkdeduction}}</td>
                                    <td></td>
                                </tr>

                                 <tr>
                                    <td></td>
                                    <td >Tardi / Undertime</td>
                                    <td>{{empalldata.tardi_undertime}}</td>
                                    <td>{{empalldata.tardi_undertimededuction}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td >Unpaid Weekend days</td>
                                    <td>{{empalldata.unpaid_weekends}}</td>
                                    <td>{{empalldata.weekend_total_deduction}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Base Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.lastPay_basepay}}</td>
                                </tr>
                                
                                <!-- <tr>
                                    <td>Total Weekend days deducted</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.weekend_deduction}}</td>
                                    <td></td>
                                </tr> -->
                                <tr>
                                    <td>SSS</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.newsss}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Philhealth</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.newphic}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>HDMF</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.hdmf}}</td>
                                    <td></td>
                                </tr>
                                 <tr>
                                    <td>Philhealth retro pay</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.phicretro}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Less benefits</td>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{empalldata.last_pay_benifitsless}}</strong></td>
                                </tr>
                                <tr>
                                    <td>Night Diff</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.nightDiff}}</td>
                                </tr>
                                <tr>
                                    <td>Paid leaves</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.paidLeaves}}</td>
                                </tr>
                                <tr>
                                    <td>Holiday</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.holidayPremium}}</td>
                                </tr>
                               
                                <tr>
                                    <td>Overtime Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.overtimetotalPay}}</td>
                                </tr>
                                 <tr>
                                    <td>Unused Sick Leaves</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.sickleavePay}}</td>
                                </tr>
                                <tr>
                                    <td>13th Month Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.last_thirteenMonth}}</td>
                                </tr>
                                
                                <tr ng-repeat = "d in deductionResponse">
                                    <td ng-if="d.type == 'Loan' ">Loan payment</td>
                                    <td ng-if="d.type == 'Contribution' ">Coop Contribution</td>
                                    <td ng-if="d.type == 'Cash Advance' ">Cash Advance Deduction</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{d.amount_deduct}}</td>
                                    <td></td>
                                </tr>
                                
                                <tr  ng-repeat = "a in adjustmentResponse" ng-if = "a.type == 'Adjustment' ">
                                    <td>{{a.type}}</td>
                                    <td>{{a.description}}  <i class="fa fa-times" style="color: red;cursor: pointer" title="Remove" ng-click="lastpayremovedAdjustment(a.id,pdate)"></i></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{a.amount}}</td>
                                </tr>
                                 <tr>
                                    <td></td>
                                    <td>Taxable pay</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.lastTax}}</td>
                                </tr>
                                 <tr  ng-repeat = "a in adjustmentResponse" ng-if = "a.type == 'Tax' ">
                                    <td></td>
                                    <td>{{a.description}}  <i class="fa fa-times" style="color: red;cursor: pointer" title="Remove" ng-click="lastpayremovedAdjustment(a.id,pdate)"></i></td>
                                    <td></td>
                                    <td>{{a.amount}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Attendance bunos</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>{{empalldata.attbonus}}</td>
                                </tr>
                               
                                <tr style="border-top: 1px solid #ccc">
                                    <td><strong>Net Take Home Last Pay</strong></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><strong>{{empalldata.lastpay}}</strong></td>
                                </tr>
                            </table>
                      
                       <!--  <input id="tax" type="text" name="" ng-model = 'tax' ng-change= "entertax()"> -->

                    </div>
                     <button class="btn btn-secondary btn-sm" style="margin-left: 20px" data-toggle= "modal" data-target="#add13thmonth">Add 13th Month</button>
                     <button class="btn btn-warning btn-sm" style="margin-left: 20px" data-toggle= "modal" data-target="#weekenddays">Add Weekend Days</button>
                     <button class="btn btn-primary btn-sm" style="margin-left: 20px" data-toggle= "modal" data-target="#lastadjusmentdeduction">Adjustment and Tax</button>
                   <button class="btn btn-success btn-sm" id="paybutton" style="margin-left: 20px" ng-click="savelastPayslip()">Generate Last Pay</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="payrecords" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 90%; ">
            <div class="modal-content">
                <div class="modal-header">
                    <span><h3>Payroll records </h3>
                        <label style="color: dodgerblue;font-size: 13px">Pay Period : {{dateRange}}  <i style="color: red"> {{ paydesc }}</i></label>
                    </span>
                     <button class="btn btn-primary btn-sm" ng-click="getallpayslip('firstClick')" style="float: right;margin-right: 3px">View Latest Pay Period</button>
                     <!-- <button class="btn btn-secondary btn-sm" ng-click="getallpayslip('lastpayperiod')" style="float: right;">View Last Pay Period</button> -->
                       <select id = 'filternewdate' style="margin-left:20px; width: 25%; height: 30px; outline: none;" > </select> 
                       <select id = 'getfullyear' style="margin-left:3px; height: 30px; outline: none;" > 
                        <option value="2024">2024</option>
                        <option value="2025">2025</option>
                       </select> 
                       <button class="btn-sm btn-secondary" style="height: 30px;margin-left: 3px;" ng-click="getallpayslip('searchclick')"><i class="fa fa-search"></i></button>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <input type="text" ng-model="searchName" name="" style="outline: none;margin-left:15px;margin-top:10px;width: 50%;border-radius: 7px;" placeholder="Search name here..">

                <div class="modal-body" style="height: 75vh;overflow: auto;">
                   <table class="table table-bordered" style="font-size: 12px">
                    <thead>
                        <th>#</th>
                        <th>UB Number</th>
                        <th>Name</th>
                        <th>Basepay</th>
                        <th>SSS</th>
                        <th>Philhealth</th>
                        <th>HDMF</th>
                        <th>Night Diff</th>
                        <th>PHealth Retro</th>
                        <th>Paid Leaves</th>
                        <th>Holiday</th>
                        <th>Overtime</th>
                        <th>Taxable Pay</th>
                        <th>Tax</th>
                        <th>Absents</th>
                        <th>Att. Less</th>
                        <th>Coop/CA</th>
                        <th>Adjt. Bonus</th>
                        <th>Att. Bonus</th>    
                        <th>Net Takehome</th>    
                        <!-- <th>Action</th>     -->
                    </thead>
                    <tbody>
                        <tr ng-repeat="p in payslipList | filter: searchName  | orderBy: 'fullname' " ng-if = "payslipList.length > 0">
                            <td>{{$index+1}}</td>
                            <td>{{p.payroll}}</td>
                            <td>{{p.fullname}}</td>
                            <td>{{p.basepay}}</td>
                            <td>{{p.sss}}</td>
                            <td>{{p.phealth}}</td>
                            <td>{{p.hdmf}}</td>
                            <td>{{p.nigthdeff}}</td>
                            <td>{{p.retro}}</td>
                            <td>{{p.pleaves}}</td>
                            <td>{{p.holiday}}</td>
                            <td>{{p.totalovertimepay}}</td>
                            <td>{{p.taxablepay}}</td>
                            <td>{{p.tax}}</td>
                            <td>{{p.unworkdays}}</td>
                            <td>{{p.daily_deduction_total}}</td>
                            <td>{{p.totalcoopdeduction}}</td>
                            <td>{{p.totaladjustment}}</td>
                            <td>{{p.attendance_bunos}} 
                                <!-- <i class="fa fa-edit" title="Edit" style="cursor: pointer;color: blue;float: right" ng-click="update_attbonus(p.id,p.attendance_bunos,p.net_takehome,p.adjustment_and_tax)" data-toggle="modal" data-target="#attbonusmodal"></i> -->
                            </td>
                            <td>{{p.net_takehome}}</td>
                            <td>
                                
                                <i class="fa fa-list-alt" title="Payslip" style="cursor: pointer;color:dodgerblue" ng-click="viewmypayslipdata(p,payslipList,p.deduction,p.adjustment_and_tax,p.fullname,p.pay_period,p.eid,p.id)" data-toggle="modal" data-target="#payslipsData"></i> 
                                
                            </td>
                        </tr>
                        <tr  ng-if = "payslipList.length == 0">
                            <td colspan="18" style="text-align: center; color: red;font-size: 17px">
                                No Payroll data submitted
                            </td>
                        </tr>
            </tbody>
        </table>
                </div>
            </div>
        </div>
    </div>


      <div class="modal fade" id="payslipsData" role="dialog">
        <div class="modal-dialog" style="margin-top: 85px ; max-width: 80%;box-shadow: 1px 3px 7px #000;">
            <div class="modal-content">
                <div class="modal-header">
                    <span><h3>Payslip</h3></span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                   <div class="payslip-container">
                            <span><img src="../images/xignexLogo.png"></span><br>
                            <div class="paydetails">
                                <span>
                                <h2>{{payFullname}}</h2>
                                <i>Payslip for pay period  {{payperiod}}</i>
                                </span>
                            </div>
                           <table class="table-striped" style="padding-right: 10px; width: 100%;"> 
                                <tr>
                                    <td width="25%">Bi-Monthly rate</td>
                                    <td width="15%"></td>
                                    <td width="10%"></td>
                                    <td width="15%"></td>
                                    <td width="15%"></td>
                                    <td width="15%"  style="text-align: right">{{biMonthly}}</td>
                                    <td></td>
                                </tr>
                                <!-- <tr>
                                    <td></td>
                                    <td >Workdays</td>
                                    <td>{{workdays}}</td>
                                    <td></td>
                                    <td></td>
                                </tr> -->
                                <tr>
                                    <td></td>
                                    <td >Unworked days</td>
                                    <td>{{unworkdays}}</td>
                                    <td style="text-align: right">{{absentDeduction}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td >Tardy / Undertime</td>
                                    <td>{{undertime_tardi_hour}}</td>
                                    <td style="text-align: right">{{undertime_tardi_deduction}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                              <!--   <tr>
                                    <td>Unworked Deduction</td>
                                    <td ></td>
                                    <td></td>
                                    <td>{{daily_deduction_total}}</td>
                                    <td></td>
                                </tr> -->
                                
                                <tr>
                                    <td>Base Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{basepay}}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>SSS</td>
                                    <td></td>
                                    <td style="text-align: right">{{sss}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Philhealth</td>
                                    <td></td>
                                    <td style="text-align: right">{{phealth}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>HDMF</td>
                                    <td></td>
                                    <td style="text-align: right">{{hdmf}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Philhealth Retro Pay</td>
                                    <td></td>
                                    <td style="text-align: right">{{retro}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Less Benefits</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td  style="text-align: right"><strong>{{lessbenifits}}</strong></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Night Diff</td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{nigthdiff}}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Paid Leaves</td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{pleaves}}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Holiday</td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{holiday}}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>Overtime Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{totalovertimepay}}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr  ng-repeat = "a in adjusment_and_tax" ng-if = "a.type == 'Adjustment' ">
                                    <td></td>
                                    <td>{{a.type}}</td>
                                    <td>{{a.description}}</td>
                                    <td></td>
                                    <td style="text-align: right">{{a.amount}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                 
                                <tr>
                                    <td>Taxable Pay</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td  style="text-align: right">{{taxablepay}}</td>
                                    <td></td>
                                </tr>

                                <tr  ng-repeat = "a in adjusment_and_tax" ng-if = "a.type == 'Deduction' ">
                                    <td></td>
                                    <td>{{a.type}}</td>
                                    <td>{{a.description}}</td>
                                    <td></td>
                                    <td style="text-align: right">{{a.amount}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                  <tr ng-repeat = "d in paydeductions">
                                    <td></td>
                                    <td ng-if="d.type == 'Loan' ">Loan payment</td>
                                    <td ng-if="d.type == 'Contribution' ">Coop Contribution</td>
                                    <td ng-if="d.type == 'Cash Advance' ">Cash Advance Deduction</td>
                                    <td></td>
                                    <td style="text-align: right">{{d.amount_deduct}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr  ng-repeat = "a in adjusment_and_tax" ng-if = "a.type == 'Tax' ">
                                    <td></td>
                                    <td>{{a.description}}</td>
                                    <td></td>
                                    <td style="text-align: right">{{a.amount}}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                              
                                
                                 
                                <tr>
                                    <td></td>
                                    <td>Attendance Bonus</td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align: right">{{attendance_bunos}}</td>
                                    <td></td>
                                    <td></td>
                                   
                                </tr>
                               
                                <tr style="border-top: 1px solid #ccc">
                                    <td><strong>Net Take Home Pay</strong></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td  style="text-align: right"><strong >{{net_takehome}}</strong></td>
                                    <td></td>
                                </tr>
                            </table>
                      
                       <!--  <input id="tax" type="text" name="" ng-model = 'tax' ng-change= "entertax()"> -->

                    </div>
                 
                </div>
            </div>
        </div>
    </div>

     <div class="modal fade" id="thirteenMonth" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 60%">
            <div class="modal-content">
                <div class="modal-header">
                    <span><h4>13 Month Pay</h4></span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <label style="width:100%"> Employee name : <span style="color:deepskyblue"> {{ fullname_paydata }}</span> <button class="btn-sm btn-secondary" style="float: right" data-toggle="modal" data-target="#manualTMadded">Additional 13th month</button></label>
                   <table class="table" style="width:100%;">
                       
                           <thead>
                               <tr>
                                   <th>Pay Period</th>
                                   <th>Total Base Pay</th>
                               </tr>
                           </thead>
                            <tbody>
                                <tr ng-if="tmadded > 0">
                                    <td>Total base pay from Dec 2021 - July 2022</td>
                                    <td>{{tmadded}}</td>
                                </tr>
                                <tr ng-repeat="p in allpayrecords">
                                    <td>{{p.pay_period}}</td>
                                    <td>{{p.basepay}}</td>
                                </tr>
                                
                                <tr>
                                    <td><strong>Total Base Pay</strong></td>
                                    <td><strong>{{grosstotalthirteenmonthpay}}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Net 13 Month Pay</strong></td>
                                    <td><strong>{{totalthirteenmonthpay}}</strong></td>
                                </tr>
                            </tbody>
                   </table>
                   <hr>

                   <button class="btn-success btn-sm" style="float: right;" ng-click="generateTM()">Generate 13th Month</button>
                </div>
            </div>
        </div>
    </div>

     <div class="modal fade" id="adjusmentdeduction" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Incentives And Adjustment</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                   <div class="form-group">
                        <label>Description</label>
                        <select class="form-control" ng-click="selectType()" id="descSelected">
                            <!-- <option ng-repeat="t in typeofAdjustment">{{ t.type }}</option> -->
                            <option value="incentive">Incentives</option>
                            <option value="adjustment">Adjustment</option>
                        </select>
                    </div>
                    <div class="form-group">
                        
                        <label>Select Type</label>
                        <select class="form-control" ng-click="selectType()" id="typeSelected">
                            <!-- <option ng-repeat="t in typeofAdjustment">{{ t.type }}</option> -->
                             <option value="Taxable">Taxable</option>
                             <option value="NonTaxable">Non Taxable</option>
                        </select>
                    </div>
                   
                    
                    <div class="form-group">
                        <label>Value</label>
                        <input type="number" class="form-control" ng-model="amountvalue">
                    </div>
                    <div  class="form-group ">
                        <label for="">Pay Period</label>
                        <div class="row">
                            <div class="col-sm-6">
                                 <select class="form-control" ng-model="selectedDateRange" ng-options="date for date in dateOptions"></select>
                            </div>
                            <div class="col-sm-6">
                                    <select class="form-control" ng-model="selectedYear" ng-options="year for year in yearOptions"></select>
                            </div>
                        </div>
                      
                    
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm pl-3 pr-3" style="float: right" ng-click="addincentives_justment()">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="lastadjusmentdeduction" role="dialog">
        <div class="modal-dialog" style="margin-top: 80px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Tax And Adjustment</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Select Type</label>
                        <select class="form-control" ng-click="lastselectType()" id="lasttypeIdSelected">
                            <option ng-repeat="i in lasttypeofAdjustment">{{ i.type }}</option>
                        </select>
                    </div>
                   
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" class="form-control" id="lastadjusmentdescription" ng-model="lastadjusmentdescription" disabled="true">
                    </div>
                    <div class="form-group">
                        <label>Value</label>
                        <input type="number" class="form-control" ng-model="lastamountvalue">
                    </div>
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="addlastTaxadjustment()">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <div class="modal fade" id="add13thmonth" role="dialog">
        <div class="modal-dialog" style="margin-top: 75px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>13th Month </span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    
                   
                    <div class="form-group">
                        <label>Enter total base pay from December last year</label>
                        <input type="number" class="form-control" id="totalbpay" ng-model="thirteenmonthbonus" >
                    </div>
                    <!-- <div class="form-group">
                        <label>Total 13th Month Pay </label>
                        <input type="number" class="form-control" ng-model="thmonth">
                    </div> -->
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="add13thmonth()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="manualTMadded" role="dialog">
        <div class="modal-dialog" style="margin-top: 75px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>13th Month </span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    
                   
                    <div class="form-group">
                        <label>Enter total base pay from December last year</label>
                        <input type="number" class="form-control" id="totalbpay" ng-model="tmbonus" >
                    </div>
                    <!-- <div class="form-group">
                        <label>Total 13th Month Pay </label>
                        <input type="number" class="form-control" ng-model="thmonth">
                    </div> -->
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="addtmbonus()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="weekenddays" role="dialog">
        <div class="modal-dialog" style="margin-top: 75px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Number of Weekend days </span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    
                   
                    <div class="form-group">
                        <label>Enter total Number of Weekend days after last day of employment</label>
                        <input type="number" class="form-control" id="totalbpay" ng-model="weekendDays" >
                    </div>
                    <!-- <div class="form-group">
                        <label>Total 13th Month Pay </label>
                        <input type="number" class="form-control" ng-model="thmonth">
                    </div> -->
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="submitweekends(weekendDays)">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="occurrenceModal" role="dialog">
        <div class="modal-dialog" style="margin-top: 75px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Number of Occurence</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    
                   
                    <div class="form-group">
                        <label>Enter total New Number of Occurrence</label>
                        <input type="number" class="form-control" placeholder="{{occurrence_number}}" ng-model="newOccurrence" >
                    </div>
                    <!-- <div class="form-group">
                        <label>Total 13th Month Pay </label>
                        <input type="number" class="form-control" ng-model="thmonth">
                    </div> -->
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="updateOccurence()">Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    $(document).ready(function() {
        $('.tab').click(function(e) {
            $('.tab').removeClass('active-tab')
            $(e.target).addClass('active-tab')

            if (e.target.innerText === 'Time sheet') {
                
                $('.tab-indicator').css({"left": "0"})

                $('.miscellaneous-wrapper, .pay-wrapper').hide()
                $('.tsb-table-wrapper').fadeIn()
            } 
            else if (e.target.innerText === 'Last Pay') {
                $('.tab-indicator').css({"left": "120px"})
               
                $('.tsb-table-wrapper, .miscellaneous-wrapper').hide()
                $('.pay-wrapper').fadeIn()
            }
             else {
                $('.tab-indicator').css({"left": "120px"})

                $('.tsb-table-wrapper, .miscellaneous-wrapper').hide()
                $('.pay-wrapper').fadeIn()
            }
        })
    })
</script>