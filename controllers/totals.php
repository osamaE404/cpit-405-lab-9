<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/../models/totals.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode(studentTotals(), JSON_THROW_ON_ERROR);
