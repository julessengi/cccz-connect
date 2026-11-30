-- CZoo v0.2 - Authentification, rôles, services et sessions
CREATE TABLE IF NOT EXISTS cccz_v02_services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL UNIQUE,
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_roles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(40) NOT NULL UNIQUE,
 label VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_permissions (
 id INT AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(80) NOT NULL UNIQUE,
 label VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_role_permissions (
 role_id INT NOT NULL,
 permission_id INT NOT NULL,
 PRIMARY KEY(role_id,permission_id),
 FOREIGN KEY(role_id) REFERENCES cccz_v02_roles(id) ON DELETE CASCADE,
 FOREIGN KEY(permission_id) REFERENCES cccz_v02_permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 service_id INT NULL,
 role_id INT NOT NULL,
 active TINYINT(1) NOT NULL DEFAULT 1,
 last_login_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(service_id) REFERENCES cccz_v02_services(id) ON DELETE SET NULL,
 FOREIGN KEY(role_id) REFERENCES cccz_v02_roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_login_attempts (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(190) NOT NULL,
 ip_address VARCHAR(45) NOT NULL,
 attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_login_email_time(email,attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cccz_v02_audit_log (
 id BIGINT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NULL,
 action VARCHAR(100) NOT NULL,
 entity_type VARCHAR(80) NULL,
 entity_id VARCHAR(80) NULL,
 details JSON NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES cccz_v02_users(id) ON DELETE SET NULL,
 INDEX idx_audit_user_time(user_id,created_at),
 INDEX idx_audit_action_time(action,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO cccz_v02_roles(code,label) VALUES
('admin','Administrateur système'),
('direction','Direction'),
('manager','Responsable de service'),
('agent','Agent');

INSERT IGNORE INTO cccz_v02_permissions(code,label) VALUES
('users.manage','Gérer les utilisateurs'),
('roles.manage','Gérer rôles et permissions'),
('announcements.publish','Publier annonces'),
('tasks.assign','Affecter tâches'),
('tasks.validate','Valider tâches'),
('messages.send','Envoyer messages'),
('documents.manage_links','Gérer les liens de référence'),
('alerts.publish','Publier alertes'),
('reports.view','Consulter rapports'),
('audit.view','Consulter journal d’audit');

-- L'attribution initiale des permissions sera effectuée après revue par la Direction.
