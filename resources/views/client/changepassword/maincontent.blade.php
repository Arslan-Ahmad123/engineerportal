<style>
		#footer {
   transform: translateY(187px) !important;
}
	#clientchangepasslogout{
		margin-left:12px !important;
		font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,
"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji" !important;

	}
	.clientlabel{
	font-family: 'Inter',-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,
"Noto Sans",sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol","Noto Color Emoji" !important;
		font-weight: 600 !important;
	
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
									<li class="breadcrumb-item active" aria-current="page">CHANGE PASSWORD</li>
								</ol>
							</nav>
							<h2 class="breadcrumb-title">CHANGE PASSWORD</h2>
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
											<img src="{{ $img}}" alt="User Image">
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
											<li >
												<a href="{{ route('clientprofile') }}">
													<i class="fas fa-columns"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li >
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
											<li class="active">
												<a href="{{ route('clientchangepassword') }}">
													<i class="fas fa-lock"></i>
													<span>Change Password</span>
												</a>
											</li>
											<li class="active">
												<a href="{{ route('userbankdetail') }}">
													<i class="fas fa-credit-card"></i>
													<span>Bank Detail</span>
												</a>
											</li>
											<li>
												<form action="{{ route('logout') }}" method="post">
													@csrf
													<button style="font-size: 15px !important;color: black !important;" class="btn border-none text-secondary ml-2">
														<i class="fas fa-sign-out-alt"></i>
													    <span id="clientchangepasslogout">Logout</span>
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
											<img src="{{ asset('engrphoto/'.$client->pic) }}" alt="User Image">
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
											<li >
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
											<li class="active">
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
								<div class="card-body">
									<div class="row">
										<div class="col-md-12 col-lg-6">
										    @if (Session::has('update'))
                            <div class="alert alert-info">{{ Session::has('update') }}</div>
                        @endif
										    @if (Session::has('errorpassword'))
                           {{ Session::has('errorpassword') }}
                        @endif
										    @if (Session::has('success'))
                           {{ Session::has('success') }}
                        @endif

                        @if (count($errors) > 0)
                            <ul>
                                @foreach ($errors->all() as $error)
								
                                    <li>{{ $error}}</li>
                                @endforeach
                            </ul>

                        @endif
						@if(isset($password_msg))
							<p id="message" class="pl-2 fw-bold">{{$password_msg}}</p>
						@endif
											<!-- Change Password Form -->
											<form method="post" action="{{route('clientchangepasswordupdate')}}">
												@csrf
												<div class="form-group">
													<label class="clientlabel">Old Password</label>
													<input type="password" name="old" class="form-control">
												</div>
												<div class="form-group">
													<label class="clientlabel">New Password</label>
													<input type="password" name="new" class="form-control">
												</div>
												<div class="form-group">
													<label class="clientlabel">Confirm Password</label>
													<input type="password" name="confirm" class="form-control">
												</div>
												<div class="submit-section">
													<button type="submit" class="btn btn-primary submit-btn">Save Changes</button>
												</div>
											</form>
											<!-- /Change Password Form -->
											
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				@if(Auth::user()->card_number=='')
                <div id="bank-detail-message" style="position:fixed;top:150px;right:0px;width:200px;background-color:rgb(21,85,141);color:white;box-sizing:border-box;padding:10px;text-align:center;border-radius:5px 0px 0px 5px;">
                    <h4 style="color:white;font-size:16px;">Please add bank detail</h4>
                </div>
                @endif

			</div>		
			<!-- /Page Content -->

			@push('childscript')
			<script>
				$("#filter_eng").click(function(){
			   $("#profilenavlater").slideToggle('slow');
			});
			setTimeout(() => {
				$("#message").hide();
			}, 5000);
			</script>
			@endpush