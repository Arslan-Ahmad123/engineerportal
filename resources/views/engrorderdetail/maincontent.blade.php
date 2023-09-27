
<!-- Breadcrumb -->
<style>
.modal-backdrop {
  z-index: -1;
}
    #exampleModalLong .modal-content {
        background-color:red;
        z-index:100 !important;
    }
</style>
			<div class="breadcrumb-bar topsection">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="{{ route('home') }}">HOME</a></li>
									<li class="breadcrumb-item active" aria-current="page">Order Detail</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">Order Detail</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">

					<div class="row">
						<div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar" translate="no">
						
							<!-- Profile Sidebar -->
							<div class="p-2 mb-3" id="filter_eng" style="cursor:pointer">Sidebar Nav<i  class="fa fa-angle-down filtericon_cpro" aria-hidden="true"></i></div>
							<div class="profile-sidebar" id="profilenav">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
											@php
												if(Auth::user()->signupoption == 1){
												$engrimg = Auth::user()->pic; 
											}else{
												$engrimg = asset('engrphoto/'.Auth::user()->pic);
											}
											@endphp
											<img src="{{ $engrimg }}" alt="User Image">
										</a>
										<div class="profile-det-info">
											<h3>{{ Auth::user()->fname }}</h3>
											
											<div class="patient-details">
												<h5 class="mb-0">{{ getcategoryname(Auth::user()->engrcategoryid) }}</h5>
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li >
												<a href="{{ route('newengineerpanel') }}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li class="active">
												<a href="{{ route('engappointment') }}">
													<i class="fas fa-calendar-check"></i>
													<span>Appointments</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engclient') }}">
													<i class="fas fa-user-injured"></i>
													<span>My Clients</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engrchat1') }}">
													<i class="fas fa-comment"></i>
													<span>Chat</span>
												</a>
											</li>
											{{-- <li>
												<a href="{{ route('engschedule') }}">
													<i class="fas fa-hourglass-start"></i>
													<span>Schedule Timings</span>
												</a>
											</li> --}}
											<li>
												<a href="{{ route('enginvoice') }}">
													<i class="fas fa-file-invoice"></i>
													<span>Invoices</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engreviews') }}">
													<i class="fas fa-star"></i>
													<span>Reviews</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engrpackages') }}">
													<i class="fas fa-star"></i>
													<span>Packages</span>
												</a>
											</li>
											{{-- <li>
												<a href="{{ route('engrchat') }}">
													<i class="fas fa-comments"></i>
													<span>Message</span>
													{{-- <small class="unread-msg">23</small> --
												</a>
											</li> --}}
											<li>
												<a href="{{ route('engprofilesetting') }}">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											
											<li>
												<a href="{{ route('engrbankdetail') }}">
													<i class="fas fa-credit-card"></i>
													<span>Bank Detail</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engr_changepassword') }}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<form action="{{ route('engineerlogout') }}" method="post">
													@csrf
													<button type="submit" class="btn" style="border:none;color:black;font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji" !important;" ><i class="fas fa-sign-out-alt ml-2"></i><span class="ml-3">Logout</span></button>
												
											</form>
											</li>
										</ul>
									</nav>
								</div>
							</div>

							<div class="profile-sidebar" id="profilenavlater">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
											<img src="{{ $engrimg }}" alt="User Image">
										</a>
										<div class="profile-det-info">
											<h3>{{ Auth::user()->fname }}</h3>
											
											<div class="patient-details">
												<h5 class="mb-0">{{ getcategoryname(Auth::user()->engrcategoryid) }}</h5>
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li>
												<a href="{{ route('newengineerpanel') }}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li class="active">
												<a href="{{ route('engappointment') }}">
													<i class="fas fa-calendar-check"></i>
													<span>Appointments</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engclient') }}">
													<i class="fas fa-user-injured"></i>
													<span>My Clients</span>
												</a>
											</li>
											{{-- <li>
												<a href="{{ route('engschedule') }}">
													<i class="fas fa-hourglass-start"></i>
													<span>Schedule Timings</span>
												</a>
											</li> --}}
											<li>
												<a href="{{ route('enginvoice') }}">
													<i class="fas fa-file-invoice"></i>
													<span>Invoices</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engreviews') }}">
													<i class="fas fa-star"></i>
													<span>Reviews</span>
												</a>
											</li>
											<li>
												<a href="{{ route('engrpackages') }}">
													<i class="fas fa-star"></i>
													<span>Packages</span>
												</a>
											</li>
											{{-- <li>
												<a href="{{ route('engrchat') }}">
													<i class="fas fa-comments"></i>
													<span>Message</span>
													{{-- <small class="unread-msg">23</small> --
												</a>
											</li> --}}
											<li>
												<a href="{{ route('engprofilesetting') }}">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											
											<li>
												<a href="{{ route('engr_changepassword') }}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<form action="{{ route('engineerlogout') }}" method="post">
													@csrf
													<button type="submit" class="btn" style="border:none;color:grey" onMouseOver="this.style.color='rgb(32, 205, 218)'"
													onMouseOut="this.style.color='grey'"><i class="fas fa-sign-out-alt ml-2"></i><span class="ml-2">Logout</span></button>
												
											</form>
											</li>
										</ul>
									</nav>
								</div>
							</div>
							<!-- /Profile Sidebar -->
							
						</div>
						
						<div class="col-md-12 col-lg-8 col-xl-9">
							<table class="table table-hover table-center">
							    <thead>
							        <tr>
							            <th>Client Name</th>
							            <th>Date</th>
							            <th>Time</th>
							            <th>Location</th>
							            <th>Order Status</th>
							            <th>Action</th>
							        </tr>
							    </thead>
							    <tbody style="font-size:16px;">
							        <tr>
							            @php
																		$engrinfo = getuser($order->client_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		} else {
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
										@endphp
							            <td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">

																				<img class="avatar-img rounded-circle" src="{{ $engrimg }}" alt="User Image">
																			</a>


																			<a> {{ getuser($order->client_id)->fname }} {{ getuser($order->client_id)->lname }} </a>
																		</h2>
																	</td>
							            <td>{{$order->date}}</td>
							            <td>{{$order->time}}</td>
							            <td>{{$order->location}}</td>
							            <td>
							                <span class="badge badge-pill bg-success">@if($order->status==1)
									        @if($order->client_confirm==2 && $order->engr_confirm==2)
									        Confirmed
									        @else
									        Pending
									        @endif
									    
									    @elseif($order->status==2)
									    Progress
									    @elseif($order->status==3)
									    Completed
									    @endif
							                </span>
							            </td>
							            <td>
							                @if($order->client_confirm=='2' && $order->engr_confirm=='2' && $order->status=='1')
							                <span class="badge badge-pill bg-success" style="">
    							                        Start
    							                </span>
							                @endif
							                @if($order->client_confirm=='2' && $order->engr_confirm=='2' && $order->status!='0' && $order->status!='3')
							                <a href="{{route("engrchat1")}}">
							                <span class="badge badge-pill bg-success" style="">
    							                        Chat
    							                </span>
    							                </a><br />
							                @endif
							                @if($order->client_confirm=='0' && $order->engr_confirm=='0')
							                <span class="badge badge-pill bg-danger text-white" style="margin-bottom:15px;padding:10px 14px;">
    							                        Rejected
    							                </span>
							                @endif
							                @if($order->engr_confirm==1)
							                    <span onclick="confirmEngr({{Auth::id()}},{{$order->id}})" class="badge badge-pill bg-success" style="cursor:pointer;margin-bottom:5px;">
    							                        Accept
    							                </span>
    							                <span onclick="rejectEngr({{Auth::id()}},{{$order->id}})" class="badge badge-pill bg-success" style="cursor:pointer;margin-bottom:5px;">
    							                        Reject
    							                </span><br>
    							                <span onclick="openModal('mymodal-container')" class="badge badge-pill bg-{{($order->status == 2)?'light':'success'  }}" style="cursor:pointer;">
    							                        Your Offer
    							                </span>
							                @endif
    							                <span onclick="openModal('mymodal-container1')" class="badge badge-pill bg-{{($order->status == 2)?'light':'success'  }}" style="cursor:pointer;margin-top:5px;">
    							                        View Logs
    							                </span>
        							                
					                        </td>
							        </tr>
							    </tbody>
							</table>
							
						</div>
						
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
			

            <!-- new modal-->
            <div id="mymodal-container" style="background-color:rgba(0,0,0,.7) !important;width:100vw;height:100vh;;position:fixed;top:0%;left:0%;z-index:999;display:none;">

            <div class="mymodal" id="mymodal" style="width:40%;margin:auto;background-color:white;margin-top:100px;padding:20px;">
              <div class="mymodal-dialog" role="document">
                <div class="mymodal-content">
                  <div class="mymodal-header">
                    <h4 class="mymodal-title" style="font-weight:bold;" id="exampleModalLongTitle">Your Offer</h4>
                    <div style="display:flex;justify-content:right;">
                        <button type="button" style="all:unset;cursor:pointer;;font-size:30px;font-weight:bold;">
                          <span aria-hidden="true" onclick="closeModal('mymodal-container')">&times;</span>
                        </button>
                    </div>
                  </div>
                  <div class="modal-body p-0">
                    <form action="{{route("engr_offer")}}" method="post">
                        @csrf
                            <div class="form-group">
                                <label for="selectdateorder">Task</label>
                                    @php
                                    $tasks=\App\Models\task::all();
                                    @endphp
                                <select class="form-control" name="order_task" id="order_task" required="true">
                                    <option value="">Select Task</option>
                                    @if(count($tasks)>0)
                                        @foreach($tasks as $task)
                                            <option value="{{$task->id}}" {{$task->id==$order->task_id?'selected':''}}>{{$task->taskname}}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="selectdateorder">Select Date</label>
                                <input class="form-control" type="date" name="order_date" id="order_date"
                                  value="{{$order->date}}" required="true">
                                
                                <input class="form-control" type="text" value="{{$order->id}}" name="order_id" hidden>
        
                            </div>
                            <div class="form-group">
                                <label for="selectdateorder">Select Time</label>
                                <input class="form-control" type="time" name="order_time" id="selectdateorder" value="{{$order->time}}" required>
                            </div>
                            <div class="form-group">
                                <label for="order_location">Select Location</label>
                                <input class="form-control block w-full" type="text" onblur="getcordinataddress()" name="order_location" id="address" value="{{$order->location}}" placeholder="Search location" required>
                            </div>
                            <div style="display:flex;justify-content:flex-end;">
                            <button type="button" class="btn btn-primary mr-2" onclick="closeModal('mymodal-container')">Close</button>
                            <button type="submit" class="btn btn-primary">Send Offer</button>
                            </div>
                    </form>
                  </div>
                  <!--<div class="modal-footer">-->
                  <!--  <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>-->
                  <!--  <button type="button" class="btn btn-primary">Save changes</button>-->
                  <!--</div>-->
                </div>
              </div>
            </div>
            </div>
            <!--end new modal-->
            <!-- new modal-->
            <div id="mymodal-container1" style="background-color:rgba(0,0,0,.7) !important;width:100vw;height:100vh;;position:fixed;top:0%;left:0%;z-index:999;display:none;">

            <div class="mymodal" id="mymodal" style="width:50%;margin:auto;background-color:white;margin-top:100px;padding:20px;">
              <div class="mymodal-dialog" role="document">
                <div class="mymodal-content">
                  <div class="mymodal-header">
                    <h4 class="mymodal-title" style="font-weight:bold;" id="exampleModalLongTitle">Order Logs</h4>
                    <div style="display:flex;justify-content:right;">
                        <button type="button" style="all:unset;cursor:pointer;;font-size:30px;font-weight:bold;">
                          <span aria-hidden="true" onclick="closeModal('mymodal-container1')">&times;</span>
                        </button>
                    </div>
                  </div>
                  <div class="modal-body p-0">
                    <table class="table border my-5" style="font-size:16px;">
                        <tbody class="border">
                            <tr class="text-center">
                                <th class="border">Offer</th>
                                <th class="border">Task</th>
                                <th class="border">Date</th>
                                <th class="border">Time</th>
                                <th class="border">Location</th>
                            </tr>
                            @php
                            $logs=\App\Models\OrderLog::where('order_id','=',$order->id)->get();
                            @endphp
                            @if(count($logs)>0)
                            @foreach($logs as $log)
                            @php
                            $task=\App\Models\task::find($log->task_id);
                            
                            @endphp
                            <tr class="border text-center">
                                <th class="border">
                                    @if($log->offer=='client') 
                                    @php
                                    $client=\App\Models\User::find($order->client_id);
                                    @endphp
                                    {{$client->fname}} {{$client->lname}}
                                    @else 
                                    Your Offer
                                    @endif
                                </th>
                                <td class="border">{{$task->taskname}}</td>
                                <td class="border">{{$log->date}}</td>
                                <td class="border">{{$log->time}}</td>
                                <td class="border">{{$log->location}}</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                    <div style="display:flex;justify-content:flex-end;">
                    <button type="button" class="btn btn-primary mr-2" onclick="closeModal('mymodal-container1')">Close</button>
                    </div>
                  </div>
                  <!--<div class="modal-footer">-->
                  <!--  <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="closeModal()">Close</button>-->
                  <!--  <button type="button" class="btn btn-primary">Save changes</button>-->
                  <!--</div>-->
                </div>
              </div>
            </div>
            </div>
            <!--end new modal-->



			@push('childscript')
			<script>
			$(document).ready(function() {
			    
			});
            function closeModal(modalName) {
                $("#"+modalName).fadeOut();
            }
            function openModal(modalName) {
                $("#"+modalName).fadeIn();
            }
            function confirmEngr(engr_id,order_id) {
                $.ajaxSetup({
                  headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });
                $.ajax({
					url:"{{route("order_engr_confirm")}}",
					method:'POST',
					data:{engr_id:engr_id,order_id:order_id},
					success:function(data){
				location.reload();
					}
				});
            }
            function rejectEngr(engr_id,order_id) {
                $.ajaxSetup({
                  headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });
                $.ajax({
					url:"{{route("order_engr_reject")}}",
					method:'POST',
					data:{engr_id:engr_id,order_id:order_id},
					success:function(data){
				window.location.replace("{{route("engappointment")}}");
					}
				});
            }
				


			</script>
			@endpush