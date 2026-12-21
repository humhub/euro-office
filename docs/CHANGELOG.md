Changelog
=========

1.0.4 (Unreleased)
------------------
- Enh: Automated code refactoring for HumHub 1.19 using Rector
- Fix: Restore the standard Codeception unit test actor for PHPUnit 11 compatibility

1.0.3 (December 17, 2026)
-------------------------
- Enh: Option to disable SSL certificate verification for requests to the document server
- Fix: Never reveal the configured JWT secret on the configuration page
- Fix: Load and save documents while the maintenance mode is enabled
- Fix: Module image missing in the modules overview

1.0.2 (November 9, 2026)
------------------------
- Fix: Page reload by HumHub before 1.20 on CSP violations while opening the editor

1.0.1 (November 9, 2026)
------------------------
- Enh: View PDF files read-only, if the PDF Viewer module is not enabled
- Fix: Load the document server script with the CSP nonce of the page

1.0.0 (November 9, 2026)
------------------------
- Enh: Initial release
