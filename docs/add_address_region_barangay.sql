-- Run once on existing databases to store registration Region and Barangay separately.
ALTER TABLE `address`
  ADD COLUMN `region` varchar(100) DEFAULT NULL AFTER `city`,
  ADD COLUMN `barangay` varchar(100) DEFAULT NULL AFTER `region`;
