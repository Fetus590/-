DROP TABLE IF EXISTS object_class;

CREATE TABLE object_class (
  class_id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(100) NOT NULL,
  description VARCHAR(255)
) ENGINE=InnoDB;
