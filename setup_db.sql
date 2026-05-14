CREATE DATABASE IF NOT EXISTS jogspace;
USE jogspace;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS review (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_menu INT NOT NULL,
    id_user INT NOT NULL,
    deskripsi VARCHAR(50) NOT NULL,
    bintang INT NOT NULL,
    tanggal DATE NOT NULL,
    FOREIGN KEY (id_menu) REFERENCES menu(id),
    FOREIGN KEY (id_user) REFERENCES users(id)
);

INSERT INTO menu (nama) VALUES ('Kopi Americano'), ('Kopi Latte'), ('Teh Manis'), ('Roti Bakar'), ('Nasi Goreng');

INSERT INTO users (username, password) VALUES 
('Gojo Satoru', 'SixEyes'),
('Sukuna', 'CintaMegumi'),
('Yuji Itadori', 'Modulo'),
('Fushiguro Megumi', 'BenciKalian'),
('Toji Zenin', 'SayangAnak');

INSERT INTO review (id_menu, id_user, deskripsi, bintang, tanggal) VALUES
(1, 1, 'Kopi sepahit hati Sukuna yang jomblo.', 5, '2024-05-01'),
(2, 2, 'Latte ini lebih manis dari kutukan.', 4, '2024-05-01'),
(3, 3, 'Tehnya bikin semangat latihan!', 5, '2024-05-02'),
(4, 4, 'Roti bakar buat mood naik dikit.', 3, '2024-05-02'),
(5, 5, 'Nasgor ini worth it buat anak.', 5, '2024-05-03'),
(1, 2, 'Pahitnya kayak hidup Yuji, enak.', 4, '2024-05-03'),
(2, 1, 'Latte lembut, gak kasar kayak teknik Sukuna.', 5, '2024-05-04'),
(3, 4, 'Teh manis penenang jiwa depresi.', 4, '2024-05-04'),
(4, 3, 'Roti bakar energi buat Black Flash.', 5, '2024-05-05'),
(5, 1, 'Nasgor enak, Sukuna cuma bisa makan jari.', 5, '2024-05-05'),
(2, 5, 'Kopi mahal tapi rasa bintang lima.', 4, '2024-05-06'),
(1, 3, 'Americano ini pahit tapi nagih.', 4, '2024-05-06'),
(3, 5, 'Teh manis buat bayar hutang.', 3, '2024-05-07'),
(4, 2, 'Roti bakarnya lumayan buat camilan.', 4, '2024-05-07'),
(5, 4, 'Nasgornya enak, bumbunya pas.', 4, '2024-05-08'),
(1, 1, 'Americano kuat, Sukuna mana tahan pahit.', 5, '2024-05-08'),
(2, 4, 'Lattenya cantik kayak Shikigami.', 4, '2024-05-09'),
(3, 1, 'Teh ini jernih, gak keruh kayak otak Sukuna.', 5, '2024-05-09'),
(4, 5, 'Roti bakar buat bekal anak sekolah.', 5, '2024-05-10'),
(5, 2, 'Nasi goreng pedasnya nendang!', 5, '2024-05-10'),
(1, 4, 'Kopi buat mikir strategi berat.', 3, '2024-05-11'),
(2, 3, 'Latte creamy banget, suka!', 5, '2024-05-11'),
(3, 2, 'Teh manis penghilang dahaga panas.', 4, '2024-05-12'),
(4, 1, 'Roti bakar anget, gak dingin kayak mayat Sukuna.', 5, '2024-05-12'),
(5, 3, 'Nasgor porsi kuli, puas banget.', 5, '2024-05-13'),
(1, 1, 'Americano item, persis masa depan Sukuna.', 5, '2024-05-13'),
(2, 4, 'Latte peneman malam yang sunyi.', 4, '2024-05-14'),
(3, 3, 'Teh manis sejuk kayak es krim.', 4, '2024-05-14'),
(4, 5, 'Roti bakarnya pas buat kumpul.', 4, '2024-05-15'),
(5, 2, 'Nasgor bumbu rahasia raja kutukan.', 5, '2024-05-15'),
(1, 1, 'Kopi ini "The Honored One", Sukuna skip.', 5, '2024-05-16'),
(2, 1, 'Latte estetis, Sukuna mah estetikanya nol.', 5, '2024-05-16'),
(3, 4, 'Teh manis standar tapi menyegarkan.', 3, '2024-05-17'),
(4, 3, 'Roti bakar selai kacang juara.', 5, '2024-05-17'),
(5, 5, 'Nasgornya gurih banget, nagih.', 5, '2024-05-18'),
(1, 1, 'Americano nendang, Sukuna cuma bisa tendang bocil.', 4, '2024-05-18'),
(2, 5, 'Latte lembut di tenggorokan.', 4, '2024-05-19'),
(3, 2, 'Teh manis penyeimbang rasa pahit.', 4, '2024-05-19'),
(4, 1, 'Roti bakar keju, Sukuna cuma dapet sisa.', 5, '2024-05-20'),
(5, 4, 'Nasgor porsi pas buat diet.', 3, '2024-05-20'),
(1, 1, 'Kopi mantap, Sukuna mah ampas.', 5, '2024-05-21'),
(2, 2, 'Latte dingin segar di cuaca panas.', 4, '2024-05-21'),
(3, 1, 'Teh ini manis, gak hambar kayak jurus Sukuna.', 5, '2024-05-22'),
(4, 4, 'Roti bakar cokelat lumer di mulut.', 4, '2024-05-22'),
(5, 3, 'Nasgor spesial pakai telur mata sapi.', 5, '2024-05-23'),
(1, 1, 'Americano pekat, sepekat dosa Sukuna.', 5, '2024-05-23'),
(2, 5, 'Latte hangat di pagi yang mendung.', 5, '2024-05-24'),
(3, 2, 'Teh manis buat ngadem di teras.', 4, '2024-05-24'),
(4, 1, 'Roti bakar renyah, gak mlempem kayak Sukuna.', 5, '2024-05-25'),
(5, 4, 'Nasgornya enak dimakan ramai-ramai.', 4, '2024-05-25');


