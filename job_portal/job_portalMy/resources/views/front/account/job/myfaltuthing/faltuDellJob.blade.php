@extends('front.layout.app')

@section('main')
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Account Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                @include('front.account.sidebar')
            </div>
            <div class="col-lg-9">
                @include('front.message')
                <div class="card border-0 shadow mb-4 p-3">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <h3 class="fs-4 mb-1">My Jobs</h3>
                            <a href="{{ route('account.createJob') }}" class="btn btn-primary">Post a Job</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">Title</th>
                                        <th scope="col">Job Created</th>
                                        <th scope="col">Applicants</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @forelse ($jobs as $job)
                                        <tr>
                                            <td>
                                                <div class="job-name fw-500">{{ $job->title }}</div>
                                                <div class="info1">{{ $job->jobType->name }} . {{ $job->location }}</div>
                                            </td>
                                            <td>{{ $job->created_at->format('d, M Y') }}</td>
                                            <td>0 Applications</td>
                                            <td>
                                                <div class="job-status text-capitalize">{{ $job->status == 1 ? 'Active' : 'Blocked' }}</div>
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-sm btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="#"> <i class="fa fa-eye"></i> View</a></li>
                                                        <li><a class="dropdown-item" href="{{ route('account.editJob', $job->id) }}"> <i class="fa fa-edit"></i> Edit</a></li>
                                                        <li>
                                                            <button class="dropdown-item" onclick="deleteJob('{{ $job->id }}')">
                                                                <i class="fa fa-trash"></i> Delete
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No jobs found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="small text-muted">
                                Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} results
                            </div>
                            <div>
                                {{ $jobs->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</section>
@endsection

@section('customJs')
<script>
    // function deleteJob(jobId) {
    //     if (confirm('Are you sure you want to delete this job?')) {
    //         $.ajax({
    //             url: '{{ route("account.deleteJob") }}',
    //             type: 'POST',
    //             data: {
    //                 jobId: parseInt(jobId),
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             success: function(response) {
    //                 if (response.success) {
    //                     window.location.href = "{{ route('account.myJobs') }}";
    //                 } else {
    //                     alert(response.message || 'Unable to delete the job');
    //                 }
    //             }
    //         });
    //     }
    // }
    function deleteJob(jobId) {
    if (confirm('Are you sure you want to delete this job?')) {
        $.ajax({
            url: '{{ route("account.deleteJob") }}',
            type: 'POST',
            data: {
                jobId: parseInt(jobId),
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.status) {
                    alert(response.message); // Show success message
                    location.reload(); // Reload page to reflect changes
                } else {
                    alert(response.message); // Show error message
                }
            },
            error: function(xhr) {
                alert('Something went wrong. Please try again.');
            }
        });
    }
}

</script>
@endsection
