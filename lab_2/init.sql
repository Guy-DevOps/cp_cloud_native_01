
CREATE DATABASE IF NOT EXISTS tasks_db;
USE tasks_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'done') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO tasks (title, description, status) VALUES 
('Finalizar Checkpoint 1', 'Subir containers Nginx e PHP/MySQL no Docker', 'done'),
('Validar Persistência', 'Testar se os volumes salvam os dados no Mac', 'pending'),
('Enviar PDF FIAP', 'Gerar relatório com os prints das telas', 'pending');


--- sds