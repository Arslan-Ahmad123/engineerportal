
<!-- Breadcrumb -->
			<div class="breadcrumb-bar topsection">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="{{ route('home') }}">HOME</a></li>
									<li class="breadcrumb-item active" aria-current="page">APPOINTMENTS</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">APPOINTMENTS</h2>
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
											<!--<li>-->
											<!--	<a href="{{ route('engclient') }}">-->
											<!--		<i class="fas fa-user-injured"></i>-->
											<!--		<span>My Clients</span>-->
											<!--	</a>-->
											<!--</li>-->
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
											<!--<li>-->
											<!--	<a href="{{ route('enginvoice') }}">-->
											<!--		<i class="fas fa-file-invoice"></i>-->
											<!--		<span>Invoices</span>-->
											<!--	</a>-->
											<!--</li>-->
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
							
							
							
							
							
							<div class="card">
								<div class="card-body pt-0">
								
									<!-- Tab Menu -->
									<nav class="user-tabs mb-4">
										<ul class="nav nav-tabs nav-tabs-bottom nav-justified">
											<li class="nav-item">
												<a class="nav-link active" href="#pat_all" data-toggle="tab">All</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#pat_medical_records" data-toggle="tab"><span class="med-records">Pending</span></a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#pat_appointments" data-toggle="tab">Appointments</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" href="#pat_billing" data-toggle="tab">Completed</a>
											</li>
										</ul>
									</nav>
									<!-- /Tab Menu -->
									
									<!-- Tab Content -->
									<div class="tab-content pt-0">
										<!-- All Tab -->
										<div id="pat_all" class="tab-pane fade show active">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div>
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Client</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody  style="font-size:16px;">
															    @php
																$checkallpending1=0;
																@endphp
															@if(count($all)>0)
															@foreach($all as $order)
															
															@php
																$checkallpending1=1;
																@endphp
															@php
																		$engrinfo = getuser($order->client_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		} else {
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
															@endphp
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">

																				<img class="avatar-img rounded-circle" src="{{ $engrimg }}" alt="User Image">
																			</a>


																			<a> {{ getuser($order->client_id)->fname }} {{ getuser($order->client_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span></a>
																		</h2>
																	</td>
																	<td>{{$order->date}}</td>
																	<td>{{$order->time}}</td>
																	<td>{{$order->location}}</td>
																	<td><span class="badge badge-pill bg-success">
										@if($order->status==1)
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
										</span></td>
										<td class="">
																		<div class="table-action">
																			<form action="{{route("engrorderdetail")}}" method="post">
										@csrf		    						    <input type="hidden" name="order_id" id="order_id" value={{$order->id}}/>
										<button type="submit" style="all:unset;"><span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span></button>
																			</form>
																			<!--<a href=""  class="badge badge-pill" style="padding:10px 13px;display:inline-block;background-color:#15558d;color:white;">-->
																			<!--	<i class="far fa-eye"></i> View-->
																			<!--</a>-->
																			
																		</div>
																	</td>
																</tr>
																
																@endforeach
																@endif
																@if(count($all)==0)
																<tr>
																	<td colspan="6" style="text-align:center;color:black;font-weight: 600">No Appointment     Found!</td>
																</tr>
																@endif
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<div class="col-md-4 mx-auto">
                                            @if($all instanceof \Illuminate\Pagination\LengthAwarePaginator )
                                                {{$all->links('vendor.pagination.custom-pagination1')}}
                                            @endif
                                             </div>
										</div>
										<!-- /All Tab -->
										<!-- Appointment Tab -->
										<div id="pat_appointments" class="tab-pane fade show">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div class="">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Client</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody style="font-size:16px;">
															    @php
																$checkallpending1=0;
																@endphp
															@if(count($confirm)>0)
															@foreach($confirm as $order)
															
															@php
																$checkallpending1=1;
																@endphp
															@php
																		$engrinfo = getuser($order->client_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		} else {
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
															@endphp
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">

																				<img class="avatar-img rounded-circle" src="{{ $engrimg }}" alt="User Image">
																			</a>


																			<a> {{ getuser($order->client_id)->fname }} {{ getuser($order->client_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> </a>
																		</h2>
																	</td>
																	<td>{{$order->date}}</td>
																	<td>{{$order->time}}</td>
																	<td>{{$order->location}}</td>
																	<td><span class="badge badge-pill bg-success">
										@if($order->status==1)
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
																	</span></td>
										<td class="">
																		<div class="table-action">
																			<form action="{{route("engrorderdetail")}}" method="post">
										@csrf		    						    <input type="hidden" name="order_id" id="order_id" value={{$order->id}}/>
										<button type="submit" style="all:unset;"><span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span></button>
																			</form>
																			<!--<a href=""  class="badge badge-pill" style="padding:10px 13px;display:inline-block;background-color:#15558d;color:white;">-->
																			<!--	<i class="far fa-eye"></i> View-->
																			<!--</a>-->
																			
																		</div>
																	</td>
																</tr>
																
																@endforeach
																@endif
																@if(count($confirm)==0)
																<tr>
																	<td colspan="6" style="text-align:center;color:black;font-weight: 600">No Appointment     Found!</td>
																</tr>
																@endif
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<div class="col-md-4 mx-auto">
                                            @if($confirm instanceof \Illuminate\Pagination\LengthAwarePaginator )
                                                {{$confirm->links('vendor.pagination.custom-pagination1')}}
                                            @endif
                                             </div>
										</div>
										<!-- /Appointment Tab -->
										
										
											
										<!-- Pending -->
										<div id="pat_medical_records" class="tab-pane fade">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div class="">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Client</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody style="font-size:16px;">
																@php
																	$checkallpending = true;
																@endphp
																@foreach ($pending as $order)
																
																
																@php
																$checkallpending = false;
															    @endphp
																
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">
																				<img class="avatar-img rounded-circle" src="{{$engrimg }}" alt="User Image">
																			</a>

																			
																			<a> {{ getuser($order->client_id)->fname }} {{ getuser($order->client_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span></a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
																	<td>{{$order->location}}</td>
																	<td><span class="badge badge-pill bg-success">@if($order->status==1)
									        @if($order->client_confirm==2 && $order->engr_confirm==2)
									        Confirmed
									        @else
									        Pending
									        @endif
									    
									    @elseif($order->status==2)
									    Progress
									    @elseif($order->status==3)
									    Completed
									    @endif</span></td>
																	
																	<td class="">
																		<div class="table-action">
																			<form action="{{route("engrorderdetail")}}" method="post">
										@csrf		    						    <input type="hidden" name="order_id" id="order_id" value={{$order->id}}/>
										<button type="submit" style="all:unset;"><span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span></button>
																			</form>
																			<!--<a href=""  class="badge badge-pill" style="padding:10px 13px;display:inline-block;background-color:#15558d;color:white;">-->
																			<!--	<i class="far fa-eye"></i> View-->
																			<!--</a>-->
																			
																		</div>
																	</td>
																</tr>
																@endforeach
																@if ($checkallpending)
																<tr>
																	<td colspan="6" style="text-align:center;color:black;font-weight: 600">No Appointment Found!</td>
																</tr>
																@endif
																
																
																
																
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<div class="col-md-4 mx-auto">
                                            @if($pending instanceof \Illuminate\Pagination\LengthAwarePaginator )
                                                {{$pending->links('vendor.pagination.custom-pagination1')}}
                                            @endif
                                             </div>
										</div>
										<!-- Pending -->
										
										<!-- Completed -->
										<div id="pat_billing" class="tab-pane fade">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div class="">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Client</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody style="font-size:16px;">
																@php
																$checkallcom = true;
															    @endphp
																@foreach ($complete as $order)
																
																
																@php
																$checkallcom = false;
															    @endphp
																<tr>
																    @php
																		$engrinfo = getuser($order->client_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		}else{
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
																	@endphp
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">
																				<img class="avatar-img rounded-circle" src="{{ $engrimg }}" alt="User Image">
																			</a>


																			<a> {{ getuser($order->client_id)->fname }} {{ getuser($order->client_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> </a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
																	<td>{{ $order->location }}</td>
																	
																	<td><span class="badge badge-pill bg-success">Completed</span></td>
																	<td class="">
																		<div class="table-action">
																			<form action="{{route("engrorderdetail")}}" method="post">
										@csrf		    						    <input type="hidden" name="order_id" id="order_id" value={{$order->id}}/>
										<button type="submit" style="all:unset;"><span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span></button>
																			</form>
																			<!--<a href=""  class="badge badge-pill" style="padding:10px 13px;display:inline-block;background-color:#15558d;color:white;">-->
																			<!--	<i class="far fa-eye"></i> View-->
																			<!--</a>-->
																			
																		</div>
																	</td>
																</tr>
																
																
																@endforeach
																@if ($checkallcom)
																<tr>
																	<td colspan="6" style="text-align:center;color:black;font-weight: 600">No Appoinment Found!</td>
																</tr>
																@endif
																
																
																
																
															</tbody>
														</table>
													</div>
												</div>
											</div>
											<div class="col-md-4 mx-auto">
                                            @if($complete instanceof \Illuminate\Pagination\LengthAwarePaginator )
                                                {{$complete->links('vendor.pagination.custom-pagination1')}}
                                            @endif
                                             </div>
										</div>
										<!-- Completed -->
										
									</div>
									<!-- Tab Content -->
									
								</div>
							</div>
							
						</div>
						
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
			{{-- client modal for show info of order  --}}
			<div class="modal"  id="clientinfoorder">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" style="font-weight:bold;">Order Info</h5>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
					</div>
					<div class="modal-body">
					 <div class="row">
						<div class="col-6">
							<h6 >Client Name:<span id="client_name" style="font-weight: bold;"></span> </h6>
							<h6 > Address: <span id="client_add" style="font-weight: bold;"></span></h6>
						</div>
						<div class="col-6">	
							<h6>Engineer Name:<span id="engr_name" style="font-weight: bold;"></span> </h6>
							<h6>Engineer Category:<span id="engr_category" style="font-weight: bold;"></span></h6>
							<h6>Address: <span id="engr_add" style="font-weight: bold;"></span></h6>
						</div>
						<hr style="width: 100%;height: 2px;background-color: grey">
						<div class="col-3">
						</div>
						<div class="col-5">
							<h6>Date:</h6>
							<h6>Consulting Fee:</h6>
							<h6>Booking Fee:</h6>
							<hr style="width: 100%;height: 2px;background-color: grey">
							<h6 style="font-weight: bold;">Total Fee:</h6>
						</div>
						<div class="col-4">
							<h6 id="meeting_date">22-10-5</h6>
							<h6 id="consultingfee">10</h6>
							<h6 id="bookingfee">50</h6>
							<hr style="width: 100%;height: 2px;background-color: grey">
							<h6 id="totalfee" style="font-weight: bold;">60</h6>
						</div>
					 </div>
					</div>
					
				  </div>
				</div>
			</div>
			{{-- client modal for show info of order  --}}





			@push('childscript')
			<script>
				$(document).ready(function(){
					$.ajax({
						url:'{{ url("userstatusonline") }}',
						method:'get',
						success:function(data){
							console.log(data);
						}
					});
					$(document).on("click", "#mobile_btn", function () {
					$(".main-wrapper").toggleClass("slide-nav");
					$(".sidebar-overlay").toggleClass("opened");
					$("html").addClass("menu-opened");
					return false;
				});
				 $(document).on("click", ".sidebar-overlay", function () {
        $("html").removeClass("menu-opened");
        $(this).removeClass("opened");
        $("main-wrapper").removeClass("slide-nav");
    });
	$("#filter_eng").click(function(){
			   $("#profilenavlater").slideToggle('slow');
			});
    $(document).on("click", "#menu_close", function () {
        $("html").removeClass("menu-opened");
        $(".sidebar-overlay").removeClass("opened");
        $("main-wrapper").removeClass("slide-nav");
    });
				});

				window.onbeforeunload = function () {
				  
				  $.ajax({
						  url:'{{ url("userstatusoffline") }}',
						  method:'get',
						  success:function(data){
							  console.log(data);
						  }
					  });
			  };

			function showorderinfo(id){
				console.log(id);
				$.ajax({
					url:'/engineer/fetchorderinfo/'+id,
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
						console.log(d.toLocaleDateString());
						$('#clientinfoorder').appendTo("body").modal({
								backdrop: 'static',
								keyboard: true, 
								show: true
						}); 
					}
				});
			}
			function acceptAppointment(id) {
				$.ajax({
					url:'/engineer/acceptappointment/'+id,
					method:'get',
					success:function(data){
						// console.log(data);
						location.reload();
					}
				});
			}
			function cancelAppointment(id) {
				
				$.ajax({
					url:'/engineer/cancelappointment/'+id,
					method:'get',
					success:function(data){
						// console.log(data);
						location.reload();
					}
				});
			}


			</script>
			@endpush