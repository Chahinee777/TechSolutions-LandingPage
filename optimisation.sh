#!/bin/bash
# =========================================================
# TechSolutions – Full Web Server Deployment Script
# Apache + PHP + Network + Hosts
# Ubuntu Server (from scratch)
# =========================================================

set -e

# -------- VARIABLES --------
IFACE="ens33"
IP="10.10.0.11/19"
GATEWAY="10.10.0.1"
DNS1="8.8.8.8"
DNS2="8.8.4.4"

DOMAIN="techsolutions.local"
WEBROOT="/var/www/html/techsolutions"
SITE_CONF="techsolutions.conf"
GITHUB_URL="https://raw.githubusercontent.com/Chahinee777/TechSolutions-LandingPage/main/TechSolutions.php"

NETPLAN_FILE="/etc/netplan/01-techsolutions.yaml"

# -------- DISABLE CLOUD-INIT NETWORK --------
echo "Disabling cloud-init network configuration..."
mkdir -p /etc/cloud/cloud.cfg.d
cat <<EOF > /etc/cloud/cloud.cfg.d/99-disable-network-config.cfg
network: {config: disabled}
EOF

# -------- NETWORK CONFIG --------
echo "Configuring network (netplan)..."

cat <<EOF > $NETPLAN_FILE
network:
  version: 2
  renderer: networkd
  ethernets:
    $IFACE:
      dhcp4: no
      addresses:
        - $IP
      gateway4: $GATEWAY
      nameservers:
        addresses:
          - $DNS1
          - $DNS2
EOF

netplan generate
netplan apply

# -------- HOSTS FILE --------
echo "Configuring /etc/hosts..."
grep -q "$DOMAIN" /etc/hosts || echo "10.10.0.11   $DOMAIN" >> /etc/hosts

# -------- FIREWALL --------
echo "Disabling firewall (ufw)..."
systemctl stop ufw || true
systemctl disable ufw || true

# -------- SYSTEM UPDATE --------
echo "Updating system..."
apt update -y

# -------- APACHE & PHP --------
echo "Installing Apache and PHP..."
apt install apache2 php libapache2-mod-php php-cli -y

systemctl enable apache2
systemctl start apache2

# -------- WEBSITE DIRECTORY --------
echo "Creating website directory..."
mkdir -p $WEBROOT

# -------- DOWNLOAD WEBSITE --------
echo "Downloading website..."
wget $GITHUB_URL -O $WEBROOT/index.php

# -------- PERMISSIONS --------
echo "Setting permissions..."
chown -R www-data:www-data $WEBROOT
chmod -R 755 $WEBROOT

# -------- APACHE VIRTUAL HOST --------
echo "Creating Apache VirtualHost..."

cat <<EOF > /etc/apache2/sites-available/$SITE_CONF
<VirtualHost 10.10.0.11:80>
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
a2dissite 000-default.conf
a2ensite $SITE_CONF

apache2ctl configtest
systemctl restart apache2

# -------- DONE --------
echo "========================================="
echo " TechSolutions deployment completed!"
echo " IP      : http://10.10.0.11"
echo " Domain  : http://$DOMAIN"
echo "========================================="
