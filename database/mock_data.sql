-- =====================================================================
-- Hotel Relax MVC — Mock Data Script for Viva Demo
-- Run AFTER importing database/hotel_relax.sql
-- Inserts sample data into all 18 tables in one script.
--
-- Demo Login Credentials:
--   Admin        : admin / Admin@123           (from hotel_relax.sql)
--   Receptionist : receptionist / Reception@123 (from hotel_relax.sql)
--   Housekeeping : housekeeping / House@123     (from hotel_relax.sql)
--   Extra Staff  : reception2 / Staff@123
--                  housekeeper2 / Staff@123
--   Guests       : rahim / Guest@123
--                  nusrat / Guest@123
--                  tanvir / Guest@123
--                  sadia / Guest@123
-- =====================================================================

USE hotel_relax;

-- ---------------------------------------------------------------------
-- 1. USERS (Staff demo accounts use plain password; Guests use bcrypt hash)
--    Guest hash below is generated via password_hash('Guest@123', PASSWORD_DEFAULT)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO users (full_name, username, email, phone, password_hash, password, role, is_active) VALUES
('Kamrul Hasan',    'reception2',   'kamrul@hotelrelax.local',  '01711000001', NULL, 'Staff@123', 'receptionist', 1),
('Mitu Akter',      'housekeeper2', 'mitu@hotelrelax.local',    '01711000002', NULL, 'Staff@123', 'housekeeping', 1),
('Rahim Uddin',     'rahim',        'rahim@example.com',        '01712345671', '$2y$10$qiqXA0wPOihKWOxuRo6gz.DQQd0xXjXzDo0H6DzqzHEV6wuEZuDqS', NULL, 'guest', 1),
('Nusrat Jahan',    'nusrat',       'nusrat@example.com',       '01812345672', '$2y$10$qiqXA0wPOihKWOxuRo6gz.DQQd0xXjXzDo0H6DzqzHEV6wuEZuDqS', NULL, 'guest', 1),
('Tanvir Ahmed',    'tanvir',       'tanvir@example.com',       '01912345673', '$2y$10$qiqXA0wPOihKWOxuRo6gz.DQQd0xXjXzDo0H6DzqzHEV6wuEZuDqS', NULL, 'guest', 1),
('Sadia Islam',     'sadia',        'sadia@example.com',        '01612345674', '$2y$10$qiqXA0wPOihKWOxuRo6gz.DQQd0xXjXzDo0H6DzqzHEV6wuEZuDqS', NULL, 'guest', 1);

SET @admin_uid   := (SELECT id FROM users WHERE username = 'admin' LIMIT 1);
SET @recept_uid  := (SELECT id FROM users WHERE username = 'receptionist' LIMIT 1);
SET @house_uid   := (SELECT id FROM users WHERE username = 'housekeeping' LIMIT 1);
SET @recept2_uid := (SELECT id FROM users WHERE username = 'reception2' LIMIT 1);
SET @house2_uid  := (SELECT id FROM users WHERE username = 'housekeeper2' LIMIT 1);
SET @rahim_uid   := (SELECT id FROM users WHERE username = 'rahim' LIMIT 1);
SET @nusrat_uid  := (SELECT id FROM users WHERE username = 'nusrat' LIMIT 1);
SET @tanvir_uid  := (SELECT id FROM users WHERE username = 'tanvir' LIMIT 1);
SET @sadia_uid   := (SELECT id FROM users WHERE username = 'sadia' LIMIT 1);

-- ---------------------------------------------------------------------
-- 2. STAFF PROFILES
-- ---------------------------------------------------------------------
INSERT INTO staff_profiles (user_id, full_name, role_name, email, phone, is_active) VALUES
(@admin_uid,   'Hotel Administrator',      'admin',        'admin@hotelrelax.local',        '01700000001', 1),
(@recept_uid,  'Front Desk Receptionist',  'receptionist', 'receptionist@hotelrelax.local', '01700000002', 1),
(@house_uid,   'Housekeeping Staff',       'housekeeping', 'housekeeping@hotelrelax.local', '01700000003', 1),
(@recept2_uid, 'Kamrul Hasan',             'receptionist', 'kamrul@hotelrelax.local',       '01711000001', 1),
(@house2_uid,  'Mitu Akter',               'housekeeping', 'mitu@hotelrelax.local',         '01711000002', 1);

