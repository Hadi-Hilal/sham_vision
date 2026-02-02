ALTER TABLE `projects`
DROP FOREIGN KEY `projects_client_id_foreign`;
ALTER TABLE `projects`
CHANGE COLUMN `client_id` `client_id` BIGINT UNSIGNED NULL ;
ALTER TABLE `projects`
ADD CONSTRAINT `projects_client_id_foreign`
  FOREIGN KEY (`client_id`)
  REFERENCES `clients` (`id`)
  ON DELETE CASCADE;
