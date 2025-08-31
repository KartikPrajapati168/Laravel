@extends('front.layout.app')

@section('main')

<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="p-3 mb-4 rounded-3">
                    <ol class="mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.welcome') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.users') }}">Users</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                        <form action="" method="post" id="userForm" name="userForm">
                            <div class="p-4 card-body">
                                <h3 class="mb-1 fs-4">User / Edit</h3>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Name*</label>
                                    <input type="text" name="name" id="name" placeholder="Enter Name" class="form-control" value="{{$user->name}}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Email*</label>
                                    <input type="text" name="email" id="email" placeholder="Enter Email" class="form-control" value="{{$user->email}}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Designation*</label>
                                    <input type="text" name="designation" id="designation" placeholder="Designation" class="form-control" value="{{$user->designation}}">
                                    <p></p>
                                </div>
                                <div class="mb-4">
                                    <label for="" class="mb-2">Mobile*</label>
                                    <input type="text" name="mobile" id="mobile" placeholder="Mobile" class="form-control" value="{{$user->mobile}}">
                                    <p></p>
                                </div>
                            </div>
                            <div class="p-4 card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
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
<script type="text/javascript">
    $('#userForm').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url:'{{route("admin.users.update",$user->id)}}',
            type:'put',
            dataType:'json',
            data:$('#userForm').serializeArray(),
            success:function (response) {
                if (response.status==true) {
                    $('#name').removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('');

                    $('#email').removeClass('is-invalid')
                    .siblings('p')
                    .removeClass('invalid-feedback')
                    .html('');

                    window.location.href="{{route('admin.users')}}";
                }else{
                    var errors=response.errors;
                    // Validate Name
                    if (errors.name) {
                        $('#name').addClass('is-invalid')
                            .siblings('p').addClass('invalid-feedback')
                            .html(errors.name);
                    } else {
                        $('#name').removeClass('is-invalid')
                            .siblings('p').removeClass('invalid-feedback')
                            .html('');
                    }

                    // Validate Email
                    if (errors.email) {
                        $('#email').addClass('is-invalid')
                            .siblings('p').addClass('invalid-feedback')
                            .html(errors.email);
                    } else {
                        $('#email').removeClass('is-invalid')
                            .siblings('p').removeClass('invalid-feedback')
                            .html('');
                    }
                }
            }
        });
    });
    </script>
@endsection
