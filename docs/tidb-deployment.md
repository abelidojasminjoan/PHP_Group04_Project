# Use the local PureVia data on TiDB and Render

1. In the connected TiDB Workbench SQL tab, run:

   ```sql
   CREATE DATABASE IF NOT EXISTS purevia_db
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE purevia_db;
   ```

2. Export the **current local** XAMPP `purevia_db` from phpMyAdmin as SQL, including both **Structure and Data**. A schema-only export will not include existing users or products. Keep this user-data export local rather than committing it to Git.
3. Open the export in Workbench. Check any `USE` statement names `purevia_db`, select that TiDB schema, and execute the export **once into the empty target**. Do not drop or truncate existing remote tables. If it already contains data, merge changes rather than rerunning a full export.
4. Check the imported rows:

   ```sql
   USE purevia_db;
   SELECT COUNT(*) AS products FROM products;
   SELECT COUNT(*) AS users FROM users;
   ```

5. Set these in **Render > Environment**, using the exact host, port, full username and password from the TiDB connection dialog:

   ```dotenv
   APP_ENV=production
   APP_URL=https://purevia-dqut.onrender.com
   DB_HOST=YOUR_TIDB_HOST
   DB_PORT=4000
   DB_NAME=purevia_db
   DB_USERNAME=YOUR_FULL_TIDB_USERNAME
   DB_PASSWORD=YOUR_TIDB_PASSWORD
   DB_SSL=true
   DB_SSL_CA=/etc/ssl/certs/ca-certificates.crt
   ```

   Set each value separately, without surrounding quotes. Use the port shown by TiDB if it differs from 4000. The Docker image includes the trusted system CA bundle. TLS certificate verification stays enabled; there is no plaintext fallback when `DB_SSL=true`. Keep local XAMPP settings separate; local MySQL can use `DB_SSL=false`.

   Also keep the same `TOTP_ENCRYPTION_KEY` from your local environment in Render when importing existing Authenticator enrollments. Copy it privately; changing it prevents the app from decrypting those imported secrets.

6. Include the public `uploads/products/purevia-*.png` and `uploads/products/gallery-square/purevia-*.png` catalog files in the deployed Git revision. Docker bundles these images and restores missing files into `/var/www/storage/uploads/products` at startup without replacing existing files. SQL stores image paths, not the pictures themselves. Other uploads (profile photos, customer review photos, and newly uploaded products) still require separate persistent storage; follow [the upload-storage instructions](render-deployment.md).
7. Redeploy the updated code, then check product images, existing account sign-in, mail delivery, and payment configuration. Importing users preserves their password hashes; it does not make local and hosted databases synchronize automatically.

TiDB reference: [Import SQL data with the MySQL client](https://docs.pingcap.com/tidbcloud/import-with-mysql-cli-serverless/).

## Two-factor testing

Under **Admin > Security Settings > Session & Lockout**, choose **Enabled** or **Disabled** for two-factor authentication and save. The existing `security_settings.require_otp` column stores the choice. It controls future sign-ins for every role. Turning it off keeps enrolled Authenticator secrets and recovery codes; turning it on restores the challenge (or setup for unenrolled accounts). Registration and recovery email OTPs remain separate. Keep it enabled on the deployed website outside testing. `TWO_FACTOR_ENABLED` supplies the fallback only when no stored policy value exists.
