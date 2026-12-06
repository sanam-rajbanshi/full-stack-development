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
