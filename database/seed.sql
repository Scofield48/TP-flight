INSERT OR IGNORE INTO categories (name, description) VALUES
    ('Citadine', 'Véhicules compacts adaptés aux déplacements urbains.'),
    ('Berline', 'Véhicules confortables pour les trajets quotidiens.'),
    ('SUV', 'Véhicules polyvalents avec une position de conduite surélevée.'),
    ('4x4', 'Véhicules adaptés aux routes et terrains difficiles.'),
    ('Minibus', 'Véhicules offrant plusieurs places passagers.');

INSERT OR IGNORE INTO customers (name, first_name, phone, email, address, cin_number)
VALUES ('Client Démonstration', 'RMC', '0340000000', 'demo@example.invalid', 'Adresse de démonstration', 'DEMO-CIN-001');

INSERT OR IGNORE INTO products
    (category_id, registration, brand, model, year, seats, fuel_type, transmission, daily_price, status)
SELECT id, 'DEMO-001', 'Marque Exemple', 'Citadine Exemple', 2022, 5, 'essence', 'manuelle', 100000, 'disponible'
FROM categories WHERE name = 'Citadine';

INSERT OR IGNORE INTO products
    (category_id, registration, brand, model, year, seats, fuel_type, transmission, daily_price, status)
SELECT id, 'DEMO-002', 'Marque Exemple', 'SUV Exemple', 2023, 5, 'diesel', 'automatique', 180000, 'disponible'
FROM categories WHERE name = 'SUV';

