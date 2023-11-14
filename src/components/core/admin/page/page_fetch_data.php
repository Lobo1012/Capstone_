<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/page.php';

$page_data = fetchPageData($pdo);
$page_brand = '';
$page_title = '';
$page_hero = '';
$page_about = '';
$page_photo = '';
$about_photo_b = '';
$about_photo_a = '';

// Fetch page brand.
if (!empty($page_data) && isset($page_data[0]['brand'])) {
    $page_brand = $page_data[0]['brand'];
}

// Fetch page title.
if (!empty($page_data) && isset($page_data[0]['title'])) {
    $page_title = $page_data[0]['title'];
}

// Fetch page hero.
if (!empty($page_data) && isset($page_data[0]['hero'])) {
    $page_hero = $page_data[0]['hero'];
}

// Fetch page about.
if (!empty($page_data) && isset($page_data[0]['about'])) {
    $page_about = $page_data[0]['about'];
}

// Fetch page photo.
if (!empty($page_data) && isset($page_data[0]['brand_photo'])) {
    $page_photo = $page_data[0]['brand_photo'];
}

// Fetch page photo.
if (!empty($page_data) && isset($page_data[0]['about_photo_a'])) {
    $about_photo_a = $page_data[0]['about_photo_a'];
}

// Fetch page photo.
if (!empty($page_data) && isset($page_data[0]['about_photo_b'])) {
    $about_photo_b = $page_data[0]['about_photo_b'];
}