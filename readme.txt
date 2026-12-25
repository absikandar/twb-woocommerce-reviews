=== TWB Woocommerce Reviews ===
Contributors: absikandar
Tags: woocommerce review, reviews, testimonials, e-commerce, product review
Donate link: https://buy.wppatch.com/l/twb-woocommerce-reviews
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Display WooCommerce product reviews anywhere with a shortcode, in a slider, list or masonry layout.

== Description ==

This plugin lets you add WooCommerce product reviews to any page or post using a shortcode. You can show reviews from specific products, exclude specific reviews, limit the number of reviews displayed and more. There are three layouts: Slider, List and Masonry. The plugin is responsive and easily customizable.

**Use the following shortcode to display reviews from all products:**

`[twb_wc_reviews]`

Allowed attributes:

*   product_id = Single product ID or comma separated list of IDs to display reviews from.
*   number = To limit the number of reviews displayed.
*   exclude = Exclude specific review/s by review ID.
*   exclude_product = Exclude all reviews from a specific product or a number of products (comma separated list of product IDs).

`[twb_wc_reviews product_id="" number="" exclude="" exclude_product=""]`

**The following shortcode will display up to 5 reviews from products with IDs 57,61,78**

`[twb_wc_reviews product_id="57,61,78" number="5"]`

**Similarly, the following shortcode will exclude reviews with IDs 2,6,10 and exclude all reviews from the products with IDs 45,55,12**

`[twb_wc_reviews exclude="2,6,10" exclude_product="45,55,12"]`

**To add in a theme template, use the code below**

`<?php echo do_shortcode('[twb_wc_reviews]'); ?>`

And with attributes

`<?php echo do_shortcode('[twb_wc_reviews product_id="" number="" exclude="" exclude_product=""]'); ?>`

**There are three layouts: Slider, List and Masonry**

Slider layout includes:

* Slide Effect
* Fade Effect

List layout includes:

* One Column / Full Width Layout
* Two Columns Layout
* Three Columns Layout

Masonry layout includes:

* Two Columns Layout
* Three Columns Layout

**More options**

* Show or hide the product image, product name, star rating, author avatar, author name and review date.
* Limit the number of words shown in each review.
* Show reviews in random order.
* Choose the background and text colors.

The plugin's CSS and JavaScript only load on pages that show the reviews, so the rest of your site stays fast.

**Please rate if you like it :)**

== Installation ==

1. Install and activate the plugin. WooCommerce must be installed and active.
2. Go to Settings > TWB Woocommerce Reviews and choose your layout and display options.
3. Add the `[twb_wc_reviews]` shortcode to any page or post. See the Description tab for all shortcode attributes.

== Frequently Asked Questions ==

= How do I find a product ID or a review ID? =

Go to Products > All Products and hover over a product: its ID is shown under the product name. For review IDs, go to Products > Reviews and hover over a review's Edit link: the ID is the number at the end of the link (c=123).

= Why are some reviews not showing? =

Only approved reviews on published products are shown. Reviews waiting for moderation appear after you approve them. Replies to reviews are not shown.

= Why do I see a "no reviews" message? =

The shortcode found no approved reviews for the products you selected. This message is only visible to logged-in editors; visitors see nothing.

= How do I change the look of the reviews? =

Use the color and layout options under Settings > TWB Woocommerce Reviews. For anything more, add your own CSS under Appearance > Customize > Additional CSS.

= Is the plugin compatible with WooCommerce HPOS? =

Yes. The plugin only reads product reviews and is compatible with High-Performance Order Storage (HPOS) and the Cart & Checkout blocks.

= Can you add a custom feature for my store? =

