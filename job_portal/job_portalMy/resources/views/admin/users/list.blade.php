@extends('front.layout.app')

@section('main')

<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="p-3 mb-4 rounded-3">
                    <ol class="mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.welcome') }}">Home</a></li>
                        <li class="breadcrumb-item active">Users</li>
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
                                <h3 class="mb-1 fs-4">Users</h3>
                            </div>
                            <div style="margin-top: -10px;">
                            </div>

                        </div>
                        <div class="table-responsive">
                            <table class="table ">
                                <thead class="bg-light">
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Mobile</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @if ($users->isNotEmpty())
                                        @foreach ( $users as $user)
                                        <tr class="active">
                                            <td> {{ $user->id }} </td>
                                            <td>
                                                <div class="job-name fw-500">{{$user->name}}</div>
                                            </td>
                                            <td>{{$user->email}}</td>
                                            <td>{{$user->mobile}}</td>
                                            <td>
                                                <div class="action-dots">
                                                        <button href="#" class="btn" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                        </button>
                                                    <!-- <a href="#" class="" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                    </a> -->
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="{{ route('admin.users.edit',$user->id) }}"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a></li>
                                                        <li><a class="dropdown-item" href="#"onClick="deleteUser({{ $user->id }})"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a></li>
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
                            {{$users->links()}}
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
   function deleteUser(id){
    if (confirm("Are you sure you want to delete?")){
        $.ajax({
        url:'{{ route("admin.users.destroy") }}',
        type:'delete',
        data: { id: id},
        dataType:'json',
        success:function(response){
            // alert(response.message);
            // setTimeout(function() {
            //     console.log("This message appears after 2 seconds.");
                window.location.href="{{ route('admin.users') }}";
            // }, 2000); 
        }
      });
    }
   }


</script>
@endsection
