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
			<!-- Breadcrumb -->
			<div class="breadcrumb-bar topsection">
				<div class="container-fluid">
					<div class="row align-items-center">
						<div class="col-md-12 col-12">
							<nav aria-label="breadcrumb" class="page-breadcrumb">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="{{ route('home') }}">HOME</a></li>
									<li class="breadcrumb-item active" aria-current="page">INVOICES</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">INVOICES</h2>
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
											<li>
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
											<!--<li class="active">-->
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
													<button type="submit" class="btn" style="border:none;color:black;font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji" !important;"><i class="fas fa-sign-out-alt ml-2"></i><span class="ml-3">Logout</span></button>
												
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
											<li>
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
											<li class="active">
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
							<div class="card card-table">
								<div class="card-body">
								
									<!-- Invoice Table -->
									<div class="table-responsive">
									       <h3 style="font-weight:700;">Packages</h3>
										<table class="table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Sr No</th>
													<th>Package Name</th>
													<th>Package Type</th>
													<th>package Price</th>
													<th>package duration</th>
													<th>package specification</th>
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
											    @php
											    $data=\App\Models\packageInfo::all();
											    @endphp
												@if(count($data) > 0)
												@php
												$index = 1;
												@endphp
												@foreach ($data as $datas)
												@php
												$purchasedata=\App\Models\PurchasePackage::where('package_id','=',$datas->id)->where('engr_id','=',Auth::id())->first();
												@endphp
												@if(!isset($purchasedata))
												<tr>
													<td style="font-size:12px;">
													    {{$index++}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas['packagename']}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packagetype}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packageprice}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packageduration}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packagespecification}}
													</td>
													<td  style="font-size:12px;">
													    <button class="btn btn-primary" style="font-size:12px;" onclick="addPackage({{$datas->id}})">Purchase</button>
													</td>
												</tr>
												@endif
												@endforeach
												@else
												<tr>
													<td colspan="4" style="text-align: center">No Package Found!!</td>
												</tr>
												@endif
												
												
											</tbody>
										</table>
									</div>
									<!-- /Invoice Table -->
									
								</div>
							</div>
							<div class="card card-table">
								<div class="card-body">
								
									<!-- Invoice Table -->
									<div class="table-responsive mt-3">
									       <h3 style="font-weight:700;">Purchase Packages</h3>
										<table class="table table-hover table-center mb-0">
											<thead>
												<tr>
													<th>Sr No</th>
													<th>Package Name</th>
													<th>Package Type</th>
													<th>package Price</th>
													<th>package duration</th>
													<th>package specification</th>
													<th>Expire Date</th>
												</tr>
											</thead>
											<tbody>
											    @php
											    $data=\App\Models\packageInfo::all();
											    
											    @endphp
												@if(count($data) > 0)
												@php
												$index = 1;
												@endphp
												@foreach ($data as $datas)
												@php
												$purchasedata=\App\Models\PurchasePackage::where('package_id','=',$datas->id)->where('engr_id','=',Auth::id())->first();
												@endphp
												@if(isset($purchasedata))
												<tr>
													<td style="font-size:12px;">
													    {{$index++}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas['packagename']}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packagetype}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packageprice}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packageduration}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->packagespecification}}
													</td>
													<td  style="font-size:12px;">
													    {{$datas->created_at->addDays($datas->packageduration)}}
													</td>
												</tr>
												@endif
												@endforeach
												@else
												<tr>
													<td colspan="4" style="text-align: center">No Package Found!!</td>
												</tr>
												@endif
												
												
											</tbody>
										</table>
									</div>
									<!-- /Invoice Table -->
									
								</div>
							</div>
						</div>
					</div>

				</div>

			</div>		
			<!-- /Page Content -->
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

				});
				$("#filter_eng").click(function(){
			   $("#profilenavlater").slideToggle('slow');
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
				$("#filter_eng").click(function(){
			   $("#profilenavlater").slideToggle('slow');
			});
			function addPackage(id) {
			    $.ajax({
						url:'{{ route("purchasepackage") }}',
						method:'POST',
						data:{id:id},
						success:function(data){
							console.log(data);
						    location.reload();
						}
					});
			}
			</script>
			@endpush
   