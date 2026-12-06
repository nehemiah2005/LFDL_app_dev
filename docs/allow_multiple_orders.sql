-- Run once against the database configured for the Docker app (DB_CONNECTION,
-- DB_HOST, DB_PORT, and DB_DATABASE). The app image does not initialize its database.
-- Replace the per-customer unique index with a normal lookup index when present.
SET @order_customer_index_sql = IF(
  EXISTS (
    SELECT 1
    FROM information_schema.statistics
    WHERE table_schema = DATABASE()
      AND table_name = 'order'
      AND index_name = 'uq_order_one_per_customer'
  ),
  'ALTER TABLE `order` DROP INDEX `uq_order_one_per_customer`, ADD KEY `fk_order_customer` (`customer_id`)',
  'SELECT ''No per-customer unique index found; no schema change needed.'' AS message'
);

PREPARE order_customer_index_stmt FROM @order_customer_index_sql;
EXECUTE order_customer_index_stmt;
DEALLOCATE PREPARE order_customer_index_stmt;
