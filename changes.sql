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