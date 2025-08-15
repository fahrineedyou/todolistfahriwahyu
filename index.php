<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg,rgb(14, 159, 226),rgb(14, 159, 226)); /* biru soft + tosca */
            font-family: 'Poppins', sans-serif;
        }
        .welcome-box {
            background: #ffffffee;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-align: center;
        }
        .welcome-box h1 {
            font-size: 2.8em;
            color: #006d77; /* tosca gelap */
            margin-bottom: 10px;
        }
        .tagline {
            font-size: 1.1em;
            color: #333;
            margin-bottom: 30px;
        }
        .start-btn {
            display: inline-block;
            padding: 12px 35px;
            background: #0077b6; /* biru soft maskulin */
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 30px;
            transition: 0.3s;
        }
        .start-btn:hover {
            background: #023e8a; /* biru lebih gelap */
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Welcome </h1>
        <p class="tagline"></p>
        <a href="tugas.php" class="start-btn">Let's Go</a>
    </div>
</body>
</html>