create database encuesta_moviles;
use encuesta_moviles;

create table usuarios(
    id int auto_increment primary key,
    nombre varchar(500) not null,
    nombreUsuario varchar(500) not null unique,
    contraseña varchar(500) not null,
    rol enum('admin', 'usuario') not null default 'usuario',
    activo int not null default 1,
    registro timestamp not null default current_timestamp
);
create table apps(
    id int auto_increment primary key,
    nombre varchar(500) not null unique,
    categoria enum('productiva', 'no_productiva') not null,
    descripcion varchar(500) null,
    activo int not null default 1,
    actCat timestamp not null default current_timestamp
);
create table encuesta(
    id int auto_increment primary key,
    idUsuario int null,
    edad int not null,
    encuestafecha timestamp not null default current_timestamp,
    foreign key (idUsuario) references usuarios(id)
);
create table respuesta(
    id int auto_increment primary key,
    idEncuesta int not null,
    idApp int not null,
    horasDia decimal(4,2) not null,
    foreign key (idEncuesta) references encuesta(id),
    foreign key (idApp) references apps(id),
    unique (idEncuesta, idApp)
);


