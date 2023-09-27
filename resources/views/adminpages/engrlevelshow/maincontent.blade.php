	
	<!-- Page Wrapper -->
    <div class="page-wrapper">
			
        <div class="content container-fluid">
            
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">Welcome Admin!</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">View Engineer Level</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-md-12 d-flex">
                
                    <!-- Recent Orders -->
                    <div class="card card-table flex-fill">
                        <div class="card-header">
                            <h4 class="card-title">Level List</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-center mb-0 mt-1" id="registerengineer">
                                    <thead>
                                        <tr>
                                            <th>Sr</th>
                                            <th>Name</th>
                                            <th>Per Hour rate</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                        $levels=\App\Models\EngrLevel::all();
                                        @endphp
                                        @if( count($levels) > 0)
                                        {{$count=1}}
                                      @foreach ($levels as $level)
                                        <tr>
                                            <td>
                                                <h6 class="table-avatar">
                                                    {{ $count++ }}
                                                </h6>
                                            </td>
                                            <td>
                                                <h6 class="table-avatar">
                                                    {{ $level->level }}
                                                </h6>
                                            </td>
                                            <td>
                                                <h6 class="table-avatar">
                                                    {{ $level->rate }}
                                                </h6>
                                            </td>
                            
                                            <td>
                                                <button class="btn btn-primary p-1" onclick="editlevel({{ $level->id }})">Edit</button>
                                                <button class="btn btn-danger p-1 ml-2" onclick="dellevel({{ $level->id }})">Delete</button>
                                                
                                            </td>
                                        </tr>
                                      @endforeach
                                      @else
                                      @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- ============modal for update the category==================== --}}
                    <div id="engicate_modal" class="modal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Engineer Level</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="edit_categoryform" enctype="multipart/form-data">
                                 
                                <div class="form-group">
                                    <label for="category_name">Level Name</label>
                                    <input type="text" class="form-control" id="edit_level" name="edit_level" aria-describedby="emailHelp" placeholder="Enter Level">
                                    <input type="hidden" class="form-control" id="level_id" name="level_id"  placeholder="Enter Category name">
                                    
                                </div>
                                <div class="form-group">
                                    <label for="category_name">Per Hour rate</label>
                                    <input type="text" class="form-control" id="new_rate" name="new_rate" aria-describedby="emailHelp" placeholder="Enter Rate">
                                    
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" onclick="update_level()" class="btn btn-primary">Update</button>
                        </div>
                        </div>
                    </div>
                    </div>

                    {{-- ============modal for update the category==================== --}}
                    <!-- /Recent Orders -->
                    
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

    function editlevel(id){
        // window.your_route = "{{ route('fetch_categorydata',['id'=>"id"]) }}";
    var url = "{{ route('fetch_leveldata', ":id") }}";
        url = url.replace(':id', id);	
    // $.ajaxSetup({
    //     headers:{
    //         'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
    //     }
    // });
        
        $.ajax({
            url:url,
            method:'get',
            contentType: false,
            processData: false,
            
            success:function(data){
                var datas =JSON.parse(data);
                console.log(datas);
                $('#level_id').val(datas.id);
                $('#edit_level').val(datas.level);
                $('#new_rate').val(datas.rate);
            }
        });
        $('#engicate_modal').modal('show');
    }
    function dellevel(id){
        $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
        }
    });
        $.ajax({
        url:'deletedata_level/'+id,
        type:'delete',
        success:function(data){
            if(data.message != ''){
                 location.reload();
            }else{
                alert("Some thing wrong!!");
            }
            
        }
    });
    }
// 	function changeimg() {
//    var tgt = event.target || window.event.srcElement,
//     files = tgt.files;
// 	console.log(files);
    
// 	// // FileReader support
// 	if (FileReader && files && files.length) {
// 	    var fr = new FileReader();
// 	    fr.onload = function () {
// 			// console.log(fr.result);
// 	        document.getElementById(imgview).src = fr.result;
// 	    }
    
// 	    fr.readAsDataURL(files[0]);
// 	}
$('#pic').change( function(event) {
    // console.log(event.target.files[0]);
    var url= $('#pic').val();
    var ext = url.substring(url.lastIndexOf('.') + 1).toLowerCase();
    if(ext == "gif" || ext == "png" || ext == "jpeg" || ext == "jpg"){
        $("#imgview").fadeIn("fast").attr('src',URL.createObjectURL(event.target.files[0]));
    }else{
        var url= $('#pic').val("");
    }
});
    
function update_level(){
    // var ajaxURL = '{{ route("updatedata_category") }}';
    //  var base_url = '{{ URL::to("/") }}';
    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
        }
    });
    var formdata = new FormData($('#edit_categoryform')[0]);
    $.ajax({
        url:'updatedata_level',
        type:'post',
        data:formdata,
        processData: false,
        contentType: false,
        success:function(data){
            console.log(data);
            $('#engicate_modal').modal('hide');
            location.reload();
            
        }
    });
}
    // // Not supported
    // else {
    //     // fallback -- perhaps submit the input to an iframe and temporarily store
    //     // them on the server until the user's session ends.
    // }
    // }
    </script>
    <style>
    #registerengineer_wrapper{
        margin-top:10px;
    }
    </style>
    @endpush