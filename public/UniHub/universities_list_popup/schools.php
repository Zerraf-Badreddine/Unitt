<?php
// Include the database connection
include '../../private/db_connection.php';

// Query the database to fetch the universities
$sql = "SELECT UNIVERSITY_NAME, UNIVERSITY_FULL_NAME, UNIVERSITY_LOGO FROM UNIVERSITY";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universities</title>
</head>

<body>
    <div class="universities-container">

        <?php
        // Check if there are results
        if ($result->num_rows > 0) {
            // Output data for each university
            while ($row = $result->fetch_assoc()) {
                // Get university details
                $university_name = strtoupper($row["UNIVERSITY_NAME"]);
                $university_full_name = strtoupper($row["UNIVERSITY_FULL_NAME"]);
                $logo_data = $row["UNIVERSITY_LOGO"];

                // Generate dynamic university card HTML
                // Use a placeholder image, we will fetch the actual image in the src
                echo '
                <article class="university-card">
                    <img class="card__background" src="data:image/png;base64,' . base64_encode($logo_data) . '" alt="' . $university_name . '" />
                    <div class="card__content | flow">
                        <div class="card__content--container | flow">
                            <h2 class="card__title">' . $university_name . '</h2>
                            <p class="card__description">' . $university_full_name . '</p>
                        </div>
                        <button id="' . $university_name . '" class="card__button">Select</button>
                    </div>
                </article>';
                
            }
        } else {
            echo "No universities found.";
        }

        // Close the connection
        $conn->close();
        ?>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const container = document.querySelector(".universities-container");
            container.scrollLeft = 0; // Ensures the first item aligns to the left
        });
    </script>
</body>

</html>