CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NULL,
    status ENUM('pending', 'in_progress', 'completed') NOT NULL DEFAULT 'pending',
    due_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_tasks_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS app_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipient_user_id INT UNSIGNED NOT NULL,
    actor_user_id INT UNSIGNED NULL,
    task_id INT UNSIGNED NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_notifications_recipient_read (recipient_user_id, is_read, created_at),
    CONSTRAINT fk_notifications_recipient
        FOREIGN KEY (recipient_user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_notifications_actor
        FOREIGN KEY (actor_user_id) REFERENCES users(id)
        ON DELETE SET NULL,
    CONSTRAINT fk_notifications_task
        FOREIGN KEY (task_id) REFERENCES tasks(id)
        ON DELETE SET NULL
);

INSERT INTO app_settings (setting_key, setting_value)
VALUES ('inactivity_timeout_minutes', '10')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

INSERT INTO users (name, email, password_hash, role)
VALUES
    ('Administrador', 'admin@test.com', '$2y$12$h7OxB.8PCN.W6fwWeMIjqO21mylHrLtUXGkZe0HK2EZurtxU6vd96', 'admin'),
    ('Usuario Demo', 'user@test.com', '$2y$12$tZDMSGZlIxgV3DiZJmUQhuhyn.xyfdlID7oTmKaFicrBqWPKWxjxu', 'user')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password_hash = VALUES(password_hash),
    role = VALUES(role);

INSERT INTO tasks (user_id, title, description, status, due_date)
SELECT
    users.id,
    'Revisar entregables',
    'Verificar el avance de la prueba técnica.',
    'pending',
    CURDATE() + INTERVAL 2 DAY
FROM users
WHERE users.email = 'user@test.com'
  AND NOT EXISTS (
      SELECT 1
      FROM tasks
      WHERE title = 'Revisar entregables'
        AND user_id = users.id
  );

INSERT INTO tasks (user_id, title, description, status, due_date)
SELECT
    users.id,
    'Auditar módulo de usuarios',
    'Comprobar permisos y consistencia de roles.',
    'in_progress',
    CURDATE() + INTERVAL 4 DAY
FROM users
WHERE users.email = 'admin@test.com'
  AND NOT EXISTS (
      SELECT 1
      FROM tasks
      WHERE title = 'Auditar módulo de usuarios'
        AND user_id = users.id
  );
