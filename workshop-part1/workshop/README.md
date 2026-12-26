# Fieldnotes — Week 2 PHP Workshop

A dark, editorial redesign inspired by the supplied reference: near-black background, restrained lime accents, oversized typography, thin dividers, and real student/learning photography. The layout is responsive for desktop and mobile.

## Run locally

1. Extract the ZIP into a new folder.
2. Open that folder in Command Prompt / Terminal.
3. Run `php -S localhost:8000`.
4. Open `http://localhost:8000` in your browser.

Keep `index.php`, `functions.php`, and `style.css` together in the same folder.

## Media and image sources

This version uses real photography hosted by Unsplash, a real student-study video from Pexels, and an ambient audio player hosted by the Internet Archive. An internet connection is required for these remote media sources to load. The video has native browser controls; the audio uses the Archive's embedded player. If you deploy the site to the BIC student server, ensure the server/browser can reach these external media hosts.

- Photos: Unsplash image CDN — https://unsplash.com/license
- Video: Pexels, “Man Using a Laptop in a Library” — https://www.pexels.com/video/man-using-a-laptop-in-a-library-5939926/ — https://www.pexels.com/license/
- Audio: Internet Archive, “Calm Pills” — https://archive.org/details/CalmPills — check the item page for its current rights/usage details before redistribution.

## Week 2 PHP requirements

- `index.php` contains the learning resource array.
- Repeated resource cards are rendered with `foreach`.
- Array operations are demonstrated through `array_filter`, `array_map`, and `array_reduce` in the reusable functions.
- `functions.php` contains the reusable functions and is loaded with `require_once`.
- Resource titles, descriptions, image paths, alt text, categories, and resource links are stored as array data.

## Notes

The external photos/video/audio require internet access. If your student server blocks third-party media domains, download appropriately licensed copies from the linked source pages and update the URLs to local paths under an `assets/` directory.
