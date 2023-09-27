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
									<li class="breadcrumb-item active" aria-current="page">CLIENT DASHBOARD</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">CLIENT DASHBOARD</h2>
						</div>
					</div>
				</div>
			</div>
			<!-- /Breadcrumb -->
			
			<!-- Page Content -->
			<div class="content">
				<div class="container-fluid">

					<div class="row">
						
						<!-- Profile Sidebar -->
						<div class="col-md-12 col-lg-4 col-xl-3 theiaStickySidebar">
							@php
								$client = Auth::user();
								if($client->signupoption == 1){
									$img = $client->pic;
								}else{
									$img = asset('engrphoto/'.$client->pic);
								}
							@endphp
							<div class="p-2 mb-3" id="filter_eng" style="cursor:pointer">Sidebar Nav<i  class="fa fa-angle-down filtericon_cpro" aria-hidden="true"></i></div>
							<div class="profile-sidebar" id="profilenav">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
											<img src="{{ $img }}" alt="User Image">
										</a>
										<div class="profile-det-info">
											<h3>{{ $client->fname }}</h3>
											<div class="patient-details">
												<h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> {{ $client->city.', '.$client->country }}</h5>
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class="active">
												<a href="{{ route('clientprofile') }}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li class="active">
												<a href="{{ route('clientchat') }}">
													<i class="fas fa-comment"></i>
													<span>Chat</span>
												</a>
											</li>
											
											
											{{-- <li>
												<a href="{{ route('clientchat') }}">
													<i class="fas fa-comments"></i>
													<span>Message</span>
													<small class="unread-msg">23</small>
												</a>
											</li> --}}
											<!--<li>-->
											<!--	<a href="{{ route('clientsearchengr') }}">-->
											<!--		<i class="fas fa-columns"></i>-->
											<!--		<span>Client Search</span>-->
											<!--	</a>-->
											<!--</li>-->
											<li>
												<a href="{{ route('clientprofilesetting') }}">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											<li>
												<a href="{{ route('clientchangepassword') }}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<a href="{{ route('userbankdetail') }}">
													<i class="fas fa-credit-card"></i>
													<span>Bank Details</span>
												</a>
											</li>
											<li>
												<form action="{{ route('logout') }}" method="post">
													@csrf
													<button style="font-size: 15px !important;color: black !important;" class="btn border-none text-secondary ml-2">
											<i class="fas fa-sign-out-alt"></i>
						<span id="clientlogout">Logout</span>
													</button>
												</form>
											</li>
										</ul>
									</nav>
								</div>

							</div>

							{{-- ============later nav bar profile======================== --}}
							<div class="profile-sidebar" id="profilenavlater">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="#" class="booking-doc-img">
											<img src="{{ $img }}" alt="User Image">
										</a>
										<div class="profile-det-info">
											<h3>{{ $client->fname }}</h3>
											<div class="patient-details">
												<h5 class="mb-0"><i class="fas fa-map-marker-alt"></i> {{ $client->city.', '.$client->country }}</h5>
											</div>
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class="active">
												<a href="{{ route('clientprofile') }}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											
											{{-- <li>
												<a href="{{ route('clientchat') }}">
													<i class="fas fa-comments"></i>
													<span>Message</span>
													<small class="unread-msg">23</small>
												</a>
											</li> --}}
											<li>
												<a href="{{ route('clientsearchengr') }}">
													<i class="fas fa-columns"></i>
													<span>Client Search</span>
												</a>
											</li>
											<li>
												<a href="{{ route('clientprofilesetting') }}">
													<i class="fas fa-user-cog"></i>
													<span>Profile Settings</span>
												</a>
											</li>
											<li>
												<a href="{{ route('clientchangepassword') }}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li>
												<form action="{{ route('logout') }}" method="post">
													@csrf
													<button class="btn border-none text-secondary ml-2">
														<i class="fas fa-sign-out-alt"></i>
													    <span>Logout</span>
													</button>
												</form>
											</li>
										</ul>
									</nav>
								</div>

							</div>
							{{-- ============later nav bar profile======================== --}}
						</div>
						<!-- / Profile Sidebar -->
						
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
													<div class="table-responsive">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Engineer</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody>
																@if(count($all) > 0)
																@php
																$checkallpending1=0;
																@endphp
																
																
																@foreach ($all as $order)
																
																@php
																$checkallpending1=1;
																@endphp
																
																<tr>
																	@php
																		$engrinfo = getuser($order->engr_id);
																		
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


																			<a> {{ getuser($order->engr_id)->fname }} {{ getuser($order->engr_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> <span> {{ getcategoryname(getuser($order->engr_id)->engrcategoryid)  }}</span></a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
																	<td>{{$order->location}}</td>
																	<td><span class="badge badge-pill bg-success" style="padding:5px 8px;">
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
																			
										<form  action="{{route("clientorderdetail")}}" method="post">
										    @csrf
										    <input type="hidden" name="order_id" id="order_id" value="{{$order->id}}"/>									<button type="submit" style="all:unset;">
									        <span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span>
																			</button>
									    </form>								
																		</div>
																	</td>
																</tr>
																@endforeach
																@endif
																@if (count($confirm)==0)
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
										<!-- /All Tab -->
										<!-- Appointment Tab -->
										<div id="pat_appointments" class="tab-pane fade show">
											<div class="card card-table mb-0">
												<div class="card-body">
													<div class="table-responsive">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																	<th>Engineer</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody>
																@if(count($confirm) > 0)
																@php
																$checkallpending1=0;
																@endphp
																
																
																@foreach ($confirm as $order)
																
																@php
																$checkallpending1=1;
																@endphp
																
																<tr>
																	@php
																		$engrinfo = getuser($order->engr_id);
																		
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


																			<a> {{ getuser($order->engr_id)->fname }} {{ getuser($order->engr_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> <span> {{ getcategoryname(getuser($order->engr_id)->engrcategoryid)  }}</span></a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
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
																			
										<form  action="{{route("clientorderdetail")}}" method="post">
										    @csrf
										    <input type="hidden" name="order_id" id="order_id" value="{{$order->id}}"/>									<button type="submit" style="all:unset;">
									        <span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span>
																			</button>
									    </form>								
																		</div>
																	</td>
																</tr>
																@endforeach
																@endif
																@if (count($confirm)==0)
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
													<div class="table-responsive">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																    
																	<th>Engineer</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody>
																@php
																	$checkallpending = true;
																@endphp
																@if(count($pending)>0)
																@foreach ($pending as $order)
																
																
																@php
																$checkallpending = false;
															    @endphp
																
																<tr>
																    @php
																		$engrinfo = getuser($order->engr_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		}else{
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
																	@endphp
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">
																				<img class="avatar-img rounded-circle" src="{{$engrimg }}" alt="User Image">
																			</a>

																			
																			<a> {{ getuser($order->engr_id)->fname }} {{ getuser($order->engr_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> <span> {{ getcategoryname(getuser($order->engr_id)->engrcategoryid)  }}</span></a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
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
																			
										<form  action="{{route("clientorderdetail")}}" method="post">
										    @csrf
										    <input type="hidden" name="order_id" id="order_id" value="{{$order->id}}"/>									<button type="submit" style="all:unset;">
									        <span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span>
																			</button>
									    </form>								
																		</div>
																	</td>
																</tr>
																
																@endforeach
																@endif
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
													<div class="table-responsive">
														<table class="table table-hover table-center mb-0">
															<thead>
																<tr>
																    
																	<th>Engineer</th>
																	<th>Date</th>
																	<th>Time</th>
																	<th>Location</th>
																	<th>Order Status</th>
																	<th>Action</th>
																</tr>
															</thead>
															<tbody>
																@php
																$checkallcom = true;
															    @endphp
																@foreach ($complete as $order)
																@php
																		$engrinfo = getuser($order->engr_id);
																		
																		if($engrinfo->signupoption == 1){
																			$engrimg = $engrinfo->pic;
																		}else{
																			$engrimg = asset('engrphoto/'.$engrinfo->pic);
																		}
																	@endphp
																
																
																
																@php
																$checkallcom = false;
															    @endphp
																<tr>
																	<td>
																		<h2 class="table-avatar">
																			<a class="avatar avatar-sm mr-2">
																				<img class="avatar-img rounded-circle" src="{{ $engrimg }}" alt="User Image">
																			</a>


																			<a> {{ getuser($order->engr_id)->fname }} {{ getuser($order->engr_id)->lname }} <span style="font-size:12px;">(Order# {{$order->id}})</span> <span> {{ getcategoryname(getuser($order->engr_id)->engrcategoryid)  }}</span></a>
																		</h2>
																	</td>
																	<td>{{ $order->date }}</td>
																	<td>{{ $order->time }}</td>
																	<td>{{ $order->location }}</td>
																	
																	<td><span class="badge badge-pill bg-{{($order->status == 1)?'light':'success'  }}">{{ ($order->status == 1)?'Un Completed':'Completed' }}</span></td>
										<td class="">
																		<div class="table-action">
																			
										<form  action="{{route("clientorderdetail")}}" method="post">
										    @csrf
										    <input type="hidden" name="order_id" id="order_id" value="{{$order->id}}"/>									<button type="submit" style="all:unset;">
									        <span class="badge badge-pill bg-success" style="cursor:pointer;">
									            <i class="far fa-eye"></i> View
											</span>
																			</button>
									    </form>								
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
					  <h5 class="modal-title" style="font-weight:bold;font-size:20px !important;">ORDER INFO</h5>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
					</div>
					<div class="modal-body">
					 <div class="row">
						<div class="col-6">
							<h5><b>Client Name:</b><span style="color:black !important;" id="client_name"></span> </h5>
							<h5><b>Address:</b><span style="color:black !important;" id="client_add"></span></h5>
						</div>
						<div class="col-6">	
							<h5><b>Engineer Name:</b><span style="color:black !important;" id="engr_name"></span> </h5>
							<h5><b>Engineer Category:</b><span style="color:black !important;" id="engr_category"></span></h5>
							<h5><b>Address:</b><span style="color:black !important;" id="engr_add"></span></h5>
						</div>
						<hr style="width: 100%;height: 2px;background-color: grey">
						<div class="col-3">
						</div>
						<div class="col-5">
							<h5 style="font-weight: bold;">Date:</h5>
							<h5 style="font-weight: bold;">Consulting Fee:</h5>
							<h5 style="font-weight: bold;">Booking Fee:</h5>
							<hr style="width: 100%;height: 2px;background-color: grey">
							<h5 style="font-weight: bold;">Total Fee:</h5>
						</div>
						<div class="col-4">
							<h6 style="font-weight: 500 !important;" id="meeting_date">22-10-5</h6>
							<h6 style="font-weight: 500 !important;" id="consultingfee">10</h6>
							<h6 style="font-weight: 500 !important;" id="bookingfee">50</h6>
							<hr style="width: 100%;height: 2px;background-color: grey">
							<h6 style="font-weight: 500 !important;" id="totalfee" style="font-weight: bold;">60</h6>
						</div>
					 </div>
					</div>
					
				  </div>
				</div>
			  </div>
			  {{-- client modal for show info of order  --}}
			{{-- client modal for show info of order  --}}
			<div class="modal"  id="completeinfoorder">
				<div class="modal-dialog" role="document">
				  <div class="modal-content">
					<div class="modal-header">
					  <h5 class="modal-title" style="font-weight:bold;">Order Status</h5>
					  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					  </button>
					</div>
					<div class="modal-body">
					 <div class="row">
						<div class="col-6">Rating</div>
						<div class="star-rating">
							<input id="star-5" type="radio" name="rating" value="5">
							<label for="star-5" title="5 stars">
								<i class="active fa fa-star"></i>
							</label>
							<input id="star-4" type="radio" name="rating" value="4">
							<label for="star-4" title="4 stars">
								<i class="active fa fa-star"></i>
							</label>
							<input id="star-3" type="radio" name="rating" value="3">
							<label for="star-3" title="3 stars">
								<i class="active fa fa-star"></i>
							</label>
							<input id="star-2" type="radio" name="rating" value="2">
							<label for="star-2" title="2 stars">
								<i class="active fa fa-star"></i>
							</label>
							<input id="star-1" type="radio" name="rating" value="1">
							<label for="star-1" title="1 star">
								<i class="active fa fa-star"></i>
							</label>
						</div>
					 </div>
					 <div class="row">
						<div class="col-12">
							<label>Your review</label>
							<textarea id="order_review" name="order_review" class="form-control"></textarea>

							{{-- <div class="d-flex justify-content-between mt-3"><small class="text-muted"><span id="chars">100</span> characters remaining</small></div> --}}
						</div>
					 </div>
					 <input type="hidden" id="engrid" name="engrid">
					 <input type="hidden" id="clientid" name="clientid">
					 <input type="hidden" id="orderid" name="orderid">
					 <button class="btn btn-success" data-dismiss="modal" onClick="completeorder()" >Comeplete</button>
					</div>
					
				  </div>
				</div>
			  </div>
		    @if(Auth::user()->card_number=='')
            <div id="bank-detail-message" style="position:fixed;top:150px;right:0px;width:200px;background-color:rgb(21,85,141);color:white;box-sizing:border-box;padding:10px;text-align:center;border-radius:5px 0px 0px 5px;">
                <h4 style="color:white;font-size:16px;">Please add bank detail</h4>
            </div>
            @endif
			  {{-- client modal for show info of order  --}}
			  

			  @push('childscript')
				<script>
					$("#filter_eng").click(function(){
                   $("#profilenavlater").slideToggle('slow');
                });
						function showorderinfo(id){
							$.ajax({
								url:'/user/fetchorderinfo/'+id,
								method:'get',
								success:function(data){
									console.log(data);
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
							// console.log(id);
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
									console.log(data);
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
									console.log(data);
								}
								});



							}

							
							$.ajax({
								url:'/user/completeorder/'+orderid,
								method:'get',
								success:function(data){
									console.log(data);
								}
								});
							location.reload();


						}
					
				</script>
			  @endpush