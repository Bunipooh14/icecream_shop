CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    flavor VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@icecream.com', MD5('admin123'), 'admin'),
('Juan Dela Cruz', 'juan@example.com', MD5('password123'), 'user'),
('Maria Santos', 'maria@example.com', MD5('password123'), 'user'),
('Pedro Penduko', 'pedro@example.com', MD5('password123'), 'user'),
('Jose Rizal', 'jose@example.com', MD5('password123'), 'user'),
('Andres Bonifacio', 'andres@example.com', MD5('password123'), 'user');

INSERT INTO products (name, flavor, price, image) VALUES
('Chocolate Dream', 'Chocolate', 89.00, 'chocolate.jpg'),
('Strawberry Bliss', 'Strawberry', 89.00, 'strawberry.jpg'),
('Vanilla Classic', 'Vanilla', 79.00, 'vanilla.jpg'),
('Mango Float', 'Mango', 99.00, 'mango.jpg'),
('Cookies & Cream', 'Cookies', 109.00, 'cookies.jpg');