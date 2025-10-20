<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trusted Insurance Companies & Plans</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(to right, #e0f7fa, #ffffff);
        }

        h1 {
            text-align: center;
            color: #222;
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .company-container {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
        }

        .company-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 25px;
            width: 320px;
            transition: transform 0.2s;
        }

        .company-card:hover {
            transform: translateY(-5px);
        }

        .company-card h2 {
            margin-top: 0;
            color: #007bff;
            font-size: 1.3rem;
            text-align: center;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: #f9f9f9;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            margin-top: 8px;
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <p>Logged in as: {{ Auth::check() ? Auth::user()->first_name : 'Guest' }}</p>
    <h1>Trusted Insurance Companies & Their Plans</h1>
    <div class="company-container">
        <!-- LifeSecure -->
        <div class="company-card">
            <h2>LifeSecure Insurance</h2>
            <ul>
                <li>
                    Plan A: ₹5 lakh coverage - ₹500/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="LifeSecure Insurance">
                            <input type="hidden" name="plan_name" value="Plan A">
                            <input type="hidden" name="coverage" value="₹5 lakh">
                            <input type="hidden" name="monthly_cost" value="500">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Plan B: ₹10 lakh coverage - ₹850/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="LifeSecure Insurance">
                            <input type="hidden" name="plan_name" value="Plan B">
                            <input type="hidden" name="coverage" value="₹10 lakh">
                            <input type="hidden" name="monthly_cost" value="850">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Plan C: ₹20 lakh coverage - ₹1,500/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="LifeSecure Insurance">
                            <input type="hidden" name="plan_name" value="Plan C">
                            <input type="hidden" name="coverage" value="₹20 lakh">
                            <input type="hidden" name="monthly_cost" value="1500">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
            </ul>
        </div>


        <!-- SafeLife -->
        <div class="company-card">
            <h2>SafeLife Assurance</h2>
            <ul>
                <li>
                    Basic Plan: ₹3 lakh coverage - ₹350/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="SafeLife Assurance">
                            <input type="hidden" name="plan_name" value="Basic Plan">
                            <input type="hidden" name="coverage" value="₹3 lakh">
                            <input type="hidden" name="monthly_cost" value="350">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Family Plan: ₹10 lakh coverage - ₹900/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="SafeLife Assurance">
                            <input type="hidden" name="plan_name" value="Family Plan">
                            <input type="hidden" name="coverage" value="₹10 lakh">
                            <input type="hidden" name="monthly_cost" value="900">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Premium Plan: ₹25 lakh coverage - ₹1,800/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="SafeLife Assurance">
                            <input type="hidden" name="plan_name" value="Premium Plan">
                            <input type="hidden" name="coverage" value="₹25 lakh">
                            <input type="hidden" name="monthly_cost" value="1800">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
            </ul>
        </div>


        <!-- TrustCare -->
        <div class="company-card">
            <h2>TrustCare Insurance</h2>
            <ul>
                <li>
                    Standard: ₹5 lakh - ₹400/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="TrustCare Insurance">
                            <input type="hidden" name="plan_name" value="Standard">
                            <input type="hidden" name="coverage" value="₹5 lakh">
                            <input type="hidden" name="monthly_cost" value="400">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Plus: ₹15 lakh - ₹1,200/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="TrustCare Insurance">
                            <input type="hidden" name="plan_name" value="Plus">
                            <input type="hidden" name="coverage" value="₹15 lakh">
                            <input type="hidden" name="monthly_cost" value="1200">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
                <li>
                    Elite: ₹30 lakh - ₹2,000/month<br>
                    @if (auth()->check())
                        <form method="POST" action="{{ route('take.plan') }}">
                            @csrf
                            <input type="hidden" name="company_name" value="TrustCare Insurance">
                            <input type="hidden" name="plan_name" value="Elite">
                            <input type="hidden" name="coverage" value="₹30 lakh">
                            <input type="hidden" name="monthly_cost" value="2000">
                            <button type="submit" class="btn">Take Plan</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn">Login to Take Plan</a>
                    @endif
                </li>
            </ul>
        </div>

    </div>
</body>

</html>
