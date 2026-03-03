CREATE TABLE add_class_table(
class_id int primary key auto_increment, 
class_name varchar(100) not null);

ALTER TABLE add_class_table add column( 
    current_term varchar(40) not null, 
    current_year varchar(40) not null
    );