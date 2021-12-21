UPDATE `mv_menudetail` SET `md_slug` = 'movie_theatre',`md_titile` = 'Movie Theatre',`md_url` = 'movie-theatre' WHERE `mv_menudetail`.`md_id` = 10; 
ALTER TABLE `mv_mvtheatre` ADD UNIQUE(`mv_id`, `th_id`, `dist_id`); 

UPDATE `mv_menudetail` SET `mm_id` = '6',md_slug='pending_theatres',md_titile='Pending Theatres',md_url='pending-theatres',md_menu=1 WHERE `mv_menudetail`.`md_id` = 11; 