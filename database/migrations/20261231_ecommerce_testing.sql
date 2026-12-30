-- PureVia synthetic ecommerce fixtures v1. TEST DATABASE USE ONLY.
-- Select your target schema first. Stop on any error and run ROLLBACK.
-- No credentials, security/account changes, mail, or real gateway calls.
-- Apply once; later runs preserve any edits made while testing.
-- Stock is deducted for test purchases; cancellations restore it.
-- All reviews explicitly identify themselves as synthetic test data.

START TRANSACTION;

SET @pv_customer = (SELECT id FROM users WHERE email='jasjoan16@gmail.com' AND role_id=3 AND status='active' LIMIT 1);

SET @pv_admin = (SELECT MIN(id) FROM users WHERE role_id=1 AND status='active');

SET @pv_staff = (SELECT MIN(id) FROM users WHERE role_id=2 AND status='active');

SET @pv_rider = (SELECT MIN(id) FROM users WHERE role_id=4 AND status='active');

SELECT id AS test_customer_id FROM users WHERE id=@pv_customer FOR UPDATE;

SET @pv_new = NOT EXISTS(SELECT 1 FROM orders WHERE order_number='TEST-ECOM-V1-001');

SET @pv_v1 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000001' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v1 FOR UPDATE;

SET @pv_v2 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000002' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v2 FOR UPDATE;

SET @pv_v3 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000003' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v3 FOR UPDATE;

SET @pv_v4 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000004' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v4 FOR UPDATE;

SET @pv_v5 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000005' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v5 FOR UPDATE;

SET @pv_v6 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000006' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v6 FOR UPDATE;

SET @pv_v7 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000007' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v7 FOR UPDATE;

SET @pv_v8 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000008' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v8 FOR UPDATE;

SET @pv_v9 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000009' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v9 FOR UPDATE;

SET @pv_v10 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000010' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v10 FOR UPDATE;

SET @pv_v11 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000011' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v11 FOR UPDATE;

SET @pv_v12 = (SELECT MIN(v.id) FROM product_variants v JOIN products p ON p.id=v.product_id WHERE p.product_code='PRD-000012' AND p.status='active');

SELECT id AS test_variant_id FROM product_variants WHERE id=@pv_v12 FOR UPDATE;

SET @pv_ready = @pv_customer IS NOT NULL AND @pv_admin IS NOT NULL AND @pv_staff IS NOT NULL AND @pv_rider IS NOT NULL AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v1 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v2 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v3 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v4 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v5 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v6 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v7 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v8 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v9 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v10 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v11 AND stock_quantity>=10) AND EXISTS(SELECT 1 FROM product_variants WHERE id=@pv_v12 AND stock_quantity>=10);

SELECT IF(@pv_ready,'READY','STOP: expected active accounts or PRD-000001 through PRD-000012 with stock >=10 are missing') AS fixture_preflight;

SET @pv_apply = @pv_new AND @pv_ready;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-001',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v1)+(SELECT price*1 FROM product_variants WHERE id=@pv_v5),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v1)+(SELECT price*1 FROM product_variants WHERE id=@pv_v5))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 55 DAY),DATE_SUB(NOW(),INTERVAL 55 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o1 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-001' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o1,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v1 AND @pv_apply;

SET @pv_i1_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o1 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v1));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o1,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v5 AND @pv_apply;

SET @pv_i1_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o1 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v5));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-001',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 55 DAY),DATE_SUB(NOW(),INTERVAL 55 DAY),DATE_SUB(NOW(),INTERVAL 55 DAY) FROM orders WHERE id=@pv_o1 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-002',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v2)+(SELECT price*1 FROM product_variants WHERE id=@pv_v6),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v2)+(SELECT price*1 FROM product_variants WHERE id=@pv_v6))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 48 DAY),DATE_SUB(NOW(),INTERVAL 48 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o2 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-002' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o2,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v2 AND @pv_apply;

SET @pv_i2_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o2 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v2));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o2,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v6 AND @pv_apply;