Yes. Get in touch at [wppatch.com](https://wppatch.com/contact/).

== Screenshots ==
1. Screenshot
2. Screenshot
3. Screenshot
4. Screenshot
5. Masonry Layout
6. Admin 1
7. Admin 2
8. Comments Order by Random

== Changelog ==

= 2.1.0 =
* New: Redesigned settings page with grouped sections, a shortcode reference and help links.
* New: Declared compatibility with WooCommerce High-Performance Order Storage (HPOS) and the Cart & Checkout blocks.
* Improvement: CSS and JavaScript now only load on pages that show the reviews shortcode.
* Improvement: "Randomize" now picks random reviews from all matching reviews when a number limit is set, instead of shuffling the newest ones.
* Improvement: The "no reviews" message is now only shown to logged-in editors.
* Fix: Leaving "Limit review text" empty now shows the full review text (it was cut at 500 words).
* Fix: "Reset to default settings" now applies straight away, without reloading the page.
* Fix: The slider script now loads jQuery when the theme does not.
* Fix: Previously saved Custom CSS is no longer deleted when settings are saved.
* Fix: Help texts on the settings page now appear next to the right fields.
* Security: The settings page now uses the manage_options capability, and layout values are validated on save.
* Update: Requires WordPress 6.5 and PHP 7.4. Tested with WordPress 7.2 and WooCommerce 11.4.

= 2.0.0 =
* Fix: Revised whole plugin code to meet latest WordPress coding standards.
* Fix: Masonry columns issue fixed.
* Fix: External libraries are now packaged within the plugin.
* Fix: Translation string updates.
* Fix: Compatibility with WordPress 7.0.
* Fix: A large number of minor fixes / updates are included in this version.


= 1.7.8 =

* Fix: Cross Site Request Forgery (CSRF) => Thanks to Nguyen Xuan Chien


= 1.7.7 =

* Plugin is now Translation Ready
* Compatibility check with WordPress 6.6.2

= 1.7.6 =

* Vulnerability Fix - Cross Site Scripting (XSS)
* Revision of all code and escaping and sanitizing of all input fields.
* Removal of Custom CSS support. Use WP Default Customizer > Custom CSS from now on.
* Optimization of js code.

= 1.7.5 =

* Addition - Added functionality to order comments by random.

= 1.7.4 =

* Removed - the_content() filter from review content that caused issues in Elementor's edit mode.
* Addition - Conditional check so that shortcode only render on frontend.

= 1.7.3 =

* Fixed - Multisite compatibility.

= 1.7.2 =

* Fixed - Bug Fixed.
* NEW - Added option to reset plugin settings.


= 1.7.1 =

* Fixed - Extra space below review text fixed.

= 1.7 =

* NEW - PHP 7+ Compatibility
* NEW - WP 5.5.2 Compatibility
* Fixed - Gutter width issue fixed for Masonry layouts.
* Fixed - Some CSS Issues.

= 1.6 =

* NEW - Option added to limit the number of words for review text.
* Fixed - Responsive issues


= 1.5 =

* NEW - Masonry Layout Added.
* NEW - Added support for product name
* NEW - Added support for product image
* NEW - Added support for removing product link from name and image
* NEW - Added support for removing link from the review text
* Compatibility check with WordPress version 4.6.1
* Bugs fixings and general improvements (CSS, PHP, JS)


= 1.4 =

* Added support to limit the number of reviews displayed.
* Added support to exclude specific product reviews.
* Added support to exclude specific reviews.
* Compatibility check with WordPress version 4.5
* Bugs fixings and general improvements


= 1.3 =

* Rearranged all the elements on reviews.
* Added Product Name Field
* Optimized overall plugin code
* CSS Improvements
* Bugs fixings and general improvements


= 1.2 =

* Added three new column layouts
* Added Slider Fade Effect
* Optimized overall plugin code
* Bugs fixings and general improvements

= 1.1 =
* Added support to control slider speed if slider layout is selected

= 1.0 =
* Just released

== Upgrade Notice ==

= 2.1.0 =
Redesigned settings page, faster page loads and several fixes. Note: if "Limit review text" is empty, reviews now show in full instead of being cut at 500 words.
