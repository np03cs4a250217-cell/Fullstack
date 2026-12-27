<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

// Reads the posted form and returns [values, errors]
function readModuleForm() {
    $data = [
        'module_title'   => trim($_POST['module_title'] ?? ''),
        'description'    => trim($_POST['description'] ?? ''),
        'level'          => $_POST['level'] ?? '',
        'duration_weeks' => trim($_POST['duration_weeks'] ?? ''),
    ];
    $errors = [];
    if ($data['module_title'] === '' || mb_strlen($data['module_title']) > 100) {
        $errors[] = 'Title is required (100 characters at most).';
    }
    if (mb_strlen($data['description']) > 1000) {
        $errors[] = 'Description must be 1000 characters at most.';
    }
    if (!in_array($data['level'], LEVELS, true)) {
        $errors[] = 'Choose a level.';
    }
    $range = ['options' => ['min_range' => 1, 'max_range' => 52]];
    if (filter_var($data['duration_weeks'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Weeks must be a whole number from 1 to 52.';
    }
    return [$data, $errors];
}
