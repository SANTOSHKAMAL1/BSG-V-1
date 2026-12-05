-- Run once before switching the member portal to Next.js (PORTAL_ENGINE=next).
-- Passwords are now stored as bcrypt hashes (60 characters). Existing md5
-- passwords keep working and are upgraded the first time each user logs in.
ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;
