=== Web Alchemy Block Hover ===
Contributors: webalchemy
Tags: block styles, hover, animation, block editor, reduced motion
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A gentle hover zoom for selected blocks, with no JavaScript or motion on touch-only devices or in reduced-motion mode.

== Description ==

Give a photograph, cover or group of content a subtle pointer response without adding an animation block, editing a theme or changing the rest of the page. Select **Hover Zoom** in the block's native Styles panel. Supported blocks are Group, Cover, Image and Media & Text.

* Only explicitly styled blocks zoom. There is no site-wide default, scroll animation or hidden content.
* The CSS effect enlarges the block by 2.5% at hover without reflowing the surrounding layout. It leaves keyboard focus and links intact.
* The effect runs only when the primary input supports hover and a fine pointer, and when reduced motion is not requested. Unsupported browsers show the original block.
* A styled block nested inside another styled block does not zoom a second time. Add `wabh-no-hover` to an opted-in block or a parent to disable the effect for that block and those inside it.
* No frontend or editor JavaScript, account, activation, expiry, quota, tracking, external service or new database tables.

Choose this style instead of a different named style on the same block. Theme spacing and overflow still apply, so test on the page where you intend to use it. The plugin does not target classic editor controls, page-builder widgets or WooCommerce product cards automatically.

[WA Premium Motion](https://www.webalchemy.online/produkty/wa-premium-motion/) is a separate commercial product for scroll reveal, press feedback and optional classic WooCommerce integration. No part of that plugin is bundled, required or unlocked here. Administrators can use **Compare Free and Pro** on the Plugins screen to see the differences and separate installation steps.

== Installation ==

1. Install and activate Web Alchemy Block Hover.
2. Open a page or post in the block editor and select a Group, Cover, Image or Media & Text block.
3. In the Styles panel, choose **Hover Zoom** and save. Preview with a mouse or trackpad. Choose the default style to remove the effect.

== Frequently Asked Questions ==

= Does it change every block? =

No. It changes only blocks styled with Hover Zoom. Selecting it does not alter the block's text, links or media.

= Can I remove motion from a section? =

Yes. In the block editor's Advanced panel, put `wabh-no-hover` in Additional CSS class(es) on the styled block or a container around it. If an opted-in parent is zooming, disable the preset on that parent to keep the entire section still.

= Does it animate when a keyboard user tabs to a link? =

The effect is pointer hover only. It does not add focusable elements, suppress focus indicators or require hovering to reveal anything.

= What happens when I deactivate the plugin? =

The stylesheet and editor preset are removed. The content remains intact. WordPress may retain the inert style class in saved blocks; choose another style before deactivation to remove it.

== Changelog ==

= 1.0.1 =
Add an optional Free and Pro comparison on the Plugins screen. Hover styles and motion preferences are unchanged.

= 1.0.0 =
Initial release: opt-in block hover zoom, nested-block and subtree guards, pointer and reduced-motion support.

== Copyright ==

Copyright 2026 Web Alchemy. GPLv2 or later. All source is included and readable. No build step or third-party libraries.
