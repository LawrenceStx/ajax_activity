<?php
include 'connection.php';

$stmt = $connect ->query("SELECT user_id, username, display_name FROM users ORDER BY user_id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$output = "";

foreach ($users as $user) {
    $output .= "<tr>
                    <td>{$user['user_id']}</td>
                    <td>{$user['username']}</td>
                    <td>{$user['display_name']}</td>
                <tr>";
}

echo $output;