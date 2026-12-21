 create database greenleaf;
 use greenleaf;
 create table users(id int primary key auto_increment,name varchar(100),email varchar(100) unique,password varchar(255),phone decimal(10,2), dob date,address varchar(100),city varchar(100),accounttype enum("Customer","Staff"),contact enum("Email","Phone","SMS"));

 create table plants(id int primary key auto_increment,pname varchar(100),bname varchar(100),category varchar(100),price decimal(10,2),quantity int,sunlight varchar(100),watering varchar(100),email varchar(100),date date);