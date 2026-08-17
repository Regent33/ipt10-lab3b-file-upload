<?php

// BUGFIX: the reference had no method guard at all.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// BUGFIX: the reference used getcwd(), which is the web server's working directory
// and not necessarily this folder. __DIR__ always points at this file's folder.
$upload_directory = __DIR__ . '/uploads/';
$relative_path    = 'uploads/';

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

// Move one uploaded file into uploads/ and return its filename, or null if the field
// was left blank, failed, or has an extension we do not accept.
function upload_file($field, $allowed_extensions) {
    // BUGFIX: the reference never checked the error code, so a blank field still went
    // through move_uploaded_file() and printed "Failed to upload file".
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // basename() drops any folder part the browser sent, so a name like
    // "../../index.php" cannot escape the uploads folder.
    $filename  = basename($_FILES[$field]['name']);
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // The accept="..." attribute in the form is only a hint to the file picker, so the
    // real check has to happen here on the server.
    if (!in_array($extension, $allowed_extensions)) {
        return null;
    }

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/uploads/' . $filename)) {
        return null;
    }

    return $filename;
}

// Did the user actually pick anything? Counted here so it stays correct no matter how
// many upload fields the form has.
$picked_a_file = false;
foreach ($_FILES as $file) {
    if ($file['error'] === UPLOAD_ERR_OK) {
        $picked_a_file = true;
    }
}

// Handle Text File
$text_file = upload_file('text_file', ['txt']);

// Handle PDF File
$pdf_file = upload_file('pdf_file', ['pdf']);

// Handle Audio File
$audio_file = upload_file('audio_file', ['mp3']);

// Handle Image File
$image_file = upload_file('image_file', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Handle Video File
$video_file = upload_file('video_file', ['mp4']);
?>
<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3B - Uploaded Files</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
</head>
<body>
<section class="section">
    <div class="container" style="max-width: 720px;">
        <h1 class="title">Uploaded Files</h1>

        <?php if ($text_file): ?>
        <div class="card mb-5">
            <div class="card-content">
                <h3 class="title is-5">Text File</h3>
                <p class="is-size-7 has-text-grey mb-3"><?php echo htmlspecialchars($text_file); ?></p>
                <!-- BUGFIX: the reference called file_get_contents($file, 'r') - the second
                     argument is a use_include_path flag, not a mode string. -->
                <textarea class="textarea" rows="15" readonly><?php
                    echo htmlspecialchars(file_get_contents($upload_directory . $text_file));
                ?></textarea>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($pdf_file): ?>
        <div class="card mb-5">
            <div class="card-content">
                <h3 class="title is-5">PDF File</h3>
                <p class="is-size-7 has-text-grey mb-3"><?php echo htmlspecialchars($pdf_file); ?></p>
                <!-- Reference: https://www.w3docs.com/snippets/html/how-to-embed-pdf-in-html.html -->
                <embed src="<?php echo $relative_path . rawurlencode($pdf_file); ?>"
                       type="application/pdf" width="100%" height="600px" />
            </div>
        </div>
        <?php endif; ?>

        <?php if ($audio_file): ?>
        <div class="card mb-5">
            <div class="card-content">
                <h3 class="title is-5">Audio File</h3>
                <p class="is-size-7 has-text-grey mb-3"><?php echo htmlspecialchars($audio_file); ?></p>
                <!-- Reference: https://www.w3schools.com/html/html5_audio.asp -->
                <audio controls style="width: 100%;">
                    <source src="<?php echo $relative_path . rawurlencode($audio_file); ?>" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($image_file): ?>
        <div class="card mb-5">
            <div class="card-content">
                <h3 class="title is-5">Image File</h3>
                <p class="is-size-7 has-text-grey mb-3"><?php echo htmlspecialchars($image_file); ?></p>
                <figure class="image">
                    <img src="<?php echo $relative_path . rawurlencode($image_file); ?>"
                         alt="<?php echo htmlspecialchars($image_file); ?>" />
                </figure>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($video_file): ?>
        <div class="card mb-5">
            <div class="card-content">
                <h3 class="title is-5">Video File</h3>
                <p class="is-size-7 has-text-grey mb-3"><?php echo htmlspecialchars($video_file); ?></p>
                <!-- Reference: https://www.w3schools.com/html/html5_video.asp -->
                <video controls style="width: 100%;">
                    <source src="<?php echo $relative_path . rawurlencode($video_file); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!$picked_a_file): ?>
        <div class="notification is-warning">You did not select any file to upload.</div>
        <?php endif; ?>

        <a class="button is-link" href="index.php">Upload more files</a>
    </div>
</section>
</body>
</html>
