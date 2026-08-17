# IPT10 Laboratory Activity #3B — Uploading Files in PHP + Git Branching

Ralph Rainer E. Lacanlale — 3rd Year BSIT

A PHP form that uploads multiple different files, plus a handler page that stores them and
displays each one in the way that suits its type.

## Files

| File | Role |
| --- | --- |
| `index.php` | The upload form. `method="POST"`, `enctype="multipart/form-data"`, one card per file type. |
| `uploaded.php` | Moves each uploaded file into `uploads/` and renders it on the page. |
| `uploads/` | Where the uploaded files land. Its contents are git-ignored. |

## How to run

Drop the folder into your web root (e.g. `C:\xampp\htdocs\ipt10-lab3b-file-upload`), start
Apache, then open <http://localhost/ipt10-lab3b-file-upload/index.php>.

Make sure the `uploads/` folder is writable by the web server.

## Branch plan

This activity is also a git branching exercise. Each file type is developed on its own branch
off `main`, then all four are merged back into `main`:

| Branch | Adds |
| --- | --- |
| `pdf-file-upload` | `.pdf` input, displayed with an `<embed>` viewer |
| `audio-file-upload` | `.mp3` input, displayed with `<audio controls>` |
| `image-file-upload` | image input, displayed with `<img>` |
| `video-file-upload` | `.mp4` input, displayed with `<video controls>` |

## Bugs found in the reference code and how I fixed them

| # | File | Bug | Fix |
| --- | --- | --- | --- |
| 1 | `index.php` | The `<form>` had **no `enctype="multipart/form-data"`**, so the browser never sends the file bytes and `$_FILES` arrives empty. | Added the enctype. |
| 2 | `index.php` | The `<form>` had no `method` and no `action`, so it defaulted to `GET` back to itself. | Added `method="POST" action="uploaded.php"`. |
| 3 | `uploaded.php` | `getcwd()` is the web server's working directory, not this folder. | Changed to `__DIR__`. |
| 4 | `uploaded.php` | `file_get_contents($file, 'r')` — the second argument is a `use_include_path` **flag**, not a mode string. | Dropped the second argument. |
| 5 | `uploaded.php` | No check on `$_FILES[...]['error']`, so a failed or skipped upload still tried to move a file. | Checks `UPLOAD_ERR_NO_FILE` and `UPLOAD_ERR_OK`. |
| 6 | `uploaded.php` | Ended with `var_dump($_FILES); exit;`, dumping debug output instead of the page. | Removed; the page now renders properly. |
| 7 | `uploaded.php` | Only the `accept` attribute restricted the file type — that is client-side only and trivially bypassed. | Added a server-side extension whitelist per field. |

## What I learned

_(filled in after the merges — see the final commit on `main`)_
