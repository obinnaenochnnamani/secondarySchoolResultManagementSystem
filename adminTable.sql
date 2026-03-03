CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL -- Store hashed passwords
);
alter table staff add column (current_term varchar(40) not null, 
     current_year varchar(40) not  null);