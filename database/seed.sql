USE fitness_center;

-- Logins: admin / Admin@123   and   staff1 / Staff@123  (bcrypt via password_hash-compatible hashes)
INSERT INTO users (username, email, password_hash, role) VALUES
('admin',  'admin@lane1.test',  '$2y$10$E/GlqVC1yN2KSDE5o8Abp.1xrjJSeFZa1K6TsFjVgLgPaJDhGBZOi', 'admin'),
('staff1', 'staff1@lane1.test', '$2y$10$V0fT2jMDXEgxjf32OpXRgeN./hn/McL3ubi7COhSivgMule2ykujO', 'staff');

INSERT INTO members (full_name, phone, email, join_date) VALUES
('Aline Uwase',      '+250788100001', 'aline@example.com',  '2026-01-05'),
('Jean Bosco Habimana','+250788100002','jean@example.com',   '2026-02-14'),
('Grace Mukamana',   '+250788100003', 'grace@example.com',  '2026-03-01'),
('Eric Niyonzima',   '+250788100004', 'eric@example.com',   '2026-05-20'),
('Diane Ingabire',   '+250788100005', 'diane@example.com',  '2026-09-02');

INSERT INTO trainers (full_name, specialization, phone, email) VALUES
('Patrick Nshuti', 'Strength & conditioning', '+250788200001', 'patrick@lane1.test'),
('Claire Umutoni', 'Yoga & mobility',         '+250788200002', 'claire@lane1.test'),
('Samuel Kamanzi', 'Cardio & weight loss',    '+250788200003', 'samuel@lane1.test');

INSERT INTO subscriptions (member_id, plan_name, start_date, end_date, amount, status) VALUES
(1,'Annual',   '2026-01-05','2027-01-04', 360000.00,'active'),
(2,'Quarterly','2026-08-15','2026-11-14', 150000.00,'expired'),
(3,'Monthly',  '2026-11-01','2026-11-30', 30000.00,'active'),
(4,'Student',  '2026-10-20','2026-11-25', 25000.00,'active'),
(5,'Monthly',  '2026-09-02','2026-10-01', 30000.00,'cancelled');

INSERT INTO attendance (member_id, attendance_date, check_in_time, check_out_time)
SELECT member_id, '2026-11-16', '06:30:00', '07:45:00' FROM members WHERE email = 'aline@example.com'
UNION ALL SELECT member_id, '2026-11-18', '06:35:00', '07:50:00' FROM members WHERE email = 'aline@example.com'
UNION ALL SELECT member_id, '2026-11-17', '18:00:00', '19:10:00' FROM members WHERE email = 'jean@example.com'
UNION ALL SELECT member_id, '2026-11-18', '17:30:00', '18:40:00' FROM members WHERE email = 'grace@example.com'
UNION ALL SELECT member_id, '2026-11-19', '17:25:00', '18:30:00' FROM members WHERE email = 'grace@example.com'
UNION ALL SELECT member_id, '2026-11-19', '12:15:00', '13:05:00' FROM members WHERE email = 'eric@example.com';