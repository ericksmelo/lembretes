-- Migração para adicionar campo hora aos lembretes existentes
USE lembretes;

ALTER TABLE lembrete ADD COLUMN hora TIME NOT NULL DEFAULT '08:00:00' AFTER data;
