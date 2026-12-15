-- KSU St. Karolus | 15 Desember 2026
-- Pilih database koperasi sebelum menjalankan skrip ini.
-- Memerlukan tabel users, simpanan dan pinjaman dengan ID INT dan mesin InnoDB.

CREATE TABLE IF NOT EXISTS foto_persyaratan (
  id_user INT NOT NULL,
  jenis ENUM('ktp','pas_foto') NOT NULL,
  foto MEDIUMBLOB NOT NULL,
  PRIMARY KEY (id_user, jenis),
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS jadwal_kantor (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_simpanan INT NULL UNIQUE,
  id_pinjaman INT NULL UNIQUE,
  waktu DATETIME NOT NULL,
  id_bendahara INT NOT NULL,
  CHECK ((id_simpanan IS NULL) <> (id_pinjaman IS NULL)),
  FOREIGN KEY (id_simpanan) REFERENCES simpanan(id_simpanan),
  FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id_pinjaman),
  FOREIGN KEY (id_bendahara) REFERENCES users(id_user)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bukti_serah_terima (
  id_jadwal INT NOT NULL,
  tahap ENUM('setoran','jaminan','pencairan') NOT NULL,
  waktu DATETIME NOT NULL,
  dicatat DATETIME NOT NULL,
  id_bendahara INT NOT NULL,
  nama_bendahara VARCHAR(100) NOT NULL,
  nama_anggota VARCHAR(150) NOT NULL,
  nominal DECIMAL(15,2) NULL,
  catatan VARCHAR(500) NOT NULL,
  foto MEDIUMBLOB NOT NULL,
  PRIMARY KEY (id_jadwal,tahap),
  FOREIGN KEY (id_jadwal) REFERENCES jadwal_kantor(id),
  FOREIGN KEY (id_bendahara) REFERENCES users(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
