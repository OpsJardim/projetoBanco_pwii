create database caixaeletronico;
use caixaeletronico;

create table contas(
    id int primary key auto_increment,
    titular varchar(100),
    agencia int,
    conta int,
    senha varchar(32),
    saldo float
);

create table historico(
    id int primary key auto_increment,
    id_conta int,
    tipo tinyint,
    valor float,
    data_operacao datetime
);

insert into contas set titular= "Maria Eduarda", agencia = "123", conta = "321", senha = md5("123"), saldo = 1000000000000;