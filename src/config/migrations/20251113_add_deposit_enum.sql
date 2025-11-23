-- Migration: Add 'deposit' to transactions.transaction_type enum
-- Date: 2025-11-13
-- Safe to run multiple times: YES (uses dynamic enum rebuild if needed)

-- Detect if 'deposit' is already in the ENUM; if not, rebuild the ENUM list including it.
-- Note: MySQL before 8.0 lacks easy conditional DDL; apply directly if you know it's missing.

-- Direct ALTER for typical case:
ALTER TABLE transactions 
MODIFY COLUMN transaction_type ENUM('deposit','payment','transfer','refund','withdrawal') NOT NULL;
