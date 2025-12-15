#!/bin/bash
# =========================================================
# TechSolutions – Full Apache Deployment Script
# Ubuntu Server (from scratch)
# =========================================================

# Stop script if any command fails
set -e

# -------- VARIABLES --------
IP="10.10.0.11"
DOMAIN="techsolutions.local"
WEBROOT="/var/www/html/techsolutions"
SITE_CONF="techsolutions.conf"
GITHUB_URL="https://raw.githubusercontent.com/Chahinee777/TechSolutions-LandingPage/main/TechSolutions.html"

# -------- SYSTEM UPDATE --------
echo "Updating system..."
apt update -y

# -------- APACHE INSTALLATION --------
echo "Installing Apache..."
apt install apache2 -y

# Enable Apache at boot and start it now
systemctl enable apache2
systemctl start apache2

# -------- WEBSITE DIRECTORY --------
echo "Creating website directory..."
mkdir -p $WEBROOT

# -------- DOWNLOAD WEBSITE --------
echo "Downloading TechSolutions HTML file..."
wget $GITHUB_URL -O $WEBROOT/index.html

# -------- PERMISSIONS --------
echo "Setting permissions..."
chown -R www-data:www-data $WEBROOT
chmod -R 755 $WEBROOT

# -------- APACHE VIRTUAL HOST --------
echo "Creating Apache VirtualHost..."
cat <<EOF > /etc/apache2/sites-available/$SITE_CONF
<VirtualHost $IP:80>
    ServerName $DOMAIN
    DocumentRoot $WEBROOT

    <Directory $WEBROOT>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/techsolutions_error.log
    CustomLog \${APACHE_LOG_DIR}/techsolutions_access.log combined
</VirtualHost>
EOF

# -------- ENABLE SITE --------
echo "Disabling default site..."
a2dissite 000-default.conf

echo "Enabling TechSolutions site..."
a2ensite $SITE_CONF

# -------- APACHE CHECK --------
echo "Checking Apache configuration..."
apache2ctl configtest

# -------- RESTART APACHE --------
echo "Restarting Apache..."
systemctl restart apache2

# -------- DONE --------
echo "Deployment completed!"
echo "Access via: http://$IP"
echo "Or: http://$DOMAIN (hosts file required)"