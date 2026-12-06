# DDL (MySQL 8.0)

```sql
CREATE DATABASE IF NOT EXISTS shop_core
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_0900_ai_ci;

USE shop_core;

CREATE TABLE IF NOT EXISTS members (
  member_id        BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  email            VARCHAR(255)    NOT NULL,
  password_hash    VARCHAR(255)    NOT NULL,
  full_name        VARCHAR(120)    NOT NULL,
  phone            VARCHAR(30)     NULL,
  status           TINYINT         NOT NULL DEFAULT 1 COMMENT '1:active,0:inactive',
  last_login_at    DATETIME        NULL,
  created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (member_id),
  UNIQUE KEY uk_members_email (email),
  KEY idx_members_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  product_id       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku              VARCHAR(64)     NOT NULL,
  product_name     VARCHAR(255)    NOT NULL,
  short_desc       VARCHAR(500)    NULL,
  detail_desc      TEXT            NULL,
  price            DECIMAL(12,2)   NOT NULL,
  stock_qty        INT             NOT NULL DEFAULT 0,
  status           TINYINT         NOT NULL DEFAULT 1 COMMENT '1:on_sale,0:off_sale',
  image_url        VARCHAR(500)    NULL,
  created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (product_id),
  UNIQUE KEY uk_products_sku (sku),
  KEY idx_products_status_price (status, price),
  KEY idx_products_name (product_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS carts (
  cart_id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  member_id        BIGINT UNSIGNED NULL,
  session_token    VARCHAR(128)    NULL,
  status           TINYINT         NOT NULL DEFAULT 1 COMMENT '1:active,0:merged,9:ordered',
  created_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (cart_id),
  KEY idx_carts_member_status (member_id, status),
  KEY idx_carts_session_status (session_token, status),
  CONSTRAINT fk_carts_member
    FOREIGN KEY (member_id) REFERENCES members(member_id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cart_items (
  cart_item_id      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  cart_id           BIGINT UNSIGNED NOT NULL,
  product_id        BIGINT UNSIGNED NOT NULL,
  qty               INT             NOT NULL,
  unit_price        DECIMAL(12,2)   NOT NULL,
  created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (cart_item_id),
  UNIQUE KEY uk_cart_product (cart_id, product_id),
  KEY idx_cart_items_product (product_id),
  CONSTRAINT fk_cart_items_cart
    FOREIGN KEY (cart_id) REFERENCES carts(cart_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_cart_items_product
    FOREIGN KEY (product_id) REFERENCES products(product_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  order_id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_no          VARCHAR(40)     NOT NULL,
  member_id         BIGINT UNSIGNED NOT NULL,
  order_status      VARCHAR(30)     NOT NULL DEFAULT 'PENDING',
  payment_method    VARCHAR(30)     NOT NULL,
  shipping_method   VARCHAR(30)     NOT NULL,
  subtotal_amount   DECIMAL(12,2)   NOT NULL,
  shipping_amount   DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
  discount_amount   DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
  grand_total       DECIMAL(12,2)   NOT NULL,
  receiver_name     VARCHAR(120)    NOT NULL,
  receiver_phone    VARCHAR(30)     NOT NULL,
  postal_code       VARCHAR(20)     NOT NULL,
  address_line1     VARCHAR(255)    NOT NULL,
  address_line2     VARCHAR(255)    NULL,
  placed_at         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (order_id),
  UNIQUE KEY uk_orders_order_no (order_no),
  KEY idx_orders_member_time (member_id, placed_at),
  KEY idx_orders_status_time (order_status, placed_at),
  CONSTRAINT fk_orders_member
    FOREIGN KEY (member_id) REFERENCES members(member_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  order_item_id      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id           BIGINT UNSIGNED NOT NULL,
  product_id         BIGINT UNSIGNED NOT NULL,
  sku                VARCHAR(64)     NOT NULL,
  product_name       VARCHAR(255)    NOT NULL,
  qty                INT             NOT NULL,
  unit_price         DECIMAL(12,2)   NOT NULL,
  line_total         DECIMAL(12,2)   NOT NULL,
  created_at         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (order_item_id),
  KEY idx_order_items_order (order_id),
  KEY idx_order_items_product (product_id),
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(product_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
```
