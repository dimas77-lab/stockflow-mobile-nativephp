<?php

/**
 * Native UI — Theme Tokens
 *
 * Published via `php artisan vendor:publish --tag=native-ui-config`.
 * Edit to customize your app's visual identity in one place.
 *
 * For dynamic per-tenant theming, use Native\Mobile\UI\Theme::merge([...])
 * from a service provider. Runtime merges deep-merge on top of these values.
 *
 * Decision log: /docs/NATIVE-UI-REWRITE-PLAN.md (D — theme layer)
 */

return [

    /*
    |---------------------------------------------------------------------------
    | Theme
    |---------------------------------------------------------------------------
    |
    | Color tokens (open-ended map), 4 radii, 4 font sizes, font family.
    |
    | "on-X" means "color of content placed ON a surface of color X"
    |   — i.e., text/icons on that background.
    |
    | The token map is OPEN-ENDED: add any key your design needs (e.g. a
    | `warning` pair) to both blocks and `bg-theme-warning` /
    | `text-theme-on-warning` / `border-theme-warning` resolve immediately.
    | Theme classes also accept opacity modifiers — `bg-theme-primary/15`
    | is the tonal-fill idiom (the alpha applies to the dark companion
    | too). In PHP (layout chrome builders, dynamic styling) read tokens
    | with the appearance-aware `theme()` helper: `theme('primary')`.
    |
    | Color tokens accept:
    |   - CSS hex: '#B91C1C', '#F00', or with alpha '#8B5CF680' (#RRGGBBAA)
    |   - Tailwind palette names: 'red-300', 'orange-800'
    |   - Opacity modifiers on either: 'red-300/20', '#8B5CF6/50'
    |
    | Dark mode is auto-derived from `light` when `dark` is not set. To opt
    | into explicit dark tokens, fill out the `dark` block.
    |
    | The default pairs meet WCAG AA (4.5:1) — if you customize, keep each
    | `on-*` color at 4.5:1 contrast against its background token.
    |
    */

    'theme' => [

        'light' => [
            // Matches the StockFlow web app (shadcn zinc / monochrome palette).
            'primary' => '#18181B',
            'on-primary' => '#FAFAFA',

            'secondary' => '#52525B',
            'on-secondary' => '#FFFFFF',

            // Surface = cards, sheets, dialogs. Background = page root.
            'surface' => '#FFFFFF',
            'on-surface' => '#18181B',
            'background' => '#FAFAFA',
            'on-background' => '#18181B',

            // Surface variant = filled text fields, muted tonal surfaces.
            // on-surface-variant = muted label/hint text on those surfaces.
            'surface-variant' => '#F4F4F5',
            'on-surface-variant' => '#71717A',

            // Text-field container, for the OUTLINED variant. Both are unset
            // on purpose, and unset means "transparent box, Material 3
            // defaults inside" — the outlined field then reads as whatever is
            // behind it, which is correct on a plain page and invisible on a
            // colored one. Declare the pair to give the field a body of its
            // own:
            //
            //   'input-fill' => '#FFFFFF',
            //   'on-input'   => '#0F172A',
            //
            // `on-input` recolors everything drawn INSIDE the box — typed
            // text, placeholder, icons, prefix/suffix — so declare it
            // alongside any fill dark enough to swallow the default grays.
            // The label and supporting text sit outside the box and keep
            // taking their color from the surface behind it.

            // Outline = neutral borders (text fields, dividers, cards).
            'outline' => '#E4E4E7',
            'outline-variant' => '#F4F4F5',

            // Destructive actions — maps to `variant="destructive"` on components.
            'destructive' => '#DC2626',
            'on-destructive' => '#FFFFFF',

            // Success / "safe to proceed" — confirmations, verified badges.
            'success' => '#15803D',
            'on-success' => '#FFFFFF',

            // Tertiary accent — confirmed / in-progress badges.
            'accent' => '#52525B',
            'on-accent' => '#FFFFFF',
        ],

        'dark' => [
            'primary' => '#FAFAFA',
            'on-primary' => '#18181B',

            'secondary' => '#A1A1AA',
            'on-secondary' => '#18181B',

            'surface' => '#18181B',
            'on-surface' => '#FAFAFA',
            'background' => '#09090B',
            'on-background' => '#FAFAFA',

            'surface-variant' => '#27272A',
            'on-surface-variant' => '#A1A1AA',

            'outline' => '#3F3F46',
            'outline-variant' => '#27272A',

            'destructive' => '#EF4444',
            'on-destructive' => '#18181B',

            'success' => '#22C55E',
            'on-success' => '#052E16',

            'accent' => '#A1A1AA',
            'on-accent' => '#18181B',
        ],

        // Corner radii (points / dp) — 10dp matches --radius: 0.625rem on web.
        'radius-sm' => 4,
        'radius-md' => 8,
        'radius-lg' => 10,
        'radius-full' => 9999,

        // Font size scale (points / sp).
        'font-sm' => 14,
        'font-md' => 16,
        'font-lg' => 20,
        'font-xl' => 24,

    ],

    /*
    |---------------------------------------------------------------------------
    | Fonts
    |---------------------------------------------------------------------------
    |
    | Semantic names for bundled fonts (resources/fonts/ file tokens, minus
    | the extension). Use an alias anywhere a font token works — the `font`
    | attribute (`font="accent"`), chrome ->font() builders, or the layout
    | $font property. The `default` alias is the app-wide default font:
    | 'System' resolves to the platform face (San Francisco on iOS, Roboto
    | on Android); set a bundled token to apply it everywhere. Download one
    | with `php artisan native:font Inter --default`. Per-element `font`
    | attributes and font-serif / font-mono classes still win over the default.
    |
    | Weights: a family's `-Regular` token (or its bare family name, e.g.
    | 'Inter') follows the font-medium / font-semibold / font-bold classes by
    | drawing the sibling file bundled for that weight — Inter-Medium,
    | Inter-SemiBold, Inter-Bold — the names `native:font` downloads. A missing
    | weight uses the nearest bundled one; a variable font moves along its
    | weight axis instead. Any other face ('Inter-Bold') is drawn as named.
    |
    |   'fonts' => [
    |       'default' => 'Inter-Regular',
    |       'accent'  => 'DynaPuff-Regular',
    |   ],
    |
    */

    'fonts' => [
        'default' => 'System',
    ],

];
