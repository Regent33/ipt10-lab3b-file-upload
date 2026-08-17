<html>
<head>
    <meta charset="utf-8">
    <title>IPT10 Laboratory Activity #3B - File Upload</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css" />
</head>
<body>
<section class="section">
    <div class="container" style="max-width: 720px;">
        <h1 class="title">File Upload</h1>
        <h2 class="subtitle">
            Choose the files you want to upload. Every field is optional - only the files you
            actually pick are uploaded.
        </h2>

        <!-- BUGFIX: the reference <form> had no method, no action and no enctype. Without
             enctype="multipart/form-data" the browser never sends the file bytes, so
             $_FILES arrives empty on the handler. -->
        <form method="POST" action="uploaded.php" enctype="multipart/form-data">

            <div class="card mb-4">
                <div class="card-content">
                    <h3 class="title is-5">Text File</h3>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="text_file" accept=".txt" />
                            <span class="file-cta">
                                <span class="file-label">Choose a .txt file...</span>
                            </span>
                            <span class="file-name">No file selected</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-content">
                    <h3 class="title is-5">PDF File</h3>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="pdf_file" accept=".pdf" />
                            <span class="file-cta">
                                <span class="file-label">Choose a .pdf file...</span>
                            </span>
                            <span class="file-name">No file selected</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-content">
                    <h3 class="title is-5">Audio File</h3>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="audio_file" accept=".mp3" />
                            <span class="file-cta">
                                <span class="file-label">Choose an .mp3 file...</span>
                            </span>
                            <span class="file-name">No file selected</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-content">
                    <h3 class="title is-5">Image File</h3>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="image_file" accept="image/*" />
                            <span class="file-cta">
                                <span class="file-label">Choose an image file...</span>
                            </span>
                            <span class="file-name">No file selected</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-content">
                    <h3 class="title is-5">Video File</h3>
                    <div class="file has-name is-fullwidth">
                        <label class="file-label">
                            <input class="file-input" type="file" name="video_file" accept=".mp4" />
                            <span class="file-cta">
                                <span class="file-label">Choose an .mp4 file...</span>
                            </span>
                            <span class="file-name">No file selected</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="button is-link is-medium">Upload</button>
        </form>
    </div>
</section>

<script>
// Show the chosen filename next to each file input.
document.querySelectorAll('.file-input').forEach(function (input) {
    input.addEventListener('change', function () {
        const label = input.closest('.file').querySelector('.file-name');
        label.textContent = input.files.length ? input.files[0].name : 'No file selected';
    });
});
</script>
</body>
</html>
