## Setup

1. Create a template variable and select `SuperBoxSelect` as input type.
2. In the input options select `Font Awesome Icons` as type.
3. Assign the template variable to your templates.

Only Font Awesome 4.x is supported, because the list of icons is read from the
4.x SCSS file. Versions 5 and later are not supported.

## Output

The template variable saves the CSS class of the selected icon, e.g. `fa-user`.
Multiple icons are separated by two pipe characters, e.g. `fa-user||fa-wrench`.

Your website has to load a Font Awesome stylesheet itself, for example version 4:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
```

Then you can show the icon of a single selection in a template or chunk:

```html
<i class="fa [[*yourTvName]]" aria-hidden="true"></i>
```

If your website uses Font Awesome 5, load its `v4-shims` stylesheet too, so the
saved 4.x class names are shown:

```html
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/v4-shims.min.css">
```

## Input Options

The following additional input options could be set in template variable
settings. They supersede the according defaults in the MODX system settings with
the namespace `superboxfontawesome`:

| Key                                   | Name               | Description                                                    | Default                                                                           |
|---------------------------------------|--------------------|----------------------------------------------------------------|-----------------------------------------------------------------------------------|
| superboxfontawesome.excludeClasses    | Exclude Classes    | Comma-separated list of excluded Font Awesome icon CSS classes. | `ul,li`                                                                           |
| superboxfontawesome.fontawesomePrefix | Font Awesome Prefix| Prefix for a Font Awesome icon CSS class.                      | `fa-`                                                                             |
| superboxfontawesome.fontawesomeUrl    | Font Awesome URL   | URL of the Font Awesome 4.x icons SCSS file.                   | `https://raw.githubusercontent.com/FortAwesome/Font-Awesome/4.x/scss/_icons.scss` |
