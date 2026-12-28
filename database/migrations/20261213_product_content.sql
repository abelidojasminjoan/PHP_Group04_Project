-- Product copy, usage directions, and skin concern descriptions.
-- General usage references:
-- https://www.aad.org/public/everyday-care/skin-care-basics/care/face-washing-101
-- https://www.aad.org/public/everyday-care/skin-care-basics/care/apply-skin-care-certain-order
-- https://www.aad.org/public/everyday-care/sun-protection/shade-clothing-sunscreen/how-to-apply-sunscreen
-- Product-specific contact times and exfoliant frequency remain label-dependent.
START TRANSACTION;

INSERT INTO skin_concerns(concern_name,description,status) VALUES('Acne','Breakouts, blackheads, and blemish-prone areas. This concern helps organize a routine focused on cleansing and appropriate pore care.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Aging','The appearance of fine lines and skin that looks less supple. A routine may focus on moisture, a smoother-looking finish, and daytime sun care.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Brightening','A skincare goal for a fresher, more radiant-looking complexion. This label concerns appearance rather than changing your natural skin color.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Dark Spots','Localized marks that look darker than the surrounding skin, including marks left after blemishes. The skincare goal is a more even-looking complexion.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Dryness','Skin that feels tight, rough, or short of moisture, sometimes with flaky areas. A routine focuses on comfortable cleansing and regular moisturizing.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Enlarged Pores','Pores that appear more noticeable, often around the nose and T-zone. A routine may focus on surface oil and buildup without promising to permanently shrink pores.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Hyperpigmentation','Uneven-looking patches of darker pigment across the skin. This is a tone-related skincare goal and does not identify the cause of pigmentation.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Redness','Skin that looks flushed or feels easily uncomfortable. A simple, comfort-focused routine may be preferred; this label does not establish a skin diagnosis.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Excess Oil','Visible surface oil or shine, especially around the forehead, nose, and chin. A routine focuses on fresh cleansing and a comfortable skin feel.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Dullness','Skin that looks tired or lacks radiance. A consistent cleansing and moisturizing routine can support a fresher-looking finish.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Uneven Texture','Skin that feels rough or looks bumpy rather than smooth. This concern helps identify routines focused on surface buildup and a smoother-looking finish.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);
INSERT INTO skin_concerns(concern_name,description,status) VALUES('Sun Exposure','Time outdoors or exposure to sunlight. A daytime routine includes appropriate labeled sunscreen, regular reapplication, shade, and protective clothing.','active') ON DUPLICATE KEY UPDATE description=VALUES(description);

UPDATE products SET description='Aloe Vera Soothe is a lightweight moisturizer for skin that feels dry or tight. Its fresh, soft finish makes it easy to layer after serum and before daytime sunscreen.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Aloe Vera Soothe Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Aloe Vera Soothe Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Aloe Vera Soothe Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Aloe Vera Soothe Moisturizer' AND c.concern_name IN('Dryness','Redness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Aloe Vera Soothe Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Lightweight daily moisture',0 FROM products WHERE product_name='PureVia Aloe Vera Soothe Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft, comfortable skin feel',1 FROM products WHERE product_name='PureVia Aloe Vera Soothe Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Easy to layer with serum and sunscreen',2 FROM products WHERE product_name='PureVia Aloe Vera Soothe Moisturizer';

UPDATE products SET description='Chamomile Comfort is a facial serum for a soft, comfort-focused skincare routine. Use this lightweight step before moisturizer when your skin feels dry or looks flushed.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Chamomile Comfort Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Chamomile Comfort Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Chamomile Comfort Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Chamomile Comfort Serum' AND c.concern_name IN('Dryness','Redness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Chamomile Comfort Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Lightweight serum step',0 FROM products WHERE product_name='PureVia Chamomile Comfort Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfort-focused daily care',1 FROM products WHERE product_name='PureVia Chamomile Comfort Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Layers comfortably under moisturizer',2 FROM products WHERE product_name='PureVia Chamomile Comfort Serum';

UPDATE products SET description='Aloe Barrier Toner adds a refreshing layer between cleansing and moisturizing. It fits a moisture-focused routine when skin feels tight after washing and needs a softer finish.',usage_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.' WHERE product_name='PureVia Aloe Barrier Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Aloe Barrier Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Aloe Barrier Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Aloe Barrier Toner' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Aloe Barrier Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Refreshing post-cleanse step',0 FROM products WHERE product_name='PureVia Aloe Barrier Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Moisture-focused daily care',1 FROM products WHERE product_name='PureVia Aloe Barrier Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Prepares skin for serum and moisturizer',2 FROM products WHERE product_name='PureVia Aloe Barrier Toner';

UPDATE products SET description='BHA Pore Care Toner is an exfoliating step for routines focused on clogged-looking pores, excess oil, and uneven texture. Use it after cleansing according to the product label, then follow with moisturizer.',usage_instructions='Apply after cleansing to dry skin, avoiding the eyes, lips, broken skin, and irritated areas.
Use only the amount and frequency directed on the product label; start with the lowest recommended frequency.
Follow with moisturizer and avoid layering with other exfoliants in the same routine.
Use sunscreen during the day. Stop use if persistent irritation develops.' WHERE product_name='PureVia BHA Pore Care Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing to dry skin, avoiding the eyes, lips, broken skin, and irritated areas.
Use only the amount and frequency directed on the product label; start with the lowest recommended frequency.
Follow with moisturizer and avoid layering with other exfoliants in the same routine.
Use sunscreen during the day. Stop use if persistent irritation develops.',s.usage_period='pm',s.revision=s.revision+1 WHERE p.product_name='PureVia BHA Pore Care Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia BHA Pore Care Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia BHA Pore Care Toner' AND c.concern_name IN('Acne','Enlarged Pores','Uneven Texture','Excess Oil');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia BHA Pore Care Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Exfoliation-focused skincare step',0 FROM products WHERE product_name='PureVia BHA Pore Care Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For a pore-care routine',1 FROM products WHERE product_name='PureVia BHA Pore Care Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Designed for oil and texture concerns',2 FROM products WHERE product_name='PureVia BHA Pore Care Toner';

UPDATE products SET description='Brightening Toner is a light post-cleanse step for dull-looking skin and an uneven-looking complexion. Layer it before serum and moisturizer as part of a consistent radiance-focused routine.',usage_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.' WHERE product_name='PureVia Brightening Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Brightening Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Brightening Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Brightening Toner' AND c.concern_name IN('Brightening','Dullness','Dark Spots');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Brightening Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Radiance-focused daily care',0 FROM products WHERE product_name='PureVia Brightening Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Light toner texture',1 FROM products WHERE product_name='PureVia Brightening Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Complements an even-tone routine',2 FROM products WHERE product_name='PureVia Brightening Toner';

UPDATE products SET description='Cica Calming Toner brings a gentle-feeling, refreshing step to a comfort-focused routine. It is suited to skincare goals involving dry-feeling skin and the appearance of redness.',usage_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.' WHERE product_name='PureVia Cica Calming Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Cica Calming Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Cica Calming Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Cica Calming Toner' AND c.concern_name IN('Dryness','Redness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Cica Calming Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfort-focused toner step',0 FROM products WHERE product_name='PureVia Cica Calming Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Refreshing skin feel',1 FROM products WHERE product_name='PureVia Cica Calming Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Pairs with a simple moisturizing routine',2 FROM products WHERE product_name='PureVia Cica Calming Toner';

UPDATE products SET description='Clarifying Toner is a light, fresh-feeling layer for a routine focused on surface oil and visible pores. Apply it after cleansing to prepare your skin for serum and moisturizer.',usage_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.' WHERE product_name='PureVia Clarifying Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Clarifying Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Clarifying Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Clarifying Toner' AND c.concern_name IN('Excess Oil','Enlarged Pores');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Clarifying Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Light post-cleanse texture',0 FROM products WHERE product_name='PureVia Clarifying Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For an oil-conscious routine',1 FROM products WHERE product_name='PureVia Clarifying Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Supports a fresh, clean skin feel',2 FROM products WHERE product_name='PureVia Clarifying Toner';

UPDATE products SET description='Hydrating Toner is a lightweight step for skin that feels thirsty or tight after cleansing. Its fresh texture layers easily with serum and moisturizer for a comfortable daily routine.',usage_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.' WHERE product_name='PureVia Hydrating Toner';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a small amount with clean hands or a cotton pad, avoiding the eyes and lips.
Gently pat over the face without rubbing.
Follow with serum and moisturizer. Use sunscreen during the day.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Hydrating Toner';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Hydrating Toner';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Hydrating Toner' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Hydrating Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Lightweight hydration-focused step',0 FROM products WHERE product_name='PureVia Hydrating Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfortable layering texture',1 FROM products WHERE product_name='PureVia Hydrating Toner';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For dry-feeling skin after cleansing',2 FROM products WHERE product_name='PureVia Hydrating Toner';

UPDATE products SET description='Cucumber Aqua is a fresh-feeling serum for skin that needs a lightweight moisture step. Layer it under moisturizer for a soft, comfortable finish without a heavy routine.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Cucumber Aqua Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Cucumber Aqua Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Cucumber Aqua Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Cucumber Aqua Serum' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Cucumber Aqua Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh serum texture',0 FROM products WHERE product_name='PureVia Cucumber Aqua Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Moisture-focused skin feel',1 FROM products WHERE product_name='PureVia Cucumber Aqua Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Easy to layer under moisturizer',2 FROM products WHERE product_name='PureVia Cucumber Aqua Serum';

UPDATE products SET description='Green Tea Balance is a lightweight serum for a routine focused on excess oil and the look of visible pores. It fits between toner and moisturizer when you prefer a fresh, light finish.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Green Tea Balance Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Green Tea Balance Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Green Tea Balance Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Green Tea Balance Serum' AND c.concern_name IN('Excess Oil','Enlarged Pores');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Green Tea Balance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Lightweight serum step',0 FROM products WHERE product_name='PureVia Green Tea Balance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For an oil-conscious routine',1 FROM products WHERE product_name='PureVia Green Tea Balance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh finish before moisturizer',2 FROM products WHERE product_name='PureVia Green Tea Balance Serum';

UPDATE products SET description='Peach Radiance is a lightweight serum for a routine focused on dullness and a fresher-looking complexion. Smooth it on before moisturizer to complete a simple glow-focused skincare ritual.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Peach Radiance Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Peach Radiance Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Peach Radiance Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Peach Radiance Serum' AND c.concern_name IN('Dullness','Brightening');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Peach Radiance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Radiance-focused daily care',0 FROM products WHERE product_name='PureVia Peach Radiance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Light serum texture',1 FROM products WHERE product_name='PureVia Peach Radiance Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Layers easily into a simple routine',2 FROM products WHERE product_name='PureVia Peach Radiance Serum';

UPDATE products SET description='Pomegranate Renewal is a facial serum for a routine focused on dry-feeling skin and the appearance of fine lines. Layer it beneath moisturizer for a soft, supple-looking finish.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Pomegranate Renewal Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Pomegranate Renewal Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Pomegranate Renewal Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Pomegranate Renewal Serum' AND c.concern_name IN('Aging','Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Pomegranate Renewal Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For a supple-looking skin finish',0 FROM products WHERE product_name='PureVia Pomegranate Renewal Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Moisture-focused serum step',1 FROM products WHERE product_name='PureVia Pomegranate Renewal Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Complements fine-line skincare goals',2 FROM products WHERE product_name='PureVia Pomegranate Renewal Serum';

UPDATE products SET description='Rice Glow is a facial serum for a routine focused on dullness, dark spots, and an uneven-looking complexion. Use it consistently before moisturizer and pair your morning routine with sunscreen.',usage_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.' WHERE product_name='PureVia Rice Glow Serum';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and toning.
Smooth a small amount over your face and neck, avoiding the eyes and lips.
Gently pat until absorbed, then follow with moisturizer.
For a morning routine, finish with sunscreen.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Rice Glow Serum';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Rice Glow Serum';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Rice Glow Serum' AND c.concern_name IN('Brightening','Dark Spots','Hyperpigmentation','Dullness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Rice Glow Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Even-tone skincare focus',0 FROM products WHERE product_name='PureVia Rice Glow Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Radiance-focused serum step',1 FROM products WHERE product_name='PureVia Rice Glow Serum';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Complements a consistent daytime routine',2 FROM products WHERE product_name='PureVia Rice Glow Serum';

UPDATE products SET description='Centella Repair is a daily moisturizer for skin that feels dry or uncomfortable. Its comforting cream texture fits a simple routine focused on softness and the appearance of redness.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Centella Repair Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Centella Repair Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Centella Repair Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Centella Repair Moisturizer' AND c.concern_name IN('Dryness','Redness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Centella Repair Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comforting cream texture',0 FROM products WHERE product_name='PureVia Centella Repair Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft, moisturized skin feel',1 FROM products WHERE product_name='PureVia Centella Repair Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fits a simple daily routine',2 FROM products WHERE product_name='PureVia Centella Repair Moisturizer';

UPDATE products SET description='Honey Nourish is a rich-feeling moisturizer for skin that needs extra comfort after cleansing. Smooth it on as your moisturizing step for a soft, cushioned finish.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Honey Nourish Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Honey Nourish Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Honey Nourish Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Honey Nourish Moisturizer' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Honey Nourish Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rich, comforting skin feel',0 FROM products WHERE product_name='PureVia Honey Nourish Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft, cushioned finish',1 FROM products WHERE product_name='PureVia Honey Nourish Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For moisture-focused daily care',2 FROM products WHERE product_name='PureVia Honey Nourish Moisturizer';

UPDATE products SET description='Lavender Calm is a lavender-inspired moisturizer for a relaxed daily skincare ritual. Its soft cream texture complements a routine focused on dry-feeling skin and a comfortable finish.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Lavender Calm Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Lavender Calm Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Lavender Calm Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Lavender Calm Moisturizer' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Lavender Calm Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft cream texture',0 FROM products WHERE product_name='PureVia Lavender Calm Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfort-focused moisture step',1 FROM products WHERE product_name='PureVia Lavender Calm Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Lavender-inspired skincare ritual',2 FROM products WHERE product_name='PureVia Lavender Calm Moisturizer';

UPDATE products SET description='Matcha Clarify is a fresh-feeling moisturizer for a routine focused on surface oil and the look of visible pores. Use it after lighter skincare steps for a comfortable, balanced-feeling finish.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Matcha Clarify Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Matcha Clarify Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Matcha Clarify Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Matcha Clarify Moisturizer' AND c.concern_name IN('Excess Oil','Enlarged Pores');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Matcha Clarify Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh-feeling moisture step',0 FROM products WHERE product_name='PureVia Matcha Clarify Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For an oil-conscious routine',1 FROM products WHERE product_name='PureVia Matcha Clarify Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfortable layering finish',2 FROM products WHERE product_name='PureVia Matcha Clarify Moisturizer';

UPDATE products SET description='Rose Hydrate is a rose-inspired moisturizer for skin that feels dry and looks tired. Its soft cream texture finishes your routine with a smooth, comfortable feel.',usage_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.' WHERE product_name='PureVia Rose Hydrate Moisturizer';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply after cleansing and any toner or serum.
Smooth a small amount over your face and neck, avoiding the eyes.
Gently massage until evenly distributed.
Use morning and evening as needed. Follow with sunscreen in the morning.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Rose Hydrate Moisturizer';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Rose Hydrate Moisturizer';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Rose Hydrate Moisturizer' AND c.concern_name IN('Dryness','Dullness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Rose Hydrate Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft cream finish',0 FROM products WHERE product_name='PureVia Rose Hydrate Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Moisture-focused daily care',1 FROM products WHERE product_name='PureVia Rose Hydrate Moisturizer';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For a smooth, refreshed skin feel',2 FROM products WHERE product_name='PureVia Rose Hydrate Moisturizer';

UPDATE products SET description='Chamomile Soothe is a chamomile-inspired sunscreen for the final step of your morning skincare routine. Its place is after moisturizer, with even application and regular reapplication during time outdoors.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Chamomile Soothe Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Chamomile Soothe Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Chamomile Soothe Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Chamomile Soothe Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Chamomile Soothe Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Final daytime skincare step',0 FROM products WHERE product_name='PureVia Chamomile Soothe Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For face, neck, and exposed areas',1 FROM products WHERE product_name='PureVia Chamomile Soothe Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fits a regular reapplication routine',2 FROM products WHERE product_name='PureVia Chamomile Soothe Sunscreen';

UPDATE products SET description='Green Tea Anti-Oxidant is a green-tea-inspired sunscreen for an easy daytime skincare routine. Apply it after moisturizer and make reapplication part of your outdoor plans.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Green Tea Anti-Oxidant Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Daytime skincare essential',0 FROM products WHERE product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Green-tea-inspired product range',1 FROM products WHERE product_name='PureVia Green Tea Anti-Oxidant Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For a consistent outdoor routine',2 FROM products WHERE product_name='PureVia Green Tea Anti-Oxidant Sunscreen';

UPDATE products SET description='Pomegranate Renew is a pomegranate-inspired sunscreen for daily daytime skincare. Use it as your final morning step, before makeup, and keep it available for reapplication outdoors.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Pomegranate Renew Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Pomegranate Renew Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Pomegranate Renew Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Pomegranate Renew Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Pomegranate Renew Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Final morning skincare step',0 FROM products WHERE product_name='PureVia Pomegranate Renew Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Pomegranate-inspired product range',1 FROM products WHERE product_name='PureVia Pomegranate Renew Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Convenient to keep in your daytime routine',2 FROM products WHERE product_name='PureVia Pomegranate Renew Sunscreen';

UPDATE products SET description='Rice Radiance is a rice-inspired sunscreen for a consistent daytime skincare ritual. Apply it after your moisturizer and before makeup, remembering to reapply while outdoors.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Rice Radiance Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Rice Radiance Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Rice Radiance Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Rice Radiance Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Rice Radiance Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fits before daytime makeup',0 FROM products WHERE product_name='PureVia Rice Radiance Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rice-inspired product range',1 FROM products WHERE product_name='PureVia Rice Radiance Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For consistent daytime application',2 FROM products WHERE product_name='PureVia Rice Radiance Sunscreen';

UPDATE products SET description='Watermelon Hydrate is a watermelon-inspired sunscreen for your daytime skincare lineup. Use it after moisturizer on exposed skin and reapply regularly during outdoor activities.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Watermelon Hydrate Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Watermelon Hydrate Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Watermelon Hydrate Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Watermelon Hydrate Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Watermelon Hydrate Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Final daytime skincare layer',0 FROM products WHERE product_name='PureVia Watermelon Hydrate Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Watermelon-inspired product range',1 FROM products WHERE product_name='PureVia Watermelon Hydrate Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For face, neck, and other exposed areas',2 FROM products WHERE product_name='PureVia Watermelon Hydrate Sunscreen';

UPDATE products SET description='Yuzu Bright is a citrus-inspired sunscreen for a fresh daytime skincare ritual. Make it the final step before makeup and include regular reapplication in your outdoor routine.',usage_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.' WHERE product_name='PureVia Yuzu Bright Sunscreen';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply generously and evenly to dry skin as the last skincare step, before makeup.
Cover your face, ears, neck, and other exposed areas, following the amount directed on the product label.
Apply about 15 minutes before going outdoors.
When outdoors, reapply at least every two hours and after swimming, sweating, or towel drying, following the label.
Use alongside shade, a hat, and protective clothing.',s.usage_period='am',s.revision=s.revision+1 WHERE p.product_name='PureVia Yuzu Bright Sunscreen';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Yuzu Bright Sunscreen';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Yuzu Bright Sunscreen' AND c.concern_name IN('Sun Exposure');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Yuzu Bright Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Daytime routine companion',0 FROM products WHERE product_name='PureVia Yuzu Bright Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Yuzu-inspired product range',1 FROM products WHERE product_name='PureVia Yuzu Bright Sunscreen';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fits before makeup and outdoor reapplication',2 FROM products WHERE product_name='PureVia Yuzu Bright Sunscreen';

UPDATE products SET description='Chamomile Comfort Cream Cleanser is a creamy daily wash for skin that feels dry or tight. Massage it over damp skin and rinse away daily buildup for a soft, comfortable start to your routine.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Chamomile Comfort Cream Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Chamomile Comfort Cream Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Chamomile Comfort Cream Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Chamomile Comfort Cream Cleanser' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Chamomile Comfort Cream Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Creamy cleansing texture',0 FROM products WHERE product_name='PureVia Chamomile Comfort Cream Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinses away daily buildup',1 FROM products WHERE product_name='PureVia Chamomile Comfort Cream Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfort-focused cleansing step',2 FROM products WHERE product_name='PureVia Chamomile Comfort Cream Cleanser';

UPDATE products SET description='Green Tea Fresh Gel Cleanser is a refreshing gel wash for a routine focused on surface oil. Its rinse-off format makes it a practical first step before toner, serum, and moisturizer.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Green Tea Fresh Gel Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Green Tea Fresh Gel Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Green Tea Fresh Gel Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Green Tea Fresh Gel Cleanser' AND c.concern_name IN('Excess Oil');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Green Tea Fresh Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh gel cleansing texture',0 FROM products WHERE product_name='PureVia Green Tea Fresh Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinses away surface oil and daily buildup',1 FROM products WHERE product_name='PureVia Green Tea Fresh Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Easy first step in a daily routine',2 FROM products WHERE product_name='PureVia Green Tea Fresh Gel Cleanser';

UPDATE products SET description='Pomegranate Glow Foam Cleanser is a fresh foaming wash for skin that looks dull after a long day. Use it to rinse away everyday buildup before your radiance-focused skincare steps.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Pomegranate Glow Foam Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Pomegranate Glow Foam Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Pomegranate Glow Foam Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Pomegranate Glow Foam Cleanser' AND c.concern_name IN('Dullness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Pomegranate Glow Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Foaming cleansing texture',0 FROM products WHERE product_name='PureVia Pomegranate Glow Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinses away everyday buildup',1 FROM products WHERE product_name='PureVia Pomegranate Glow Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh start for a glow-focused routine',2 FROM products WHERE product_name='PureVia Pomegranate Glow Foam Cleanser';

UPDATE products SET description='Rice Soft Milk Cleanser is a creamy milk-texture wash for a comfort-focused cleansing routine. It is a gentle-feeling option when you prefer a soft finish before moisturizing.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Rice Soft Milk Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Rice Soft Milk Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Rice Soft Milk Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Rice Soft Milk Cleanser' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Rice Soft Milk Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Creamy milk cleansing texture',0 FROM products WHERE product_name='PureVia Rice Soft Milk Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft-feeling rinse-off finish',1 FROM products WHERE product_name='PureVia Rice Soft Milk Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Complements a moisture-focused routine',2 FROM products WHERE product_name='PureVia Rice Soft Milk Cleanser';

UPDATE products SET description='Watermelon Dew Gel Cleanser is a fresh gel wash for a simple, moisture-focused skincare routine. Massage it over damp skin to rinse away daily buildup before your next skincare step.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Watermelon Dew Gel Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Watermelon Dew Gel Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Watermelon Dew Gel Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Watermelon Dew Gel Cleanser' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Watermelon Dew Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh gel wash texture',0 FROM products WHERE product_name='PureVia Watermelon Dew Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinses away daily buildup',1 FROM products WHERE product_name='PureVia Watermelon Dew Gel Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Light-feeling start to skincare',2 FROM products WHERE product_name='PureVia Watermelon Dew Gel Cleanser';

UPDATE products SET description='Yuzu Fresh Foam Cleanser is a citrus-inspired foaming wash for a fresh start to your skincare ritual. Use it to remove everyday surface buildup before toner and moisturizer.',usage_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.' WHERE product_name='PureVia Yuzu Fresh Foam Cleanser';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Wet your face with lukewarm water.
Massage a small amount over your skin with your fingertips, avoiding the eyes.
Rinse thoroughly and gently pat dry.
Follow with your serum or moisturizer. Use in the morning and evening as needed.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Yuzu Fresh Foam Cleanser';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Yuzu Fresh Foam Cleanser';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Yuzu Fresh Foam Cleanser' AND c.concern_name IN('Dullness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Yuzu Fresh Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh foaming wash',0 FROM products WHERE product_name='PureVia Yuzu Fresh Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinses away surface buildup',1 FROM products WHERE product_name='PureVia Yuzu Fresh Foam Cleanser';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Citrus-inspired cleansing ritual',2 FROM products WHERE product_name='PureVia Yuzu Fresh Foam Cleanser';

UPDATE products SET description='Chamomile Comfort Wash-Off Mask is a creamy mask for an occasional comfort-focused skincare step. Smooth on a thin layer, then rinse as directed before finishing with moisturizer.',usage_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Chamomile Comfort Wash-Off Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Chamomile Comfort Wash-Off Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Chamomile Comfort Wash-Off Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Chamomile Comfort Wash-Off Mask' AND c.concern_name IN('Dryness','Redness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Chamomile Comfort Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Creamy wash-off texture',0 FROM products WHERE product_name='PureVia Chamomile Comfort Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Comfort-focused skincare ritual',1 FROM products WHERE product_name='PureVia Chamomile Comfort Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Pairs with a moisturizing finish',2 FROM products WHERE product_name='PureVia Chamomile Comfort Wash-Off Mask';

UPDATE products SET description='Green Tea Balance Clay Mask is a rinse-off mask for a routine focused on surface oil and the look of visible pores. Use a thin layer on the areas you want to focus on, then rinse as directed.',usage_instructions='Apply a thin, even layer to clean, dry skin, focusing on oily areas if desired.
Avoid the eyes, lips, and irritated or broken skin.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Green Tea Balance Clay Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Apply a thin, even layer to clean, dry skin, focusing on oily areas if desired.
Avoid the eyes, lips, and irritated or broken skin.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Green Tea Balance Clay Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Green Tea Balance Clay Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Green Tea Balance Clay Mask' AND c.concern_name IN('Excess Oil','Enlarged Pores');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Green Tea Balance Clay Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Clay mask texture',0 FROM products WHERE product_name='PureVia Green Tea Balance Clay Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'For an oil-conscious routine',1 FROM products WHERE product_name='PureVia Green Tea Balance Clay Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Can be applied to selected facial areas',2 FROM products WHERE product_name='PureVia Green Tea Balance Clay Mask';

UPDATE products SET description='Pomegranate Glow Wash-Off Mask adds an occasional radiance-focused step to your routine. Its creamy rinse-off format suits a skincare ritual for dull-looking skin and a fresh finish.',usage_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Pomegranate Glow Wash-Off Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Pomegranate Glow Wash-Off Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Pomegranate Glow Wash-Off Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Pomegranate Glow Wash-Off Mask' AND c.concern_name IN('Dullness','Brightening');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Pomegranate Glow Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Radiance-focused mask step',0 FROM products WHERE product_name='PureVia Pomegranate Glow Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Creamy rinse-off texture',1 FROM products WHERE product_name='PureVia Pomegranate Glow Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh finish before moisturizer',2 FROM products WHERE product_name='PureVia Pomegranate Glow Wash-Off Mask';

UPDATE products SET description='Rice Soft Wash-Off Mask is a creamy mask for a routine focused on dry-feeling, dull-looking skin. Rinse it off as directed and follow with moisturizer for a soft, comfortable finish.',usage_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Rice Soft Wash-Off Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Rice Soft Wash-Off Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Rice Soft Wash-Off Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Rice Soft Wash-Off Mask' AND c.concern_name IN('Dryness','Dullness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Rice Soft Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Creamy wash-off texture',0 FROM products WHERE product_name='PureVia Rice Soft Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Moisture-focused skincare ritual',1 FROM products WHERE product_name='PureVia Rice Soft Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Soft, comfortable skin finish',2 FROM products WHERE product_name='PureVia Rice Soft Wash-Off Mask';

UPDATE products SET description='Watermelon Dew Gel Mask is a fresh-feeling gel mask for an occasional moisture-focused skincare step. Its rinse-off texture fits between cleansing and moisturizing when you want a light skincare ritual.',usage_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Watermelon Dew Gel Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Watermelon Dew Gel Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Watermelon Dew Gel Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Watermelon Dew Gel Mask' AND c.concern_name IN('Dryness');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Watermelon Dew Gel Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Fresh gel mask texture',0 FROM products WHERE product_name='PureVia Watermelon Dew Gel Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Light-feeling skincare step',1 FROM products WHERE product_name='PureVia Watermelon Dew Gel Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Pairs with a moisturizing finish',2 FROM products WHERE product_name='PureVia Watermelon Dew Gel Mask';

UPDATE products SET description='Yuzu Fresh Wash-Off Mask adds a citrus-inspired, radiance-focused step to your skincare ritual. Apply a thin layer and rinse as directed before continuing with moisturizer.',usage_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.' WHERE product_name='PureVia Yuzu Fresh Wash-Off Mask';
UPDATE product_suitability s JOIN products p ON p.id=s.product_id SET s.routine_instructions='Cleanse your face and gently pat dry.
Apply a thin, even layer, avoiding the eyes, lips, and irritated areas.
Leave on only for the time stated on the product label, then rinse thoroughly with lukewarm water.
Pat dry and follow with moisturizer. Follow the label for how often to use.',s.usage_period='both',s.revision=s.revision+1 WHERE p.product_name='PureVia Yuzu Fresh Wash-Off Mask';
DELETE pc FROM product_concerns pc JOIN products p ON p.id=pc.product_id WHERE p.product_name='PureVia Yuzu Fresh Wash-Off Mask';
INSERT INTO product_concerns(product_id,concern_id) SELECT p.id,c.id FROM products p CROSS JOIN skin_concerns c WHERE p.product_name='PureVia Yuzu Fresh Wash-Off Mask' AND c.concern_name IN('Dullness','Brightening');
DELETE b FROM product_benefits b JOIN products p ON p.id=b.product_id WHERE p.product_name='PureVia Yuzu Fresh Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Citrus-inspired mask ritual',0 FROM products WHERE product_name='PureVia Yuzu Fresh Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Radiance-focused skincare step',1 FROM products WHERE product_name='PureVia Yuzu Fresh Wash-Off Mask';
INSERT INTO product_benefits(product_id,benefit_text,sort_order) SELECT id,'Rinse-off format before moisturizer',2 FROM products WHERE product_name='PureVia Yuzu Fresh Wash-Off Mask';

INSERT INTO audit_logs(user_id,action,module,description) VALUES(NULL,'UPDATE','catalog','Updated 36 product descriptions, benefits, usage directions and target concerns; expanded concern descriptions for customer and admin views.');
COMMIT;

