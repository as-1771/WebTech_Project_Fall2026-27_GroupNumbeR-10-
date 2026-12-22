<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION["admin_username"])) {
    echo json_encode(array());
    exit();
}

$selected_skills = array();
if (isset($_GET["skills"]) && $_GET["skills"] != "") {
    $selected_skills = explode(",", $_GET["skills"]);
}

if (count($selected_skills) == 0) {
    echo json_encode(array());
    exit();
}

$database = new Database();
$all_seekers = $database->getAllSeekers();
$matched_seekers = array();

foreach ($all_seekers as $seeker) {
    $seeker_skills = array_map("trim", explode(",", $seeker["skills"]));
    $matched_count = 0;

    foreach ($selected_skills as $selected_skill) {
        foreach ($seeker_skills as $seeker_skill) {
            if (strtolower(trim($selected_skill)) == strtolower($seeker_skill)) {
                $matched_count++;
                break;
            }
        }
    }

    if ($matched_count > 0) {
        if ($matched_count == count($selected_skills)) {
            $match_type = "Full Match";
        } else {
            $match_type = "Partial Match";
        }

        $matched_seekers[] = array(
            "name" => $seeker["fname"] . " " . $seeker["lname"],
            "email" => $seeker["email"],
            "skills" => $seeker["skills"],
            "match_type" => $match_type,
            "matched_count" => $matched_count
        );
    }
}

usort($matched_seekers, function ($a, $b) {
    return $b["matched_count"] - $a["matched_count"];
});

echo json_encode($matched_seekers);
?>