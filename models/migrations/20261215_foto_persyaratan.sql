CREATE TABLE IF NOT EXISTS foto_persyaratan (
  id_user INT NOT NULL,
  jenis ENUM('ktp','pas_foto') NOT NULL,
  foto MEDIUMBLOB NOT NULL,
  PRIMARY KEY (id_user, jenis),
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;