SET @pv_i2_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o2 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v6));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-002',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 48 DAY),DATE_SUB(NOW(),INTERVAL 48 DAY),DATE_SUB(NOW(),INTERVAL 48 DAY) FROM orders WHERE id=@pv_o2 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-003',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v3)+(SELECT price*1 FROM product_variants WHERE id=@pv_v7),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v3)+(SELECT price*1 FROM product_variants WHERE id=@pv_v7))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 41 DAY),DATE_SUB(NOW(),INTERVAL 41 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o3 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-003' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o3,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v3 AND @pv_apply;

SET @pv_i3_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o3 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v3));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o3,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v7 AND @pv_apply;

SET @pv_i3_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o3 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v7));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-003',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 41 DAY),DATE_SUB(NOW(),INTERVAL 41 DAY),DATE_SUB(NOW(),INTERVAL 41 DAY) FROM orders WHERE id=@pv_o3 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-004',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v4)+(SELECT price*1 FROM product_variants WHERE id=@pv_v8),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v4)+(SELECT price*1 FROM product_variants WHERE id=@pv_v8))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 34 DAY),DATE_SUB(NOW(),INTERVAL 34 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o4 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-004' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o4,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v4 AND @pv_apply;

SET @pv_i4_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o4 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v4));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o4,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v8 AND @pv_apply;

SET @pv_i4_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o4 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v8));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-004',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 34 DAY),DATE_SUB(NOW(),INTERVAL 34 DAY),DATE_SUB(NOW(),INTERVAL 34 DAY) FROM orders WHERE id=@pv_o4 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-005',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v5)+(SELECT price*1 FROM product_variants WHERE id=@pv_v9),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v5)+(SELECT price*1 FROM product_variants WHERE id=@pv_v9))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 27 DAY),DATE_SUB(NOW(),INTERVAL 27 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o5 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-005' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o5,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v5 AND @pv_apply;

SET @pv_i5_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o5 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v5));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o5,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v9 AND @pv_apply;

SET @pv_i5_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o5 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v9));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-005',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 27 DAY),DATE_SUB(NOW(),INTERVAL 27 DAY),DATE_SUB(NOW(),INTERVAL 27 DAY) FROM orders WHERE id=@pv_o5 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-006',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v6)+(SELECT price*1 FROM product_variants WHERE id=@pv_v10),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v6)+(SELECT price*1 FROM product_variants WHERE id=@pv_v10))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 20 DAY),DATE_SUB(NOW(),INTERVAL 20 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o6 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-006' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o6,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v6 AND @pv_apply;

SET @pv_i6_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o6 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v6));

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o6,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v10 AND @pv_apply;

SET @pv_i6_1 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o6 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v10));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-006',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 20 DAY),DATE_SUB(NOW(),INTERVAL 20 DAY),DATE_SUB(NOW(),INTERVAL 20 DAY) FROM orders WHERE id=@pv_o6 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-007',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v7),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v7))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o7 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-007' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o7,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v7 AND @pv_apply;

SET @pv_i7_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o7 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v7));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-007',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY) FROM orders WHERE id=@pv_o7 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-008',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v8),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v8))+8,'paid','completed',DATE_SUB(NOW(),INTERVAL 6 DAY),DATE_SUB(NOW(),INTERVAL 6 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o8 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-008' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o8,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v8 AND @pv_apply;

SET @pv_i8_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o8 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v8));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-008',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 6 DAY),DATE_SUB(NOW(),INTERVAL 6 DAY),DATE_SUB(NOW(),INTERVAL 6 DAY) FROM orders WHERE id=@pv_o8 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-009',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v9),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v9))+8,'paid','delivered',DATE_SUB(NOW(),INTERVAL 14 DAY),DATE_SUB(NOW(),INTERVAL 14 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o9 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-009' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o9,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v9 AND @pv_apply;

SET @pv_i9_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o9 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v9));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-009',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 14 DAY),DATE_SUB(NOW(),INTERVAL 14 DAY),DATE_SUB(NOW(),INTERVAL 14 DAY) FROM orders WHERE id=@pv_o9 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-010',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v10),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v10))+8,'paid','delivered',DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o10 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-010' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o10,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v10 AND @pv_apply;

