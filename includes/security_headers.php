<?php

header(
"X-Frame-Options: SAMEORIGIN"
);

header(
"X-Content-Type-Options: nosniff"
);

header(
"Referrer-Policy: no-referrer"
);

header(
"X-XSS-Protection: 1; mode=block"
);
?>