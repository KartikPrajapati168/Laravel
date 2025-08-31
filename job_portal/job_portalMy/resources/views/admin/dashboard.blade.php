@extends('front.layout.app')

@section('main')

<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="p-3 mb-4 rounded-3">
                    <ol class="mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.welcome') }}">Home</a></li>
                        <li class="breadcrumb-item active">Welcome</li>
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
                    <div class="text-center card-body dashboard">
                        <div class="welcome-container">
                            <!-- <i class="fa-solid fa-user-tie icon"></i> -->
                            <h1 class="welcome-title">Welcome, {{ $adminName }}!</h1>
                            <p class="welcome-text">We're glad to have you back in the admin panel.</p>
                            <button class="btn welcome-btn" onclick="window.location.href='/admin/dashboard'">Go to Dashboard</button>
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
    document.addEventListener("DOMContentLoaded", function() {
        const welcomeContainer = document.querySelector(".welcome-container");

        // Apply animations on page load
        welcomeContainer.style.opacity = "1";
        welcomeContainer.style.transform = "translateY(0) scale(1)";

        // Animate elements inside welcome container
        setTimeout(() => document.querySelector(".icon").style.opacity = "1", 500);
        setTimeout(() => document.querySelector(".welcome-title").style.opacity = "1", 800);
        setTimeout(() => document.querySelector(".welcome-text").style.opacity = "1", 1100);
        setTimeout(() => document.querySelector(".welcome-btn").style.opacity = "1", 1400);
    });
</script>

<style>
    /* .welcome-container {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
        transition: all 1s ease-in-out;
        background: rgba(255, 255, 255, 0.2);
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        text-align: center;
    } */

    .icon {
        font-size: 50px;
        margin-bottom: 10px;
        opacity: 0;
        animation: zoomIn 1s ease-in-out forwards;
    }

    .welcome-title, .welcome-text, .welcome-btn {
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
    }

    .welcome-btn {
        background: #007bff;
        color: #fff;
        border: none;
        font-size: 18px;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 5px;
        transition: all 0.3s ease-in-out;
    }

    .welcome-btn:hover {
        background: #0056b3;
        transform: scale(1.1);
    }

    @keyframes zoomIn {
        from { transform: scale(0.5); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endsection