SET @pv_i10_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o10 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v10));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-010',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_SUB(NOW(),INTERVAL 13 DAY) FROM orders WHERE id=@pv_o10 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-011',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v11),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v11))+8,'paid','delivered',DATE_SUB(NOW(),INTERVAL 12 DAY),DATE_SUB(NOW(),INTERVAL 12 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o11 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-011' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o11,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v11 AND @pv_apply;

SET @pv_i11_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o11 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v11));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-011',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 12 DAY),DATE_SUB(NOW(),INTERVAL 12 DAY),DATE_SUB(NOW(),INTERVAL 12 DAY) FROM orders WHERE id=@pv_o11 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-012',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v12),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v12))+8,'paid','delivered',DATE_SUB(NOW(),INTERVAL 11 DAY),DATE_SUB(NOW(),INTERVAL 11 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o12 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-012' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o12,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v12 AND @pv_apply;

SET @pv_i12_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o12 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v12));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-012',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 11 DAY),DATE_SUB(NOW(),INTERVAL 11 DAY),DATE_SUB(NOW(),INTERVAL 11 DAY) FROM orders WHERE id=@pv_o12 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-013',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v1),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v1))+8,'pending','pending',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o13 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-013' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o13,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v1 AND @pv_apply;

SET @pv_i13_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o13 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v1));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'pending','TEST-NOT-REAL-TEST-ECOM-V1-013',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o13 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-014',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v2),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v2))+8,'pending','confirmed',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o14 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-014' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o14,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v2 AND @pv_apply;

SET @pv_i14_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o14 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v2));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'pending','TEST-NOT-REAL-TEST-ECOM-V1-014',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o14 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-015',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v3),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v3))+8,'pending','preparing',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o15 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-015' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o15,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v3 AND @pv_apply;

SET @pv_i15_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o15 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v3));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'pending','TEST-NOT-REAL-TEST-ECOM-V1-015',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o15 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-016',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v4),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v4))+8,'pending','shipping',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o16 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-016' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o16,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v4 AND @pv_apply;

SET @pv_i16_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o16 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v4));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'pending','TEST-NOT-REAL-TEST-ECOM-V1-016',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o16 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-017',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v5),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v5))+8,'paid','shipping',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o17 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-017' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o17,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v5 AND @pv_apply;

SET @pv_i17_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o17 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v5));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'paid','TEST-NOT-REAL-TEST-ECOM-V1-017',NULL,@pv_staff,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o17 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-018',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*2 FROM product_variants WHERE id=@pv_v6),8,((SELECT price*2 FROM product_variants WHERE id=@pv_v6))+8,'failed','cancelled',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),'TEST DATA - cancellation','Synthetic cancellation fixture; stock already restored',DATE_SUB(NOW(),INTERVAL 1 DAY) FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o18 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-018' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o18,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),2,v.price,v.price*2 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v6 AND @pv_apply;

SET @pv_i18_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o18 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v6));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'failed','TEST-NOT-REAL-TEST-ECOM-V1-018',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o18 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-019',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v7),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v7))+8,'refunded','cancelled',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY),'TEST DATA - cancellation','Synthetic cancellation fixture; stock already restored',DATE_SUB(NOW(),INTERVAL 1 DAY) FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o19 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-019' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o19,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v7 AND @pv_apply;

SET @pv_i19_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o19 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v7));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'online',total_amount,'refunded','TEST-NOT-REAL-TEST-ECOM-V1-019',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM orders WHERE id=@pv_o19 AND @pv_apply;

