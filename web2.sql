CREATE DATABASE praktikum;
USE praktikum;
CREATE TABLE mahasiswa (
id INT AUTO_INCREMENT PRIMARY KEY,
nim VARCHAR(10) NOT NULL,
nama VARCHAR(50) NOT NULL,
jurusan VARCHAR(30) NOT NULL,
angkatan INT NOT NULL
);
INSERT INTO mahasiswa (nim, nama, jurusan, angkatan) VALUES
('2401001', 'Andi Pratama', 'Informatika', 2024),
('2401002', 'Siti Rahmawati', 'Sistem Informasi', 2024),
('2301003', 'Budi Santoso', 'Informatika', 2023),
('2301004', 'Dewi Lestari', 'Teknik Komputer', 2023);

ALTER TABLE mahasiswa
ADD UNIQUE (nim);

SELECT*FROM mahasiswa;
DESCRIBE mahasiswa;

SELECT nim, COUNT(*) AS jumlah
FROM mahasiswa
GROUP BY nim
HAVING COUNT(*) > 1;

SELECT * FROM mahasiswa
WHERE nim = '20202080';



DELETE FROM mahasiswa
WHERE id = 9;