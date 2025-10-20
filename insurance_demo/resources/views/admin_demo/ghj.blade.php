<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Materially Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />

    <style>
        :root {
            --sidebar-width-expanded: 240px;
            --sidebar-width-collapsed: 60px;
            --transition-time: 0.3s;
            --primary-color: #3f51b5;
            --secondary-color: #777;
        }

        /* Reset and base */
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            transition: margin-left var(--transition-time);
            margin-left: var(--sidebar-width-collapsed);
            min-height: 100vh;
        }

        /* SIDEBAR */
        nav.sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width-collapsed);
            background: #fff;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            overflow-x: hidden;
            transition: width var(--transition-time);
            z-index: 1000;
            /* smooth width change */
        }

        nav.sidebar:hover {
            width: var(--sidebar-width-expanded);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
        }

        /* Sidebar Header */
        nav.sidebar h4 {
            padding: 1rem 1rem;
            margin: 0;
            font-weight: 600;
            border-bottom: 1px solid #eee;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            opacity: 0;
            transition: opacity 0.3s;
        }

        nav.sidebar:hover h4 {
            opacity: 1;
        }

        /* Sidebar Nav Items */
        ul.sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        ul.sidebar-nav li {
            /* each nav item */
        }

        ul.sidebar-nav li a.sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #444;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            transition: background-color 0.3s, color 0.3s;
            border-radius: 6px;
        }

        ul.sidebar-nav li a.sidebar-link:hover {
            background: #f8f9fa;
            color: var(--primary-color);
        }

        /* Icon */
        ul.sidebar-nav li a.sidebar-link .material-icons {
            font-size: 24px;
            min-width: 40px;
            text-align: center;
            flex-shrink: 0;
            color: #444;
            transition: color 0.3s;
        }

        /* Text next to icon */
        ul.sidebar-nav li a.sidebar-link .nav-text {
            opacity: 0;
            margin-left: 12px;
            transition: opacity 0.3s;
            white-space: nowrap;
            flex-shrink: 0;
        }

        nav.sidebar:hover ul.sidebar-nav li a.sidebar-link .nav-text {
            opacity: 1;
        }

        /* Adjust body margin on sidebar hover */
        nav.sidebar:hover~.content {
            margin-left: var(--sidebar-width-expanded);
            transition: margin-left var(--transition-time);
        }

        /* CONTENT AREA */
        .content {
            margin-left: var(--sidebar-width-collapsed);
            padding: 1.5rem;
            transition: margin-left var(--transition-time);
        }

        /* On sidebar hover, content margin shifts */
        nav.sidebar:hover~.content {
            margin-left: var(--sidebar-width-expanded);
        }

        /* TABLE styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background: white;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #555;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        /* DASHBOARD CARDS */
        .dashboard-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-title {
            font-size: 0.9rem;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .main-number {
            font-size: 1.75rem;
            font-weight: 600;
            color: #2a2a2a;
        }

        .progress-indicator {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .positive {
            color: #4caf50;
        }

        .negative {
            color: #f44336;
        }

        /* Traffic table */
        .traffic-table td {
            padding: 0.5rem;
            border: none;
        }

        /* Header top bar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-right: 1rem;
        }

        .topbar h1 {
            font-weight: 700;
            font-size: 1.75rem;
            color: #3f51b5;
            margin: 0;
        }

        .topbar .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar .user-info .material-icons {
            font-size: 28px;
            color: #777;
            cursor: pointer;
        }

        .topbar .user-info .user-avatar {
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 600;
            user-select: none;
            cursor: default;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            body {
                margin-left: 0 !important;
            }

            nav.sidebar {
                position: fixed;
                width: var(--sidebar-width-expanded);
                transform: translateX(-100%);
                transition: transform var(--transition-time);
            }

            nav.sidebar:hover {
                transform: translateX(0);
            }

            .content {
                margin-left: 0 !important;
                padding: 1rem;
            }

            nav.sidebar:hover~.content {
                margin-left: var(--sidebar-width-expanded);
            }
        }

        @media (max-width: 576px) {
            .topbar h1 {
                font-size: 1.25rem;
            }

            .dashboard-card {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <nav class="sidebar" aria-label="Sidebar Navigation">
        <h4>Navigation</h4>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ url('ghj') }}" class="sidebar-link" title="Dashboard">
                    <span class="material-icons" aria-hidden="true">dashboard</span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ url('insurance_plans') }}" class="sidebar-link" title="Insurance Plans">
                    <span class="material-icons" aria-hidden="true">policy</span>
                    <span class="nav-text">Insurance Plans</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="sidebar-link" title="Users">
                    <span class="material-icons" aria-hidden="true">people</span>
                    <span class="nav-text">Users</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="content">
        <!-- Topbar -->
        <div class="topbar">
            <h1>POLICYZEN</h1>
            <div class="user-info" role="region" aria-label="User notifications and profile">
                <span class="material-icons" title="Notifications" role="button" tabindex="0">notifications</span>
                <div class="user-avatar" aria-label="User initials">JD</div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="dashboard-card text-center">
                        <h3 class="card-title">Total Users</h3>
                        <div class="main-number">{{ $userCount }}</div>
                        <small class="text-muted">Registered on platform</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="dashboard-card text-center">
                        <h3 class="card-title">Total Plans</h3>
                        <div class="main-number">{{ $planCount }}</div>
                        <small class="text-muted">Insurance plans available</small>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3 class="text-lg font-bold mb-2">Per Day Sales (₹)</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Total Sales (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dailySales as $sale)
                                <tr>
                                    <td>{{ $sale->sale_date }}</td>
                                    <td>₹{{ number_format($sale->total_sales, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


                @php
                    $userCount = $userCount ?? 5000; // fallback if not passed
                @endphp

                <div class="col-md-12">
                    <div class="dashboard-card">
                        <h3 class="card-title">User Growth Simulation</h3>
                        <div class="d-flex align-items-center gap-4">
                            <input type="range" class="form-range" id="userRange" min="{{ $userCount }}"
                                max="{{ $userCount * 2 }}" value="{{ $userCount }}">
                            <div>
                                <div class="main-number">
                                    <span id="userRangeValue">{{ $userCount }}</span> Users
                                </div>
                                <small class="text-muted">
                                    <span id="growthPercent">0%</span> growth from current users
                                </small>
                                <small class="text-muted">Adjust to see projected user growth</small>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    const rangeInput = document.getElementById('userRange');
                    const rangeValue = document.getElementById('userRangeValue');

                    rangeInput.addEventListener('input', function() {
                        rangeValue.textContent = this.value;
                    });
                </script>

                <script>
                    const initialCount = {{ $userCount }};
                    const growthPercent = document.getElementById('growthPercent');

                    rangeInput.addEventListener('input', function() {
                        const currentValue = parseInt(this.value);
                        const growth = Math.round(((currentValue - initialCount) / initialCount) * 100);
                        growthPercent.textContent = `${growth}%`;
                    });
                </script>

            </div>


            <!-- Right Column -->
            <div class="col-md-4">
                <div class="dashboard-card">
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-3">
                            <input type="checkbox" class="form-check-input" />
                            <div>
                                <h3 class="card-title">Icons</h3>
                                <div class="main-number">Sales Per Day</div>
                                <small class="text-muted">Typography</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h3 class="card-title">Search...</h3>
                        <div class="main-number">145</div>
                        <small class="text-muted">Task</small>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-primary" style="width: 28%"></div>
                        </div>
                        <small class="text-muted">28% task performance</small>
                    </div>

                    <div>
                        <div class="main-number">500</div>
                        <small class="text-muted">Users</small>
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3 class="card-title">Traffic</h3>
                    <table class="traffic-table">
                        <tbody>
                            <tr>
                                <td>Workspaces</td>
                                <td class="text-end">6,512</td>
                            </tr>
                            <tr>
                                <td>Events</td>
                                <td class="text-end">4,532</td>
                            </tr>
                            <tr>
                                <td>Users</td>
                                <td class="text-end">8,320</td>
                            </tr>
                            <tr>
                                <td>Help Desk</td>
                                <td class="text-end">5,140</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simulated dynamic values
        const totalUsers = 8320;
        const totalPlans = 152;

        document.getElementById('total-users').innerText = totalUsers;
        document.getElementById('total-plans').innerText = totalPlans;

        // Range slider interaction
        const userRange = document.getElementById("userRange");
        const userRangeValue = document.getElementById("userRangeValue");

        userRange.addEventListener("input", () => {
            userRangeValue.innerText = userRange.value;
        });
    </script>
    <script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
        < /body>

        <
        /html>
