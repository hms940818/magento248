# EC Core Functions Design Specification

## 1. Document Scope
This document defines the front-end core functions for phase 1:
- Home Page
- Product List
- Product Detail
- Cart
- Place Order
- Member Login

Out of scope for this phase:
- Back Office (BO) screens and management functions
- Inventory procurement and supplier settlement
- Advanced promotions and coupon rules

## 2. Functional Overview

| Function | Goal | Primary Actor | Result |
|---|---|---|---|
| Home Page | Expose entry points and featured products | Guest/Member | User navigates to list/detail quickly |
| Product List | Browse/filter products | Guest/Member | User finds target products |
| Product Detail | Inspect product and choose quantity | Guest/Member | Product can be added to cart |
| Cart | Review/adjust selected products | Guest/Member | Cart reflects final purchase intent |
| Place Order | Confirm shipping/payment and submit order | Member | Order is created successfully |
| Member Login | Authenticate member access | Member | User session is established |

## 3. Screen Transition (Phase 1)

| From | Action | To |
|---|---|---|
| Home | Click category/banner/featured product | Product List / Product Detail |
| Product List | Click product card | Product Detail |
| Product Detail | Click add to cart | Cart |
| Cart | Click checkout | Login (if not logged in) / Place Order |
| Login | Login success | Place Order (or previous page) |
| Place Order | Submit order | Order Success page |

## 4. Core Screen Specifications

## 4.1 Home Page
- Inputs: keyword (optional), category quick links
- Main components:
  - Header (logo, search, login status, cart icon)
  - Hero/banner area
  - Featured products block
  - Footer
- Validation:
  - Search keyword max length 100
- Output:
  - Product list transition by category/keyword

## 4.2 Product List
- Inputs:
  - category_id, keyword, sort, page, page_size
- Logic:
  - Query active products only (`status = 1`)
  - Apply pagination and sorting
- Output:
  - Product cards (image, name, price, stock status)
  - Pagination information

## 4.3 Product Detail
- Inputs:
  - product_id
- Logic:
  - Load product base information and media
  - Validate sale status and stock
- Actions:
  - Quantity selector (min 1, max configurable)
  - Add to cart

## 4.4 Cart
- Inputs:
  - session or member identity
- Logic:
  - If guest: bind cart to session token
  - If member login occurs: merge guest cart into member cart
- Actions:
  - Update quantity
  - Remove line item
  - Proceed to checkout
- Calculations:
  - line_subtotal = qty * unit_price
  - cart_subtotal = sum(line_subtotal)

## 4.5 Place Order
- Preconditions:
  - Member must be logged in
  - Cart must contain at least one valid item
- Inputs:
  - receiver_name, phone, postal_code, address_line1, address_line2
  - payment_method
  - shipping_method
- Logic:
  - Revalidate stock and product status
  - Lock selected items for order transaction
  - Generate order number
  - Persist order header and lines
- Output:
  - `order_no`
  - order success status

## 4.6 Member Login
- Inputs:
  - email, password
- Validation:
  - email format check
  - account active check
- Security:
  - Password hash verification (bcrypt/argon2)
  - Rate limit for consecutive failed attempts
- Output:
  - Session/token issue

## 5. Data Design Mapping
Main entities and relations:
- member (1) -> (N) orders
- product (1) -> (N) cart_items / order_items
- cart (1) -> (N) cart_items
- order (1) -> (N) order_items

Detailed DDL is provided in [ddl.md](ddl.md).

## 6. API Draft (Reference)

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/home/featured` | Home featured products |
| GET | `/api/products` | Product list with filters |
| GET | `/api/products/{id}` | Product detail |
| GET | `/api/cart` | Retrieve current cart |
| POST | `/api/cart/items` | Add item to cart |
| PATCH | `/api/cart/items/{itemId}` | Update cart item qty |
| DELETE | `/api/cart/items/{itemId}` | Remove cart item |
| POST | `/api/auth/login` | Member login |
| POST | `/api/orders` | Place order |

## 7. Non-Functional Requirements
- Availability: 99.9% monthly target
- Performance:
  - P95 home/list/detail API response <= 500 ms (cache hit path)
  - Checkout submit <= 2 sec excluding external payment gateway latency
- Security:
  - HTTPS mandatory
  - Sensitive data masking in logs
  - CSRF protection for state-changing endpoints

## 8. Future Extensions (Phase 2+)
- BO screens (product/order/member operations)
- Coupon and campaign engine
- Payment gateway integration and asynchronous callback flow
- Order cancellation/refund workflow
