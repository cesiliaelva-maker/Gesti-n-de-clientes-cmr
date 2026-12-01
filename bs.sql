-- Active: 1784883697345@@127.0.0.1@3306@proyecto_cmr

CREATE DATABASE IF NOT EXISTS proyecto_cmr
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE proyecto_cmr;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    telefono VARCHAR(25),
    direccion VARCHAR(255),
    email VARCHAR(150),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
