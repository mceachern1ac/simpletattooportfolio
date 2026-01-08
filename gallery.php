<?php
$dir = "tattooportfolio/tattooimages/"; 
//EVERY IMAGE IN THE TATTOOIMAGES FOLDER WILL BE DISPLAYED IN CHRONOLOGICAL ORDER BY AGE OF IMAGE 
$images = glob($dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);

function get_image_date($file) {
    $exif = @exif_read_data($file);
    if ($exif && isset($exif['DateTimeOriginal'])) {
        return strtotime($exif['DateTimeOriginal']);
    }
    // Fallback to file modification time if EXIF not available
    return filemtime($file);
}

// Sort images by original date (oldest to newest)
usort($images, function($a, $b) {
    return get_image_date($a) - get_image_date($b);
});

// If you want newest to oldest, reverse the subtraction:
usort($images, function($a, $b) {
    return get_image_date($b) - get_image_date($a);
});

foreach($images as $image) {
    $filename = basename($image);
    echo "<div class='grid-item'><img src='tattooportfolio/tattooimages/$filename' alt='Tattoo image'></div>";
}
?>
