-- Esquema inicial de la base de datos
-- Tabla de configuración de empresa
CREATE TABLE IF NOT EXISTS datempresa (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    direccion TEXT,
    telefono VARCHAR(50),
    email VARCHAR(100),
    logo VARCHAR(255)
);

-- Insertar datos básicos de empresa
INSERT INTO datempresa (nombre, direccion, telefono, email) VALUES
('Mi Empresa', 'Dirección de ejemplo', '123-456-789', 'admin@miempresa.com');

-- Tabla de usuarios del sistema
CREATE TABLE IF NOT EXISTS menusers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    pass VARCHAR(255),
    pass_hash VARCHAR(255),
    nivel INT DEFAULT 1,
    activo TINYINT DEFAULT 1,
    nombre VARCHAR(255),
    email VARCHAR(100)
);

-- Usuario administrador por defecto (password: admin)
INSERT INTO menusers (usuario, pass_hash, nivel, activo, nombre, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 10, 1, 'Administrador', 'admin@miempresa.com');

-- Tabla de noticias
CREATE TABLE IF NOT EXISTS noticias (
    Id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255),
    contenido TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT DEFAULT 1,
    foto VARCHAR(255)
);

-- Tabla de álbumes/galerías
CREATE TABLE IF NOT EXISTS albumes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de galería de fotos
CREATE TABLE IF NOT EXISTS galeria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_elemento INT,
    tipo_elemento VARCHAR(50),
    foto VARCHAR(255),
    descripcion TEXT
);

-- Tabla de lotes
CREATE TABLE IF NOT EXISTS lotes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    activo TINYINT DEFAULT 1
);

-- Tabla de recetas
CREATE TABLE IF NOT EXISTS recetas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    ingredientes TEXT,
    preparacion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de parámetros de recetas
CREATE TABLE IF NOT EXISTS recetas_param (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_receta INT,
    parametro VARCHAR(255),
    valor VARCHAR(255),
    FOREIGN KEY (id_receta) REFERENCES recetas(id) ON DELETE CASCADE
);

-- Tabla de tipos de trabajo
CREATE TABLE IF NOT EXISTS trabajos_tipo (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT
);

-- Tabla de modelos
CREATE TABLE IF NOT EXISTS modelos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de relación modelos-tipos de trabajo
CREATE TABLE IF NOT EXISTS modelos_ttrabajos (
    id INT,
    ttrabajo INT,
    manual TEXT,
    PRIMARY KEY (id, ttrabajo),
    FOREIGN KEY (id) REFERENCES modelos(id) ON DELETE CASCADE,
    FOREIGN KEY (ttrabajo) REFERENCES trabajos_tipo(id) ON DELETE CASCADE
);

-- Tabla de moldes
CREATE TABLE IF NOT EXISTS moldes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de máquinas
CREATE TABLE IF NOT EXISTS maquina (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    modelo VARCHAR(255),
    descripcion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de tipos
CREATE TABLE IF NOT EXISTS tipo (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    descripcion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255),
    apellidos VARCHAR(255),
    empresa VARCHAR(255),
    telefono VARCHAR(50),
    email VARCHAR(100),
    direccion TEXT,
    activo TINYINT DEFAULT 1
);

-- Tabla de enlaces
CREATE TABLE IF NOT EXISTS enlaces (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255),
    url VARCHAR(500),
    descripcion TEXT,
    categoria VARCHAR(100),
    activo TINYINT DEFAULT 1
);