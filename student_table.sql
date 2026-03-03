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
                            