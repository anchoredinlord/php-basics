<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
</head>
<body>
    <?php
        // Declare variables
        $name = "damoze motuma";
        $id = "UGPR0995/16";
        $department = "Software Engineering";
        $year = 3;

        // Display using string interpolation (inside double quotes)
        echo "<h2>Student Profile</h2>";
        echo "Name: $name <br>";
        echo "ID: $id <br>";
        echo "Department: $department <br>";
        echo "Year: $year <br><br>";

        // Display using string concatenation (using the dot operator)
        echo "<h3>Using Concatenation:</h3>";
        echo "Name: " . $name . "<br>";
        echo "ID: " . $id . "<br>";
        echo "Department: " . $department . "<br>";
        echo "Year: " . $year . "<br>";
    ?>
</body>
</html>
