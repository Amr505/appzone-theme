=== AppZone Smart Importer ===
Contributors: appzone
Tags: google-play, importer, softdown
Requires at least: 5.8
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later

Imports publicly available Google Play listing information into a draft Software post for the SoftDown theme.

== Installation ==
1. Upload the appzone-smart-importer folder to /wp-content/plugins/.
2. Activate AppZone Smart Importer.
3. Open Software > استيراد تطبيق.
4. Paste a Google Play app URL and submit.
5. Review the generated draft before publishing.

== Notes ==
This plugin creates drafts only. Google Play does not provide a general public API for downloading APK files for arbitrary third-party apps. Version, app size, app icon, and screenshots are imported when Google Play exposes them in its public page data. Some fields may be unavailable depending on the app or locale. APK discovery and signature verification are not included.
