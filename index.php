<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>My Portfolio</title>
                <link rel="stylesheet" href="css/style.css">
                </head>
                <body>
                    <header>
                            <h1>My Web Portfolio</h1>
                                    <p>Welcome to my projects!</p>
                                        </header>

                                            <main>
                                                    <h2>My Projects</h2>
                                                            <div class="projects-container">
                                                                        <?php
                                                                                    // Fetch projects from the database
                                                                                                $sql = "SELECT title, description, link FROM projects";
                                                                                                            $result = $conn->query($sql);

                                                                                                                        if ($result && $result->num_rows > 0) {
                                                                                                                                        while($row = $result->fetch_assoc()) {
                                                                                                                                                            echo "<div class='project-card'>";
                                                                                                                                                                                echo "<h3>" . htmlspecialchars($row["title"]) . "</h3>";
                                                                                                                                                                                                    echo "<p>" . htmlspecialchars($row["description"]) . "</p>";
                                                                                                                                                                                                                        echo "<a href='" . htmlspecialchars($row["link"]) . "'>View Project</a>";
                                                                                                                                                                                                                                            echo "</div>";
                                                                                                                                                                                                                                                            }
                                                                                                                                                                                                                                                                        } else {
                                                                                                                                                                                                                                                                                        echo "<p>No projects added yet.</p>";
                                                                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                                                                                $conn->close();
                                                                                                                                                                                                                                                                                                                            ?>
                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                        </main>
                                                                                                                                                                                                                                                                                                                                        </body>
                                                                                                                                                                                                                                                                                                                                        </html>