DROP TABLE IF EXISTS owner;

CREATE TABLE owner (
  owner_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  person_type VARCHAR(30) NOT NULL,          -- физ/юр (как текст)
  passport_data VARCHAR(80) NOT NULL
) ENGINE=InnoDB;