INSERT INTO orders(user_id,order_number,first_name,last_name,email,phone,address_line1,address_line2,barangay,city,province,postal_code,country,subtotal,shipping_fee,total_amount,payment_status,order_status,created_at,updated_at,cancellation_reason,cancellation_details,cancelled_at)
SELECT u.id,'TEST-ECOM-V1-020',u.first_name,u.last_name,u.email,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',(SELECT price*1 FROM product_variants WHERE id=@pv_v8),8,((SELECT price*1 FROM product_variants WHERE id=@pv_v8))+8,'refunded','delivered',DATE_SUB(NOW(),INTERVAL 8 DAY),DATE_SUB(NOW(),INTERVAL 8 DAY),NULL,NULL,NULL FROM users u WHERE u.id=@pv_customer AND @pv_apply;

SET @pv_o20 = (SELECT id FROM orders WHERE order_number='TEST-ECOM-V1-020' AND user_id=@pv_customer);

INSERT INTO order_items(order_id,product_id,product_name,quantity,unit_price,subtotal) SELECT @pv_o20,p.id,LEFT(CONCAT(p.product_name,' (',v.size_capacity,')'),200),1,v.price,v.price*1 FROM product_variants v JOIN products p ON p.id=v.product_id WHERE v.id=@pv_v8 AND @pv_apply;

SET @pv_i20_0 = (SELECT MIN(id) FROM order_items WHERE order_id=@pv_o20 AND product_id=(SELECT product_id FROM product_variants WHERE id=@pv_v8));

