	
	<!-- Page Wrapper -->
    <div class="page-wrapper">
			
        <div class="content container-fluid">
            
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">Welcome Admin!</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">New Task Form</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                
                <div class="col-xl-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            @if(isset($message))
                            <p id="message">{{$message}}</p>
                            @endif
                            <h4 class="card-title">New Task Form</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('newTask') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label" style="font-weight:bold">Task Name</label>
                                    <div class="col-lg-9">
                                        <input type="text" class="form-control" name="taskname" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label" style="font-weight:bold">Task Price</label>
                                    <div class="col-lg-9">
                                        <input type="number" class="form-control" name="taskprice" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label" style="font-weight:bold">Task Description</label>
                                    <div class="col-lg-9">
                                    <textarea class="form-control" name="taskdescription" style="resize:none;" rows="4" cols="50" required></textarea>
                                        <!--<input type="textarea" class="form-control" name="taskPrice" required>-->
                                    </div>
                                </div>
                                
                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
            
                    
                </div>
            </div> 
            
        </div>			
    </div>

    <!-- /Page Wrapper -->
    @push('custom-scripts')
    <script>
    $(document).ready(function(){
        $('#registerengineer').DataTable();
    });
    setTimeout(() => {
        $("#message").hide();
    }, 5000);
    </script>
    <style>
    #registerengineer_wrapper{
        margin-top:10px;
    }

</style>
    @endpush