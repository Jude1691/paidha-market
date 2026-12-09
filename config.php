1. Connection string
Copy the connection details for your database.
Details:
Shared pooler
If your database password contains special characters, percent-encode them in the connection string.
Connection parameters
host:aws-0-eu-central-1.pooler.supabase.com
port:5432
database:postgres
user:postgres.gjwcjnmonoarsmmwxzvc
Code:
File: Code
```
postgresql://postgres.gjwcjnmonoarsmmwxzvc:[YOUR-DATABASE-PASSWORD]@aws-0-eu-central-1.pooler.supabase.com:5432/postgres
```

2. Install Agent Skills (optional)
Agent Skills give AI coding tools ready-made instructions, scripts, and resources for working with Supabase more accurately and efficiently.
Code:
File: Code
```
npx skills add supabase/agent-skills
```<?php
// Supabase PostgreSQL Session Pooler configuration
define('DB_HOST', 'aws-0-YOUR-REGION.pooler.supabase.com'); // Replace with your exact pooler host
define('DB_PORT', '5432');
define('DB_NAME', 'postgres');
define('DB_USER', 'postgres.YOUR_PROJECT_REF'); // Must include your project ref after 'postgres.'
define('DB_PASS', 'YOUR_SUPABASE_DB_PASSWORD');
define('APP_NAME', 'Paidha Main Market');
date_default_timezone_set('Africa/Kampala');
