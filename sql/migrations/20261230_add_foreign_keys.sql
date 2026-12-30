-- Simple foreign keys / relations for db_CUGiftshop (school project).
-- Run on an existing database after checking for orphan rows.

USE db_CUGiftshop;

-- Align inventory_logs types with referenced PKs (products/users are INT UNSIGNED).
ALTER TABLE inventory_logs
  MODIFY product_id INT UNSIGNED NOT NULL,
  MODIFY user_id INT UNSIGNED NOT NULL;

-- Products -> Categories
ALTER TABLE products
  ADD CONSTRAINT fk_products_category
  FOREIGN KEY (category_id) REFERENCES categories(id)
  ON DELETE RESTRICT ON UPDATE CASCADE;

-- Reservations -> Users
ALTER TABLE reservations
  ADD CONSTRAINT fk_reservations_user
  FOREIGN KEY (user_id) REFERENCES users(id)
  ON DELETE RESTRICT ON UPDATE CASCADE;

-- Reservation items -> Reservations / Products
ALTER TABLE reservation_items
  ADD CONSTRAINT fk_reservation_items_reservation
  FOREIGN KEY (reservation_id) REFERENCES reservations(id)
  ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT fk_reservation_items_product
  FOREIGN KEY (product_id) REFERENCES products(id)
  ON DELETE RESTRICT ON UPDATE CASCADE;

-- Inventory logs -> Products / Users
ALTER TABLE inventory_logs
  ADD CONSTRAINT fk_inventory_logs_product
  FOREIGN KEY (product_id) REFERENCES products(id)
  ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT fk_inventory_logs_user
  FOREIGN KEY (user_id) REFERENCES users(id)
  ON DELETE RESTRICT ON UPDATE CASCADE;