-- ---------------------------------------------------------------------
-- 3. GUESTS (4 online registered guests + 1 walk-in guest without user_id)
-- ---------------------------------------------------------------------
INSERT INTO guests (user_id, full_name, email, phone, nationality, national_id) VALUES
(@rahim_uid,  'Rahim Uddin',   'rahim@example.com',  '01712345671', 'Bangladeshi', '1995123456789'),
(@nusrat_uid, 'Nusrat Jahan',  'nusrat@example.com', '01812345672', 'Bangladeshi', '1998123456790'),
(@tanvir_uid, 'Tanvir Ahmed',  'tanvir@example.com', '01912345673', 'Bangladeshi', '1994123456791'),
(@sadia_uid,  'Sadia Islam',   'sadia@example.com',  '01612345674', 'Bangladeshi', '2000123456792'),
(NULL,        'Arif Chowdhury','arif@example.com',   '01512345675', 'Bangladeshi', '1992123456793');

SET @g_rahim  := (SELECT id FROM guests WHERE email = 'rahim@example.com' LIMIT 1);
SET @g_nusrat := (SELECT id FROM guests WHERE email = 'nusrat@example.com' LIMIT 1);
SET @g_tanvir := (SELECT id FROM guests WHERE email = 'tanvir@example.com' LIMIT 1);
SET @g_sadia  := (SELECT id FROM guests WHERE email = 'sadia@example.com' LIMIT 1);
SET @g_arif   := (SELECT id FROM guests WHERE email = 'arif@example.com' LIMIT 1);

-- ---------------------------------------------------------------------
-- 4. ROOM TYPES (matches pricing in models/Booking.php)
-- ---------------------------------------------------------------------
INSERT INTO room_types (type_name, base_price, max_guests, description, image_path) VALUES
('Single Room', 1500.00, 1, 'Cozy room for solo travelers with AC, Wi-Fi, and work desk.', NULL),
('Double Room', 2500.00, 2, 'Comfortable queen-bed room ideal for couples.', NULL),
('Twin Room',   2500.00, 2, 'Two single beds with city view and free breakfast.', NULL),
('Deluxe Room', 3500.00, 2, 'Spacious deluxe room with balcony, mini-bar, and smart TV.', NULL),
('Suite Room',  5000.00, 3, 'Luxury suite with living area, bathtub, and priority service.', NULL),
('Family Room', 6000.00, 4, 'Large family suite with two queen beds and dining corner.', NULL);

SET @rt_single := (SELECT id FROM room_types WHERE type_name = 'Single Room' LIMIT 1);
SET @rt_double := (SELECT id FROM room_types WHERE type_name = 'Double Room' LIMIT 1);
SET @rt_deluxe := (SELECT id FROM room_types WHERE type_name = 'Deluxe Room' LIMIT 1);
SET @rt_suite  := (SELECT id FROM room_types WHERE type_name = 'Suite Room' LIMIT 1);
SET @rt_family := (SELECT id FROM room_types WHERE type_name = 'Family Room' LIMIT 1);

-- ---------------------------------------------------------------------
-- 5. PHYSICAL ROOMS
--    Mix of available+clean (for check-in demo), occupied (for checkout),
--    available+dirty (for housekeeping), and maintenance.
-- ---------------------------------------------------------------------
INSERT IGNORE INTO rooms (room_number, room_type, floor_no, status, cleaning_status, notes) VALUES
('101', 'Single Room', '1', 'available',   'clean', 'Near elevator, quiet corner'),
('102', 'Double Room', '1', 'occupied',    'clean', 'Guest currently checked in'),
('103', 'Twin Room',   '1', 'available',   'dirty', 'Needs post-checkout cleaning'),
('201', 'Deluxe Room', '2', 'available',   'clean', 'Garden view balcony'),
('202', 'Deluxe Room', '2', 'occupied',    'clean', 'Extra pillow requested'),
('203', 'Suite Room',  '2', 'available',   'clean', 'VIP ready suite'),
('301', 'Family Room', '3', 'available',   'clean', 'Connected balcony, ideal for families'),
('302', 'Suite Room',  '3', 'maintenance', 'dirty', 'AC compressor repair pending');

