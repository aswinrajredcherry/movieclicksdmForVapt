
CREATE TABLE `mv_release_plan` (
  `rp_id` int(11) NOT NULL,
  `mm_id` int(11) DEFAULT NULL,
  `dist_id` int(11) DEFAULT NULL,
  `rp_name` varchar(400) DEFAULT NULL,
  `rp_date` datetime DEFAULT NULL,
  `rp_status` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mv_release_plan_detail`
--

CREATE TABLE `mv_release_plan_detail` (
  `rpd_id` int(11) NOT NULL,
  `rp_id` int(11) NOT NULL,
  `th_id` int(11) NOT NULL,
  `mm_id` int(11) DEFAULT NULL,
  `mv_id` int(11) DEFAULT NULL,
  `dist_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `mv_release_plan`
  ADD PRIMARY KEY (`rp_id`);

ALTER TABLE `mv_release_plan_detail`
  ADD PRIMARY KEY (`rpd_id`),
  ADD UNIQUE KEY `rp_id` (`rp_id`,`th_id`,`mm_id`,`mv_id`,`dist_id`);


ALTER TABLE `mv_release_plan`
  MODIFY `rp_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `mv_release_plan_detail`
  MODIFY `rpd_id` int(11) NOT NULL AUTO_INCREMENT;


    DELETE FROM `mv_menudetail` WHERE `mv_menudetail`.`md_id` = 110;
    DELETE FROM `mv_menudetail` WHERE `mv_menudetail`.`md_id` = 109;

INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES
(NULL,NULL, 4, 'activate_rp', 'Activate Release Plan', NULL, 0, 2),
(NULL,NULL, 4, 'delete_rp', 'Delete Release Plan', NULL, 0, 2),
(NULL,NULL, 4, 'edit_rp', 'Edit Release Plan', 'edit-releases-plan', 0, 2),
(NULL,NULL, 4, 'create_rp', 'Create Release Plan', 'create-releases-plan', 0, 2),
(NULL,NULL, 4, 'list_rp', 'List Release Plans', 'list-rp', 0, 2),
(NULL, NULL, 4, 'release_paln', 'Release Plan', 'release-plan', 0, 0),
(NULL, NULL, 4, 'export_rp', 'Export Release Plan', 'export-release-plan', 0, 0);

INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-list', '5', 'upload_daily', 'Upload Daily Collection', 'net-show-details', '1', '0') 
