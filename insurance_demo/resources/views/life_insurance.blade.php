<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Life Insurance Plans</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-top: 40px;
      font-size: 2.5rem;
    }

    .plans-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      padding: 30px;
    }

    .plan {
      background: #ffffff;
      width: 300px;
      margin: 20px;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s, box-shadow 0.3s;
    }

    .plan:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .plan h2 {
      font-size: 22px;
      color: #007bff;
      margin-bottom: 10px;
    }

    .plan p {
      font-size: 16px;
      color: #333;
      margin: 8px 0;
    }

    .price {
      color: #28a745;
      font-weight: bold;
    }

    .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 15px;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <h1>Life Insurance Plans</h1>

  <div class="plans-container">

    <div class="plan">
      <h2>SecureLife Basic</h2>
      <p>Coverage: ₹5 lakh | Monthly: <span class="price">₹400</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>SecureLife Plus</h2>
      <p>Coverage: ₹10 lakh | Monthly: <span class="price">₹700</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>SecureLife Premium</h2>
      <p>Coverage: ₹20 lakh | Monthly: <span class="price">₹1200</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

  </div>

</body>
</html>
