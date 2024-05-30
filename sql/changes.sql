INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`) VALUES (NULL, 'fa fa-file-text', '6', 'share_report', 'Share report', 'share-report', '1') 



ZONE


UPDATE `mv_theatre` SET th_zone=1 WHERE th_zone="Trivandrum Zone";
UPDATE `mv_theatre` SET th_zone=2 WHERE th_zone="Kottayam Zone"; 
UPDATE `mv_theatre` SET th_zone=3 WHERE th_zone="Ernakulam Zone"; 
UPDATE `mv_theatre` SET th_zone=4 WHERE th_zone="Palakkad Zone"; 
UPDATE `mv_theatre` SET th_zone=5 WHERE th_zone="Malabar Zone"; 


UPDATE `mv_theatre` SET th_district=1 WHERE th_district="Thiruvananthapuram";
UPDATE `mv_theatre` SET th_district=2 WHERE th_district="Kollam"; 
UPDATE `mv_theatre` SET th_district=3 WHERE th_district="Pathanamthitta"; 
UPDATE `mv_theatre` SET th_district=4 WHERE th_district="Alapuzha"; 
UPDATE `mv_theatre` SET th_district=5 WHERE th_district="Kottayam"; 
UPDATE `mv_theatre` SET th_district=6 WHERE th_district="Idukki"; 
UPDATE `mv_theatre` SET th_district=7 WHERE th_district="Ernakulam"; 
UPDATE `mv_theatre` SET th_district=8 WHERE th_district="Thrissur"; 
UPDATE `mv_theatre` SET th_district=9 WHERE th_district="Palakkad"; 
UPDATE `mv_theatre` SET th_district=10 WHERE th_district="Malappuram"; 
UPDATE `mv_theatre` SET th_district=11 WHERE th_district="Kozhikode"; 
UPDATE `mv_theatre` SET th_district=12 WHERE th_district="Wayanad"; 
UPDATE `mv_theatre` SET th_district=13 WHERE th_district="Kannur"; 
UPDATE `mv_theatre` SET th_district=14 WHERE th_district="Kasaragod"; 

INSERT INTO `mv_menumaster` (`mm_id`, `mm_title`, `mm_url`, `mm_icon`, `mm_display`, `mm_utype`, `mm_order`) VALUES (NULL, 'Performance Reports', NULL, 'fa fa-file-text-o', '1', '0', '8') ;
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'district_report', 'District Report', 'district-report', '1', '0') ;
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'weekly_report', 'Weekly Report', 'weekly-report', '1', '1');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'zone_report', 'Zone Report', 'zone-report', '1', '2');
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'day-wise-report', 'Day Wise Thetare Report', 'day-wise-theatre-report', '1', '3') ;
INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'time_zone_report', 'Time Wise Zone Report', 'time-zone-report', '1', '4') ;

INSERT INTO `mv_menudetail` (`md_id`, `md_icon`, `mm_id`, `md_slug`, `md_titile`, `md_url`, `md_menu`, `md_order`) VALUES (NULL, 'fa fa-file-text', '12', 'occupancy_report', 'Occupancy Report', 'occupancy-report', '1', '5'); 