# Architecture
Visitor browser -> PHP visitor pages -> MySQL visitors.
Visitor uploads -> PHP validates file signature/MIME and size -> random filename in uploads/ -> MySQL photos (pending + consent).
Admin browser -> PHP admin pages -> approve/reject/delete -> MySQL photos.
TV browser -> JSON API -> only approved AND consented photos -> JavaScript slideshow.
Tables: visitors, admins, photos, settings.
Security controls: PDO prepared statements, password_hash/password_verify for admins, CSRF form tokens, escaped HTML output, random storage filenames, MIME and image validation, uploads directory blocks PHP execution.
