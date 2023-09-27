	
	<!-- Page Wrapper -->
            <div class="page-wrapper">
			
                <div class="content container-fluid">
					
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">Welcome Admin!</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item active">View All Tasks</li>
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
									<h4 class="card-title">Tasks List</h4>
								</div>
								<div class="card-body">
									<!--<div class="table">-->
										<table class="table table-hover table-center mb-0 mt-1" id="registerengineer" style="table-layout:fixed;width:100%;">
											<thead>
												<tr>
													<th>Task Name</th>
													<th>Task Price</th>
													
													<th style="word-wrap:break-word;overflow:hidden;">Task Description</th>
													
													<!--<th>Status</th>-->
													<th>Action</th>
												</tr>
											</thead>
											<tbody>
											 @if(count($tasks) > 0)
                                                    @foreach ($tasks as $task)
                                                        <tr>
                                                            <td>
                                                                <h6 class="table-avatar">
                                                                    {{ ucfirst($task->taskname) }}
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="table-avatar">{{$task->taskprice}} </h6>
                                                            </td>
                                                            <td style="word-wrap:break-word;overflow:hidden;height:auto;">
                                                                <h6 class="table-avatar" style="word-wrap:break-word;">
                                                                    {{$task->taskdescription}}    
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                    <!--<form method="post">-->
                                                                    <!--    @csrf-->
                                                                    <!--<a class="btn btn-primary p-1 editTask" style="text-decoration:none; color:white"  data-id="{{$task->id}}" data-name="{{$task['taskname']}}" data-price="{{$task['taskprice']}}" data_description="{{$task['taskdescription']}}">Edit</a>-->
                                                                    <!--<button class="btn btn-danger p-1 ml-2" formaction="{{ route('deleteTask',['id'=>$task->id]) }}" onclick="confirm('Are you sure to Delete this record?)">Delete</button>-->
                                                                    <!--</form>-->
                                                                    		<button class="btn btn-primary p-1" id="edittask-button" onclick="editTask({{ $task->id }})">Edit</button>
														<button class="btn btn-danger p-1 ml-2" onclick="deltask({{ $task->id }})">Delete</button>
                                                            <!--<button class="btn btn-primary" id="btn">Button</button>-->
                                                            <!--</td>-->
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="4">No Record Found</td>
                                                    </tr>
                                                @endif

											</tbody>
										</table>
									<!--</div>-->
								</div>
							</div>
							</div>
							</div>
							</div>

							<!--{{-- ============modal for update the task==================== --}}-->
							<div class="modal fade" id="editTaskModal" tabindex="-1" role="dialog" aria-labelledby="editTaskModalLabel" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">Edit Task</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
									</button>
								</div>
									<form action="edit_task" enctype="multipart/form-data" method="POSt">
								<div class="modal-body">
									    @csrf
										 <div class="form-group">
											<label for="task_name">Task Name</label>
											<input type="text" class="form-control" id="task_name" name="task_name" aria-describedby="emailHelp" placeholder="Enter Task Name">
											<input type="hidden" class="form-control" id="task_id" name="task_id" aria-describedby="emailHelp">
											
										</div>
										<div class="form-group">
											<label for="task_price">Task Price</label>
											<input type="text" class="form-control" id="task_price" name="task_price" aria-describedby="emailHelp" placeholder="Enter Task Price">
											
										</div>
										<div class="form-group">
											<label for="task_description">Task Description</label>
											<textarea class="form-control" style="resize:none" id="task_description" name="task_description" aria-describedby="emailHelp" placeholder="Enter Task Description">
											</textarea>
										</div>
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
									<button type="submit" class="btn btn-primary">Update</button>
								</div>
									</form>
								</div>
							</div>
							</div>

							<!--{{-- ============modal for update the task==================== --}}-->
							<!-- /Recent Orders -->
							
						</div>
						
					</div>
					
					
				</div>			
			</div>
			
		
			<!-- /Page Wrapper -->

			<style>
			#registerengineer_wrapper{
				margin-top:10px;
			}
		    </style>
        @push('custom-scripts')
    <script>
    $(document).ready(function(){
  $("#btn").click(function(){
    alert('Clicked');
  });
});
        function editTask(id){
            $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
            }
            });
            var url = "{{ route('fetch_taskdata', ":id") }}";
                url = url.replace(':id', id);
        	$.ajax({
					url:url,
					method:'post',
					contentType: false,
                    processData: false,
					
					success:function(data){
						$('#task_id').val(data.id);
						$('#task_name').val(data.taskname);
						$('#task_price').val(data.taskprice);
						$('#task_description').val(data.taskdescription);
						
					}
				});
				$('#editTaskModal').modal('show');
			}
        function deltask(id){
            $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$("meta[name='csrf-token']").attr('content')
            }
            });
        	$.ajax({
					url:'deltask/'+id,
					method:'get',
					contentType: false,
                    processData: false,
					
					success:function(data){
					   // console.log(data);
						location.reload();
						
					}
				});
			}
    </script>

    <!--**********************************
                                                Content body end
                                            ***********************************-->
                                            
@endpush