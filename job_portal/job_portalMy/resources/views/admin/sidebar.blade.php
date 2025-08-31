<div class="mb-4 border-0 shadow card account-nav mb-lg-0">
    <div class="p-0 card-body">
        <ul class="list-group list-group-flush ">
            <li class="p-3 list-group-item d-flex justify-content-between">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="p-3 list-group-item d-flex justify-content-between">
                <a href="{{ route('admin.users') }}">Users</a>
            </li>
            <li class="p-3 list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.jobs') }}">Jobs</a>
            </li>
            <li class="p-3 list-group-item d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.jobApplications') }}">Job Applicatons</a>
            </li>
            <li class="p-3 list-group-item d-flex justify-content-between align-items-center">
                <a href="{{route('account.logout')}}">Logout</a>
            </li>
        </ul>
    </div>
</div>
