@extends('front.layout.app')

@section('main')
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f8f9fa;
    }
    .dashboard-container {
        display: flex;
        justify-content: space-around;
        margin-bottom: 30px;
    }
    .dashboard-box {
        width: 30%;
        padding: 20px;
        background: #fff;
        border-radius: 10px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        transform: translateY(20px);
        opacity: 0;
        transition: all 1s ease-in-out;
    }
    .chart-section {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
    }
    .chart-container {
        width: 45%;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        margin: 10px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
    }
    h3 {
        text-align: center;
        margin-bottom: 10px;
    }
</style>
<section class="section-5 bg-2">
    <div class="container py-5">
        <div class="row">
            <div class="col">
                <nav aria-label="breadcrumb" class="p-3 mb-4 rounded-3">
                    <ol class="mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3">
                @include('admin.sidebar')
            </div>
            <div class="col-lg-9">
                <div class="mb-4 border-0 shadow card">
                    <div class="card-body card-form">
                        <div class="d-flex justify-content-between">
                            <div>
                                <!-- <h3 class="mb-1 fs-4">Job Applications</h3> -->
                                <h2 style="text-align:center; margin-bottom:20px;">Dashboard</h2>
                            </div>
                            <div style="margin-top: -10px;">
                            </div>
                        </div>
                        <!-- Do There -->
                        <div class="dashboard-container">
                            <div class="dashboard-box" id="usersBox">Total Users: {{ $totalUsers }}</div>
                            <div class="dashboard-box" id="jobsBox">Total Jobs: {{ $totalJobs }}</div>
                            <div class="dashboard-box" id="applicationsBox">Total Applications: {{ $totalApplications }}</div>
                        </div>
                        <div class="chart-section">
                            <div class="chart-container">
                                <!-- <h5>Top 5 Jobs with Most Applications</h5> -->
                                <h5>Top 5 Jobs Applications</h5>
                                <canvas id="jobApplicationsChart"></canvas>
                            </div>
                            
                            <div class="chart-container">
                                <h5>Job Categories Distribution</h5>
                                <canvas id="jobCategoriesChart"></canvas>
                            </div>
                            
                            <div class="chart-container">
                                <h5>Job Applications Over Time</h5>
                                <canvas id="applicationsOverTimeChart"></canvas>
                            </div>
                            
                            <div class="chart-container">
                                <h5>Total Jobs Posted by Each User</h5>
                                <canvas id="jobsByUserChart"></canvas>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        setTimeout(() => { document.getElementById("usersBox").style.opacity = "1"; }, 500);
        setTimeout(() => { document.getElementById("jobsBox").style.opacity = "1"; }, 1000);
        setTimeout(() => { document.getElementById("applicationsBox").style.opacity = "1"; }, 1500);
    });

    function getAnimation(type) {
        return { duration: 2000, easing: type };
    }

    new Chart(document.getElementById('jobApplicationsChart'), {
        type: 'pie',
        data: {
            labels: {!! json_encode($jobTitles) !!},
            datasets: [{ data: {!! json_encode($jobApplications) !!}, backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'] }]
        },
        options: { animation: getAnimation('easeOutBounce') }
    });

    new Chart(document.getElementById('jobsByUserChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($userNames) !!},
            datasets: [{ data: {!! json_encode($userJobCounts) !!}, backgroundColor: '#36A2EB' }]
        },
        options: { animation: getAnimation('easeInOutExpo'), indexAxis: 'y' }
    });

    new Chart(document.getElementById('applicationsOverTimeChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyLabels) !!},
            datasets: [{ data: {!! json_encode($monthlyData) !!}, borderColor: 'rgba(75, 192, 192, 1)', borderWidth: 2 }]
        },
        options: { animation: getAnimation('linear') }
    });

    new Chart(document.getElementById('jobCategoriesChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($jobCategoryNames) !!},
            datasets: [{ data: {!! json_encode($jobCategoryCounts) !!}, backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'] }]
        },
        options: { animation: getAnimation('easeInOutQuart') }
    });
</script>
@endsection