-- ===== Données de démonstration (fictives). Comptes : voir README. =====
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Admin Démo','admin@rmc.example.invalid','$2y$10$LkE55.k.6rtMbtud/jei6OBEHLeSyzdYbhGLRpHTMiF646LrVFlnS','administrateur');
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Hery Gestion','gestion1@rmc.example.invalid','$2y$10$bKy7k3ASwGvd3vHDqwo2.usa17OIUgWe03Ys1PyF6E6et8Y1ZqfpS','gestionnaire');
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Fara Gestion','gestion2@rmc.example.invalid','$2y$10$oq5StbynGNleUMr2cto4k.FWSue9eSjRimFiLPStdebfnQ5Hw1M7S','gestionnaire');
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Tiana Agent','agent1@rmc.example.invalid','$2y$10$XEtQiiuVTiSrPnkZ.ijUhesjllK8Zyft7bUxB/Z6VksbHtQfbij0i','utilisateur');
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Mamy Agent','agent2@rmc.example.invalid','$2y$10$A0XjChvigzTzttfvvAMSze2n9moe.xrYD1/OkjsNK9e79k3dj.okq','utilisateur');
INSERT OR IGNORE INTO users (name,email,password_hash,role) VALUES ('Lova Agent','agent3@rmc.example.invalid','$2y$10$aoMIn9a9gCfRrLi8CwLwU.tvxmt.qGlURPREbyJEBbo8sUH.PjZRG','utilisateur');
INSERT OR IGNORE INTO customers (name,first_name,phone,email,address,cin_number) VALUES
('Rabe','Haja','0330000001','client01@example.invalid','Ankorondrano','DEMO-CIN-002'),
('Randria','Zo','0340000002','client02@example.invalid','Ivandry','DEMO-CIN-003'),
('Rasoa','Miora','0320000003','client03@example.invalid','Itaosy','DEMO-CIN-004'),
('Andrianina','Faniry','0330000004','client04@example.invalid','Ambohibao','DEMO-CIN-005'),
('Razafy','Voahirana','0340000005','client05@example.invalid','Tanjombato','DEMO-CIN-006'),
('Ramanantsoa','Sitraka','0320000006','client06@example.invalid','Antsirabe','DEMO-CIN-007'),
('Rajaona','Mialy','0330000007','client07@example.invalid','Toamasina','DEMO-CIN-008'),
('Ravelo','Nirina','0340000008','client08@example.invalid','Analakely','DEMO-CIN-009'),
('Raharison','Ny-Aina','0320000009','client09@example.invalid','Ankorondrano','DEMO-CIN-010'),
('Rasolofo','Toky','0330000010','client10@example.invalid','Ivandry','DEMO-CIN-011'),
('Andriamaro','Onja','0340000011','client11@example.invalid','Itaosy','DEMO-CIN-012'),
('Rakoto','Voahirana','0320000012','client12@example.invalid','Ambohibao','DEMO-CIN-013'),
('Rabe','Sitraka','0330000013','client13@example.invalid','Tanjombato','DEMO-CIN-014'),
('Randria','Mialy','0340000014','client14@example.invalid','Antsirabe','DEMO-CIN-015'),
('Rasoa','Nirina','0320000015','client15@example.invalid','Toamasina','DEMO-CIN-016'),
('Andrianina','Ny-Aina','0330000016','client16@example.invalid','Analakely','DEMO-CIN-017'),
('Razafy','Toky','0340000017','client17@example.invalid','Ankorondrano','DEMO-CIN-018'),
('Ramanantsoa','Onja','0320000018','client18@example.invalid','Ivandry','DEMO-CIN-019'),
('Rajaona','Jean','0330000019','client19@example.invalid','Itaosy','DEMO-CIN-020'),
('Ravelo','Haja','0340000020','client20@example.invalid','Ambohibao','DEMO-CIN-021'),
('Raharison','Zo','0320000021','client21@example.invalid','Tanjombato','DEMO-CIN-022'),
('Rasolofo','Miora','0330000022','client22@example.invalid','Antsirabe','DEMO-CIN-023'),
('Andriamaro','Faniry','0340000023','client23@example.invalid','Toamasina','DEMO-CIN-024'),
('Rakoto','Toky','0320000024','client24@example.invalid','Analakely','DEMO-CIN-025');
UPDATE customers SET deleted_at=CURRENT_TIMESTAMP WHERE cin_number IN ('DEMO-CIN-024','DEMO-CIN-025') AND deleted_at IS NULL AND NOT EXISTS (SELECT 1 FROM audit_logs WHERE id=9001);
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1001 TBA','Renault','Clio',2019,5,'essence','manuelle',90000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1002 TBA','Peugeot','208',2020,5,'essence','manuelle',95000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1003 TBA','Hyundai','i10',2021,5,'essence','automatique',100000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1004 TBA','Kia','Picanto',2022,5,'essence','manuelle',105000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1005 TBA','Suzuki','Swift',2023,5,'essence','manuelle',110000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1006 TBA','Toyota','Yaris',2024,5,'essence','automatique',115000,'disponible' FROM categories WHERE name='Citadine';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1007 TBA','Toyota','Corolla',2025,5,'essence','manuelle',130000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1008 TBA','Peugeot','508',2018,5,'essence','manuelle',135000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1009 TBA','Hyundai','Elantra',2019,5,'essence','automatique',140000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1010 TBA','Kia','Cerato',2020,5,'essence','manuelle',145000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1011 TBA','Mazda','3',2021,5,'essence','manuelle',150000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1012 TBA','Volkswagen','Passat',2022,5,'essence','automatique',155000,'disponible' FROM categories WHERE name='Berline';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1013 TBA','Hyundai','Tucson',2023,5,'diesel','manuelle',180000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1014 TBA','Kia','Sportage',2024,5,'diesel','manuelle',185000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1015 TBA','Toyota','RAV4',2025,5,'diesel','automatique',190000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1016 TBA','Nissan','Qashqai',2018,5,'diesel','manuelle',195000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1017 TBA','Renault','Duster',2019,5,'diesel','manuelle',200000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1018 TBA','Mazda','CX-5',2020,5,'diesel','automatique',205000,'disponible' FROM categories WHERE name='SUV';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1019 TBA','Toyota','Land Cruiser',2021,7,'diesel','manuelle',250000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1020 TBA','Nissan','Patrol',2022,7,'diesel','manuelle',255000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1021 TBA','Mitsubishi','Pajero',2023,7,'diesel','automatique',260000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1022 TBA','Ford','Ranger',2024,7,'diesel','manuelle',265000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1023 TBA','Toyota','Hilux',2025,7,'diesel','manuelle',270000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1024 TBA','Isuzu','D-Max',2018,7,'diesel','automatique',275000,'disponible' FROM categories WHERE name='4x4';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1025 TBA','Toyota','Hiace',2019,14,'diesel','manuelle',220000,'disponible' FROM categories WHERE name='Minibus';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1026 TBA','Mercedes','Sprinter',2020,14,'diesel','manuelle',225000,'disponible' FROM categories WHERE name='Minibus';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1027 TBA','Hyundai','Starex',2021,14,'diesel','automatique',230000,'maintenance' FROM categories WHERE name='Minibus';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1028 TBA','Nissan','Urvan',2022,14,'diesel','manuelle',235000,'disponible' FROM categories WHERE name='Minibus';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1029 TBA','Renault','Trafic',2023,14,'diesel','manuelle',240000,'maintenance' FROM categories WHERE name='Minibus';
INSERT OR IGNORE INTO products (category_id,registration,brand,model,year,seats,fuel_type,transmission,daily_price,status) SELECT id,'1030 TBA','Ford','Transit',2024,14,'diesel','automatique',245000,'disponible' FROM categories WHERE name='Minibus';
UPDATE products SET archived_status=status,status='archive',deleted_at=CURRENT_TIMESTAMP WHERE registration IN ('1028 TBA','1030 TBA') AND deleted_at IS NULL AND NOT EXISTS (SELECT 1 FROM audit_logs WHERE id=9001);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1001,c.id,u.id,'terminee',180000,datetime('now','-173 days'),datetime('now','-173 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-002' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1001,1001,id,date('now','-170 days'),date('now','-168 days'),90000 FROM products WHERE registration='1001 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1001);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1001,'RMC-DEMO-1001',10000,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1001,datetime('now','-168 days'),10240,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1001,1001,90000,'especes',datetime('now','-170 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1002,c.id,u.id,'terminee',285000,datetime('now','-161 days'),datetime('now','-161 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-003' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1002,1002,id,date('now','-158 days'),date('now','-155 days'),95000 FROM products WHERE registration='1002 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1002);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1002,'RMC-DEMO-1002',10850,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1002,datetime('now','-155 days'),11210,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1002,1002,285000,'mvola',datetime('now','-158 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1003,c.id,u.id,'terminee',400000,datetime('now','-149 days'),datetime('now','-149 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-004' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1003,1003,id,date('now','-146 days'),date('now','-142 days'),100000 FROM products WHERE registration='1003 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1003);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1003,'RMC-DEMO-1003',11700,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1003,datetime('now','-142 days'),12180,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1003,1003,400000,'orange_money',datetime('now','-146 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1004,c.id,u.id,'terminee',525000,datetime('now','-137 days'),datetime('now','-137 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-005' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1004,1004,id,date('now','-134 days'),date('now','-129 days'),105000 FROM products WHERE registration='1004 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1004);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1004,'RMC-DEMO-1004',12550,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1004,datetime('now','-129 days'),13150,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1004,1004,525000,'airtel_money',datetime('now','-134 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1005,c.id,u.id,'terminee',220000,datetime('now','-125 days'),datetime('now','-125 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-006' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1005,1005,id,date('now','-122 days'),date('now','-120 days'),110000 FROM products WHERE registration='1005 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1005);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1005,'RMC-DEMO-1005',13400,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1005,datetime('now','-120 days'),13640,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1005,1005,110000,'especes',datetime('now','-122 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1006,c.id,u.id,'terminee',345000,datetime('now','-113 days'),datetime('now','-113 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-007' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1006,1006,id,date('now','-110 days'),date('now','-107 days'),115000 FROM products WHERE registration='1006 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1006);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1006,'RMC-DEMO-1006',14250,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1006,datetime('now','-107 days'),14610,'endommage','Rayure sur la portière',50000);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1006,1006,395000,'mvola',datetime('now','-110 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1007,c.id,u.id,'terminee',520000,datetime('now','-101 days'),datetime('now','-101 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-008' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1007,1007,id,date('now','-98 days'),date('now','-94 days'),130000 FROM products WHERE registration='1007 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1007);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1007,'RMC-DEMO-1007',15100,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1007,datetime('now','-94 days'),15580,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1007,1007,520000,'orange_money',datetime('now','-98 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1008,c.id,u.id,'terminee',675000,datetime('now','-89 days'),datetime('now','-89 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-009' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1008,1008,id,date('now','-86 days'),date('now','-81 days'),135000 FROM products WHERE registration='1008 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1008);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1008,'RMC-DEMO-1008',15950,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1008,datetime('now','-81 days'),16550,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1008,1008,675000,'airtel_money',datetime('now','-86 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1009,c.id,u.id,'terminee',280000,datetime('now','-77 days'),datetime('now','-77 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-010' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1009,1009,id,date('now','-74 days'),date('now','-72 days'),140000 FROM products WHERE registration='1009 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1009);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1009,'RMC-DEMO-1009',16800,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1009,datetime('now','-72 days'),17040,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1009,1009,140000,'especes',datetime('now','-74 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1010,c.id,u.id,'terminee',435000,datetime('now','-65 days'),datetime('now','-65 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-011' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1010,1010,id,date('now','-62 days'),date('now','-59 days'),145000 FROM products WHERE registration='1010 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1010);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1010,'RMC-DEMO-1010',17650,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1010,datetime('now','-59 days'),18010,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1010,1010,435000,'mvola',datetime('now','-62 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1011,c.id,u.id,'terminee',600000,datetime('now','-53 days'),datetime('now','-53 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-012' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1011,1011,id,date('now','-50 days'),date('now','-46 days'),150000 FROM products WHERE registration='1011 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1011);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1011,'RMC-DEMO-1011',18500,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1011,datetime('now','-46 days'),18980,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1011,1011,600000,'orange_money',datetime('now','-50 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1012,c.id,u.id,'terminee',775000,datetime('now','-41 days'),datetime('now','-41 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-013' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1012,1012,id,date('now','-38 days'),date('now','-33 days'),155000 FROM products WHERE registration='1012 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1012);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1012,'RMC-DEMO-1012',19350,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1012,datetime('now','-33 days'),19950,'endommage','Rayure sur la portière',50000);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1012,1012,825000,'airtel_money',datetime('now','-38 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1013,c.id,u.id,'terminee',360000,datetime('now','-29 days'),datetime('now','-29 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-014' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1013,1013,id,date('now','-26 days'),date('now','-24 days'),180000 FROM products WHERE registration='1013 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1013);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1013,'RMC-DEMO-1013',20200,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1013,datetime('now','-24 days'),20440,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1013,1013,180000,'especes',datetime('now','-26 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1014,c.id,u.id,'terminee',555000,datetime('now','-17 days'),datetime('now','-17 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-015' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1014,1014,id,date('now','-14 days'),date('now','-11 days'),185000 FROM products WHERE registration='1014 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1014);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1014,'RMC-DEMO-1014',21050,'Contrat de démonstration.');
INSERT OR IGNORE INTO returns (order_id,return_date,mileage,vehicle_condition,damages,extra_fee) VALUES (1014,datetime('now','-11 days'),21410,'bon',NULL,0);
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1014,1014,555000,'mvola',datetime('now','-14 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1015,c.id,u.id,'active',600000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-016' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1015,1015,id,date('now','-1 days'),date('now','+3 days'),150000 FROM products WHERE registration='1011 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1015);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1015,'RMC-DEMO-1015',21900,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1015,1015,300000,'orange_money',datetime('now','-1 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1016,c.id,u.id,'active',775000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-017' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1016,1016,id,date('now','-1 days'),date('now','+4 days'),155000 FROM products WHERE registration='1012 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1016);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1016,'RMC-DEMO-1016',22750,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1016,1016,387500,'airtel_money',datetime('now','-1 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1017,c.id,u.id,'active',360000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-018' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1017,1017,id,date('now','-1 days'),date('now','+1 days'),180000 FROM products WHERE registration='1013 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1017);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1017,'RMC-DEMO-1017',23600,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1017,1017,180000,'especes',datetime('now','-1 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1018,c.id,u.id,'active',555000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-019' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1018,1018,id,date('now','-1 days'),date('now','+2 days'),185000 FROM products WHERE registration='1014 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1018);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1018,'RMC-DEMO-1018',24450,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1018,1018,277500,'mvola',datetime('now','-1 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1019,c.id,u.id,'active',760000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-020' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1019,1019,id,date('now','-1 days'),date('now','+3 days'),190000 FROM products WHERE registration='1015 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1019);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1019,'RMC-DEMO-1019',25300,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1019,1019,380000,'orange_money',datetime('now','-1 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1020,c.id,u.id,'confirmee',1000000,datetime('now','-3 days'),datetime('now','-3 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-021' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1020,1020,id,date('now','+0 days'),date('now','+5 days'),200000 FROM products WHERE registration='1017 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1020);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1021,c.id,u.id,'confirmee',410000,datetime('now','-1 days'),datetime('now','-1 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-022' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1021,1021,id,date('now','+7 days'),date('now','+9 days'),205000 FROM products WHERE registration='1018 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1021);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1021,'RMC-DEMO-1021',27000,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1021,1021,136666,'especes',datetime('now','+0 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1022,c.id,u.id,'confirmee',750000,datetime('now','-2 days'),datetime('now','-2 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-023' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1022,1022,id,date('now','+11 days'),date('now','+14 days'),250000 FROM products WHERE registration='1019 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1022);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1023,c.id,u.id,'confirmee',1020000,datetime('now','-3 days'),datetime('now','-3 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-002' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1023,1023,id,date('now','+15 days'),date('now','+19 days'),255000 FROM products WHERE registration='1020 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1023);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1023,'RMC-DEMO-1023',28700,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1023,1023,340000,'orange_money',datetime('now','+0 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1024,c.id,u.id,'confirmee',1300000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-003' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1024,1024,id,date('now','+19 days'),date('now','+24 days'),260000 FROM products WHERE registration='1021 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1024);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1025,c.id,u.id,'confirmee',530000,datetime('now','-5 days'),datetime('now','-5 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-004' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1025,1025,id,date('now','+23 days'),date('now','+25 days'),265000 FROM products WHERE registration='1022 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1025);
INSERT OR IGNORE INTO rental_contracts (order_id,contract_number,departure_mileage,terms) VALUES (1025,'RMC-DEMO-1025',30400,'Contrat de démonstration.');
INSERT OR IGNORE INTO payments (id,order_id,amount,payment_method,payment_date) VALUES (1025,1025,176666,'especes',datetime('now','+0 days'));
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1026,c.id,u.id,'en_attente',675000,datetime('now','+0 days'),datetime('now','+0 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-005' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1026,1026,id,date('now','+20 days'),date('now','+23 days'),225000 FROM products WHERE registration='1026 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1026);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1027,c.id,u.id,'en_attente',360000,datetime('now','-1 days'),datetime('now','-1 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-006' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1027,1027,id,date('now','+23 days'),date('now','+27 days'),90000 FROM products WHERE registration='1001 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1027);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1028,c.id,u.id,'en_attente',475000,datetime('now','-2 days'),datetime('now','-2 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-007' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1028,1028,id,date('now','+26 days'),date('now','+31 days'),95000 FROM products WHERE registration='1002 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1028);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1029,c.id,u.id,'en_attente',200000,datetime('now','-3 days'),datetime('now','-3 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-008' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1029,1029,id,date('now','+29 days'),date('now','+31 days'),100000 FROM products WHERE registration='1003 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1029);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1030,c.id,u.id,'en_attente',315000,datetime('now','-4 days'),datetime('now','-4 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-009' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1030,1030,id,date('now','+32 days'),date('now','+35 days'),105000 FROM products WHERE registration='1004 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1030);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1031,c.id,u.id,'en_attente',440000,datetime('now','-5 days'),datetime('now','-5 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-010' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1031,1031,id,date('now','+35 days'),date('now','+39 days'),110000 FROM products WHERE registration='1005 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1031);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1032,c.id,u.id,'annulee',575000,datetime('now','-43 days'),datetime('now','-43 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-011' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1032,1032,id,date('now','-40 days'),date('now','-35 days'),115000 FROM products WHERE registration='1006 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1032);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1033,c.id,u.id,'annulee',260000,datetime('now','-28 days'),datetime('now','-28 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-012' AND u.email='agent3@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1033,1033,id,date('now','-25 days'),date('now','-23 days'),130000 FROM products WHERE registration='1007 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1033);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1034,c.id,u.id,'annulee',405000,datetime('now','-13 days'),datetime('now','-13 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-013' AND u.email='agent1@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1034,1034,id,date('now','-10 days'),date('now','-7 days'),135000 FROM products WHERE registration='1008 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1034);
INSERT OR IGNORE INTO orders (id,customer_id,user_id,status,total,created_at,updated_at) SELECT 1035,c.id,u.id,'annulee',560000,datetime('now','-3 days'),datetime('now','-3 days') FROM customers c,users u WHERE c.cin_number='DEMO-CIN-014' AND u.email='agent2@rmc.example.invalid';
INSERT INTO order_lines (id,order_id,product_id,start_date,end_date,daily_price) SELECT 1035,1035,id,date('now','+5 days'),date('now','+9 days'),140000 FROM products WHERE registration='1009 TBA' AND NOT EXISTS (SELECT 1 FROM order_lines WHERE id=1035);
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9001,id,'auth.login',datetime('now','-24 days') FROM users WHERE email='admin@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9002,id,'reservation.created:1001',datetime('now','-23 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9003,id,'reservation.confirmed:1001',datetime('now','-22 days') FROM users WHERE email='gestion1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9004,id,'rental.payment_recorded:1001',datetime('now','-21 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9005,id,'rental.return_recorded:1001',datetime('now','-20 days') FROM users WHERE email='agent2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9006,id,'auth.logout',datetime('now','-19 days') FROM users WHERE email='gestion2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9007,id,'auth.login',datetime('now','-18 days') FROM users WHERE email='admin@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9008,id,'reservation.created:1001',datetime('now','-17 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9009,id,'reservation.confirmed:1001',datetime('now','-16 days') FROM users WHERE email='gestion1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9010,id,'rental.payment_recorded:1001',datetime('now','-15 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9011,id,'rental.return_recorded:1001',datetime('now','-14 days') FROM users WHERE email='agent2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9012,id,'auth.logout',datetime('now','-13 days') FROM users WHERE email='gestion2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9013,id,'auth.login',datetime('now','-12 days') FROM users WHERE email='admin@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9014,id,'reservation.created:1001',datetime('now','-11 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9015,id,'reservation.confirmed:1001',datetime('now','-10 days') FROM users WHERE email='gestion1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9016,id,'rental.payment_recorded:1001',datetime('now','-9 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9017,id,'rental.return_recorded:1001',datetime('now','-8 days') FROM users WHERE email='agent2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9018,id,'auth.logout',datetime('now','-7 days') FROM users WHERE email='gestion2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9019,id,'auth.login',datetime('now','-6 days') FROM users WHERE email='admin@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9020,id,'reservation.created:1001',datetime('now','-5 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9021,id,'reservation.confirmed:1001',datetime('now','-4 days') FROM users WHERE email='gestion1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9022,id,'rental.payment_recorded:1001',datetime('now','-3 days') FROM users WHERE email='agent1@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9023,id,'rental.return_recorded:1001',datetime('now','-2 days') FROM users WHERE email='agent2@rmc.example.invalid';
INSERT OR IGNORE INTO audit_logs (id,user_id,action,created_at) SELECT 9024,id,'auth.logout',datetime('now','-1 days') FROM users WHERE email='gestion2@rmc.example.invalid';
