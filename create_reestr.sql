DROP TABLE IF EXISTS reestr;

CREATE TABLE reestr (
  reestr_id INT AUTO_INCREMENT PRIMARY KEY,
  object_id INT NOT NULL,
  owner_id INT NOT NULL,
  creation_date DATE NOT NULL,
  registry_authority VARCHAR(150) NOT NULL,

  CONSTRAINT fk_reestr_object
    FOREIGN KEY (object_id) REFERENCES realty_object(object_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

  CONSTRAINT fk_reestr_owner
    FOREIGN KEY (owner_id) REFERENCES owner(owner_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_reestr_object_date ON reestr(object_id, creation_date);
CREATE INDEX idx_reestr_owner_date ON reestr(owner_id, creation_date);
