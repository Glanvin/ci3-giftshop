-- Single tag per product (based on categories; fallback "Others").
USE db_CUGiftshop;

CREATE TABLE IF NOT EXISTS tags (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tag_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE products
  ADD COLUMN tag_id INT UNSIGNED NULL AFTER category_id,
  ADD KEY idx_tag (tag_id),
  ADD CONSTRAINT fk_products_tag FOREIGN KEY (tag_id) REFERENCES tags(id)
    ON DELETE SET NULL ON UPDATE CASCADE;

INSERT IGNORE INTO tags (name) SELECT name FROM categories ORDER BY display_order, id;
INSERT IGNORE INTO tags (name) VALUES ('Others');

UPDATE products p
LEFT JOIN categories c ON c.id = p.category_id
LEFT JOIN tags t ON t.name = c.name
SET p.tag_id = COALESCE(t.id, (SELECT id FROM tags WHERE name = 'Others' LIMIT 1))
WHERE p.tag_id IS NULL;
