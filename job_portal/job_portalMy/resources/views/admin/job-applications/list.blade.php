@extends('front.layout.app')

@section('main')

<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="p-3 mb-4 rounded-3">
                    <ol class="mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.welcome') }}">Home</a></li>
                        <li class="breadcrumb-item active">Jobs</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                @include('admin.sidebar')
            </div>
            <div class="col-lg-9">
                @include('front.message')
                <div class="mb-4 border-0 shadow card">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 class="mb-1 fs-4">Job Applications</h3>
                            </div>
                            <div style="margin-top: -10px;">
                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Job Title</th>
                                        <th scope="col">User</th>
                                        <th scope="col">Employer</th>
                                        <th scope="col">Applied Date</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if ($applications->isNotEmpty())
                                        @foreach ($applications as $application)
                                        <tr>
                                            <td>
                                                <p>{{ $application->job->title }}</p>
                                                {{-- <p>Applicants:{{ $job->applications->count() }}</p> --}}
                                            </td>
                                            <td>
                                                {{ $application->user->name }}
                                            </td>
                                            <td>
                                                {{ $application->employer->name }}
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($application->applied_date)->format('d M,Y') }}</td>
                                            <td>
                                                <div class="action-dots">
                                                    <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </button>
                                                <!-- <a href="#" class="" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                </a> -->
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="#"onClick="deleteJobApplication({{ $application->id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a></li>
                                                </ul>
                                            </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>

                            </table>
                        </div>
                        <div>
                            {{ $applications->links() }}
                        </div>
                        <!-- <div class="mt-4 d-flex justify-content-center">
                            {{-- {{$jobs->links('pagination::bootstrap-5')}} --}}
                        </div> -->
                        <!-- <div class="mt-4 d-flex justify-content-between align-items-center" style="display:flex !important;justify-content: space-between !important;" id="">
                                {{-- {{$jobs->links('pagination::bootstrap-5')}} --}}
                        </div> -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('customJs')
<script>
   function deleteJobApplication(id){
    if (confirm("Are you sure you want to delete?")){
        $.ajax({
        url:'{{ route("admin.jobApplications.destroy") }}',
        type:'delete',
        data: { id: id},
        dataType:'json',
        success:function(response){
            // if (response.status==true) {   
                // setTimeout(function() {
                    // alert(response.message);
                    // console.log("This message appears after 2 seconds.");
                    location.reload();
                // }, 2000); 
            // }
        }
      });
    }
   }
</script>
@endsection
