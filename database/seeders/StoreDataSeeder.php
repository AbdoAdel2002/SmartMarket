<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = <<<SQL
SET FOREIGN_KEY_CHECKS = 0;

INSERT INTO branches (id, name, location, is_active, created_at, updated_at)
VALUES
(1, 'المقطم', '18 ش 18', 1, '2026-05-07 19:30:40', '2026-05-08 06:58:08')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
location = VALUES(location),
is_active = VALUES(is_active),
updated_at = VALUES(updated_at);

INSERT INTO categories
(id, name, slug, description, image_url, is_visible, is_direct_product_category, parent_id, created_at, updated_at)
VALUES
(3, 'smart', 'smart', 'قسم المنتجات الذكية والتقنيات الحديثة', 'https://spskills.com/wp-content/uploads/2024/05/101-1215-2-1.png', 1, 0, NULL, '2026-05-08 07:47:08', '2026-05-08 12:26:46'),
(2, 'smart phones', 'smart-phones', 'أحدث الهواتف الذكية عالية الأداء', 'https://www.stuff.tv/wp-content/uploads/sites/2/2026/02/Best-smartphones-Q1-2026-lead.jpg?quality=75', 1, 0, 3, '2026-05-08 07:46:02', '2026-05-08 13:08:37'),
(4, 'Apple', 'apple', 'مجموعة أجهزة Apple الأصلية', 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg', 1, 0, 2, '2026-05-08 07:49:30', '2026-05-09 11:52:59'),
(5, 'iPhone', 'iphone', 'هواتف iPhone الذكية', 'https://www.ookla.com/s/media/2024/11/iPhone-16-5G-Performance-Header-2024.png', 1, 0, 4, '2026-05-08 12:21:37', '2026-05-09 11:52:59'),
(6, 'iphone 17 pro max', 'iphone-17-pro-max', 'iPhone 17 Pro Max', 'https://cdsassets.apple.com/live/7WUAS350/images/tech-specs/iphone-17-pro-17-pro-max-hero.png', 1, 1, 5, '2026-05-08 12:35:29', '2026-05-09 11:52:59'),
(7, 'iPhone case', 'iphone-case', 'جرابات iPhone', 'https://www.girabat.com/static/categories/trendy.png', 1, 1, 6, '2026-05-09 11:06:20', '2026-05-09 12:21:46')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
description = VALUES(description),
image_url = VALUES(image_url),
is_visible = VALUES(is_visible),
is_direct_product_category = VALUES(is_direct_product_category),
parent_id = VALUES(parent_id),
updated_at = VALUES(updated_at);

INSERT INTO products
(id, user_id, name, description, status, slug, category_id, direct_product_category_id, price, compare_at_price, sku, stock_quantity, is_active, featured_image_url, rating, branch_id, created_at, updated_at)
VALUES
(1, 1, 'أزرق عميق', 'ابل آيفون 17 Pro Max 256 جيجابايت أزرق عميق', 'available', 'azrk-aamyk', 6, 6, 85700.00, 102999.00, 'IPH17-PROMAX-SLV-Zero/VC', 30, 1, 'https://m.media-amazon.com/images/I/61bjBijQIXL._AC_SL1500_.jpg', 0.00, 1, '2026-05-08 13:25:33', '2026-05-09 10:48:48'),
(3, 1, 'برتقالي كوني', 'ابل آيفون 17 Pro Max 256 جيجابايت برتقالي كوني', 'available', 'brtkaly-kony', 6, 6, 85700.00, 105999.00, 'IPH17-PROMAX-SLV-ZEROVC1', 50, 1, 'https://m.media-amazon.com/images/I/61yXZ6sG6GL._AC_SL1500_.jpg', 0.00, 1, '2026-05-08 20:26:23', '2026-05-09 10:48:48'),
(4, 1, 'فضي', 'ابل آيفون 17 Pro Max 512 جيجابايت فضي', 'available', 'fdy', 6, 6, 94000.00, 109990.00, 'SKU-Y5O4L77KKK23', 50, 1, 'https://m.media-amazon.com/images/I/61RuWaEMZ6L._AC_SL1500_.jpg', 0.00, 1, '2026-05-08 21:12:20', '2026-05-09 10:48:48'),
(5, 1, 'فيوجن لموبايل آيفون 17 برو ماكس', 'جراب شفاف مضاد للصدمات', 'available', 'fyogn-lmobayl-ayfon-17-bro-maks', 7, 7, 750.00, NULL, 'SKU-Y5YN5JOUUU', 100, 1, 'https://m.media-amazon.com/images/I/71WgEg2O0xL._AC_SL1500_.jpg', 0.00, 1, '2026-05-09 11:10:52', '2026-05-09 11:10:52'),
(6, 1, 'فيوجن لموبايل آيفون 17 برو ماكس مطفي', 'جراب شفاف مطفي مضاد للصدمات', 'available', 'fyogn-lmobayl-ayfon-17-bro-maks-mtfy', 7, 7, 750.00, NULL, 'SKU-N7TLKJKIHL', 100, 1, 'https://m.media-amazon.com/images/I/71jaGpCmEeL._AC_SL1500_.jpg', 0.00, 1, '2026-05-09 11:15:06', '2026-05-09 11:15:06')
ON DUPLICATE KEY UPDATE
name = VALUES(name),
description = VALUES(description),
status = VALUES(status),
price = VALUES(price),
compare_at_price = VALUES(compare_at_price),
stock_quantity = VALUES(stock_quantity),
featured_image_url = VALUES(featured_image_url),
branch_id = VALUES(branch_id),
updated_at = VALUES(updated_at);

INSERT INTO inventories
(id, product_id, branch_id, quantity, low_stock_threshold, created_at, updated_at)
VALUES
(1, 1, 1, 30, 5, '2026-05-08 13:41:17', '2026-05-09 06:34:02'),
(2, 3, 1, 50, 10, '2026-05-08 21:24:56', '2026-05-08 21:24:56'),
(3, 4, 1, 50, 10, '2026-05-08 21:24:56', '2026-05-08 21:24:56'),
(4, 5, 1, 100, 10, '2026-05-09 11:10:52', '2026-05-09 11:10:52'),
(5, 6, 1, 100, 10, '2026-05-09 11:15:06', '2026-05-09 11:15:06')
ON DUPLICATE KEY UPDATE
quantity = VALUES(quantity),
low_stock_threshold = VALUES(low_stock_threshold),
updated_at = VALUES(updated_at);

SET FOREIGN_KEY_CHECKS = 1;
SQL;

        DB::unprepared($sql);
        $this->command->info('Data successfully inserted via StoreDataSeeder!');
    }
}
