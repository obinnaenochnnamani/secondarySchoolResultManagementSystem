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