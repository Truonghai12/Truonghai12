CREATE TABLE users(
    id int PRIMARY key auto_increment,
    role TINYINT DEFAULT '0'
    username VARCHAR(100) unique,
    email VARCHAR(100) unique,
    password VARCHAR(200),
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL
);

CREATE TABLE blogs(
    id int PRIMARY key auto_increment,
    name VARCHAR(100) unique,
    link VARCHAR(100) DEFAULT '#',
    image VARCHAR(100),
    position VARCHAR(100) DEFAULT 'top-banner',
    description VARCHAR(255),
    status TINYINT(1) DEFAULT '0',
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL
);

-- Nhung bang co tham chieu --
CREATE TABLE categories(
    id int PRIMARY key auto_increment,
    name VARCHAR(100) unique,
    status TINYINT(1) DEFAULT '0',
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL
); 

CREATE TABLE products(
    id int PRIMARY key auto_increment,
    name VARCHAR(100) unique,
    image VARCHAR(100),
    price FLOAT(10,2),
    sale_price FLOAT(10,2),
    description VARCHAR(255),
    status TINYINT(1) DEFAULT '0',
    brand_category_id int ,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (brand_category_id) REFERENCES brand_categories(id)

); 

CREATE TABLE users_details(
    id int PRIMARY key auto_increment,
    first_name VARCHAR(100) ,
    last_name VARCHAR(100) ,
    date_of_birth date ,
    phone VARCHAR(100),
    address text,
    avatar VARCHAR(100),
    gender TINYINT(4),
    users_id unsigned bigint 
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (users_id) REFERENCES users(id)
);

CREATE TABLE users_payment(
    id int PRIMARY key auto_increment,
    payment_method VARCHAR(100),
    card_number VARCHAR(16),
    expire_date date not null,
    cvv_code VARCHAR(3) NOT NULL,
    users_id bigint unsigned,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (users_id) REFERENCES users(id)
);

CREATE TABLE product_images(
    id int PRIMARY key auto_increment,
    image VARCHAR(100),
    status TINYINT(1) DEFAULT '0',
    product_id int ,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (product_id) REFERENCES products(id)
); 



CREATE TABLE order_details(
    -- id int PRIMARY key auto_increment,
    order_id int,
    product_id int ,
    price FLOAT(10,2),
    quantity TINYINT(4),
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (product_id) REFERENCES products(id),
    FOREIGN key (order_id) REFERENCES orders(id)
    
); 

CREATE TABLE order(
    first_name VARCHAR(100) ,
    last_name VARCHAR(100) ,
    phone VARCHAR(100),
    email VARCHAR(100),
    address text,
    status TINYINT DEFAULT '0',
    payment_method int,
    token varchar(50),
    users_id unsigned bigint ,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (users_id) REFERENCES users(id)
);

CREATE TABLE description(
    short_desc text,
    long_desc longtext,
    banner_desc VARCHAR(255),
    product_id int,
    FOREIGN key (product_id) REFERENCES products(id),
)

CREATE TABLE banners(
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    image VARCHAR(255),
    link varchar,
    link_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL
)

CREATE TABLE favorites(
    id int PRIMARY key auto_increment,
    product_id int ,
    users_id int,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (product_id) REFERENCES products(id),
    FOREIGN key (users_id) REFERENCES users(id)
); 

CREATE TABLE ratings(
    id int PRIMARY key auto_increment,
    product_id int ,
    users_id int,
    rating int not null,
    comment text,
    created_at date DEFAULT CURRENT_TIMESTAMP,
    updated_at date NULL,
    FOREIGN key (product_id) REFERENCES products(id),
    FOREIGN key (users_id) REFERENCES users(id)
); 



