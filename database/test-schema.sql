SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS final_daw_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE final_daw_test;
CREATE TABLE IF NOT EXISTS eventos LIKE final_daw.eventos;
CREATE TABLE IF NOT EXISTS participantes LIKE final_daw.participantes;
CREATE TABLE IF NOT EXISTS inscripciones LIKE final_daw.inscripciones;
