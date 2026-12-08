# Kevin Pirnie - WP Theme

[![Last Commit](https://img.shields.io/github/last-commit/kpirnie/wptheme-kevinpirnie?style=for-the-badge&labelColor=000)](https://github.com/kpirnie/wptheme-kevinpirnie/commits/main)
[![License: MIT](https://img.shields.io/badge/License-MIT-orange.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=000)](LICENSE)
[![WordPress](https://img.shields.io/badge/Min.%20WP-7.0-3858e9?logo=wordpress&logoColor=white&style=for-the-badge&labelColor=000)](https://wordpress.org)
[![Kevin Pirnie](https://img.shields.io/badge/-KevinPirnie.com-000d2d?style=for-the-badge&labelColor=000&logoColor=white&logo=data:image/svg%2Bxml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLXdpZHRoPSIxLjgiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+CiAgPGNpcmNsZSBjeD0iMTIiIGN5PSIxMiIgcj0iMTAiLz4KICA8ZWxsaXBzZSBjeD0iMTIiIGN5PSIxMiIgcng9IjQuNSIgcnk9IjEwIi8+CiAgPGxpbmUgeDE9IjIiIHkxPSIxMiIgeDI9IjIyIiB5Mj0iMTIiLz4KICA8bGluZSB4MT0iNC41IiB5MT0iNi41IiB4Mj0iMTkuNSIgeTI9IjYuNSIvPgogIDxsaW5lIHgxPSI0LjUiIHkxPSIxNy41IiB4Mj0iMTkuNSIgeTI9IjE3LjUiLz4KPC9zdmc+Cg==)](https://kevinpirnie.com/)

Personal WordPress theme for [kevinpirnie.com](https://kevinpirnie.com): a dark theme built on Tailwind with a focus on performance.

---


## Homepage hero

Set a static homepage under Settings → Reading. Use Appearance → Homepage Hero to edit the introduction, select a portrait from the Media Library, and set the Projects and Contact button destinations. Edit the rest of the homepage in the page editor.

## Homepage sections

In the page editor, insert **Homepage Sections** from Patterns. It adds Applications, Services, Latest Articles, and CTA Display in order. Select a published CTA in the CTA Display settings, or use Mini Contact Form in that spot.

Set the hero’s Projects button to `#projects` to jump to the Applications block. Set the Contact button to `#contact` for the pattern’s CTA, or point it to the existing contact page. If you use the mini form instead, give it the `contact` anchor in the block settings.

## Applications

Create applications in WordPress under Applications. Use the excerpt for the card description, Featured Image for the screenshot, and Application Options for the product link and icon. Pick an icon from the Sprite Icon dropdown. Set Order to control the sequence.

Add the Applications block to a page and choose its heading, count, order, and optional projects link in the block settings.

## Services

Create services under Services. Use the excerpt for the summary, and Service Options for the icon and optional detail link. Pick an icon from the Sprite Icon dropdown. Set Order to control the sequence.

Add the Services block to any page and choose its heading, count, and order in the block settings.

## Contact forms

Use **Contact Form** for the full form or **Mini Contact Form** for a shorter CTA. Both forms save entries under **Contact Form** and notify the WordPress administration email address. If reCAPTCHA is enabled, configure both v3 keys under **Theme Options**.

## Resume

Assign the **Kevin’s Resume** template in the page editor. The page and print preview share the same body content. Use **Resume Options** to edit the contact details and select a downloadable PDF.

## Styles

WordPress loads the mobile-first base styles directly from `style.css`. Tailwind utilities are built from `assets/css/main.css` using the theme templates and scripts as sources.

To compile the utilities locally:

```sh
npm install
npm run build
```

The build writes `assets/css/theme.min.css`. WordPress loads it when present.

## License

[MIT](LICENSE)
