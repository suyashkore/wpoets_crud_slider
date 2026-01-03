# WPoets CRUD + Tabs/Slider (Core PHP + MySQL)

This is a core PHP (no framework) solution that implements:
- MySQL CRUD for Tabs (categories) and Slides
- Frontend UI:
  - Desktop: 3-column layout (Tabs → Slider → 1:1 Image)
  - Mobile: Accordion + Slider with background images
- Uses: Bootstrap 5, jQuery, Slick Carousel (CDN)

## Requirements
- PHP 7.4+ (works on PHP 8.x too)
- MySQL 5.7+ / 8.x
- A local server (XAMPP)
## Setup (Local)
1. Create a database (example: `wpoets_assignment`)
2. Import `database.sql`
3. Update DB credentials in `config/config.php`
4. Ensure `uploads/` is writable by your web server
5. Open:
   - Frontend: `/index.php`
   - Admin: `/admin/index.php`

## Notes
- Images are stored under `/uploads/` (with a basic `.htaccess` to prevent PHP execution).
- Sample data uses SVG placeholders under `/assets/img/`.

