INSERT INTO roles (id, role_name) VALUES (4, 'rider');

CREATE TABLE IF NOT EXISTS order_deliveries (
    order_id int unsigned NOT NULL,
    rider_id int unsigned NOT NULL,
    assigned_by int unsigned NOT NULL,
    status enum('assigned','out_for_delivery','delivered','failed') NOT NULL DEFAULT 'assigned',
    note varchar(1000) NOT NULL DEFAULT '',
    revision int unsigned NOT NULL DEFAULT 0,
    assigned_at datetime NOT NULL DEFAULT current_timestamp(),
    started_at datetime DEFAULT NULL,
    delivered_at datetime DEFAULT NULL,
    updated_at timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (order_id),
    KEY idx_delivery_rider_status (rider_id, status),
    CONSTRAINT fk_delivery_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE RESTRICT,
    CONSTRAINT fk_delivery_rider FOREIGN KEY (rider_id) REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_delivery_assigner FOREIGN KEY (assigned_by) REFERENCES users (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
