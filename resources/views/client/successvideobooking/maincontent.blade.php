<style>
    @media only screen and (min-width: 992px) {
    .footer_pc{
            position: fixed;
            bottom: 0%;
            width: 100%;
    }
    .footer_lp{
            position: static;
            bottom: 0%;
            width: 100%;
    }
    .topsection{
    margin-top:0px;
        box-sizing:border-box;
        padding-top:80px;
        padding-bottom:20px;
    }
		<style>
	#footer {
    transform: translateY(25px);
}
	
</style>
}
</style>
<div class="breadcrumb-bar topsection">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-12 col-12">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index-2.html">HOME</a></li>
                        <li class="breadcrumb-item active" aria-current="page">BOOKING</li>
                    </ol>
                </nav>
                <h2 class="breadcrumb-title">BOOKING</h2>
            </div>
        </div>
    </div>
</div>
<div class="content success-page-cont" style="min-height: 180px;">
    <div class="container-fluid">
    
        <div class="row justify-content-center">
            <div class="col-lg-6">
           
                <!-- Success Card -->
                <div class="card success-card">
                    <div class="card-body">
                        <div class="success-cont">
                            <i class="fas fa-check"></i>
                            
                            <h3>Your Video Appointment Request Sent To The Engineer!</h3>
                        </div>
                    </div>
                </div>
                <!-- /Success Card -->
                
            </div>
        </div>
        
    </div>
</div>
@push('childscript')
    <script>
         if(window.innerHeight > 715){
                var footer_class =  document.getElementById('footer').classList;
                footer_class.remove('footer_lp');
                footer_class.add('footer_pc');
            }else{
                var footer_class =  document.getElementById('footer').classList;
                footer_class.remove('footer_pc');
                footer_class.add('footer_lp');
            }    
    </script>
@endpush