# Aiven MySQL Setup Guide — Project Luna

Project Luna connects to **Aiven for MySQL** using verified TLS connections configured via environment variables.

## 1. Create an Aiven MySQL Service

1. Sign in to the [Aiven Console](https://console.aiven.io/).
2. Click **Create service** and choose **MySQL** (MySQL 8.x).
3. Select a cloud region geographically close to your Render web service (e.g., `aws-us-east-1`, `aws-eu-west-1`, or `aws-ap-southeast-1`).
4. Choose your plan and name the service (for example, `project-luna-mysql`).
5. Wait until the service status reaches **Running**.

## 2. Create the `project_luna` Database

In the Aiven Console under your MySQL service's **Databases** tab (or via `mysql` CLI using the service connection details):

1. Create a database named `project_luna` (or use `defaultdb` if preferred, matching `DB_DATABASE`).
2. Ensure character set `utf8mb4` and collation `utf8mb4_unicode_ci` are used (configured automatically in Laravel's `config/database.php` and migrations).

## 3. Obtain Credentials and CA Certificate

From your Aiven MySQL **Overview** page, record:
- **Host** (`DB_HOST`)
- **Port** (`DB_PORT`, typically a non-standard port such as `12345`)
- **User** (`DB_USERNAME`, e.g., `avnadmin`)
- **Password** (`DB_PASSWORD`)
- **Database name** (`DB_DATABASE`, e.g., `project_luna`)

Download the **CA Certificate** (`ca.pem`) from the **Connection information** panel.

> **Security Rule:** Never commit `ca.pem`, `.env`, or database passwords to Git. `.gitignore` ignores `*.pem`, `*.crt`, and `.env`.

## 4. How Laravel Configures Verified TLS

In `config/database.php`, both `mysql` and `mariadb` connections apply strict certificate verification whenever `MYSQL_ATTR_SSL_CA` is provided:

```php
'options' => (extension_loaded('pdo_mysql') && env('MYSQL_ATTR_SSL_CA')) ? [
    PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
] : [],
```

Project Luna **never** disables `PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT` in production.

## 5. Configure Local or Render Connection

### Local verification against Aiven
Save `ca.pem` outside Git or inside `storage/certs/aiven-ca.pem` (gitignored), then set:

```dotenv
DB_CONNECTION=mysql
DB_HOST=your-service.aivencloud.com
DB_PORT=12345
DB_DATABASE=project_luna
DB_USERNAME=avnadmin
DB_PASSWORD=your-aiven-password
MYSQL_ATTR_SSL_CA=/absolute/path/to/storage/certs/aiven-ca.pem
```

### Render deployment
Upload `ca.pem` as a Render **Secret File** named `aiven-ca.pem` (mounted at `/etc/secrets/aiven-ca.pem`) and set:

```dotenv
MYSQL_ATTR_SSL_CA=/etc/secrets/aiven-ca.pem
```

## 6. Test Connectivity and TLS

Run the built-in non-secret diagnostic command:

```bash
php artisan luna:db-verify --require-tls
```

Expected output:
- Confirms `SELECT 1` succeeds.
- Confirms `SHOW SESSION STATUS LIKE 'Ssl_cipher'` reports an active TLS cipher.
- Verifies all required tables (`admin_users`, `confessions`, `confession_responses`, `sessions`, `cache`) exist.

## 7. Run Migrations Safely on Aiven

```bash
php artisan migrate --force
php artisan luna:init-confession
php artisan luna:create-admin
```

See [Aiven MySQL documentation](https://aiven.io/docs/products/mysql) for additional managed database details.
