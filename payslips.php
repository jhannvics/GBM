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

  .wrapper .payslip-container{
    padding: 20px;
    overflow: auto;
   }
  

    .payslip-container  span img{
       
        float: right;
        height: 70px;
    }

    .payslip-container  .paydetails span{
        width: 100%;
    }
    .payslip-container  .paydetails span i{
        float: right;
    }
    .payslip-container .table-striped{
        width: 100%;
       
    }
  

   
</style>
<div class="payroll-container" ng-init="getall201file()">
    <input type="hidden" ng-model="selectedVaId" name="">
    <div class="payroll-header">
        <div class="p-title">
            Payslips |
            <!-- <button ng-click="viewDeductions()">Deductions</button> -->
        </div>
        <!-- <input type="text" ng-model="search" placeholder="Search VA here..." /> -->
    </div>

    <div class="payroll-body" ng-init="getmypayoverview()">
       
            <div class="row"  style="height: 60px; padding:10px 10px 10px 15px; border-bottom: 3px solid dodgerblue">
                <div class="col-sm-2">
                <label><strong>Date</strong></label>
                </div>
                <div class="col-sm-8">
                <label><strong>Pay Period</strong></label>
                </div>
                <div class="col-sm-2">
                   <label><strong>View</strong></label>
               </div>
            </div>
        
        <div class="col-sm-12" >
            <div class="row" ng-repeat="p in payoverview" style="margin-bottom: 2px;border-bottom: 1px solid #ccc;padding: 5px">
                <div class="col-sm-2">
                <label>{{p.date}}</label>
                </div>
                <div class="col-sm-8">
                <label>{{p.pay_period}}</label>
                </div>
                <div class="col-sm-2">
                    <button class="btn btn-secondary btn-sm" title="Payslip"  ng-click="viewmypayslip(payoverview,p.deduction,p.adjustment_and_tax,p.fullname,p.pay_period,p.eid,p.id)">Payslip</button>
               </div>
            </div>

             <div class="row" ng-if="payoverview.length == 0" style="color: red">
                <center><strong>No Data Added..</strong></center>
            </div>
        </div>
      <!--   <table class="table table-bordered" style="font-size: 12px">
            <thead>
                <th>Date</th>
                <th>Basepay</th>
                <th>SSS</th>
                <th>Philhealth</th>
                <th>HDMF</th>
                <th>Night Diff</th>
                <th>Paid Leaves</th>
                <th>Holiday</th>
                <th>Taxable Pay</th>
                <th>Tax</th>
                <th>Absents</th>
                <th>Att. Less</th>
                <th>Dues</th>
                <th>Adjt. Bonus</th>
                <th>Att. Bonus</th>    
                <th>Net Takehome</th>    
                <th>Action</th>    
            </thead>
            <tbody>
                <tr ng-repeat="p in payoverview | filter: search" ng-if = "payoverview.length > 0">
                
                    <td>{{p.date}}</td>
                    <td>{{p.basepay}}</td>
                    <td>{{p.sss}}</td>
                    <td>{{p.phealth}}</td>
                    <td>{{p.hdmf}}</td>
                    <td>{{p.nigthdeff}}</td>
                    <td>{{p.pleaves}}</td>
                    <td>{{p.holiday}}</td>
                    <td>{{p.taxablepay}}</td>
                    <td>{{p.tax}}</td>
                    <td>{{p.unworkdays}}</td>
                    <td>{{p.daily_deduction_total}}</td>
                    <td>{{p.totalcoopdeduction}}</td>
                    <td>{{p.totaladjustment}}</td>
                    <td>{{p.attendance_bunos}}</td>
                    <td>{{p.net_takehome}}</td>
                    <td>
                      
                        <button class="btn btn-secondary btn-sm" title="Payslip"  ng-click="viewTimepayslip(payoverview,p.deduction,p.adjustment_and_tax,p.fullname,p.pay_period,p.eid,p.id)">Payslip</button>
                      
                    </td>
                </tr>
                <tr  ng-if = "payoverview.length == 0">
                    <td colspan="17" style="text-align: center; color: red;font-size: 17px">
                        No Payroll data submitted
                    </td>
                </tr>
            </tbody>
        </table> -->
    </div>

    <div class="deductions-container">

        <div class="wrapper">
            <h3>Payroll Data</h3>
            <button class="close-deductions" ng-click="closeupdate()">
                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
            </button>

            <div style="height: 95%;">
                <table class="table table-bordered" id = "toExcel" style="font-size: 12px">
                <thead>
                    <!-- <th>ID Number</th> -->
                    <th>UB Number</th>
                    <th>Name</th>
                    <th>Net Takehome</th>    
                        
                </thead>
                    <tbody>
                        <tr ng-repeat="p in payslipList | filter: search  | orderBy: 'fullname' " ng-if = "payslipList.length > 0">
                            <!-- <td>{{p.id_number}}</td> -->
                            <td>{{p.payroll}}</td>
                            <td>{{p.fullname}}</td>
                            <td>{{p.net_takehome}}</td>
                            
                        </tr>
                        <tr  ng-if = "payslipList.length == 0">
                            <td colspan="18" style="text-align: center; color: red;font-size: 17px">
                                No Payroll data sunmitted
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
             <button class="btn btn-primary" style="float:right;">Export to Excel</button>
        </div>
    </div>

    <div class="timesheet-container">
        <div class="wrapper">
            <button class="close-timesheet" ng-click="closeTimesheet()">
                <i class="fa fa-angle-double-right" aria-hidden="true"></i>
            </button>
                    <div class="payslip-container">
                    <span><img src="../images/xignexLogo.png"></span><br>
                            <div class="paydetails">
                                <span>
                                <h2>{{fullname}}</h2>
                                <i>Payslip for pay period  {{payperiod}}</i>
                                </span>
                            </div>
                            <table class="table-striped" style="padding-right: 10px"> 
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
                        </div>
              
        </div>
    </div>
