create table positioning (
position_id int primary key auto_increment,
 s_id int not null, 
 class_id int not null, 
 over_all_total int not null, 
 class_position int not null
 );
 alter table positioning add column current_term varchar(40) not null; 
 alter table positioning add column  current_year varchar(40) not null; 
 alter table positioning add column average_score float not null;