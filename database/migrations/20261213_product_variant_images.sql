-- Run once on existing databases before deploying the size-photo changes.
ALTER TABLE product_variants
    ADD COLUMN image_path varchar(255) DEFAULT NULL AFTER variant_label;
