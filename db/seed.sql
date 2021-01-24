USE top_shop;

-- admin / 123456
INSERT INTO users_tbl (user_name, user_surname, user_login, user_password, user_email, isAdmin) VALUES
  ('Admin', 'Shop', 'admin', '$2y$10$lvC0V/8Hys8LQp.hSWC29ujbVwHeMm7fxP6wZRKLAbvZbDwer4SQi', 'admin@example.com', 1),
  ('John', 'Smith', 'john', '$2y$10$lvC0V/8Hys8LQp.hSWC29ujbVwHeMm7fxP6wZRKLAbvZbDwer4SQi', 'john@example.com', 0);

INSERT INTO goods_tbl (good_name, good_description, good_price) VALUES
  ('Classic T-Shirt', 'Cotton t-shirt, regular fit', 15.00),
  ('Hoodie', 'Warm hoodie with a front pocket', 39.90),
  ('Jeans', 'Slim fit blue jeans', 49.00),
  ('Sneakers', 'Lightweight running sneakers', 75.50),
  ('Baseball Cap', 'Adjustable cap', 12.00),
  ('Backpack', '20L city backpack', 45.00),
  ('Leather Belt', 'Genuine leather belt', 25.00),
  ('Wool Scarf', 'Soft wool scarf', 19.90),
  ('Sunglasses', 'Polarized sunglasses', 29.00),
  ('Socks Pack', 'Pack of 5 pairs', 9.90),
  ('Rain Jacket', 'Waterproof jacket with hood', 65.00),
  ('Watch', 'Minimalist wrist watch', 89.00);
