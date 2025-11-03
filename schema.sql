
CREATE TABLE `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `username` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'superadmin') NOT NULL,
  `status` ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `products` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `image_path` VARCHAR(255),
  `added_by` INT,
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`added_by`) REFERENCES `users`(`id`)
);

CREATE TABLE `orders` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `paid_amount` DECIMAL(10, 2) NOT NULL,
  `change_amount` DECIMAL(10, 2) NOT NULL,
  `user_id` INT,
  `date_added` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
);

CREATE TABLE `order_items` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `order_id` INT,
  `product_id` INT,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
);


INSERT INTO `users` (`username`, `password`, `role`) VALUES ('superadmin', '$2y$10$KWizh6D2QHe1KHJSPoQaXeZhxXeRogpNqFelYx7gKL7BS9hyEAad.', 'superadmin');
