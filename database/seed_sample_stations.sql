-- Sample polling stations (illustrative only)
-- In production import the full IEBC list via admin bulk upload or CSV import script.

USE wit_election;

INSERT INTO polling_stations (code, name, constituency_id, ward_name, registered_voters) VALUES
('001001001', 'Changamwe Primary School', 1, 'Port Reitz', 650),
('001001002', 'Mikindani Social Hall', 1, 'Port Reitz', 580),
('001001003', 'Bangladesh Grounds', 1, 'Kipevu', 720),
('002001001', 'Mikindani Primary', 2, 'Mikindani', 610),
('002001002', 'Jomvu Kuu Primary', 2, 'Jomvu Kuu', 540),
('003001001', 'Bamburi Primary School', 3, 'Bamburi', 680),
('003001002', 'Mwakirunge Primary', 3, 'Mwakirunge', 490),
('004001001', 'Nyali Primary School', 4, 'Frere Town', 710),
('004001002', 'Kongowea Social Hall', 4, 'Kongowea', 630),
('005001001', 'Likoni Primary School', 5, 'Likoni', 590),
('005001002', 'Mtongwe Primary', 5, 'Mtongwe', 520),
('006001001', 'Tudor Primary School', 6, 'Tudor', 670),
('006001002', 'Makadara Grounds', 6, 'Majengo', 580),
('047001001', 'Westlands Primary School', 272, 'Parklands', 690),
('047001002', 'Lavington Primary', 272, 'Lavington', 640),
('273001001', 'Dagoretti High School', 273, 'Kilimani', 710),
('276001001', 'Kibra Primary School', 276, 'Sarangombe', 680),
('288001001', 'Mathare Social Hall', 288, 'Mabatini', 720),
('141001001', 'Soy Primary School', 141, 'Soy', 550),
('172001001', 'Bahati Primary', 172, 'Bahati', 610),
('232001001', 'Alego Primary School', 232, 'Central Alego', 580),
('236001001', 'Kisumu East Primary', 236, 'Kajulu', 640),
('045001001', 'Moyale Primary School', 45, 'Township', 480);
