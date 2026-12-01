ALTER TABLE users
  ADD COLUMN id_avatar INT NULL,
  ADD INDEX idx_users_avatar (id_avatar),
  ADD CONSTRAINT fk_users_avatar FOREIGN KEY (id_avatar)
    REFERENCES avatares(id_avatar) ON DELETE SET NULL;
