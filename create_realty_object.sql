DROP TABLE IF EXISTS realty_object;

CREATE TABLE realty_object (
  object_id INT AUTO_INCREMENT PRIMARY KEY,
  address VARCHAR(255) NOT NULL,
  area DECIMAL(10,2) NOT NULL,
  cadastral_number VARCHAR(50) NOT NULL,
  class_id INT NOT NULL,

  CONSTRAINT uq_cadastral UNIQUE (cadastral_number),

  CONSTRAINT fk_object_class
    FOREIGN KEY (class_id) REFERENCES object_class(class_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;
