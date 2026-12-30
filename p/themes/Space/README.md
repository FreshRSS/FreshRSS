# Space

A light and dark theme for [FreshRSS](https://freshrss.org), with Saturn, a rocket and a small moon in the sidebar, and Voyager next to the articles on wide screens.

![Space theme](thumbs/original.png)

Space follows the system’s light or dark appearance while **Settings → Display → Automatic dark mode** is set to **Auto** (the default).

## Customise

The colours and drawings are CSS variables, which can be changed with the *User CSS* extension. For example, to hide Saturn and Voyager:

```css
:root { --space-sidebar-art: none !important; }
#global, #stream.normal { background-image: none !important; }
```

## Known limitations

- The bundled fonts cover Western European languages. Other alphabets use the system fonts.

## Licence

Same licence as FreshRSS, except for the fonts, which are under the [SIL Open Font License 1.1](fonts/OFL.txt):
Nunito, and Space Titles, a renamed subset of a typeface by Brian J. Bonislawsky (Astigmatic).
