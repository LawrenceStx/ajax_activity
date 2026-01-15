<?php

include 'connection.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJAX with PHP & MySQL</title>
</head>
<body>

    <h2>AJAX User Registration</h2>

    <form >
        <input type="text" id="username" placeholder="Username" required><br>
        <input type="password" id="password" placeholder="Password" required><br>
        <input type="text" id="display_name" placeholder="Display Name" required><br>
        <button type="submit">Register</button>
    </form>

    <h3>Registered Users</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Display Name</th>
            </tr>
        </thead>
        <tbody id="userTable">
            <?php include 'fetch.php' ?>
        </tbody>
    </table>

    <script>
        const form = document.querySelector("form");

        function registerUser(event) {
            event.preventDefault(); // Prevent form submission

            let username = document.getElementById("username").value;
            let password = document.getElementById("password").value;
            let display_name = document.getElementById("display_name").value;

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "insert.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    alert(xhr.responseText);

                    document.getElementById("username").value = "";
                    document.getElementById("password").value = "";
                    document.getElementById("display_name").value = "";

                    fetchUsers();
                }
            };

            xhr.send("username=" + encodeURIComponent(username) +
                    "&password=" + encodeURIComponent(password) +
                    "&display_name=" + encodeURIComponent(display_name));
        }

        function fetchUsers() {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch.php", true);
            xhr.onreadystatechange = function() {
                if(xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById("userTable").innerHTML = xhr.responseText;
                }
            }
            xhr.send();
        }

        form.addEventListener("submit", registerUser);
    </script>
</body>
</html>