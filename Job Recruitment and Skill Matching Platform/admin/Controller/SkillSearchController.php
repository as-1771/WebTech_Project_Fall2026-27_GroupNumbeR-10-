<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (!isset($_SESSION["admin_username"]) || !isset($_GET["skills"]) || $_GET["skills"] == "") {
    exit();
}

$selected_skills = array_map("trim", explode(",", $_GET["skills"]));
$database = new Database();
$matched_seekers = array();

foreach ($database->getAllSeekers() as $seeker) {
    $seeker_skills = array_map("trim", explode(",", $seeker["skills"]));
    $matched_count = 0;

    foreach ($selected_skills as $selected_skill) {
        foreach ($seeker_skills as $seeker_skill) {
            if (strtolower($selected_skill) == strtolower($seeker_skill)) {
                $matched_count++;
                break;
            }
        }
    }

    if ($matched_count > 0) {
        $matched_seekers[] = array(
            "name" => $seeker["fname"] . " " . $seeker["lname"],
            "email" => $seeker["email"],
            "skills" => $seeker["skills"],
            "match_type" => $matched_count == count($selected_skills) ? "Full Match" : "Partial Match",
            "matched_count" => $matched_count
        );
    }
}

usort($matched_seekers, function ($a, $b) {
    return $b["matched_count"] - $a["matched_count"];
});

if (count($matched_seekers) == 0) {
    echo "<p class='skill-no-result'>No job seeker found with the selected skills.</p>";
    exit();
}

echo "<table class='data-table'>";
echo "<tr><th>Name</th><th>Email</th><th>Skills</th><th>Match</th></tr>";

foreach ($matched_seekers as $seeker) {
    $badge_class = $seeker["match_type"] == "Full Match" ? "badge-active" : "badge-pending";
    echo "<tr>";
    echo "<td><strong>" . $seeker["name"] . "</strong></td>";
    echo "<td>" . $seeker["email"] . "</td>";
    echo "<td>" . $seeker["skills"] . "</td>";
    echo "<td><span class='" . $badge_class . "'>" . $seeker["match_type"] . "</span></td>";
    echo "</tr>";
}

echo "</table>";
?>