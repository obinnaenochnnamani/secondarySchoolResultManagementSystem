CREATE TABLE add_subject_table(
    subject_id int primary key auto_increment,
     subject_name varchar(100) not null, 
     class_id int not null);

     alter table  add_subject_table add column (
    class_name varchar(40), 
     current_term varchar(40), 
     current_year varchar(40), 
     admission_year varchar(400)
     );