<style type="text/css">
	.subjectContainer ul li .unread:hover{
		background: blue;
		color: #ffffff;
	}

	.subjectContainer ul li {

		margin-left: -20px;
		padding: 3px 10px;
		list-style: none;
	}

	.subjectContainer ul li .unread{

		margin-left: -20px;
		padding: 3px 10px;
		width: 100%;
		cursor: pointer;
	}
</style>

<div class="ManagerContainer" style="padding: 10px">
    <div class="headerContainer"  style="margin-bottom: 15px">
        <span class="titleContainer" style="width: 100%;">Memo  </span>
    </div>

    <div style="padding-top: 20px;height:100%;  position: relative;z-index: 999 !important">

        <div style="height: 100%;overflow:auto; position: relative; overflow: hidden;" id="memoContent" ng-init = "getMyMemo()">
             	<div class="row" style="">
                    <div class="col-sm-3">
                        <div class="panel"  style="padding-left: 20px;">
                           <strong>Memo Subject</strong>
                        </div>
                        <div style="margin-top: 10px;padding-left: 0px;padding-top: 10px;padding-bottom: 10px; box-shadow:  0px 2px 15px #ccc;height: 60vh; overflow: auto;">
                        	<div style="margin-top: 3px" class="subjectContainer">
					         <ul>
					     		<li ng-repeat="i in mymemoResponse"  style="cursor: pointer;width: 100%;"  ng-click = "viewMemoContent(i.subject,i.date,i.time,i.content,i.id,i.time_status)"> 
					     			<label class="unread" ng-if="i.time_status ==  '1'">{{i.subject}}</label> 
					     			<label ng-if="i.time_status !=  '1'" style="color: rgba(0,0,0,.5);">{{i.subject}}</label> 
					     		</li>
					     	</ul>
					     	</div>
					     	
                        </div>
                       
                    </div>
                   <div class="col-sm-9">
                        <div class="panel"  >
                            <center><strong>Memo content</strong></center>
                        </div>
                        <div style="margin-top: 10px;padding-left: 25px;padding-top: 10px;padding-bottom: 10px; box-shadow:  0px 2px 15px #ccc;height: 60vh; overflow: auto;">
                        	<div ng-if ="memodate != undefined">
                        	    <label>Date  Posted: <strong>{{memodate}} - {{memotime}} </strong> </label><br>
                        		<label>Subject: <strong>{{memosubject}}</strong></label>
                        	
	                        	<div style="margin-top: 15px">
						         <p  style = "text-indent:1.5cm;">{{memocontent}}</p>
						     	</div>
						     	<input type="hidden" ng-model = "memoId" name="">
						     	<button class="btn btn-primary btn-sm" ng-if="timeStatus == '1' " ng-click = "agreedMemo()" style="position: absolute;right: 20; bottom: 10">Acknowledge</button>
                        	</div>

                        	<div ng-if ="memodate == '' || memodate == undefined">
                        		<center style="color: red; margin-top: 20%">
                        			Please select memo subject
                        		</center>
                        	</div>
	                     </div>
                    </div>
                </div>
        </div>

        <div style="height: 50vh; display: none;" id="memoForm">
        	<h5>Recipients</h5>
        	<span style="text-decoration: underline;color: blue">Select All <input type="checkbox" ng-model="selectAll_id" ng-change = 'selectAll()'></span>
            <div class="row">

            	<div class="col-sm-3" ng-init = "getAllrecipient()" style="height: 50vh; overflow: auto;"><br>
            		<div ng-repeat="i in allrecipient">
				         <span> {{i.fullname}} <input type="checkbox" style="float: right;margin-top: 5px" ng-model="allrecipient[$index].value"></span>
				     </div>
				 
            	</div>
            	<div class="col-sm-9">
            		<div style="width: 100%; overflow: auto;">
		                <label>Subject:</label>
		                <input type="text" name="" ng-model="memosubject" class="form-control">

		                <label>Content:</label>
		               <textarea class="form-control" ng-model="memocontent" style="height: 40vh">
		                   
		               </textarea>
		               <button class="btn btn-primary" ng-click = 'submitMemo()' style="float:right; margin-top:20px;"> <i class="fa fa-envelope"></i> Sent</button>
		            </div>
            	</div>
            </div>
        </div>
   </div>
</div>


