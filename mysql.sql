
USE dfp40443;

CREATE TABLE IF NOT EXISTS permohonan (
    id INT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_kp CHAR(12) NOT NULL,
    emel VARCHAR(100) NOT NULL,
    no_tel VARCHAR(11) NOT NULL,
    kategori VARCHAR(30) NOT NULL,
    nama_layang VARCHAR(100) NOT NULL,
    catatan VARCHAR(300) NOT NULL
);
