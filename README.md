# direach
![screenshot of the direach theme](screenshot.png)

Direach (from the Irish _díreach_, meaning direct) is a WordPress theme inspired by the 
Reader mode in the Safari web browser. It is licensed under the GPL v2 or later and is based
on the [Underscores base theme](http://underscores.me) theme by [Automattic](http://automattic.com/)

Blog post: http://thomas.bibby.ie/announcing-direach-a-new-wordpress-theme-aimed-at-readers/

## Version 1.1.0: Atkinson Hyperlegible and readability updates

- Body text is set in [Atkinson Hyperlegible Next](https://www.brailleinstitute.org/freefont/)
  and code in Atkinson Hyperlegible Mono, both by the Braille Institute. The fonts are
  bundled in `fonts/` (SIL Open Font License 1.1), so no requests go to a font CDN.
- Nothing is smaller than 16px. Menus, post meta, previous/next links, footer, tables,
  comments and buttons used to shrink to as little as 11.5px.
- Lines are about 66 characters long on wide screens.
- Links inside text are underlined, so colour isn't the only thing that marks them out.
- Captions, quotes and widget dates are upright rather than italic.
- On phones, text no longer wraps around left- or right-aligned images.
- The block editor uses the same fonts and styles as the site.
- Dark mode, following the reader's system setting.
- A `theme.json` declares the fonts (WordPress loads them on the site and in the editor),
  a colour palette, and editor font sizes that start at 16px. Requires WordPress 6.6 or later.