</div>

 <div class="modal fade" id="adjusmentdeduction" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Update Tax or Adjustment</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Select Type</label>
                        <select class="form-control" ng-click="selectType()" id="typeIdSelected">
                            <option ng-repeat="t in typeofAdjustment">{{ t.type }}</option>
                        </select>
                    </div>
                   
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" class="form-control" id="adjusmentdescription" ng-model="adjusmentdescription" disabled="true">
                    </div>
                    <div class="form-group">
                        <label>Value</label>
                        <input type="number" class="form-control" ng-model="at_value">
                    </div>
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="submittax_adjustment()">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="attbonusmodal" role="dialog">
        <div class="modal-dialog" style="margin-top: 70px ; max-width: 25%">
            <div class="modal-content">
                <div class="modal-header">
                    <span>Update Attendance Bonus</span>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    
                   
                    <div class="form-group">
                        <label>Existing Attendance Bonus</label>
                        <input type="text" class="form-control" id="payattBonus" ng-model="payattBonus" disabled="true">
                    </div>
                    <div class="form-group">
                        <label>Enter New Attendance Bonus</label>
                        <input type="number" class="form-control" ng-model="newAttbonus">
                    </div>
                   

                    <div class="form-group">
                        <button class="btn btn-primary btn-sm" style="float: right" ng-click="submitattbonus_update()">Add</button>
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
            } else if (e.target.innerText === 'Miscellaneous') {
                $('.tab-indicator').css({"left": "120px"})

                $('.tsb-table-wrapper, .pay-wrapper').hide()
                $('.miscellaneous-wrapper').fadeIn()
            } else {
                $('.tab-indicator').css({"left": "120px"})

                $('.tsb-table-wrapper, .miscellaneous-wrapper').hide()
                $('.pay-wrapper').fadeIn()
            }
        })
    })
</script>