INSERT INTO payments(order_id,payment_method,amount,payment_status,transaction_reference,gateway_reference,verified_by,verified_at,created_at,updated_at) SELECT id,'cod',total_amount,'refunded','TEST-NOT-REAL-TEST-ECOM-V1-020',NULL,NULL,NULL,DATE_SUB(NOW(),INTERVAL 8 DAY),DATE_SUB(NOW(),INTERVAL 8 DAY) FROM orders WHERE id=@pv_o20 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-001',SHA2('pv-ecom-v1-buy-1-0',256),SHA2('pv-ecom-v1-buy-1-0-1',256),DATE_SUB(NOW(),INTERVAL 55 DAY) FROM product_variants v WHERE v.id=@pv_v1 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v1 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-001',SHA2('pv-ecom-v1-buy-1-1',256),SHA2('pv-ecom-v1-buy-1-1-1',256),DATE_SUB(NOW(),INTERVAL 55 DAY) FROM product_variants v WHERE v.id=@pv_v5 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v5 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-002',SHA2('pv-ecom-v1-buy-2-0',256),SHA2('pv-ecom-v1-buy-2-0-1',256),DATE_SUB(NOW(),INTERVAL 48 DAY) FROM product_variants v WHERE v.id=@pv_v2 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v2 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-002',SHA2('pv-ecom-v1-buy-2-1',256),SHA2('pv-ecom-v1-buy-2-1-1',256),DATE_SUB(NOW(),INTERVAL 48 DAY) FROM product_variants v WHERE v.id=@pv_v6 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v6 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-003',SHA2('pv-ecom-v1-buy-3-0',256),SHA2('pv-ecom-v1-buy-3-0-2',256),DATE_SUB(NOW(),INTERVAL 41 DAY) FROM product_variants v WHERE v.id=@pv_v3 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v3 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-003',SHA2('pv-ecom-v1-buy-3-1',256),SHA2('pv-ecom-v1-buy-3-1-1',256),DATE_SUB(NOW(),INTERVAL 41 DAY) FROM product_variants v WHERE v.id=@pv_v7 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v7 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-004',SHA2('pv-ecom-v1-buy-4-0',256),SHA2('pv-ecom-v1-buy-4-0-1',256),DATE_SUB(NOW(),INTERVAL 34 DAY) FROM product_variants v WHERE v.id=@pv_v4 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v4 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-004',SHA2('pv-ecom-v1-buy-4-1',256),SHA2('pv-ecom-v1-buy-4-1-1',256),DATE_SUB(NOW(),INTERVAL 34 DAY) FROM product_variants v WHERE v.id=@pv_v8 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v8 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-005',SHA2('pv-ecom-v1-buy-5-0',256),SHA2('pv-ecom-v1-buy-5-0-1',256),DATE_SUB(NOW(),INTERVAL 27 DAY) FROM product_variants v WHERE v.id=@pv_v5 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v5 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-005',SHA2('pv-ecom-v1-buy-5-1',256),SHA2('pv-ecom-v1-buy-5-1-1',256),DATE_SUB(NOW(),INTERVAL 27 DAY) FROM product_variants v WHERE v.id=@pv_v9 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v9 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-006',SHA2('pv-ecom-v1-buy-6-0',256),SHA2('pv-ecom-v1-buy-6-0-2',256),DATE_SUB(NOW(),INTERVAL 20 DAY) FROM product_variants v WHERE v.id=@pv_v6 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v6 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-006',SHA2('pv-ecom-v1-buy-6-1',256),SHA2('pv-ecom-v1-buy-6-1-1',256),DATE_SUB(NOW(),INTERVAL 20 DAY) FROM product_variants v WHERE v.id=@pv_v10 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v10 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-007',SHA2('pv-ecom-v1-buy-7-0',256),SHA2('pv-ecom-v1-buy-7-0-1',256),DATE_SUB(NOW(),INTERVAL 13 DAY) FROM product_variants v WHERE v.id=@pv_v7 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v7 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-008',SHA2('pv-ecom-v1-buy-8-0',256),SHA2('pv-ecom-v1-buy-8-0-1',256),DATE_SUB(NOW(),INTERVAL 6 DAY) FROM product_variants v WHERE v.id=@pv_v8 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v8 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-009',SHA2('pv-ecom-v1-buy-9-0',256),SHA2('pv-ecom-v1-buy-9-0-2',256),DATE_SUB(NOW(),INTERVAL 14 DAY) FROM product_variants v WHERE v.id=@pv_v9 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v9 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-010',SHA2('pv-ecom-v1-buy-10-0',256),SHA2('pv-ecom-v1-buy-10-0-1',256),DATE_SUB(NOW(),INTERVAL 13 DAY) FROM product_variants v WHERE v.id=@pv_v10 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v10 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-011',SHA2('pv-ecom-v1-buy-11-0',256),SHA2('pv-ecom-v1-buy-11-0-1',256),DATE_SUB(NOW(),INTERVAL 12 DAY) FROM product_variants v WHERE v.id=@pv_v11 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v11 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-012',SHA2('pv-ecom-v1-buy-12-0',256),SHA2('pv-ecom-v1-buy-12-0-2',256),DATE_SUB(NOW(),INTERVAL 11 DAY) FROM product_variants v WHERE v.id=@pv_v12 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v12 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-013',SHA2('pv-ecom-v1-buy-13-0',256),SHA2('pv-ecom-v1-buy-13-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v1 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v1 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-014',SHA2('pv-ecom-v1-buy-14-0',256),SHA2('pv-ecom-v1-buy-14-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v2 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v2 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-015',SHA2('pv-ecom-v1-buy-15-0',256),SHA2('pv-ecom-v1-buy-15-0-2',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v3 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v3 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-016',SHA2('pv-ecom-v1-buy-16-0',256),SHA2('pv-ecom-v1-buy-16-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v4 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v4 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-017',SHA2('pv-ecom-v1-buy-17-0',256),SHA2('pv-ecom-v1-buy-17-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v5 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v5 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-018',SHA2('pv-ecom-v1-buy-18-0',256),SHA2('pv-ecom-v1-buy-18-0-2',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v6 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v6 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'add','cancelled_order',2,v.stock_quantity,v.stock_quantity+2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - cancelled purchase; reserved stock restored',SHA2('pv-ecom-v1-cancel-18-0',256),SHA2('pv-ecom-v1-cancel-18-0-2',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v6 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity+2 WHERE id=@pv_v6 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-019',SHA2('pv-ecom-v1-buy-19-0',256),SHA2('pv-ecom-v1-buy-19-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v7 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v7 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'add','cancelled_order',1,v.stock_quantity,v.stock_quantity+1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - cancelled purchase; reserved stock restored',SHA2('pv-ecom-v1-cancel-19-0',256),SHA2('pv-ecom-v1-cancel-19-0-1',256),DATE_SUB(NOW(),INTERVAL 1 DAY) FROM product_variants v WHERE v.id=@pv_v7 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity+1 WHERE id=@pv_v7 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint,created_at) SELECT v.id,v.product_id,@pv_admin,'remove','other',1,v.stock_quantity,v.stock_quantity-1,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - purchase TEST-ECOM-V1-020',SHA2('pv-ecom-v1-buy-20-0',256),SHA2('pv-ecom-v1-buy-20-0-1',256),DATE_SUB(NOW(),INTERVAL 8 DAY) FROM product_variants v WHERE v.id=@pv_v8 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-1 WHERE id=@pv_v8 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint) SELECT v.id,v.product_id,@pv_admin,'add','restock',10,v.stock_quantity,v.stock_quantity+10,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - synthetic restock adjustment',SHA2('pv-ecom-v1-restock',256),SHA2('pv-ecom-v1-restock-10',256) FROM product_variants v WHERE v.id=@pv_v12 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity+10 WHERE id=@pv_v12 AND @pv_apply;

INSERT INTO inventory_adjustments(variant_id,product_id,user_id,adjustment_type,reason,quantity,stock_before,stock_after,threshold_before,threshold_after,notes,request_key,request_fingerprint) SELECT v.id,v.product_id,@pv_admin,'remove','damaged_expired',2,v.stock_quantity,v.stock_quantity-2,v.low_stock_threshold,v.low_stock_threshold,'TEST DATA - synthetic damaged_expired adjustment',SHA2('pv-ecom-v1-damaged_expired',256),SHA2('pv-ecom-v1-damaged_expired-2',256) FROM product_variants v WHERE v.id=@pv_v12 AND @pv_apply;

UPDATE product_variants SET stock_quantity=stock_quantity-2 WHERE id=@pv_v12 AND @pv_apply;

UPDATE products p JOIN (SELECT product_id,SUM(stock_quantity) AS total FROM product_variants GROUP BY product_id) v ON v.product_id=p.id SET p.stock_quantity=v.total WHERE p.product_code IN ('PRD-000001','PRD-000002','PRD-000003','PRD-000004','PRD-000005','PRD-000006','PRD-000007','PRD-000008','PRD-000009','PRD-000010','PRD-000011','PRD-000012') AND @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o1,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 55 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 55 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 55 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o2,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 48 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 48 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 48 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o3,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 41 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 41 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 41 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o4,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 34 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 34 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 34 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o5,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 27 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 27 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 27 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o6,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 20 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 20 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 20 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o7,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 13 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 13 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o8,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 6 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 6 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 6 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o9,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 14 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 14 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 14 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o10,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 13 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 13 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 13 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o11,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 12 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 12 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 12 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o12,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 11 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 11 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 11 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o15,@pv_rider,@pv_staff,'assigned','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 1 DAY),NULL,NULL WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o16,@pv_rider,@pv_staff,'out_for_delivery','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 1 DAY),INTERVAL 1 HOUR),NULL WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o17,@pv_rider,@pv_staff,'failed','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 1 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 1 DAY),INTERVAL 1 HOUR),NULL WHERE @pv_apply;

INSERT INTO order_deliveries(order_id,rider_id,assigned_by,status,note,assigned_at,started_at,delivered_at) SELECT @pv_o20,@pv_rider,@pv_staff,'delivered','TEST DATA - simulated delivery; do not dispatch',DATE_SUB(NOW(),INTERVAL 8 DAY),DATE_ADD(DATE_SUB(NOW(),INTERVAL 8 DAY),INTERVAL 1 HOUR),DATE_ADD(DATE_SUB(NOW(),INTERVAL 8 DAY),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,5,'TEST DATA - synthetic review','TEST DATA - Synthetic review for testing the product review layout, star rating, and pagination.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 52 DAY) FROM order_items i WHERE i.id=@pv_i1_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,4,'TEST DATA - synthetic review','TEST DATA - Synthetic medium-length review. This is a test record, not an actual customer experience.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 45 DAY) FROM order_items i WHERE i.id=@pv_i2_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,3,'TEST DATA - synthetic review','TEST DATA - Synthetic three-star review to test average-rating calculations and filters.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 38 DAY) FROM order_items i WHERE i.id=@pv_i3_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,5,'TEST DATA - synthetic review','TEST DATA - Synthetic review with a longer paragraph for checking responsive wrapping on desktop and mobile screens. No product performance claim is being made.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 31 DAY) FROM order_items i WHERE i.id=@pv_i4_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,2,'TEST DATA - synthetic review','TEST DATA - Synthetic lower rating to test the rating distribution display.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 24 DAY) FROM order_items i WHERE i.id=@pv_i5_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,4,'TEST DATA - synthetic review','TEST DATA - Synthetic review used to check the storefront review carousel.',0,0,'approved',DATE_SUB(NOW(),INTERVAL 17 DAY) FROM order_items i WHERE i.id=@pv_i6_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,4,'TEST DATA - synthetic review','TEST DATA - Synthetic pending review for testing administrator moderation.',0,0,'pending',DATE_SUB(NOW(),INTERVAL 10 DAY) FROM order_items i WHERE i.id=@pv_i7_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO product_reviews(product_id,user_id,rating,title,review_text,verified_purchase,helpful_count,status,created_at) SELECT i.product_id,@pv_customer,1,'TEST DATA - synthetic review','TEST DATA - Synthetic rejected review; it should not appear in public review lists.',0,0,'rejected',DATE_SUB(NOW(),INTERVAL 3 DAY) FROM order_items i WHERE i.id=@pv_i8_0 AND @pv_apply AND NOT EXISTS(SELECT 1 FROM product_reviews r WHERE r.user_id=@pv_customer AND r.product_id=i.product_id);

