CREATE TABLE score_table(
score_id int primary key 
auto_increment,
s_id int not null,
subject_id int not null, 
class_id int not null, 
score varchar(50) not null, 
subject_position varchar(50) not null );

alter table score_table add column (
first_assignment varchar(50) not null, 
second_assignment varchar(50) not null,
first_ca varchar(50) not null, 
second_ca varchar(50) not null, 
exams_score varchar(50) not null
);

alter table score_table add column current_term varchar(40) not null;
 alter table score_table add column current_year varchar(40) not null;