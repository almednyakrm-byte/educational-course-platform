CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE دروس (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE طلاب (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE معلمين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE user_dروس (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  دروس_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (دروس_id),
  CONSTRAINT fk_user_dروس_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_dروس_دروس FOREIGN KEY (دروس_id) REFERENCES دروس (id)
);

CREATE TABLE user_طلاب (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  طلاب_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (طلاب_id),
  CONSTRAINT fk_user_طلاب_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_طلاب_طلاب FOREIGN KEY (طلاب_id) REFERENCES طلاب (id)
);

CREATE TABLE user_معلمين (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  معلمين_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (معلمين_id),
  CONSTRAINT fk_user_معلمين_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_معلمين_معلمين FOREIGN KEY (معلمين_id) REFERENCES معلمين (id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO دروس (title, description)
VALUES ('دروس 1', 'وصف دروس 1'),
       ('دروس 2', 'وصف دروس 2');

INSERT INTO طلاب (name, email, password)
VALUES ('طالب 1', 'طالب1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'),
       ('طالب 2', 'طالب2@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm');

INSERT INTO معلمين (name, email, password)
VALUES ('معلم 1', 'معلم1@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm'),
       ('معلم 2', 'معلم2@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm');