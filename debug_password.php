<?php
$plaintext = 'budi123';
$stored_hash = '$2y$10$CZvACuBXOsoHr3CkJ4u7suPpJc1nEJbmLV.T4T3RBTmWkcWhi7Szm';

if (password_verify($plaintext, $stored_hash)) {
    echo "✅ Cocok";
} else {
    echo "❌ Tidak cocok";
}
