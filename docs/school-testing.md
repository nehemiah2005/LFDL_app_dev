# School testing deployment

This guide covers a shared online class environment where students can register, place test orders, and an administrator can monitor activity. The app does not connect to a payment gateway; COD and GCash are order records, and a GCash receipt is an uploaded image for admin review.

## Deployment requirements

- Use the included Docker image or a host that supports PHP 8.2+, Laravel 12, and the required PHP extensions.
- Use a reachable MySQL/MariaDB database. The core tables are defined in `docs/schema.sql`; it drops and recreates core tables, so import it only into a new/empty school database.
- The Docker image defaults to Redis for sessions and cache. Provide a reachable Redis service and configure `REDIS_HOST`, `REDIS_PASSWORD`, and `REDIS_PORT`. For a single non-container app instance, file-backed sessions/cache are also supported. Do not use database sessions; the schema does not include a sessions table.
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the public HTTPS URL, and a unique `APP_KEY`. Keep database and Redis credentials in the hosting provider's secret/environment settings, not in source control.
- The container filesystem is not durable across redeploys. Configure durable storage for product/community images and GCash receipt images (for example, AWS S3 using `UPLOADS_DISK=s3` and `PRIVATE_UPLOADS_DISK=private_s3`, with separate public and private buckets and ACL support enabled), or use persistent volumes. The current Flysystem S3 adapter sends object ACLs on writes.
- Configure the host to route HTTPS traffic to the app and confirm its PHP worker, database connection, memory, and Redis limits. The application cannot guarantee 50 concurrent users independently of the hosting plan; verify capacity with a controlled load test on the actual school deployment before class use.

## Database and admin setup

1. Create a dedicated empty school database and a least-privilege database user.
2. Set the database environment variables (`DB_CONNECTION=mysql` or `mariadb`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD`).
3. Import `docs/schema.sql` into that empty database. Do not use `php artisan migrate:fresh` for the core application tables.
4. Register the administrator account through the app, then promote that account using its exact email:

   ```sql
   UPDATE `account` SET `role` = 'ADMIN' WHERE `email` = 'admin@example.edu';
   ```

5. Add school test products and inventory through the admin screens. Student registration is open.

## Class operation

- Share the public HTTPS URL with students. Each student should register their own account and use fictional contact and delivery details.
- Place test orders using available COD or GCash checkout options. No money is transferred by this app; uploaded GCash images are retained for review, not verified by a provider.
- Use the admin dashboard to review order status, payment review counts, recent registrations, inventory alerts, and top products. The Orders screen is paginated.
- Keep the environment isolated from any real storefront data. Back up the school database before resetting it, and do not import `docs/schema.sql` into a database containing records because its core-table statements are destructive.
