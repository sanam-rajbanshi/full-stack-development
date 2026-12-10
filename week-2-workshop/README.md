<<<<<<< HEAD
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
=======
# Fieldnotes — Student Learning Resource Platform

A responsive, static student learning platform built with **HTML5 and CSS3 only**.

## Files
- `index.html` — semantic page structure and content
- `style.css` — visual design, Flexbox, CSS Grid and responsive breakpoints

## Run locally
1. Extract the ZIP.
2. Open `index.html` in a modern browser.
3. For a local server (optional), run `python -m http.server 8000` in this folder and visit `http://localhost:8000`.

## Workshop requirements covered
- Semantic elements: `header`, `nav`, `main`, `section`, `article`, `aside`, `footer`, `figure`, `figcaption`
- Section navigation links, meaningful content, headings, paragraphs, lists and external learning links
- Multiple images with descriptive alt text
- HTML5 video and audio elements with controls
- Flexbox for header navigation, hero actions, headings, footer and other component alignment
- CSS Grid for hero, topic cards, resource/sidebar layout, media and weekly plan layouts
- Responsive CSS media queries for desktop, tablet and mobile
- Hover states, accessible skip link, focus-friendly native controls and reduced-motion support

## Media and external resources
Images are loaded from Unsplash; the sample video is hosted by MDN; the music sample is hosted by SoundHelix. Internet access is required for those media. External learning links point to Khan Academy, PhET, MDN and OpenLearn.

## Deploy to the BIC student server
From inside the extracted project folder, run the workshop command (replace the username):

```bash
scp -P 50222 -r . YOUR_USERNAME@fullstack.bicnepal.edu.np:~/workshops/week1/
```

Check the Student Guide: https://fullstack.bicnepal.edu.np/guide

If your course requires the files to be inside a specific `week1` directory, upload the contents of this project folder to that directory.
>>>>>>> 5cdc16cccfd484aa8f056e198c097e92b61fc3c5
