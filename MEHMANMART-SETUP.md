# Mehman Mart setup

The local SQLite storefront has been updated with four menu categories, twelve subcategories and twelve sample products. Existing products and order records are retained. Older category links are hidden from the header, sidebar and homepage category sections.

Product artwork is illustrative. Prices and inventory are sample values. Replace these from Products in the admin panel before accepting sales.

For a server using the supplied MySQL backup:
1. Restore greenbel_data_2026-12-15.sql into the intended database.
2. Upload the updated application and public assets, including public/assets/mehmanmart and public/build.
3. Run `php artisan db:seed --class=MehmanMartCatalogSeeder --force` against that database. Alternatively import database/updates/mehmanmart-catalog.sql after restoring the backup. Use one method.
4. Run `php artisan optimize:clear`.

The original supplied SQL backup is unchanged. The companion SQL is based on its schema; execution was verified with the Laravel seeder on local SQLite, not a MySQL server. Seeder repeat runs preserve edited sample product prices and stock. Category navigation settings and store branding are reapplied.

Local preview: http://127.0.0.1:8770
Validation: Vite production build; wishlist unit tests; category UI and visibility regression tests; browser checks for wishlist results, Add to Cart and Buy Now checkout navigation. No order was placed.

Media update: The catalog now uses licensed category-related reference photographs. Credits are published at /image-credits.html. Three generated campaign banners are included in public/assets/mehmanmart/banners, with the creative brief and original PNGs. Run MehmanMartMediaSeeder to update an already-seeded installation. Fresh MehmanMartCatalogSeeder runs include media setup automatically. For SQL installation, apply mehmanmart-media.sql after mehmanmart-catalog.sql. Prices and stock remain sample values.

Final refinements: centered category navigation, full-frame card photographs, larger bold product names and compact price spacing. Admin sidebar and storefront accents use maroon, black and white. Dedicated favicon: /assets/mehmanmart/favicon.png. Run MehmanMartExpansionSeeder to add three sample entries each to Personal Care and Fashion and update the favicon. Fresh catalog seeding also includes this expansion. Checkout/success workflow tests pass; route audit follows canonical slug redirects. Final visual recheck unavailable because browser access is disabled in this chat.

Current visual theme: red (#ef171c), black (#191919), white, and neutral gray. Header, calls to action, prices, discounts, mobile navigation and administration accents updated. Product titles use 14px mobile / 15px desktop with balanced line height; section headings are responsive. Original campaign artwork retains its photographed maroon objects. Avatar files missing from local storage now fall back to user initials.
