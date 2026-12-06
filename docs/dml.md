# DML (Seed Data)

```sql
USE shop_core;

-- Members
INSERT INTO members (email, password_hash, full_name, phone, status)
VALUES
  ('alice@example.com', '$2y$10$abcdefghijklmnopqrstuv1234567890abcdefghijklmnopqrstuv', 'Alice Chen', '13800000001', 1),
  ('bob@example.com',   '$2y$10$mnopqrstuvwxyzabcd1234567890abcdefghijklmnopqrstuvwx', 'Bob Wang',   '13800000002', 1);

-- Products
INSERT INTO products (sku, product_name, short_desc, detail_desc, price, stock_qty, status, image_url)
VALUES
  ('SKU-1001', 'Cotton T-Shirt', 'Breathable basic T-shirt', '100% cotton daily wear T-shirt', 79.00, 120, 1, '/media/catalog/product/sku-1001.jpg'),
  ('SKU-1002', 'Slim Jeans', 'Stretch slim fit jeans', 'Slim silhouette with elastic fabric', 199.00, 80, 1, '/media/catalog/product/sku-1002.jpg'),
  ('SKU-1003', 'Running Shoes', 'Lightweight running shoes', 'Mesh upper and cushioned sole', 359.00, 60, 1, '/media/catalog/product/sku-1003.jpg'),
  ('SKU-1004', 'Canvas Backpack', 'Everyday city backpack', 'Multi-pocket structure with laptop sleeve', 249.00, 45, 1, '/media/catalog/product/sku-1004.jpg'),
  ('SKU-1005', 'Insulated Bottle', '500ml stainless bottle', 'Double-wall insulation for hot/cold drinks', 99.00, 200, 1, '/media/catalog/product/sku-1005.jpg'),
  ('SKU-1006', 'Wireless Earbuds', 'Bluetooth earbuds', 'Noise reduction and touch control', 429.00, 35, 1, '/media/catalog/product/sku-1006.jpg');

-- Guest cart and item sample
INSERT INTO carts (member_id, session_token, status)
VALUES (NULL, 'guest-session-token-001', 1);

INSERT INTO cart_items (cart_id, product_id, qty, unit_price)
SELECT c.cart_id, p.product_id, 2, p.price
FROM carts c
JOIN products p ON p.sku = 'SKU-1001'
WHERE c.session_token = 'guest-session-token-001';

-- Member cart sample
INSERT INTO carts (member_id, session_token, status)
SELECT m.member_id, NULL, 1
FROM members m
WHERE m.email = 'alice@example.com';

INSERT INTO cart_items (cart_id, product_id, qty, unit_price)
SELECT c.cart_id, p.product_id, 1, p.price
FROM carts c
JOIN members m ON m.member_id = c.member_id
JOIN products p ON p.sku = 'SKU-1003'
WHERE m.email = 'alice@example.com';

-- Order sample (for alice)
INSERT INTO orders (
  order_no, member_id, order_status, payment_method, shipping_method,
  subtotal_amount, shipping_amount, discount_amount, grand_total,
  receiver_name, receiver_phone, postal_code, address_line1, address_line2
)
SELECT
  'SO202612060001', m.member_id, 'PAID', 'CARD', 'STANDARD',
  438.00, 12.00, 0.00, 450.00,
  'Alice Chen', '13800000001', '200000', 'No. 88 West Nanjing Road', 'Room 1201'
FROM members m
WHERE m.email = 'alice@example.com';

INSERT INTO order_items (order_id, product_id, sku, product_name, qty, unit_price, line_total)
SELECT
  o.order_id, p.product_id, p.sku, p.product_name, 1, 359.00, 359.00
FROM orders o
JOIN products p ON p.sku = 'SKU-1003'
WHERE o.order_no = 'SO202612060001';

INSERT INTO order_items (order_id, product_id, sku, product_name, qty, unit_price, line_total)
SELECT
  o.order_id, p.product_id, p.sku, p.product_name, 1, 79.00, 79.00
FROM orders o
JOIN products p ON p.sku = 'SKU-1001'
WHERE o.order_no = 'SO202612060001';
```

## Notes
- The password hash values are placeholders. Replace them with real hashes generated in your runtime.
- If you prefer Magento native entities, map this seed data to Magento EAV and sales tables via integration scripts.
