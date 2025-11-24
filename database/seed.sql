-- Seed roles and a Super Admin user
INSERT INTO roles (id, name) VALUES
    (1, 'Super Admin'),
    (2, 'Admin'),
    (3, 'Cashier'),
    (4, 'Viewer');

INSERT INTO users (id, name, email, password) VALUES
    (1, 'Super Admin', 'CEO@arosoft.io', '$2a$12$btJCxH1fahS0ibFpsZY.AuOWa4SwbL2KbbBYrR5wRuWU9oZ1R13Yq');

INSERT INTO role_user (user_id, role_id) VALUES (1, 1);
