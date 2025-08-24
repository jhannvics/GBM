<div class="content-container p15">
    <div ng-init="getAnnouncement() ; carousel()" class="welcome-carousel-container">
        <img ng-repeat="i in sliderList" id="slide-{{$index}}" ng-src="../images/{{i.img_name}}">
        <img ng-src="../images/{{first_slide_img}}"> <!-- Dapat naa gyud ni nga img kay ang sulod ani kay same image sa first img sa slide -->
    </div>
    <div class="card text-center">
        <div class="card-body">
            <h5 class="card-title" style="font-size: 25px;"> Scheduled Break </br>{{breakUsed}}</h5>
           
            <a href="#" class="btn btn-warning" ng-click="revampBreak('Personal Break')">Personal Break</a>
            <a href="#" class="btn btn-danger" ng-click="revampBreak('Meal Break')">Meal Break</a>
            
        </div>
    </div>
</div>