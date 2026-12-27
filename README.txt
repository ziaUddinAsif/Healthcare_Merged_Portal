HEALTHCARE PORTAL - MERGED MAIN MENU

Run the project through XAMPP: place this folder inside htdocs, start Apache, then open http://localhost/Healthcare_Merged_Portal/

Main menu links to:
- patient/index.php
- doctor/index.php
- receptionist/index.php
- admin/index.php

Important: this package preserves the uploaded portal files in separate folders. Only copied filenames were normalized where necessary (for example index(1).php -> receptionist/index.php and script(1).js -> doctor/script.js). Original uploads were not overwritten.

Some required source files were not uploaded:
1) Patient: profile.php and booking.php
2) Admin: model and controller PHP files, plus view/layout/header.php and footer.php
See each portal's MISSING_FILES.txt.

Database configs are separate per portal and still point to their original database names. The portals will not share data unless their database configurations/schema are intentionally aligned.
