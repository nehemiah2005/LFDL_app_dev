-- One-time migration for databases whose address table does not have these columns.
-- Do not run after importing docs/schema.sql; both columns already exist there.
ALTER TABLE address ADD region varchar(100) NULL;
ALTER TABLE address ADD barangay varchar(100) NULL;
