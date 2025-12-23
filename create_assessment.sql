DROP TABLE IF EXISTS assessment;

CREATE TABLE assessment (
  assessment_id INT AUTO_INCREMENT PRIMARY KEY,
  object_id INT NOT NULL,
  assessment_date DATE NOT NULL,
  cost DECIMAL(14,2) NOT NULL,
  assessment_authority VARCHAR(150) NOT NULL,

  CONSTRAINT fk_assessment_object
    FOREIGN KEY (object_id) REFERENCES realty_object(object_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_assessment_object_date ON assessment(object_id, assessment_date);
