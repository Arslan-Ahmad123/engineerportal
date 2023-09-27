@php
$purchasedatas=\App\Models\PurchasePackage::all();
@endphp
@foreach ($purchasedatas as $purchasedata)
@php
$datas=\App\Models\packageInfo::where('id','=',$purchasedata->package_id)->first();
@endphp
@if(isset($purchasedata))
    @if(($purchasedata->created_at->addDays($datas->packageduration)>date("Y-m-d H:i:s"))==false)
        @php
            $purchasedata->delete()
        @endphp
    @endif
@endif
@endforeach
<style>
	#footer {
   transform: translateY(156px);
}
	#clientinfoorder{
	font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,
"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji" !important;
	}
	#clientlogout{
	margin-left: 12px !important;
	font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji";
	}
</style>
<!-- Breadcrumb -->
			<div class="breadcrumb-bar topsection">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="{{ route('home') }}">HOME</a></li>
									<li class="breadcrumb-item active" aria-current="page">CLIENT CHAT</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">CLIENT CHAT</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content pt-0">
				<div class="container-fluid p-0">
                <style type="text/css">
                    	body{
                    background-color: #f4f7f6;
                    margin-top:20px;
                }
                .card {
                    background: #fff;
                    transition: .5s;
                    border: 0;
                    margin-bottom: 30px;
                    border-radius: .55rem;
                    position: relative;
                    width: 100%;
                    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 10%);
                }
                .chat-app .people-list {
                    width: 290px;
                    position: absolute;
                    left: 0;
                    top: 0;
                    padding: 20px;
                    z-index: ;
                }
                
                .chat-app .chat {
                    margin-left: 280px;
                    border-left: 1px solid #eaeaea
                }
                
                .people-list {
                    -moz-transition: .5s;
                    -o-transition: .5s;
                    -webkit-transition: .5s;
                    transition: .5s
                }
                
                .people-list .chat-list li {
                    padding: 10px 15px;
                    list-style: none;
                    border-radius: 3px
                }
                
                .people-list .chat-list li:hover {
                    background: #efefef;
                    cursor: pointer
                }
                
                .people-list .chat-list li.active {
                    background: #efefef
                }
                
                .people-list .chat-list li .name {
                    font-size: 15px
                }
                
                .people-list .chat-list img {
                    width: 45px;
                    border-radius: 50%
                }
                
                .people-list img {
                    float: left;
                    border-radius: 50%
                }
                
                .people-list .about {
                    float: left;
                    padding-left: 8px
                }
                
                .people-list .status {
                    color: #999;
                    font-size: 13px
                }
                
                .chat .chat-header {
                    padding: 15px 20px;
                    border-bottom: 2px solid #f4f7f6
                }
                
                .chat .chat-header img {
                    float: left;
                    border-radius: 40px;
                    width: 40px
                }
                
                .chat .chat-header .chat-about {
                    float: left;
                    padding-left: 10px
                }
                
                .chat .chat-history {
                    padding: 20px;
                    border-bottom: 2px solid #fff
                }
                
                .chat .chat-history ul {
                    padding: 0;
                    list-style-type:none;
                }
                
                .chat .chat-history ul li {
                    list-style: none;
                    margin-bottom: 30px;
                    width:75%;
                    margin-left:auto;
                }
                
                
                .chat .chat-history ul li:last-child {
                    margin-bottom: 0px
                }
                
                .chat .chat-history .message-data {
                    margin-bottom: 15px
                }
                
                .chat .chat-history .message-data img {
                    border-radius: 40px;
                    width: 40px
                }
                
                .chat .chat-history .message-data-time {
                    color: #434651;
                    padding-left: 6px
                }
                
                .chat .chat-history .message {
                    color: #444;
                    padding: 18px 20px;
                    line-height: 26px;
                    font-size: 16px;
                    border-radius: 7px;
                    display: inline-block;
                    position: relative
                }
                
                .chat .chat-history .message:after {
                    bottom: 100%;
                    left: 7%;
                    border: solid transparent;
                    content: " ";
                    height: 0;
                    width: 0;
                    position: absolute;
                    pointer-events: none;
                    border-bottom-color: #fff;
                    border-width: 10px;
                    margin-left: -10px
                }
                
                .chat .chat-history .my-message {
                    /*background: #efefef*/
                    background: #15558d;
                    color:white;
                    text-align:right;
                }
                
                .chat .chat-history .my-message:after {
                    bottom: 100%;
                    left: 30px;
                    border: solid transparent;
                    content: " ";
                    height: 0;
                    width: 0;
                    position: absolute;
                    pointer-events: none;
                    border-bottom-color: #efefef;
                    border-width: 10px;
                    margin-left: -10px
                }
                
                .chat .chat-history .other-message {
                    /*background: #e8f1f3;*/
                    background: #15558d;
                    color:white;
                    text-align:;
                }
                
                .chat .chat-history .other-message:after {
                    border-bottom-color: #e8f1f3;
                    left: 93%
                }
                
                .chat .chat-message {
                    
                    margin-top:;
                    padding: 20px
                }
                
                .online,
                .offline,
                .me {
                    margin-right: 2px;
                    font-size: 8px;
                    vertical-align: middle
                }
                
                .online {
                    color: #86c541
                }
                
                .offline {
                    /*color: #e47297*/
                    color: red;
                }
                
                .me {
                    color: #1d8ecd
                }
                
                .float-right {
                    float: right
                }
                
                .clearfix:after {
                    visibility: hidden;
                    display: block;
                    font-size: 0;
                    content: " ";
                    clear: both;
                    height: 0
                }
                .scroll::-webkit-scrollbar {
                    width: 5px;
                    
                }
                
                .scroll::-webkit-scrollbar-track {
                    -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
                    border-radius: 10px;
                }
                
                .scroll::-webkit-scrollbar-thumb {
                    border-radius: 10px;
                    -webkit-box-shadow: inset 0 0 6px #15558d; 
                }
                .display-none {
                    display:none !important;
                }
                .display-show {
                    display:block !important;
                }
                #list-sidebar {
                    display:none;
                }
                .chat-file:hover {
                    background-color:#15558d !important;
                    color:white !Important;
                }
                
                @media only screen and (max-width: 767px) {
                    .chat-app .people-list {
                        height: 465px;
                        width: 50%;
                        overflow-x: auto;
                        background: #fff;
                        /*left: -400px;*/
                        z-index:20;
                        display: none;
                    }
                    .chat-app .people-list.open {
                        left: ;
                    }
                    .chat-app .chat {
                        margin: 0
                    }
                    .chat-app .chat .chat-header {
                        border-radius: 0.55rem 0.55rem 0 0
                    }
                    .chat-app .chat-history {
                        height: 300px;
                        overflow-x: auto
                    }
                    #list-sidebar {
                        display:block;   
                    }
                }
                @media only screen and (min-width: 768px) and (max-width: 992px) {
                    .chat-app .chat-list {
                        height: 650px;
                        overflow-x: auto
                    }
                    .chat-app .chat-history {
                        height: 600px;
                        overflow-x: auto
                    }
                }
                
                @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) and (-webkit-min-device-pixel-ratio: 1) {
                    .chat-app .chat-list {
                        height: 480px;
                        overflow-x: auto
                    }
                    .chat-app .chat-history {
                        height: calc(100vh - 350px);
                        overflow-x: auto
                    }
                }
                #list-sidebar button:hover {
                    background-color:#15558d !important;
                    color:white !Important;
                }
                    </style>
					
					<!-- chat code start	-->
                    <div>
                        <div class="row clearfix">
                            <div class="col-lg-12">
                                <div class="card chat-app" style="padding:10px 10px 10px 10px;margin-bottom:0px;height:80vh !important;position:relative;">
                                    <div id="list-sidebar" style="position:absolute;top:25px; right:90px;z-index:999 !important;">
                                        <button onclick="showList()" style="all:unset;cursor:pointer;font-size:18px;color:#15558d;border:2px solid #15558d;padding:5px 8px;"><i class="fa fa-bars"></i></button>
                                    </div>
                                    <div id="plist" class="people-list p-0 h-100" style="height:80vh !important;">
                                        <ul class="list-unstyled chat-list mt-2 mb-0 scroll" style="height:98%;overflow:scroll;overflow-x:hidden;">
                                            @php
                                            $orders=\App\Models\Order::where([
                                                ['client_id','=',Auth::id()],
                                                ['client_confirm','=',2],
                                                ['engr_confirm','=',2]
                                                ])->orderBy('id','desc')->get();
                                                
                                            @endphp
                                            @if(count($orders)>0)
                                                @foreach($orders as $order)
                                                    @php
                                                        $order_engr=\App\Models\User::where('id','=',$order->engr_id)->first();
                                                        $imgUrl=asset('engrphoto/'.$order_engr->pic);
                                                        
                                                    @endphp
                                                    @php
                                                    $last_order=\App\Models\Order::where([
                                                ['client_id','=',Auth::id()],
                                                ['client_confirm','=',2],
                                                ['engr_confirm','=',2]
                                                ])->orderBy('id', 'desc')->first();
                                                    @endphp
                                                        <li class="clearfix" onClick="showChat({{$order_engr}},'{{$imgUrl}}',{{$last_order->status}},{{$order->id}})">
                                                            <img src="{{$imgUrl}}" alt="avatar">
                                                            <!--<img src="https://bootdey.com/img/Content/avatar/avatar1.png" alt="avatar">-->
                                                            <div class="about">
                                                                <div class="name">{{$order_engr->fname}} {{$order_engr->lname}} <span style="font-size:12px;">(Order# {{$order->id}})</span></div>
                                                                @if(Cache::has('userlogin'.$order_engr->id))
                                                                    <div class="status"> <i class="fa fa-circle online"></i> Onlne </div>
                                                                @else
                                                                    <div class="status"> <i class="fa fa-circle offline"></i> Offline </div>
                                                                @endif
                                                            </div>
                                                        </li>
                                                @endforeach
                                            @endif
                                            @php
                                            @endphp
                                        </ul>
                                    </div>
                                    <div class="chat display-none" style="min-height:100% !important;position:relative;">
                                        <div class="chat-header clearfix">
                                            <div class="row align-items-center">
                                                <div class="col-6">
                                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#view_info">
                                                        <img id="chat-img" src="" alt="avatar">
                                                    </a>
                                                    <div class="chat-about mt-2">
                                                        <h6 class="m-b-0" style="font-weight:500;font-size:18px;"></h6>
                                                    </div>
                                                </div>
                                                <div class="col-6 hidden-sm text-right">
                                                    <!--<a href="javascript:void(0);" class="btn" style="border:2px solid #15558d;color:#15558d;font-size:20px;padding:5px 10px !important;display:inline-block;"><i class="fas fa-file-upload"></i></a>-->
                                                    <!--<label href="javascript:void(0);" class="btn btn-outline-primary chat-file" for="chat-file" style="color:#15558d;border:1px solid #15558d;"><i class="fa fa-image"></i></label>-->
                                                    <!--<input type="file" id="chat-file" name="chat-file" hidden/>-->
                                                    <!--<a href="javascript:void(0);" class="btn btn-outline-info"><i class="fa fa-cogs"></i></a>-->
                                                    <!--<a href="javascript:void(0);" class="btn btn-outline-warning"><i class="fa fa-question"></i></a>-->
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="chat-history scroll" style="height:65vh;overflow:scroll;overflow-x:hidden;">
                                            <ul class="m-b-0">
                                                
                                            </ul>
                                        </div>
                                        <div class="chat-message clearfix pb-0 d-flex flex-column" style="position:absolute;bottom:0;width:100%;">
                                            <form id="chat-form">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="chat-input" placeholder="Message...">
                                                    <input type="hidden" class="form-control" id="engr_id" name="engr_id">
                                                    <!--<div class="input-group-prepend" style="background-color:#15558d;">-->
                                                    <!--    <input type="file" name="chat-file" id="chat-file" hidden>-->
                                                    <!--    <label class="m-0 p-0" for="chat-file">-->
                                                    <!--        <span class="input-group-text h-100" id="chat-message-send" style="background-color:#15558d;color:white;cursor:pointer;border:none !important;">-->
                                                    <!--            <i class="fas fa-file-upload"></i>-->
                                                    <!--        </span>-->
                                                    <!--    </label>-->
                                                    <!--</div>-->
                                                    <div class="input-group-prepend" style="">
                                                        <label href="javascript:void(0);" for="chat-file" style="all:unset;background-color:#15558d;color:white;cursor:pointer;padding:5px 15px;" class="input-group-text chat-file"><i class="fa fa-image"></i></label>
                                                    <input type="file" id="chat-file" name="chat-file" hidden/>
                                                            <!--<span >-->
                                                                
                                                            <!--</span>-->
                                                    </div>
                                                    <div class="input-group-prepend" style="">
                                                        <button type="submit" style="all:unset;background-color:#15558d;color:white;cursor:pointer;padding:5px 15px;" class="input-group-text" id="chat-message-send">
                                                            <!--<span >-->
                                                                <i class="fa fa-paper-plane"></i>
                                                            <!--</span>-->
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					<!-- chat code end -->
				</div>
			</div>
			<!-- Tab Content -->
            <div id="chat-delete-message" style="position:fixed;top:150px;right:0px;width:200px;background-color:red;color:white;box-sizing:border-box;padding:10px;text-align:center;border-radius:5px 0px 0px 5px;display:none;">
                <h4 style="color:white;font-size:16px;">Message is deleted</h4>
            </div>
            <div id="chat-edit-message" style="position:fixed;top:150px;right:0px;width:270px;background-color:rgb(21,85,141);color:white;box-sizing:border-box;padding:10px;text-align:center;border-radius:5px 0px 0px 5px;display:none;">
                <h4 style="color:white;font-size:16px;">Message is edited successfully</h4>
            </div>
            <!-- edit message modal -->
            <div class="modal1" id="editMessageModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true" style="position:fixed;top:20%;left:30%;width:500px;color:#15558d;z-index:9999;display:none;">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel" style="font-size:20px;font-weight:bold;">Edit Message</h5>
                    <button type="button" class="close" data-dismiss="modal1" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                        <div id="edit-message-text" style="display:none;">
                            <label for="edit-text" style="color:black;">Message</label>
                            <input type="text" id="edit-text" class="form-control"/>
                        </div>
                            <input type="hidden" id="edit-id" class="form-control"/>
                        <div id="edit-message-file" style="display:none;">
                            <label for="edit-file" style="color:black;">File</label>
                            <input type="file" id="edit-file" class="form-control"/>
                        </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary edit-submit-button">Save changes</button>
                  </div>
                </div>
              </div>
            </div>
            <!-- end edit message modal -->
            <!-- Big Image -->
            <div id="showBigImage1" style="width:50%;height:50vh;position: fixed;top: 50%;left: 50%;transform: translate(-50%, -50%);display:none;">
                <button style="all:unset;position:absolute;right:15px;top:-30px;font-size:20px;font-weight:bold;cursor:pointer;color:black:z-index:9999;">X</button>
                <img src="{{asset("chatimages")}}/file_image.png" style="width:100%;height:100%;"/>
            </div>
            <!-- end Big Image -->
          
			  {{-- client modal for show info of order  --}}
			  @push('childscript')
              <script src="{{ asset('js/app.js') }}"></script>
				<script>
                    Echo.channel('NewMessage').listen('NewMessageEvent',(e)=>{
                        console.log(e.message);
                    });
				var lastId=0;
				var clearLastInterval;
				var chatOrderId;
			    var editElementIndex;
					$("#filter_eng").click(function(){
                   $("#profilenavlater").slideToggle('slow');
                });
						function showorderinfo(id){
							$.ajax({
								url:'/user/fetchorderinfo/'+id,
								method:'get',
								success:function(data){
								 $('#client_name').text(' '+data[2].fname+' '+data[2].lname);	
								 $('#client_add').text(' '+data[2].city+' '+data[2].country);	
								 $('#engr_name').text(' '+data[1].fname+' '+data[1].lname);	
								 $('#engr_add').text(' '+data[1].city+' '+data[1].country);	
								 $('#engr_category').text(' '+data[3]);	
								 $('#meeting_date').text(data[0].meetingdate);	
								 $('#consultingfee').text('$'+data[0].consultingfee);	
								 $('#bookingfee').text('$'+data[0].bookingfee);	
								 $('#totalfee').text('$'+data[0].tlprice);	
								 let d = new Date(data[0].meetingdate);
									$('#clientinfoorder').appendTo("body").modal({
											backdrop: 'static',
											keyboard: true, 
											show: true
									}); 
								}
							});
						}
						function openmodel1(engrid,clientid,orderid) {
							$('#completeinfoorder').appendTo("body").modal({
											backdrop: 'static',
											keyboard: true, 
											show: true
									});
							$("#engrid").val(engrid);
							$("#clientid").val(clientid);
							$("#orderid").val(orderid);
						}
				// 		$.ajaxSetup({
				// 		headers: {
				// 			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				// 		}
				// 		});
						function completeorder(){
							var rating=$('input[name="rating"]:checked').val();
							var order_review=$("#order_review").val();
							var engrid=$("#engrid").val();
							var clientid=$("#clientid").val();
							var orderid=$("#orderid").val();
							if(rating>0) {
								$.ajax({
								url:'/user/clientrating',
								method:'post',
								data:{
									engrid:engrid,
									clientid:clientid,
									orderid:orderid,
									rating:rating,
								},
								success:function(data){
								}
							});
							}
							if(order_review !='') {
								$.ajax({
								url:'/user/clientreview',
								method:'post',
								data:{
									engrid:engrid,
									clientid:clientid,
									orderid:orderid,
									review:order_review,
								},
								success:function(data){
								}
								});
							}
							$.ajax({
								url:'/user/completeorder/'+orderid,
								method:'get',
								success:function(data){
								}
								});
							location.reload();
						}
						function showChat(engr,imgUrl,order_status,order_id) {
						    chatOrderId=order_id;
						    $("#chat-img").attr('src',imgUrl);
						    $(".chat-about h6").html(engr.fname+' '+engr.lname+' ( Order# '+order_id+')');
						    $("#engr_id").val(engr.id);
						    $(".chat")[0].classList.remove("display-none");
						    if(engr.status==3) {
						        $("#chat-input").attr('disabled','true');
						        $("#chat-message-send").css('cursor','text');
						    }
						    var client_id={{Auth::id()}};
						    var engr_id=engr.id;
						    $.ajax({
								url:'{{route("getchatmessages")}}',
								method:'post',
								data:{client_id,engr_id,order_id:chatOrderId},
								success:function(data){
								    if(data.length) {
								        var messages='';
								      data.map((item)=>{
								          lastId=item.id;
								          if(item.sender_id==engr.id) {
								              if(item.file && item.message) {
								                  if(item.m_status==2 && item.f_status==2) {
								                      
								                  } else {
								                      messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>`;
								                      if(item.m_status!=2) {
								                          messages+=`<div class="clearfix">
                                    
                                    <div class="message other-message text-message engr-message">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <span id="chat-message1">${item.message??""}</span>
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    
                                    
                                    </div>`;
								                      }
								                      if(item.f_status!=2) {
								                          var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								                          messages+=`<div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white !Important;">
			                            <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white !important;display:${item.f_status==1?'block':'none'};">Edited</p>
								                          <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
								                          
								                          
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;    
								                         } else {
								                          
								                          messages+=`<div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white;">
			                            <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
								                          <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
								                          
								                          
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;   
								                         }
								                      }
								                      messages+=`</li>`;
								                      
								                  }
								               
								              } else if(item.file && !item.message) {
								                  if(item.f_status!=2) {
								                      var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								                               messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white !Important;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    </li>`; 
								                          } else {
								                               messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    </li>`; 
								                          }
								                  }
								                 
								              } else {
								                  if(item.m_status!=2) {
								                      messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;position:relative;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message text-message engr-message">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    <span id="chat-message1">${item.message??""}</span>
                                    
                                    
                                    </div>
                                    </li>`;
								                  }
								                  
								              }
								              
								          } else if(item.sender_id=={{Auth::id()}}){
								              if(item.file && item.message) {
								                  if(item.m_status==2 && item.f_status==2) {
								                      
								                  } else {
								                       messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>`;
                                    
    								                  if(item.m_status!=2) {
    								                      messages+=`<div class="clearfix">
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"><span id="chat-message1">${item.message??""}</span></div>
                                    </div>`;
    								                  }
    								                  if(item.f_status!=2) {
    								                      var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								            messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;       
			                            } else {
			                              messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;
			                              
			                            }
    								                      
    								                  }
    								                  messages+=`</li>`;
								                  }
								               
								             }else if(item.file && !item.message) {
								                 if(item.f_status!=2) {
				                        var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								         messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;             
			                            } else {
			                                 messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a>
                                    <span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;   
			                            }
								                 }
								             } else {
								                 if(item.m_status!=2) {
								                     messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"> <span id="chat-message1">${item.message??""}</span></div>
                                    </li>`;
								                 }
								                 
								             }
								              
								          }
								          
								          
								          
								          
								          
								          
								          
								          
								      });
								      $(".chat-history").html('');
								      $(".chat-history").append(messages);
								    var objDiv = $(".chat-history");
                                	 var h = objDiv.get(0).scrollHeight;
                                	 objDiv.animate({scrollTop: h});
    								checkNewMessage(client_id,engr_id);
    								if(order_status==3) {
								        $("#chat-form").hide();
    								}
    								showDeleteOption();
								    } else {
								        lastId=0;
								        $(".chat-history").html('');
								    var objDiv = $(".chat-history");
                                	 var h = objDiv.get(0).scrollHeight;
                                	 objDiv.animate({scrollTop: h});
    								checkNewMessage(client_id,engr_id);
    								if(order_status==3) {
								        $("#chat-form").hide();
    								}
    								showDeleteOption();
								    }
								}
								});
								
						}
						function deleteMessage(event,id) {
						  var parent1=event.target.parentElement.parentElement;
						  if(parent1.classList.contains("file-message")) {
						      $.ajax({
								url:'{{route("deletechatmessage")}}',
								method:'post',
								data:{id:id,text:'no',file:'yes'},
								success:function(data){
								    if(data.message && data.file) {
								        if(data.m_status==2 && data.f_status==2) {
	                                        parent1.parentElement.style.display='none';
								        } else {
    								        parent1.style.display='none';
								        }
								    } else {
								        parent1.parentElement.style.display='none';
								    }
								    $("#chat-delete-message").show();
							        setTimeout(function() {
							            $("#chat-delete-message").hide();
    								},2000);
    								
								}
								});
						  } else if(parent1.classList.contains("text-message")) {
						      $.ajax({
								url:'{{route("deletechatmessage")}}',
								method:'post',
								data:{id:id,text:'yes',file:'no'},
								success:function(data){
								    if(data.message && data.file) {
								        if(data.m_status==2 && data.f_status==2) {
	                                        parent1.parentElement.style.display='none';
								        } else {
    								        parent1.style.display='none';
								        }
								    } else {
								        parent1.parentElement.style.display='none';
								    }
								    $("#chat-delete-message").show();
							        setTimeout(function() {
							            $("#chat-delete-message").hide();
    								},2000);
								}
								});
						  }
						}
						function editMessage(event,id) {
						    var parent1=event.target.parentElement.parentElement;
						    editElementIndex=$(".message").index(parent1);
						    if(parent1.classList.contains("text-message")) {
						        $("#edit-message-text").show();
						        $("#edit-message-file").hide();
						        $.ajax({
        							url:'{{route("geteditchatmessage")}}',
        							method:'post',
        							data:{id:id,text:'yes',file:'no'},
        							success:function(data){
        						       $("#edit-message-text #edit-text").val(data.message);	    
        						       $("#edit-id").val(data.id);	    
        							}
    							});
						    }else if(parent1.classList.contains("file-message")) {
						        $("#edit-message-file").show();
						        $("#edit-id").val(id);
						        $("#edit-message-text").hide();
						    }
						    $(".modal1").show();
						}
						$(".modal1 .close").click(function() {
						    $(".modal1").hide();
						    $("#edit-message-text").hide();
						    $("#edit-message-file").hide();
						    $("#edit-message-text #edit-text").val();
						    $("#edit-message-file #edit-flle").val();
						});
						$(".edit-submit-button").click(function() {
						    var myformData=new FormData();
						        myformData.append('message', $("#edit-text").val());
						        myformData.append( 'file', $( '#edit-file' )[0].files[0] );
						        myformData.append( 'edit-id', $( '#edit-id' ).val() );
						        if(myformData.get('file').name) {
						            $.ajax({
            							url:'{{route("editchatmessage")}}',
            							method:'post',
            							data:myformData,
            							processData: false,
                                        contentType: false,
            							success:function(data){
        							        var imageSplit=data.file.split(".");
			                                var imageExt=imageSplit[imageSplit.length-1];
				                            if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								           $(".message")[editElementIndex].querySelector("#chat-img1").src='{{asset("chatimages")}}/'+data.file;                
								        } else {
							               $(".message")[editElementIndex].querySelector("a").attributes['download'].value=data.file;	    
            						       $(".message")[editElementIndex].querySelector("a").attributes['href'].value='{{asset("chatimages")}}/'+data.file;
								        }
								        $(".message")[editElementIndex].querySelector("#chat-img-name1").innerHTML=data.file;
            						    
            						       var editOption=$(".message")[editElementIndex].querySelector(".edit-option");   
            							editOption.style.display='block';
            							}
        							});
						            $("#edit-text").val('');
						            $("#edit-file").val('');
						            $(".modal1").hide();
						        } else if(myformData.get('message')) {
						            $.ajax({
            							url:'{{route("editchatmessage")}}',
            							method:'post',
            							data:myformData,
            							processData: false,
                                        contentType: false,
            							success:function(data){
            							    $(".message")[editElementIndex].querySelector("#chat-message1").innerHTML=data.message;
            							var editOption=$(".message")[editElementIndex].querySelector(".edit-option");   
            							editOption.style.display='block';
            						      // $(".message")[editElementIndex].innerText=data.message;	    
            							}
        							});
						            $("#edit-text").val('');
						            $("#edit-file").val('');
						            $(".modal1").hide();
						        }
						});
						function showBigImage(imageUrl) {
						    console.log(imageUrl);
						    var bigImage=$("#showBigImage1");
						    var img=$("#showBigImage1 img")[0];
						    console.log();
						    img.src=imageUrl;
						    bigImage.show();
						}
						$("#showBigImage1 button").click(function() {
						    $("#showBigImage1").hide();
						});
				// 		$(document).click(function(event) {
				// 		    var bigImage=$("#showBigImage1")[0];
				// 		    if(!bigImage.contains(event.target)) {
				// 		        if($("#showBigImage1").is(":visible")) {
    // 						        $("#showBigImage1").hide();
    //     						    console.log("Show");
				// 		        }
				// 		    }
				// 		});
					    function showDeleteOption() {
					       $(".message").on('mouseover',function() {
					           this.querySelector(".message-dots").style.display='block';
					       });
					       $(".message").on('mouseleave',function() {
					           this.querySelector(".message-dots").style.display='none';
					           this.querySelector(".message-options").style.display='none';
					       });
					       $(".message-dots").on('click',function() {
					           this.previousSibling.previousSibling.style.display='flex';
					       });
					       $(".engr-message").each(function() {
					        this.querySelector(".message-dots").style.left=this.offsetWidth+'px';    
					        this.querySelector(".message-delete").style.left=this.offsetWidth+20+'px';    
					        this.querySelector(".message-edit").style.left=this.offsetWidth+20+'px';    
					       });
					       $(".engr-message-file").each(function() {
					        this.querySelector(".message-dots").style.left='250px';    
					        this.querySelector(".message-delete").style.left='270px';    
					        this.querySelector(".message-edit").style.left='270px';    
					       });
					    }
						function checkNewMessage(clientId,engrId) {
						    clearLastInterval=setInterval(function() {
						        $.ajax({
								url:'{{route("checklastmessage")}}',
								method:'post',
								data:{lastId,clientId,engrId,orderId:chatOrderId},
								success:function(data){
								    if(lastId==data.id) {
								    } else {
								        
								        
								        
								        
						        $.ajax({
								url:'{{route("getlastmessages")}}',
								method:'post',
								data:{lastId,clientId,engrId,orderId:chatOrderId},
								success:function(data2){
								    var data=data2.messages;
							        if(data.length) {
								        var messages='';
								      data.map((item)=>{
								          lastId=item.id;
								          if(item.sender_id==engrId) {
								              if(item.file && item.message) {
								                  if(item.m_status==2 && item.f_status==2) {
								                      
								                  } else {
								                      messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>`;
								                      if(item.m_status!=2) {
								                          messages+=`<div class="clearfix">
                                    
                                    <div class="message other-message text-message engr-message">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <span id="chat-message1">${item.message??""}</span>
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    
                                    
                                    </div>`;
								                      }
								                      if(item.f_status!=2) {
								                          var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								                          messages+=`<div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white !Important;">
			                            <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white !important;display:${item.f_status==1?'block':'none'};">Edited</p>
								                          <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
								                          
								                          
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;    
								                         } else {
								                          
								                          messages+=`<div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white;">
			                            <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
								                          <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
								                          
								                          
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;   
								                         }
								                      }
								                      messages+=`</li>`;
								                      
								                  }
								               
								              } else if(item.file && !item.message) {
								                  if(item.f_status!=2) {
								                      var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								                               messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white !Important;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    </li>`; 
								                          } else {
								                               messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message mt-3 p-0 engr-message-file" style="background-color:white;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    
                                    
                                    </div>
                                    </li>`; 
								                          }
								                  }
								                 
								              } else {
								                  if(item.m_status!=2) {
								                      messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:;margin:30px 0px 30px 0px;position:relative;">
                                    <div class="message-data">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message text-message engr-message">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    <span id="chat-message1">${item.message??""}</span>
                                    
                                    
                                    </div>
                                    </li>`;
								                  }
								                  
								              }
								              
								          } else if(item.sender_id=={{Auth::id()}}){
								              if(item.file && item.message) {
								                  if(item.m_status==2 && item.f_status==2) {
								                      
								                  } else {
								                       messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>`;
                                    
    								                  if(item.m_status!=2) {
    								                      messages+=`<div class="clearfix">
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"><span id="chat-message1">${item.message??""}</span></div>
                                    </div>`;
    								                  }
    								                  if(item.f_status!=2) {
    								                      var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								            messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;       
			                            } else {
			                              messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;
			                              
			                            }
    								                      
    								                  }
    								                  messages+=`</li>`;
								                  }
								               
								             }else if(item.file && !item.message) {
								                 if(item.f_status!=2) {
				                        var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								         messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;             
			                            } else {
			                                 messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a>
                                    <span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;   
			                            }
								                 }
								             } else {
								                 if(item.m_status!=2) {
								                     messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"> <span id="chat-message1">${item.message??""}</span></div>
                                    </li>`;
								                 }
								                 
								             }
								              
								          }
								          
								          
								          
								          
								          
								          
								          
								          
								      });  
								    }
								    $(".chat-history").append(messages);
								    var objDiv = $(".chat-history");
                                	 var h = objDiv.get(0).scrollHeight;
                                	 objDiv.animate({scrollTop: h});
                                	 showDeleteOption();
								}
								});
								        
								        
								        
								        
								        
								        
								    }
								}
								});
						    },1000);
						}
						function showList() {
					        $("#plist")[0].classList.toggle("display-show");
						}
						$(function() {
						    $("#chat-form").submit((e)=>{
						        e.preventDefault();
						        var myformData=new FormData();
						        myformData.append('message', $("#chat-input").val());
						        myformData.append('engr_id', $("#engr_id").val());
						        myformData.append( 'file', $( '#chat-file' )[0].files[0] );
						        myformData.append( 'order_id', chatOrderId );
						        if(!myformData.get('message') && !myformData.get('file').name) {
						        } else {
						            $.ajax({
								url:'{{route("clientmessage")}}',
								method:'post',
								data:myformData,
								processData: false,
                                contentType: false,
								success:function(data){
								    lastId=data.id;
								    var item=data;
								    $("#chat-input").val('');
								    $("#chat-file").val('');
								    var messages='';
								    if(item.sender_id=={{Auth::id()}}){
								              if(item.file && item.message) {
								                  if(item.m_status==2 && item.f_status==2) {
								                      
								                  } else {
								                       messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>`;
                                    
    								                  if(item.m_status!=2) {
    								                      messages+=`<div class="clearfix">
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"><span id="chat-message1">${item.message??""}</span></div>
                                    </div>`;
    								                  }
    								                  if(item.f_status!=2) {
    								                      var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								            messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;       
			                            } else {
			                              messages+=`<div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    
                                        <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    
                                    
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    
                                    
                                    </div>`;
			                              
			                            }
    								                      
    								                  }
    								                  messages+=`</li>`;
								                  }
								               
								             }else if(item.file && !item.message) {
								                 if(item.f_status!=2) {
				                        var imageSplit=item.file.split(".");
								                          var imageExt=imageSplit[imageSplit.length-1];
								                          if(imageExt=='jpg' || imageExt=='jpeg' || imageExt=='png' || imageExt=='gif' || imageExt=='JPG' || imageExt=='JPEG' || imageExt=='PNG' || imageExt=='GIF') {
								         messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white !Important;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <img style="cursor:pointer;" id="chat-img1" onClick="showBigImage('{{asset("chatimages/")}}/${item.file}')" src='{{asset("chatimages/")}}/${item.file}' width="250px" /><br><span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;             
			                            } else {
			                                 messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message file-message float-right mt-3 p-0" style="background-color:white;">
                                    <p class='edit-option' style="color:black;font-size:10px;padding:0;margin:0;font-style:italic !Important;background-color:white;display:${item.f_status==1?'block':'none'};">Edited</p>
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;">
                                    
                                    
                                    
                                    
                                    <a href="{{asset("chatimages/")}}/${item.file}" download="${item.file}" style="display:block;width:100%;height:100%;"><img id="chat-img1" style="cursor:pointer;" src='{{asset('chatimages/file_image.png')}}' width="100%" /></a>
                                    <span id="chat-img-name1" style="color:black;display:inline-block;margin-top:5px;font-size:10px;font-style:italic;">${item.file}</span>
                                    </div>
                                    </li>`;   
			                            }
								                 }
								             } else {
								                 if(item.m_status!=2) {
								                     messages+=`<li class="clearfix" style="list-style-type:none;width:75%;margin-left:auto;margin:30px 0px 30px auto;position:relative;">
                                    <div class="message-data text-right">
                                    <span class="message-data-time">${item.date}</span>
                                    </div>
                                    <div class="message other-message text-message float-right">
                                    <p class='edit-option' style="color:white;font-size:10px;padding:0;margin:0;font-style:italic !Important;display:${item.m_status==1?'block':'none'};">Edited</p>
                                    
                                    <div class="message-options" style="flex-direction:column;display:none;"><button class="message-delete" onclick="deleteMessage(event,${item.id})" style="all:unset;position:absolute;top:0px;left:-70px;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Delete</button><button class="message-edit" onclick="editMessage(event,${item.id})" style="all:unset;position:absolute;top:30px;left:-70px;;padding:3px 6px;font-size:10px;border-radius:3px;cursor:pointer;background-color:#15558d;display:;width:40px;text-align:center;">Edit</button></div>
                                    
                                    
                                    <img class="message-dots" src="{{asset("chatimages/dots.png")}}" width="25px" style="position:absolute;top:0;left:-25px;cursor:pointer;display:none;"> <span id="chat-message1">${item.message??""}</span></div>
                                    </li>`;
								                 }
								                 
								             }
								              
								          }
								    $(".chat-history").append(messages);
                                    var objDiv = $(".chat-history");
                                	var h = objDiv.get(0).scrollHeight;
                                	objDiv.animate({scrollTop: h});
                                	var engr_id=$("#engr_id").val();
                                	clearInterval(clearLastInterval);
                                	checkNewMessage({{Auth::id()}},engr_id);
                                	showDeleteOption();
								}
								});   
						        }
						    });
						});
				</script>
			  @endpush