SET @r_101 := (SELECT id FROM rooms WHERE room_number = '101' LIMIT 1);
SET @r_102 := (SELECT id FROM rooms WHERE room_number = '102' LIMIT 1);
SET @r_201 := (SELECT id FROM rooms WHERE room_number = '201' LIMIT 1);
SET @r_202 := (SELECT id FROM rooms WHERE room_number = '202' LIMIT 1);
SET @r_301 := (SELECT id FROM rooms WHERE room_number = '301' LIMIT 1);

-- ---------------------------------------------------------------------
-- 6. SEASONAL PRICING RULES
-- ---------------------------------------------------------------------
INSERT INTO pricing_rules (rule_name, room_type_id, start_date, end_date, price_per_night) VALUES
('Winter Holiday Offer',  @rt_deluxe, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 3200.00),
('Weekend Suite Special', @rt_suite,  CURDATE(), DATE_ADD(CURDATE(), INTERVAL 45 DAY), 4600.00),
('Family Vacation Deal',  @rt_family, DATE_ADD(CURDATE(), INTERVAL 10 DAY), DATE_ADD(CURDATE(), INTERVAL 40 DAY), 5400.00),
('Corporate Single Rate', @rt_single, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 60 DAY), 1350.00);

-- ---------------------------------------------------------------------
-- 7. BOOKINGS
--    Includes Pending (room NULL, ready for check-in), Confirmed,
--    checked_in (ready for checkout), checked_out, and Cancelled.
-- ---------------------------------------------------------------------
INSERT INTO bookings (guest_id, room_id, checkin_date, checkout_date, guests_count, total_price, status, details_json) VALUES
(@g_rahim,  NULL,   DATE_ADD(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 2, 7000.00,  'Pending',
 '{"room_type":"Deluxe Room","room_price_per_night":3500,"capacity":2,"number_of_nights":2}'),
(@g_nusrat, @r_102, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 2, 7500.00,  'checked_in',
 '{"room_type":"Double Room","room_price_per_night":2500,"capacity":2,"number_of_nights":3}'),
(@g_tanvir, @r_202, CURDATE(),                           DATE_ADD(CURDATE(), INTERVAL 2 DAY), 2, 7000.00,  'checked_in',
 '{"room_type":"Deluxe Room","room_price_per_night":3500,"capacity":2,"number_of_nights":2}'),
(@g_sadia,  @r_301, DATE_SUB(CURDATE(), INTERVAL 8 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY), 4, 18000.00, 'checked_out',
 '{"room_type":"Family Room","room_price_per_night":6000,"capacity":4,"number_of_nights":3}'),
(@g_rahim,  @r_201, DATE_SUB(CURDATE(), INTERVAL 15 DAY),DATE_SUB(CURDATE(), INTERVAL 13 DAY),2, 7000.00,  'checked_out',
 '{"room_type":"Deluxe Room","room_price_per_night":3500,"capacity":2,"number_of_nights":2}'),
(@g_arif,   NULL,   DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 1, 3000.00,  'Confirmed',
 '{"room_type":"Single Room","room_price_per_night":1500,"capacity":1,"number_of_nights":2}'),
(@g_nusrat, @r_101, DATE_SUB(CURDATE(), INTERVAL 25 DAY),DATE_SUB(CURDATE(), INTERVAL 23 DAY),1, 3000.00,  'Cancelled',
 '{"room_type":"Single Room","room_price_per_night":1500,"capacity":1,"number_of_nights":2}');

SET @b1 := (SELECT id FROM bookings WHERE guest_id = @g_rahim  AND status = 'Pending'     ORDER BY id DESC LIMIT 1);
SET @b2 := (SELECT id FROM bookings WHERE guest_id = @g_nusrat AND status = 'checked_in'  ORDER BY id DESC LIMIT 1);
SET @b3 := (SELECT id FROM bookings WHERE guest_id = @g_tanvir AND status = 'checked_in'  ORDER BY id DESC LIMIT 1);
SET @b4 := (SELECT id FROM bookings WHERE guest_id = @g_sadia  AND status = 'checked_out' ORDER BY id DESC LIMIT 1);
SET @b5 := (SELECT id FROM bookings WHERE guest_id = @g_rahim  AND status = 'checked_out' ORDER BY id DESC LIMIT 1);

-- ---------------------------------------------------------------------
-- 8. PAYMENTS (spread across today, this month, and last month
--    so Revenue Report filters always show real numbers)
-- ---------------------------------------------------------------------
INSERT INTO payments (booking_id, amount, payment_method, status, details_json, created_at) VALUES
(@b2, 7500.00,  'Card',  'paid',     '{"note":"Full advance payment at check-in"}', NOW()),
(@b3, 3500.00,  'bKash', 'recorded', '{"note":"Partial deposit for Room 202"}',     NOW()),
(@b4, 18000.00, 'Cash',  'completed','{"note":"Settled at checkout"}',              DATE_SUB(NOW(), INTERVAL 5 DAY)),
(@b5, 7000.00,  'Nagad', 'success',  '{"note":"Online payment completed"}',         DATE_SUB(NOW(), INTERVAL 13 DAY)),
(@b1, 2000.00,  'bKash', 'paid',     '{"note":"Booking confirmation advance"}',     DATE_SUB(NOW(), INTERVAL 35 DAY));

-- ---------------------------------------------------------------------
-- 9. SERVICE REQUESTS
-- ---------------------------------------------------------------------
INSERT INTO service_requests (guest_id, booking_id, service_type, description, status, details_json) VALUES
(@g_nusrat, CONCAT('BK-', LPAD(@b2, 6, '0')), 'Room Service',   'Two cups of green tea and club sandwich please.', 'in_progress', '{"room":"102"}'),
(@g_tanvir, CONCAT('BK-', LPAD(@b3, 6, '0')), 'Extra Amenities','Need two extra pillows and a dental kit.',        'pending',     '{"room":"202"}'),
(@g_sadia,  CONCAT('BK-', LPAD(@b4, 6, '0')), 'Laundry',        'Express laundry for 4 shirts.',                   'completed',   '{"room":"301"}'),
(@g_rahim,  CONCAT('BK-', LPAD(@b1, 6, '0')), 'Airport Pickup', 'Flight arrives at 10:30 AM from Chattogram.',     'pending',     '{"note":"Early arrival"}');

-- ---------------------------------------------------------------------
-- 10. REVIEWS
-- ---------------------------------------------------------------------
INSERT INTO reviews (guest_id, booking_id, rating, review_text) VALUES
(@g_sadia, CONCAT('BK-', LPAD(@b4, 6, '0')), 5, 'Amazing family room, very clean and friendly staff!'),
(@g_rahim, CONCAT('BK-', LPAD(@b5, 6, '0')), 4, 'Great balcony view and fast Wi-Fi. Breakfast could have more options.');

-- ---------------------------------------------------------------------
-- 11. ANNOUNCEMENTS
-- ---------------------------------------------------------------------
INSERT INTO announcements (title, content, valid_until, status) VALUES
('Winter Discount Live',     'Flat 10% off on Deluxe and Suite bookings this season.', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'active'),
('Scheduled Pool Cleaning',  'Rooftop pool will be closed for cleaning this Sunday 8 AM - 12 PM.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'active'),
('Staff Briefing Meeting',   'Monthly operations review at Conference Room A, Friday 10 AM.', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'active');

-- ---------------------------------------------------------------------
-- 12. HOUSEKEEPING TASKS
-- ---------------------------------------------------------------------
INSERT INTO housekeeping_tasks (room_number, task_type, priority, scheduled_date, assigned_to, status, details_json) VALUES
('103', 'Full Cleaning', 'High',   CURDATE(),                           'Mitu Akter',         'pending',     '{"note":"Post-checkout deep clean"}'),
('202', 'Towel Refresh', 'Normal', CURDATE(),                           'Housekeeping Staff', 'in_progress', '{"note":"Guest requested extra towels"}'),
('101', 'Sanitization',  'Normal', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Mitu Akter',         'completed',   '{"note":"Ready for check-in"}'),
('301', 'Deep Cleaning', 'High',   DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'Housekeeping Staff', 'completed',   '{"note":"Family room turned over"}'),
('203', 'VIP Prep',      'High',   DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Mitu Akter',         'pending',     '{"note":"Check minibar and flowers"}');

-- ---------------------------------------------------------------------
-- 13. MAINTENANCE REQUESTS
-- ---------------------------------------------------------------------
INSERT INTO maintenance_requests (room_id, severity, description, status, details_json) VALUES
('302', 'High',   'AC compressor making loud noise and not cooling properly.', 'pending',     '{"reported_by":"Housekeeping Staff"}'),
('103', 'Low',    'Bathroom exhaust fan switch feels loose.',                  'in_progress', '{"reported_by":"Mitu Akter"}'),
('201', 'Normal', 'Balcony sliding door latch needed lubrication.',            'resolved',    '{"reported_by":"Front Desk Receptionist"}');

-- ---------------------------------------------------------------------
-- 14. HOUSEKEEPING REPORTS
-- ---------------------------------------------------------------------
INSERT INTO housekeeping_reports (report_date, tasks_assigned, completed_tasks, pending_tasks, rooms_ready) VALUES
(DATE_SUB(CURDATE(), INTERVAL 2 DAY), 8, 8, 0, 6),
(DATE_SUB(CURDATE(), INTERVAL 1 DAY), 6, 5, 1, 5),
(CURDATE(),                           5, 2, 3, 4);

-- ---------------------------------------------------------------------
-- 15. ROLE ACTIVITY LOG TABLES
-- ---------------------------------------------------------------------
INSERT INTO admin_records (form_name, data_json, submitted_by) VALUES
('Admin - Add  Edit Physical Room Form.html',   '{"room_number":"201","room_type":"Deluxe Room","floor":"2","status":"available"}', @admin_uid),
('Admin - Broadcast Announcement Form.html',    '{"title":"Winter Discount Live","status":"active"}', @admin_uid),
('Admin - Seasonal Pricing Rule Form.html',     '{"rule_name":"Winter Holiday Offer","price_per_night":3200}', @admin_uid);

INSERT INTO receptionist_records (form_name, data_json, submitted_by) VALUES
('Receptionist - Guest Check-in & Room Assignment Form.html', '{"booking_id":"BK-000002","room_number":"102"}', @recept_uid),
('Receptionist - Billing Payment & Loyalty Redemption Form.html', '{"amount":7500,"payment_method":"Card"}', @recept_uid);

INSERT INTO guest_records (form_name, data_json, submitted_by) VALUES
('booking_details.html',  '{"room_type":"Deluxe Room","number_of_guests":2,"status":"Pending"}', @rahim_uid),
('service_requests.html', '{"service_type":"Room Service","request_details":"Two cups of green tea"}', @nusrat_uid),
('reviews.html',          '{"rating":5,"your_review":"Amazing family room!"}', @sadia_uid);

INSERT INTO housekeeping_records (form_name, data_json, submitted_by) VALUES
('tasks.html',       '{"room_number":"103","task_type":"Full Cleaning","priority":"High"}', @house2_uid),
('maintenance.html', '{"room_id":"302","severity":"High","description":"AC compressor issue"}', @house_uid),
('report.html',      '{"tasks_assigned":5,"completed_tasks":2,"pending_tasks":3,"rooms_ready":4}', @house_uid);

-- Done! Quick row-count summary:
SELECT 'users' AS table_name, COUNT(*) AS total_rows FROM users
UNION ALL SELECT 'guests', COUNT(*) FROM guests
UNION ALL SELECT 'staff_profiles', COUNT(*) FROM staff_profiles
UNION ALL SELECT 'room_types', COUNT(*) FROM room_types
UNION ALL SELECT 'rooms', COUNT(*) FROM rooms
UNION ALL SELECT 'pricing_rules', COUNT(*) FROM pricing_rules
UNION ALL SELECT 'bookings', COUNT(*) FROM bookings
UNION ALL SELECT 'payments', COUNT(*) FROM payments
UNION ALL SELECT 'service_requests', COUNT(*) FROM service_requests
UNION ALL SELECT 'reviews', COUNT(*) FROM reviews
UNION ALL SELECT 'announcements', COUNT(*) FROM announcements
UNION ALL SELECT 'housekeeping_tasks', COUNT(*) FROM housekeeping_tasks
UNION ALL SELECT 'maintenance_requests', COUNT(*) FROM maintenance_requests
UNION ALL SELECT 'housekeeping_reports', COUNT(*) FROM housekeeping_reports
UNION ALL SELECT 'admin_records', COUNT(*) FROM admin_records
UNION ALL SELECT 'receptionist_records', COUNT(*) FROM receptionist_records
UNION ALL SELECT 'guest_records', COUNT(*) FROM guest_records
UNION ALL SELECT 'housekeeping_records', COUNT(*) FROM housekeeping_records;
