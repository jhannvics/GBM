<style type="text/css">
	.subjectContainer ul>li:hover {
		color: #ffffff;
		background: blue;
	}

	.subjectContainer ul>li {
		margin-left: -20px;
		padding: 3px 10px;
		list-style: none;
	}
</style>

<div class="ManagerContainer" style="padding: 10px">
	<div class="headerContainer" style="margin-bottom: 15px; ">
		<span class="titleContainer" style="width: 100%;margin-bottom: 10px">Journal
			<button type="button" id="memoshowformbtn" class="btn btn-sm btn-primary pull-right" style="float: right" data-toggle="modal" data-target="#addJournalmodal"><i class="fa fa-plus"></i> Add New Journal</button>
			<button type="button" id="memobackbtn" class="btn btn-sm btn-warning pull-right" style="float: right;display: none" ng-click="backtoMemo()"><i class="fas fa-angle-left prev"></i> Employee Journal</button>


		</span>
	</div>

	<div style="padding-top: 20px;height:100%;  position: relative;z-index: 999 !important">

		<div style="height: 100%;overflow:auto; position: relative; overflow: hidden;" id="memoContent">
			<div class="row">
				<div class="col-sm-3">
					<div class="panel" style="padding-left: 20px;">
						<strong>Date Posted</strong>
					</div>
					<div style="margin-top: 10px;padding-left: 0px;padding-top: 10px;padding-bottom: 10px; box-shadow:  0px 2px 15px #ccc;height: 60vh; overflow: auto;">
						<div style="margin-top: 3px" class="subjectContainer" ng-init="displayMyJournal()">
							<ul>
								<li ng-repeat="b in journalResponse" ng-click="viewjournalContent(b.id,b.title, b.content, b.date)" style="cursor: pointer;width: 100%;"> {{ b.date }}
								</li>
							</ul>
						</div>

					</div>

				</div>
				<div class="col-sm-9">
					<div class="panel">
						<center><strong>Journal Content</strong></center>
					</div>
					<div style="margin-top: 10px;padding-left: 25px;padding-top: 10px;padding-bottom: 10px; box-shadow:  0px 2px 15px #ccc;height: 60vh; overflow: auto;">
						<div style="width: 100%; overflow: auto;" ng-if="myjournal_title != '' || myjournal_title != undefined">
							<p><strong>{{myjournal_title}}</strong> <br> <span style="font-size: 11px;">{{myjournal_date}}</span></p>
							<p style="text-indent:1.5cm;">{{myjournal_content}}
							</p>
						</div>

						<div ng-if="myjournal_title == '' || myjournal_title == undefined">
							<center style="color: red; margin-top: 20%">
								Please select Journal Date
							</center>
						</div>
					</div>
				</div>
			</div>
		</div>


	</div>
</div>
</div>


<div class="modal fade" id="addJournalmodal" role="dialog">
	<div class="modal-dialog modal-lg" style="margin-top: 60px; ">
		<div class="modal-content">
			<div class="modal-header" style="height: 60px;background: #1E95C4 ">
				<h5 class="modal-title" style="font-family:arial black;color:#fff"><b>Add New Journal</b></h5>
				<button type="button" class="close" data-dismiss="modal" style="outline:none">&times;</button>
			</div>
			<div class="modal-body" style="height: 600px;padding: 0;overflow: auto;padding: 10px">
				<label>Title</label>
				<input type="text" name="" ng-model='journaltitle' class="form-control">
				<label>Content</label>
				<textarea ng-model="journalcontent" class="form-control" style="height: 100%"></textarea>
			</div>
			<div class="modal-footer">
				<button class="btn btn-primary btn-sm" ng-click="submitJournal()">Submit</button>
			</div>
		</div>
	</div>
</div>