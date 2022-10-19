--16-03-2022
UPDATE `mv_menudetail` SET `md_slug` = 'dasbord_widget',`md_titile` = 'Dashboard Widget' WHERE `mv_menudetail`.`md_id` = 37; 
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, '', '5', 'manager_widget', 'Manager Widget', '', '');
--16-03-2022

--14-03-2022
UPDATE `mv_menumaster` SET `mm_title` = 'Manager Area' WHERE `mv_menumaster`.`mm_id` = 5; 
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-list', '5', 'manager_list', 'Managers', 'managers', '1');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-list', '5', 'update_show_detail', 'Upload Show Details', 'updload-show-details', '1');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file', '5', 'daily_show', 'Daily Show Report', 'daily-show', '1');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file', '5', 'dcr', 'Daily Collection Report', 'daily-collection-reports', '1');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file', '5', 'dcr', 'DCR Detail', 'daily-collection-report-detail', '0');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file', '5', 'producer_detail', 'Producer Report', 'producer-collection', '1');
UPDATE `mv_menudetail` SET `md_slug` = 'create_manager ', `md_titile` = 'Create Manager' WHERE `mv_menudetail`.`md_id` = 25; 
UPDATE `mv_menudetail` SET `md_slug` = 'edit_manager', `md_titile` = 'Edit Manager' WHERE `mv_menudetail`.`md_id` = 26; 
UPDATE `mv_menudetail` SET `md_slug` = 'manager_pwd' ,`md_titile` = 'Change Pwd' WHERE `mv_menudetail`.`md_id` = 27; 
UPDATE `mv_menudetail` SET `md_slug` = 'delete_manager',`md_titile` = 'Delete Manager' WHERE `mv_menudetail`.`md_id` = 28; 
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-list', '5', 'manager_theatres', 'Assign Theatres', 'manager-theatres', '0') ;
CREATE TABLE `mv_usertheatre` ( `ut_id` INT NOT NULL AUTO_INCREMENT , `th_id` INT NULL , `u_id` INT NULL , PRIMARY KEY (`ut_id`)) ENGINE = InnoDB; 
ALTER TABLE `mv_usertheatre` ADD UNIQUE(`th_id`, `u_id`); 
ALTER TABLE `mv_usertheatre` ADD `ut_time` DATETIME NULL AFTER `u_id`; 

--14-03-2022
--10-01-2022
ALTER TABLE `mv_class` ADD `cl_rate` VARCHAR(300) NULL DEFAULT NULL AFTER `cl_count`; 
--10-01-2022


INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file-text', '6', 'producer_report', 'Daily Producer Tally', 'daily-producer', '1') 

UPDATE `mv_menudetail` SET `md_slug` = 'movie_theatre',`md_titile` = 'Movie Theatre',`md_url` = 'movie-theatre' WHERE `mv_menudetail`.`md_id` = 10; 
ALTER TABLE `mv_mvtheatre` ADD UNIQUE(`mv_id`, `th_id`, `dist_id`); 

UPDATE `mv_menudetail` SET `mm_id` = '6',md_slug='pending_theatres',md_titile='Pending Theatres',md_url='pending-theatres',md_menu=1 WHERE `mv_menudetail`.`md_id` = 11; 


ALTER TABLE `mv_dcrmaster` ADD `dm_file` VARCHAR(150) NULL DEFAULT NULL AFTER `updated_at`; 
CREATE TABLE IF NOT EXISTS `mv_files` (
  `mf_id` int(11) NOT NULL AUTO_INCREMENT,
  `mv_id` int(11) DEFAULT NULL,
  `mv_img` varchar(100) DEFAULT NULL,
  `mv_status` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`mf_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
--https://codepen.io/tuanitpro/pen/wJZJbp