<div class="VAContainer">
    <div class="headerContainer">
        <span class="titleContainer" style="margin-left: 1%">VA Utilization</span>
    </div>
    <div class="row" style="margin-top: 20px">
    <div class="col-sm-12" style="height: 50px">
        <div class="row">
            <div class="col-sm-6">
                <select id="filterMonthDHC" style="width: 30% ; height: 40px ; outline: none ; border: 1px solid rgba(0,0,0,.1) ; margin-left: 1%">
                    <option value="SelectMonth">Select Month</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                </select>
                
                <select id="filterYearDHC" style="width: 30% ; height: 40px ; outline: none ; border: 1px solid rgba(0,0,0,.1)">
                    <option value="SelectYear">Select Year</option>
                    <option value="2021">2021</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                    <option value="2031">2031</option>
                </select>

                <select id="utiltype" style="width: 30% ; height: 40px ; outline: none ; border: 1px solid rgba(0,0,0,.1)">
                    <option>Billable/Non-Billable</option>
                    <option>Billable</option>
                </select>
                
                <button class="btn btn-default" style="border: 1px solid rgba(0,0,0,.1) ; height: 40px" ng-click="getvaHourstracker()"><span class="fa fa-search"></span></button>
            </div>
            <div class="col-sm-6"></div>
        </div>
        <center>
        <div class="row" id="valist2" style="width: 98%">
            <div class="col-sm-12" style="margin-top: 5px; position:relative">
                <div class="row" ng-init="getvaHourstracker()" style="height: 72vh ; overflow: auto;">
                    <div style="width: 100%;">
                        <table class="table text-center data_table">
                            <thead>
                                <tr>
                                    <th ng-repeat="th in arrayDays | filter:search">
                                        {{ th }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="tr in arrayData" class="hover">
                                    <td ng-repeat="td in tr track by $index" style="border: 1px solid grey">
                                        {{ td }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </center>
    </div>
    </div>
</div>

<style>
    .hover:hover{
        background-color: rgba(0,0,0,.1);
    }
</style>