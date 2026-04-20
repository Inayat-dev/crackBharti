-- Yeh query phpMyAdmin mein run karo agar email error aa rahi ho
-- Email column ko NULL allow karne ke liye update karo

USE crackbharti;

ALTER TABLE users 
  MODIFY COLUMN email VARCHAR(150) NULL DEFAULT NULL;

-- Existing empty emails ko NULL mein convert karo
UPDATE users SET email = NULL WHERE email = '';
