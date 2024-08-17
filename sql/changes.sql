
CREATE TABLE `mv_moviemaster` (
  `mm_id` int(11) NOT NULL,
  `mm_title` varchar(200) DEFAULT NULL,
  `mv_id` varchar(200) DEFAULT NULL,
  `mm_date` date DEFAULT NULL,
  `dist_id` int(11) DEFAULT NULL,
  `mm_status` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
ALTER TABLE `mv_moviemaster`
  ADD PRIMARY KEY (`mm_id`);
  ALTER TABLE `mv_moviemaster`
  MODIFY `mm_id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `mv_mvtheatre` ADD `mm_id` INT NOT NULL AFTER `mt_rep`; 

CREATE TABLE `mv_mmdistributor` (
  `md_id` int(11) NOT NULL,
  `mm_id` int(11) DEFAULT NULL,
  `dist_id` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `md_status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
ALTER TABLE `mv_mmdistributor`
  ADD PRIMARY KEY (`md_id`),
  ADD UNIQUE KEY `mm_id` (`mm_id`,`dist_id`);
  ALTER TABLE `mv_mmdistributor`
  MODIFY `md_id` int(11) NOT NULL AUTO_INCREMENT;

  CREATE TABLE `mv_mmtheatre` (
  `mt_id` int(11) NOT NULL,
  `mm_id` int(11) DEFAULT NULL,
  `th_id` int(11) DEFAULT NULL,
  `dist_id` int(11) DEFAULT NULL,
  `mt_rep` varchar(200) NOT NULL,
  `mt_time` timestamp NULL DEFAULT NULL,
  `mt_status` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


ALTER TABLE `mv_mmtheatre`
  ADD PRIMARY KEY (`mt_id`),
  ADD UNIQUE KEY `mm_id` (`mm_id`,`th_id`,`dist_id`);

ALTER TABLE `mv_mmtheatre`
  MODIFY `mt_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `mv_movie` ADD `mm_id` INT NULL AFTER `mv_id`; 
ALTER TABLE `mv_movie` ADD UNIQUE(`mm_id`, `mv_lang`, `mv_3d`); 
ALTER TABLE `mv_mmtheatre` CHANGE `mt_rep` `mt_rep` VARCHAR(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL; 
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, NULL, '4', 'export_rp', 'Export Release Plan', 'export-release-plan', '0', '0'), (NULL, NULL, '4', 'release_paln', 'Release Plan', 'release-plan', '0', '0') ;
