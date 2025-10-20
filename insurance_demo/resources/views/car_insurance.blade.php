<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Car Insurance Plans</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f9;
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
      color: #e74c3c;
      margin-bottom: 10px;
    }

    .plan p {
      font-size: 16px;
      color: #333;
      margin: 8px 0;
    }

    .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: #e74c3c;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 15px;
      transition: background-color 0.3s;
    }

    .btn:hover {
      background-color: #c0392b;
    }
  </style>
</head>
<body>

  <h1>Car Insurance Plans</h1>

  <div class="plans-container">

    <div class="plan">
      <h2>Motor Basic</h2>
      <p>Third-party only</p>
      <p>₹2,000/year</p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>Motor Plus</h2>
      <p>Comprehensive - ₹5 lakh cover</p>
      <p>₹6,500/year</p>
      <a href="#" class="btn">Buy Now</a>
    </div>

    <div class="plan">
      <h2>Motor Premium</h2>
      <p>Zero Depreciation</p>
      <p>₹10,000/year</p>
      <a href="#" class="btn">Buy Now</a>
    </div>

  </div>

</body>
</html>
