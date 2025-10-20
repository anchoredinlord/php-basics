<!DOCTYPE html>
<html>
<head>
    <title>Student Introduction Page</title>
    <style>
        body {
            background-color: #f0f8ff; /* light blue */
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 50px;
        }
        .card {
            background: white;
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0066cc;
        }
        p {
            font-size: 18px;
            color: #333;
        }
        .highlight {
            color: #ff6600;
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="card">
    <?php
        // --- Student Information ---
        $name = "Damoze motuma";
        $id = "UGPR0995/16";
        $department = "Software Engineering";
        $quote = "everythig wii be done ok.";

        // --- Dynamic Content ---
        $currentTime = date("l, F j, Y - h:i:s A"); // e.g. Thursday, October 16, 2025 - 10:35:22 AM
        $randomNumber = rand(1, 100);               // generates a random number between 1 and 100
        $colors = ["#FF5733", "#33FF57", "#3357FF", "#F1C40F", "#8e3bb0ff"];
        $randomColor = $colors[array_rand($colors)]; // randomly pick a color from the array
    ?>

    <h1>Student Profile</h1>

    <p><span class="highlight">Name:</span> <?php echo $name; ?></p>
    <p><span class="highlight">ID:</span> <?php echo $id; ?></p>
    <p><span class="highlight">Department:</span> <?php echo $department; ?></p>
    <p><span class="highlight">Favorite Quote:</span> "<?php echo $quote; ?>"</p>
    <hr>
    <p><span class="highlight">Current Date & Time:</span> <?php echo $currentTime; ?></p>
    <p><span class="highlight">Random Number:</span> <?php echo $randomNumber; ?></p>
    <p><span class="highlight">Random Color:</span> <span style="color: <?php echo $randomColor; ?>;"><?php echo $randomColor; ?></span></p>
</div>
</body>
</html>