INSERT INTO order_return_requests(order_id,reason,resolution,details,status,return_method,evidence_json,internal_note,resolution_reference,reviewed_by,created_at) SELECT @pv_o9,'Product arrived damaged','refund','TEST DATA - synthetic return for ecommerce testing. Do not arrange a real collection.','pending','courier','[]','TEST DATA - Awaiting inspection; do not add damaged goods to sellable stock.',NULL,NULL,DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_return_items(return_request_id,order_item_id,quantity) SELECT r.id,i.id,1 FROM order_return_requests r JOIN order_items i ON i.order_id=r.order_id WHERE r.order_id=@pv_o9 AND i.id=@pv_i9_0 AND @pv_apply;

INSERT INTO order_return_requests(order_id,reason,resolution,details,status,return_method,evidence_json,internal_note,resolution_reference,reviewed_by,created_at) SELECT @pv_o10,'Wrong item received','replacement','TEST DATA - synthetic return for ecommerce testing. Do not arrange a real collection.','approved','dropoff','[]','TEST DATA - Approved synthetic replacement; awaiting received-item inspection.',NULL,@pv_admin,DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_return_items(return_request_id,order_item_id,quantity) SELECT r.id,i.id,1 FROM order_return_requests r JOIN order_items i ON i.order_id=r.order_id WHERE r.order_id=@pv_o10 AND i.id=@pv_i10_0 AND @pv_apply;

