# Deploy LFDL to Vercel

This project deploys as a Docker/OCI container on Vercel. TiDB, Redis, object storage, and SMTP are external services; Docker runs the Laravel app and does not start those services itself.

## 1. Create the external services

Before deploying, create:

1. A TiDB Cloud cluster with a database and a database user. Enable its public endpoint and note the host, username, and password. TiDB Cloud Starter/Essential public connections require TLS.
2. A Redis service that accepts standard Redis TCP connections from Vercel. Note its TLS URL or host, port, username, and password.
3. AWS S3 with **two buckets**:
   - A public bucket for product, community, and lookbook images.
   - A private bucket for GCash payment receipts.

   The configured Laravel S3 adapter sends object ACLs on writes. Enable ACLs on both buckets; allow public-read ACLs only on the images bucket, and keep public access blocked on the receipts bucket. Do not store private data in the public bucket.
4. An SMTP provider if registration verification and password-reset emails should be delivered. The sample `MAIL_MAILER=log` setting does not send email.

## 2. Load the database schema into TiDB

Import [`schema.sql`](schema.sql) into the new, empty TiDB database. It defines the application's singularly named core tables. It contains `DROP TABLE` statements, so **never import it into a database with data you need to keep**.

Use the TiDB Cloud SQL editor/import workflow or a MySQL-compatible client with TiDB's TLS CA certificate. Confirm that the tables from the schema exist before deploying. Do not run `php artisan migrate:fresh`; the Laravel starter migrations do not define this application's core schema.

The schema creates the category table but does not insert category rows. Run [`seed_categories.sql`](seed_categories.sql) in the TiDB SQL editor after importing the schema. It is safe to run again if categories already exist. Without these rows, the admin product form and storefront category filters will have no categories to display.

## 3. Generate an application key

From the repository root, generate a fresh key locally:

```powershell
php artisan key:generate --show
```

Copy the printed `base64:...` value into Vercel as `APP_KEY`. Treat it as a secret and keep the same key across deployments; changing it invalidates existing encrypted sessions and data.

## 4. Import the repository into Vercel

1. Push the repository to GitHub if it is not already connected.
2. In Vercel, choose **Add New → Project**, import the repository, and set the project root to the repository root.
3. Keep the Dockerfile/container build configuration. The root [`vercel.json`](../vercel.json) routes traffic to the `app` container service; the Docker build runs `npm ci`, builds Vite assets, and installs the PHP dependencies.
4. Add the environment variables below for **Production**. Add them to Preview too only if Preview deployments should connect to separate test services and use their own secrets.
5. Deploy after setting the variables.

## 5. Set Vercel environment variables

Add these in **Project → Settings → Environment Variables**. Replace example values with credentials from your service dashboards; do not commit them to `.env` or source control.

### Laravel

| Variable | Value |
| --- | --- |
| `APP_NAME` | `LFDL` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | The generated `base64:...` key |
| `APP_URL` | The final HTTPS Vercel domain, e.g. `https://your-project.vercel.app` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_DRIVER` | `redis` |
| `CACHE_STORE` | `redis` |
| `QUEUE_CONNECTION` | `sync` |

### TiDB

| Variable | Value |
| --- | --- |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | TiDB Cloud public endpoint hostname |
| `DB_PORT` | `4000` for TiDB Cloud public endpoints; use the port shown by your provider |
| `DB_DATABASE` | The database you created and imported the schema into |
| `DB_USERNAME` | TiDB database username |
| `DB_PASSWORD` | TiDB database password |
| `DB_CHARSET` | `utf8mb4` |
| `DB_COLLATION` | `utf8mb4_unicode_ci` |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |

The Docker image installs the system CA bundle, and configures this path by default. If your TiDB endpoint requires a provider-specific CA instead, make that certificate available in the image and set this variable to its container path. Leave `DB_URL` unset so the individual connection settings above are used.

### Redis

Preferred: set `REDIS_CLIENT=phpredis` and `REDIS_URL` to the TLS URL supplied by your Redis provider, for example `rediss://default:URL_ENCODED_PASSWORD@host:port/0`. URL-encode any reserved characters in credentials.

