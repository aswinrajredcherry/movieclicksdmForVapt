ALTER TABLE `mv_release_plan_detail` ADD `rp_terms` VARCHAR(100) NULL DEFAULT NULL AFTER `dist_id`, ADD `rp_shcount` VARCHAR(100) NULL DEFAULT NULL AFTER `rp_terms`, ADD `rp_shtime` VARCHAR(200) NULL DEFAULT NULL AFTER `rp_shcount`; 
UPDATE mv_district SET dst_name = 'Alappuzha' WHERE dst_name = 'Alapuzha';


INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'rep_report', 'Rep Tracking Report', 'rep-tracking-report', '1', '6')