INSERT INTO users(id,name,email,password,role,initials,color) VALUES
(1,'Ahmad Haris','admin@s.id','$2y$10$8688oJ7asu23yMb544fSFu4XqXABFRylfjlq9rMz23SfeJdAJbJWC','admin','AH','#2563eb'),
(2,'Dina Ramadhani','staff@s.id','$2y$10$8688oJ7asu23yMb544fSFu4XqXABFRylfjlq9rMz23SfeJdAJbJWC','staff','DR','#d97706'),
(3,'Siti Rahayu','don@s.id','$2y$10$8688oJ7asu23yMb544fSFu4XqXABFRylfjlq9rMz23SfeJdAJbJWC','donatur','SR','#059669');
INSERT INTO staff_profiles(user_id,kode,jabatan,joined_at,status) VALUES (2,'STF-01','Staff Verifikasi',CURRENT_DATE,'active');
INSERT INTO programs(kode,name,description,category,target,deadline,status,image,created_by) VALUES
('PR-01','Beasiswa Anak Yatim','Program beasiswa pendidikan untuk anak-anak yatim piatu kurang mampu.','Pendidikan',50000000,DATE_ADD(CURRENT_DATE,INTERVAL 1 YEAR),'active','assets/images/beasiswa-anak-yatim.jpg',2),
('PR-02','Renovasi Panti Asuhan','Perbaikan fasilitas panti asuhan demi kenyamanan penghuni.','Sosial',80000000,DATE_ADD(CURRENT_DATE,INTERVAL 1 YEAR),'active','assets/images/renovasi-panti-asuhan.jpg',2),
('PR-03','Bantuan Bencana Alam','Penyaluran bantuan darurat untuk korban bencana alam.','Kedaruratan',120000000,DATE_ADD(CURRENT_DATE,INTERVAL 1 YEAR),'active','assets/images/bantuan-bencana-alam.jpg',2),
('PR-04','Pengobatan Gratis','Layanan pemeriksaan dan pengobatan gratis untuk dhuafa.','Kesehatan',30000000,CURRENT_DATE,'closed','assets/images/pengobatan-gratis.jpg',2);
INSERT INTO settings VALUES ('app_name','SIPEDO',NOW()),('contact_email','admin@sipedo.org',NOW()),('verification_deadline','24',NOW()),('default_role','donatur',NOW());