Alternatively, set `REDIS_CLIENT=phpredis`, `REDIS_SCHEME=tls`, `REDIS_HOST`, `REDIS_PORT`, `REDIS_USERNAME` (if required), and `REDIS_PASSWORD`. For providers that only expose database 0, also set `REDIS_DB=0` and `REDIS_CACHE_DB=0`. The app uses the Redis service for sessions and cache. Keep `QUEUE_CONNECTION=sync` unless you separately provision and operate a queue worker.

### Durable uploads

The default filesystem is local, which is not durable across Vercel container instances. Set:

| Variable | Value |
| --- | --- |
| `FILESYSTEM_DISK` | `s3` |
| `UPLOADS_DISK` | `s3` |
| `PRIVATE_UPLOADS_DISK` | `private_s3` |
| `LFDL_AWS_ACCESS_KEY_ID` | AWS access key ID with access to both buckets |
| `LFDL_AWS_SECRET_ACCESS_KEY` | Matching AWS secret access key |
| `AWS_DEFAULT_REGION` | AWS region containing the buckets |
| `AWS_BUCKET` | Public images bucket |
| `AWS_PRIVATE_BUCKET` | Private payment receipts bucket |
| `AWS_PUBLIC_VISIBILITY` | `public` |
| `AWS_URL` | Public URL/domain for the public bucket (for example, its CloudFront domain) |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `false` |

Leave `AWS_ENDPOINT` unset for AWS S3. The public bucket must serve its objects at `AWS_URL`; the private receipts bucket must not permit anonymous reads. Give the app key permission to write, read, and delete objects in both buckets.

The filesystem configuration prefers the `LFDL_AWS_*` credential variables and falls back to `AWS_ACCESS_KEY_ID` and `AWS_SECRET_ACCESS_KEY` for local environments.

### Email

For production email delivery, configure `MAIL_MAILER=smtp`, `MAIL_SCHEME=smtp`, `MAIL_HOST`, `MAIL_PORT` (commonly `587`), `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, and `MAIL_FROM_NAME`. Symfony Mailer negotiates STARTTLS when the SMTP server supports it. If email is not configured, verification and reset emails will not reach users.

## 6. Deploy and verify

1. Trigger a Vercel deployment. If the build fails, check the deployment build logs for the Docker build stage that failed.
2. Open `https://your-domain/up`; Laravel should return a healthy response.
3. Test registration and email verification, login, product image upload, checkout, and (if enabled) GCash receipt submission and admin receipt viewing.
4. Register your admin account, then promote that account using its exact email in TiDB:

   ```sql
   UPDATE `account` SET `role` = 'ADMIN' WHERE `email` = 'admin@example.com';
   ```

5. In Vercel, assign the production domain. Set `APP_URL` to that exact HTTPS domain and redeploy if it changed.

GCash receipt uploads are capped at 4 MB to fit within Vercel's standard request-body limit and PHP's upload limit. Vercel documents a larger request-body beta for selected function runtimes; this container deployment does not rely on that beta.

## Ongoing deployment notes

- Keep TiDB, Redis, S3, and SMTP credentials in Vercel's environment settings.
- The Vercel container filesystem is ephemeral; use the configured S3-compatible buckets for all uploads.
- The app currently uses synchronous queues. If queued jobs are introduced, deploy a separate worker rather than assuming the web container runs one.
- Database schema changes must be applied deliberately to TiDB. Do not automatically run the Laravel starter migrations against the production database.

References: [Vercel container runtime](https://vercel.com/docs/functions/runtimes/container), [TiDB Cloud TLS connections](https://docs.pingcap.com/tidbcloud/secure-connections-to-serverless-clusters/), and [Vercel request-body limit update](https://vercel.com/changelog/vercel-functions-now-support-request-bodies-up-to-20mib).