INSERT INTO order_return_requests(order_id,reason,resolution,details,status,return_method,evidence_json,internal_note,resolution_reference,reviewed_by,created_at) SELECT @pv_o11,'Product arrived damaged','replacement','TEST DATA - synthetic return for ecommerce testing. Do not arrange a real collection.','completed','courier','[]','TEST DATA - Synthetic replacement fulfilled; damaged unit was not restocked.','TEST-NOT-REAL-replacement-11',@pv_admin,DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_return_items(return_request_id,order_item_id,quantity) SELECT r.id,i.id,1 FROM order_return_requests r JOIN order_items i ON i.order_id=r.order_id WHERE r.order_id=@pv_o11 AND i.id=@pv_i11_0 AND @pv_apply;

INSERT INTO order_return_requests(order_id,reason,resolution,details,status,return_method,evidence_json,internal_note,resolution_reference,reviewed_by,created_at) SELECT @pv_o12,'Changed mind','refund','TEST DATA - synthetic return for ecommerce testing. Do not arrange a real collection.','rejected','dropoff','[]','TEST DATA - Synthetic rejected request; order and stock remain unchanged.',NULL,@pv_admin,DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_return_items(return_request_id,order_item_id,quantity) SELECT r.id,i.id,1 FROM order_return_requests r JOIN order_items i ON i.order_id=r.order_id WHERE r.order_id=@pv_o12 AND i.id=@pv_i12_0 AND @pv_apply;

