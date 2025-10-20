<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Health Insurance Plans</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7fb;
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
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s;
    }

    .plan:hover {
      transform: translateY(-5px);
    }

    .plan h2 {
      font-size: 22px;
      color: #007bff;
      margin-bottom: 10px;
    }

    .plan p {
      font-size: 16px;
      color: #333;
    }

    .price {
      font-weight: bold;
      color: #28a745;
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

  <h1>Health Insurance Plans</h1>

  <div class="plans-container">

    <div class="plan">
      <h2>HealthCare Basic</h2>
      <p>Coverage: ₹3 lakh</p>
      <p>Monthly: <span class="price">₹350</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>HealthCare Family</h2>
      <p>Coverage: ₹10 lakh</p>
      <p>Monthly: <span class="price">₹900</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>HealthCare Elite</h2>
      <p>Coverage: ₹25 lakh</p>
      <p>Monthly: <span class="price">₹1,800</span></p>
      <a href="#" class="btn">Buy Now</a>
    </div>

  </div>

</body>
</html>
