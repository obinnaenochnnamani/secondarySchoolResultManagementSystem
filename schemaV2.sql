CREATE TABLE add_class_table(
class_id int primary key auto_increment, 
class_name varchar(100) not null);

CREATE TABLE add_subject_table(
    subject_id int primary key auto_increment,
     subject_name varchar(100) not null, 
     class_name varchar(40), 
     class_id int not null);

    CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL -- Store hashed passwords
);
alter table staff add column (current_term varchar(40) not null, 
     current_year varchar(40) not  null);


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


 create table student_table(s_id int primary key auto_increment, 
                           s_fname varchar(100) not null,
                          s_sname varchar(100) not null,
                          s_oname varchar(100) not null,
                           s_gender varchar(15) not null,
                           s_class varchar(20) not null,
                           s_admission_session varchar(20) not null,
                           s_exam_session varchar(20) not null,
                           s_term varchar(20) not null
                           
                          ); 
                       alter table student_table add column s_password varchar(200) not null;




CREATE TABLE score_table(
score_id int primary key 
auto_increment,
s_id int not null,
subject_id int not null, 
class_id int not null, 
score int not null, 
subject_position int not null );

alter table score_table add column (
first_assignment int not null, 
second_assignment int not null,
first_ca int not null, 
second_ca int not null, 
exams_score int not null
);

alter table score_table add column current_term varchar(40) not null;
 alter table score_table add column current_year varchar(40) not null;



CREATE TABLE teacherstable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staffname  VARCHAR(70) NOT NULL,
    staffusername VARCHAR(50) NOT NULL UNIQUE,
    staffsubject VARCHAR(50) NOT NULL,
    staffclass VARCHAR(50) NOT NULL,
    staffpassword VARCHAR(255) NOT NULL -- Store hashed passwords
);

alter table teacherstable add column (
    current_term varchar(100) not null, 
    current_year varchar(100) not null
    );