INSERT INTO order_return_requests(order_id,reason,resolution,details,status,return_method,evidence_json,internal_note,resolution_reference,reviewed_by,created_at) SELECT @pv_o20,'Product arrived damaged','refund','TEST DATA - synthetic return for ecommerce testing. Do not arrange a real collection.','completed','courier','[]','TEST DATA - Synthetic refund fulfilled; damaged unit was not restocked.','TEST-NOT-REAL-refund-20',@pv_admin,DATE_SUB(NOW(),INTERVAL 1 DAY) WHERE @pv_apply;

INSERT INTO order_return_items(return_request_id,order_item_id,quantity) SELECT r.id,i.id,1 FROM order_return_requests r JOIN order_items i ON i.order_id=r.order_id WHERE r.order_id=@pv_o20 AND i.id=@pv_i20_0 AND @pv_apply;

INSERT INTO user_addresses(user_id,address_label,recipient_first_name,recipient_last_name,phone,address_line1,address_line2,barangay,city,province,postal_code,country,is_default) SELECT id,'TEST DATA',first_name,last_name,'09000000000','TEST DATA - 123 Sample Street','SYNTHETIC ADDRESS - DO NOT SHIP','Pinagbuhatan','Pasig','Metro Manila','1602','Philippines',0 FROM users WHERE id=@pv_customer AND @pv_apply AND NOT EXISTS(SELECT 1 FROM user_addresses WHERE user_id=@pv_customer AND address_label='TEST DATA');

INSERT INTO carts(user_id) SELECT @pv_customer WHERE @pv_apply AND NOT EXISTS(SELECT 1 FROM carts WHERE user_id=@pv_customer);

INSERT INTO cart_items(cart_id,product_variant_id,quantity) SELECT c.id,@pv_v11,1 FROM carts c WHERE c.user_id=@pv_customer AND @pv_apply AND NOT EXISTS(SELECT 1 FROM cart_items i WHERE i.cart_id=c.id AND i.product_variant_id=@pv_v11);

INSERT INTO cart_items(cart_id,product_variant_id,quantity) SELECT c.id,@pv_v12,1 FROM carts c WHERE c.user_id=@pv_customer AND @pv_apply AND NOT EXISTS(SELECT 1 FROM cart_items i WHERE i.cart_id=c.id AND i.product_variant_id=@pv_v12);

COMMIT;

SELECT IF(NOT @pv_ready,'NOT APPLIED: preflight failed',IF(@pv_new,'TEST DATA APPLIED','ALREADY APPLIED: no changes made')) AS fixture_result;

SELECT COUNT(*) AS test_orders FROM orders WHERE order_number LIKE 'TEST-ECOM-V1-%';
