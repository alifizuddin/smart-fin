
#!/bin/sh
set -e

echo "Setting up Laravel directory permissions..."

# Ensure required directories exist
mkdir -p storage/framework/cache \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Assign ownership to Laravel's PHP user
chown -R www-data:www-data storage bootstrap/cache

# Set appropriate permissions
chmod -R 775 storage bootstrap/cache

echo "Laravel permissions configured successfully."

# Start the original container command
exec "$@"
